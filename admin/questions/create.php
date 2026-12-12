<?php
/**
 * Admin: Create New Question (Tambah Soal Baru)
 * RUANG PERADABAN - Integrated with Image Database Collection & Direct Upload
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$error = '';

$games = $pdo->query("SELECT * FROM games WHERE status = 'active' ORDER BY id ASC")->fetchAll();
$allLevels = $pdo->query("SELECT * FROM levels ORDER BY game_id ASC, level_number ASC")->fetchAll();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal.';
    } else {
        $gameId = (int)$_POST['game_id'];
        $levelId = (int)$_POST['level_id'];
        $questionText = trim($_POST['question_text'] ?? '');
        $correctAnswer = trim($_POST['correct_answer'] ?? '');
        $explanation = trim($_POST['explanation'] ?? '');
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';
        
        // Handle Question Image (Tebak Kata & Menghitung)
        $selectedImageId = !empty($_POST['selected_image_id']) ? (int)$_POST['selected_image_id'] : null;
        $questionImagePath = !empty($_POST['selected_question_image']) ? trim($_POST['selected_question_image']) : null;

        if ($gameId === 2) {
            if (!empty($_POST['selected_image_id_count'])) {
                $selectedImageId = (int)$_POST['selected_image_id_count'];
            }
            if (!empty($_POST['selected_question_image_count'])) {
                $questionImagePath = trim($_POST['selected_question_image_count']);
            }
        }

        // Cek jika ada file langsung yang diunggah untuk Gambar Utama Soal (Tebak Kata / Menghitung)
        $mainUploadFile = null;
        if ($gameId === 1 && !empty($_FILES['question_file_tk']['name'])) {
            $mainUploadFile = $_FILES['question_file_tk'];
        } elseif ($gameId === 2 && !empty($_FILES['question_file_count']['name'])) {
            $mainUploadFile = $_FILES['question_file_count'];
        }

        if ($mainUploadFile && empty($error)) {
            try {
                $uploadedRel = handle_image_upload($mainUploadFile, QUESTIONS_UPLOAD_DIR, 'q_');
                if ($uploadedRel) {
                    $questionImagePath = $uploadedRel;
                    $imgName = pathinfo($mainUploadFile['name'], PATHINFO_FILENAME);
                    $imgName = ucwords(str_replace(['_', '-'], ' ', $imgName));
                    $selectedImageId = record_image_to_catalog($uploadedRel, $imgName, 'questions');
                }
            } catch (Exception $e) {
                $error = 'Gagal mengunggah gambar utama: ' . $e->getMessage();
            }
        }

        // Sinkronisasi ID dan file_path dari tabel images
        if ($selectedImageId && empty($questionImagePath)) {
            $stImg = $pdo->prepare("SELECT file_path FROM images WHERE id = ?");
            $stImg->execute([$selectedImageId]);
            $questionImagePath = $stImg->fetchColumn() ?: null;
        } elseif (!empty($questionImagePath) && empty($selectedImageId)) {
            $stImg = $pdo->prepare("SELECT id FROM images WHERE file_path = ? LIMIT 1");
            $stImg->execute([$questionImagePath]);
            $selectedImageId = $stImg->fetchColumn() ?: null;
        }

        // Build Options JSON based on Game
        $optionsData = [];

        if (empty($error)) {
            if ($gameId === 1) { // Tebak Kata
                $displayWord = strtoupper(trim($_POST['tk_display_word'] ?? ''));
                $fullWord = strtoupper(trim($_POST['tk_full_word'] ?? ''));
                $choicesRaw = trim($_POST['tk_choices'] ?? '');
                $choices = array_map('trim', explode(',', $choicesRaw));
                $choices = array_map('strtoupper', array_filter($choices));
                
                if (empty($fullWord)) {
                    $error = 'Kata lengkap Tebak Kata wajib diisi!';
                } else {
                    $optionsData = [
                        'display_word' => $displayWord ?: $fullWord,
                        'full_word' => $fullWord,
                        'choices' => array_values($choices)
                    ];
                    if (empty($correctAnswer)) {
                        $correctAnswer = strtoupper(trim($_POST['tk_correct'] ?? ''));
                    }
                }
            } elseif ($gameId === 2) { // Menghitung
                $count = (int)($_POST['count_num'] ?? 0);
                $choicesRaw = trim($_POST['count_choices'] ?? '');
                $choices = array_map('trim', explode(',', $choicesRaw));
                $choices = array_filter($choices, fn($v) => $v !== '');
                
                $optionsData = [
                    'object_type' => trim($_POST['count_obj_type'] ?? 'objek'),
                    'count' => $count,
                    'choices' => array_values($choices)
                ];
                if (empty($correctAnswer)) {
                    $correctAnswer = (string)$count;
                }
            } elseif ($gameId === 3) { // Tebak Gambar
                $choices = [];
                $correctChoiceIdx = (int)($_POST['tg_correct_choice'] ?? 1);
                $correctChoiceLabel = '';
                $correctChoiceImage = '';

                for ($i = 1; $i <= 4; $i++) {
                    $label = trim($_POST["tg_label_$i"] ?? '');
                    $imgPath = trim($_POST["tg_selected_img_$i"] ?? '');
                    $imgId = !empty($_POST["tg_img_id_$i"]) ? (int)$_POST["tg_img_id_$i"] : null;
                    
                    // Cek apakah ada file yang diunggah langsung untuk pilihan ini
                    if (!empty($_FILES["tg_file_$i"]['name'])) {
                        try {
                            $uploadedRel = handle_image_upload($_FILES["tg_file_$i"], CHOICES_UPLOAD_DIR, 'choice_');
                            if ($uploadedRel) {
                                $imgPath = $uploadedRel;
                                $upName = $label ?: pathinfo($_FILES["tg_file_$i"]['name'], PATHINFO_FILENAME);
                                $upName = ucwords(str_replace(['_', '-'], ' ', $upName));
                                $imgId = record_image_to_catalog($uploadedRel, $upName, 'choices');
                                if (empty($label)) {
                                    $label = $upName;
                                }
                            }
                        } catch (Exception $e) {
                            $error = "Gagal mengunggah gambar Pilihan #$i: " . $e->getMessage();
                            break;
                        }
                    }

                    // Jika path kosong tapi ada imgId
                    if ($imgId && empty($imgPath)) {
                        $st = $pdo->prepare("SELECT file_path FROM images WHERE id = ?");
                        $st->execute([$imgId]);
                        $imgPath = $st->fetchColumn() ?: '';
                    }

                    // Jika label kosong tapi gambar terpilih, otomatis turunkan label dari nama file
                    if (empty($label) && !empty($imgPath)) {
                        $baseName = pathinfo($imgPath, PATHINFO_FILENAME);
                        $label = ucwords(str_replace(['_', '-'], ' ', $baseName));
                    }

                    if (!empty($label) || !empty($imgPath)) {
                        if (empty($imgPath)) {
                            $error = "Pilihan #$i ($label) belum memiliki gambar. Silakan pilih atau unggah gambar!";
                            break;
                        }
                        if (empty($label)) {
                            $error = "Pilihan #$i belum memiliki label teks nama objek!";
                            break;
                        }

                        $choices[] = [
                            'label' => $label,
                            'image' => $imgPath,
                            'image_id' => $imgId
                        ];

                        if ($i === $correctChoiceIdx || (empty($correctChoiceLabel) && !empty($_POST['correct_answer_tg']) && strcasecmp($label, trim($_POST['correct_answer_tg'])) === 0)) {
                            $correctChoiceLabel = $label;
                            $correctChoiceImage = $imgPath;
                        }
                    }
                }

                if (empty($error)) {
                    if (count($choices) < 2) {
                        $error = 'Permainan Tebak Gambar membutuhkan minimal 2 pilihan gambar (direkomendasikan 4 pilihan gambar)!';
                    } else {
                        $optionsData = ['choices' => $choices];

                        // Tentukan kunci jawaban benar
                        if (!empty($_POST['correct_answer_tg'])) {
                            $correctAnswer = trim($_POST['correct_answer_tg']);
                        } elseif (!empty($correctChoiceLabel)) {
                            $correctAnswer = $correctChoiceLabel;
                        } else {
                            $correctAnswer = $choices[0]['label'];
                        }

                        // Simpan thumbnail gambar kunci jawaban pada kolom question_image
                        if (!empty($correctChoiceImage)) {
                            $questionImagePath = $correctChoiceImage;
                        } else {
                            // Cari gambar yang labelnya sesuai kunci jawaban
                            foreach ($choices as $ch) {
                                if (strcasecmp($ch['label'], $correctAnswer) === 0) {
                                    $questionImagePath = $ch['image'];
                                    break;
                                }
                            }
                            if (empty($questionImagePath) && !empty($choices[0]['image'])) {
                                $questionImagePath = $choices[0]['image'];
                            }
                        }
                    }
                }
            }

            if (empty($error) && (empty($questionText) || empty($correctAnswer))) {
                $error = 'Pertanyaan dan jawaban benar wajib diisi!';
            }

            if (empty($error)) {
                $stmt = $pdo->prepare("
                    INSERT INTO questions (game_id, level_id, image_id, question_text, question_image, correct_answer, options, explanation, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $gameId,
                    $levelId,
                    $selectedImageId,
                    $questionText,
                    $questionImagePath,
                    $correctAnswer,
                    json_encode($optionsData, JSON_UNESCAPED_UNICODE),
                    $explanation,
                    $status
                ]);

                $_SESSION['flash_success'] = 'Soal baru berhasil ditambahkan dan langsung aktif di bank soal!';
                header('Location: ' . base_url('admin/questions/index.php?game_id=' . $gameId . '&level_id=' . $levelId));
                exit;
            }
        }
    }
}

$pageTitle = 'Tambah Soal Baru';
$activePage = 'questions';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="<?= base_url('admin/questions/index.php') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Bank Soal
        </a>
        <h4 class="fw-bold mb-0 text-dark">Tambah Soal Permainan</h4>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger rounded-4 mb-4 shadow-sm">
        <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 p-md-4 mb-5">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

    <div class="row g-3 mb-4">
        <!-- Pilihan Game -->
        <div class="col-md-4">
            <?php 
            $initialGameId = (int)($_POST['game_id'] ?? $_GET['game_id'] ?? 1);
            $initialLevelId = (int)($_POST['level_id'] ?? $_GET['level_id'] ?? 0);
            ?>
            <label class="form-label small fw-bold text-dark">Jenis Permainan <span class="text-danger">*</span></label>
            <select name="game_id" id="game_select" class="form-select" required onchange="handleGameChange(this.value)">
                <?php foreach ($games as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= ($initialGameId == $g['id']) ? 'selected' : '' ?>>
                        <?= clean($g['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Pilihan Level -->
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Level Permainan <span class="text-danger">*</span></label>
            <select name="level_id" id="level_select" class="form-select" required>
                <!-- Terisi otomatis via JS -->
            </select>
        </div>

        <!-- Status Soal -->
        <div class="col-md-4">
            <label class="form-label small fw-bold text-dark">Status Soal</label>
            <select name="status" class="form-select">
                <option value="active" <?= (!isset($_POST['status']) || $_POST['status'] === 'active') ? 'selected' : '' ?>>Aktif (Dapat Muncul di Game)</option>
                <option value="inactive" <?= (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : '' ?>>Nonaktif (Disimpan Sementara)</option>
            </select>
        </div>
    </div>

    <!-- Teks Pertanyaan -->
    <div class="mb-4">
        <label class="form-label small fw-bold text-dark">Teks Pertanyaan / Instruksi Soal <span class="text-danger">*</span></label>
        <input type="text" name="question_text" id="question_text" class="form-control" required placeholder="Contoh: Manakah gambar Gajah yang berbelalai panjang?" value="<?= clean($_POST['question_text'] ?? '') ?>">
    </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 1: Tebak Kata -->
    <!-- ======================================================== -->
    <div id="section-tebak-kata" class="game-specific-section p-4 bg-light rounded-4 border mb-4">
        <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-spell-check me-2"></i>Konfigurasi Tebak Kata</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Kata Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="tk_full_word" class="form-control" placeholder="Misal: BATU" value="<?= clean($_POST['tk_full_word'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Kata Ditampilkan (Gunakan '_' untuk slot kosong)</label>
                <input type="text" name="tk_display_word" class="form-control" placeholder="Misal: B_TU" value="<?= clean($_POST['tk_display_word'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Pilihan Huruf (Pisahkan koma)</label>
                <input type="text" name="tk_choices" class="form-control" placeholder="Misal: A, O, I, U" value="<?= clean($_POST['tk_choices'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Huruf Jawaban Benar <span class="text-danger">*</span></label>
                <input type="text" name="tk_correct" class="form-control" placeholder="Misal: A" maxlength="2" value="<?= clean($_POST['tk_correct'] ?? '') ?>">
            </div>

            <!-- Pemilihan & Upload Gambar Tebak Kata -->
            <div class="col-md-6">
                <label class="form-label small fw-bold d-block">Gambar Objek Soal</label>
                <input type="hidden" name="selected_image_id" id="tk_selected_img_id" value="<?= clean($_POST['selected_image_id'] ?? '') ?>">
                <input type="hidden" name="selected_question_image" id="tk_selected_img_path" value="<?= clean($_POST['selected_question_image'] ?? '') ?>">
                
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold" onclick="openImagePicker({targetIdInput: '#tk_selected_img_id', targetPathInput: '#tk_selected_img_path', targetPreview: '#tk_preview_img', targetBox: '#tk_preview_box', category: 'questions'})">
                        <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                    </button>
                    <span class="small text-muted">atau unggah file:</span>
                    <input type="file" name="question_file_tk" id="question_file_tk" accept="image/*" class="form-control form-control-sm w-auto" onchange="previewMainFileInput(this, '#tk_preview_img', '#tk_preview_box')">
                </div>
                
                <div class="img-preview-container d-flex align-items-center gap-3 p-2 px-3 bg-white rounded-3 border d-none shadow-sm" id="tk_preview_box">
                    <img id="tk_preview_img" src="" width="60" height="60" class="rounded border p-1" style="object-fit: contain; background: #FAFAFA;">
                    <div>
                        <div class="small text-success fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Gambar Terpilih</div>
                        <small class="text-muted" id="tk_preview_filename"></small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger ms-auto rounded-pill px-2 py-1" onclick="clearMainFileInput('#tk_selected_img_id', '#tk_selected_img_path', '#question_file_tk', '#tk_preview_img', '#tk_preview_box')">
                        <i class="fa-solid fa-trash-can me-1"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 2: Menghitung -->
    <!-- ======================================================== -->
    <div id="section-menghitung" class="game-specific-section p-4 bg-light rounded-4 border mb-4 d-none">
        <h6 class="fw-bold text-warning mb-3"><i class="fa-solid fa-calculator me-2"></i>Konfigurasi Menghitung</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Jenis Objek</label>
                <input type="text" name="count_obj_type" class="form-control" placeholder="Misal: Apel Merah" value="<?= clean($_POST['count_obj_type'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Jumlah Objek (Angka Benar) <span class="text-danger">*</span></label>
                <input type="number" name="count_num" class="form-control" placeholder="Misal: 5" min="1" max="50" value="<?= clean($_POST['count_num'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Pilihan Angka (Pisahkan koma)</label>
                <input type="text" name="count_choices" class="form-control" placeholder="Misal: 3, 4, 5, 6" value="<?= clean($_POST['count_choices'] ?? '') ?>">
            </div>

            <!-- Pemilihan & Upload Gambar Menghitung -->
            <div class="col-md-12">
                <label class="form-label small fw-bold d-block">Gambar Kumpulan Objek Berhitung</label>
                <input type="hidden" name="selected_image_id_count" id="count_selected_img_id" value="<?= clean($_POST['selected_image_id_count'] ?? '') ?>">
                <input type="hidden" name="selected_question_image_count" id="count_selected_img_path" value="<?= clean($_POST['selected_question_image_count'] ?? '') ?>">
                
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-outline-warning text-dark rounded-pill px-3 py-2 fw-semibold" onclick="openImagePicker({targetIdInput: '#count_selected_img_id', targetPathInput: '#count_selected_img_path', targetPreview: '#count_preview_img', targetBox: '#count_preview_box', category: 'questions'})">
                        <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                    </button>
                    <span class="small text-muted">atau unggah file:</span>
                    <input type="file" name="question_file_count" id="question_file_count" accept="image/*" class="form-control form-control-sm w-auto" onchange="previewMainFileInput(this, '#count_preview_img', '#count_preview_box')">
                </div>

                <div class="img-preview-container d-flex align-items-center gap-3 p-2 px-3 bg-white rounded-3 border d-none shadow-sm" id="count_preview_box">
                    <img id="count_preview_img" src="" width="60" height="60" class="rounded border p-1" style="object-fit: contain; background: #FAFAFA;">
                    <div>
                        <div class="small text-warning fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Gambar Terpilih</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger ms-auto rounded-pill px-2 py-1" onclick="clearMainFileInput('#count_selected_img_id', '#count_selected_img_path', '#question_file_count', '#count_preview_img', '#count_preview_box')">
                        <i class="fa-solid fa-trash-can me-1"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 3: Tebak Gambar (4 Kartu Bergambar) -->
    <!-- ======================================================== -->
    <div id="section-tebak-gambar" class="game-specific-section p-4 bg-light rounded-4 border mb-4 d-none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-primary mb-0"><i class="fa-solid fa-images me-2"></i>Konfigurasi 4 Pilihan Kartu Bergambar</h6>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Setiap pilihan wajib memiliki gambar</span>
        </div>
        
        <div class="row g-3">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <div class="col-md-3">
                    <div class="p-3 bg-white rounded-4 border h-100 d-flex flex-column shadow-sm position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-light text-dark border fw-bold">Pilihan #<?= $i ?></span>
                            <div class="form-check m-0">
                                <input class="form-check-input tg-correct-radio" type="radio" name="tg_correct_choice" id="tg_correct_choice_<?= $i ?>" value="<?= $i ?>" <?= $i === 1 ? 'checked' : '' ?> onchange="syncTgCorrectAnswer()">
                                <label class="form-check-label small fw-bold text-success" for="tg_correct_choice_<?= $i ?>" style="cursor: pointer;" title="Tandai pilihan ini sebagai jawaban yang benar">
                                    Kunci Benar
                                </label>
                            </div>
                        </div>

                        <label class="form-label small fw-bold text-dark mb-1">Nama / Label Objek <span class="text-danger">*</span></label>
                        <input type="text" name="tg_label_<?= $i ?>" id="tg_label_<?= $i ?>" class="form-control form-control-sm mb-2 fw-semibold" placeholder="Misal: Kucing" value="<?= clean($_POST["tg_label_$i"] ?? '') ?>" oninput="syncTgCorrectAnswer()">
                        
                        <!-- Hidden Inputs untuk Gambar dari Galeri -->
                        <input type="hidden" name="tg_img_id_<?= $i ?>" id="tg_img_id_<?= $i ?>" value="<?= clean($_POST["tg_img_id_$i"] ?? '') ?>">
                        <input type="hidden" name="tg_selected_img_<?= $i ?>" id="tg_img_path_<?= $i ?>" value="<?= clean($_POST["tg_selected_img_$i"] ?? '') ?>">
                        
                        <!-- Dua Cara: Pilih dari Galeri ATAU Upload File -->
                        <div class="mb-2">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill w-100 py-1 mb-1 fw-semibold" style="font-size: 12px;" onclick="openImagePicker({targetIdInput: '#tg_img_id_<?= $i ?>', targetPathInput: '#tg_img_path_<?= $i ?>', targetPreview: '#tg_prev_img_<?= $i ?>', targetBox: '#tg_prev_box_<?= $i ?>', targetLabelInput: '#tg_label_<?= $i ?>', category: 'choices'})">
                                <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                            </button>
                            <div class="text-center small text-muted my-1" style="font-size: 10px;">— atau upload file —</div>
                            <input type="file" name="tg_file_<?= $i ?>" id="tg_file_<?= $i ?>" accept="image/*" class="form-control form-control-sm" style="font-size: 11px;" onchange="previewChoiceFile(this, <?= $i ?>)">
                        </div>

                        <!-- Preview Gambar Terpilih / Terunggah -->
                        <div class="img-preview-container text-center p-2 bg-light rounded-3 border mt-auto d-none" id="tg_prev_box_<?= $i ?>">
                            <div class="d-flex align-items-center justify-content-center p-1 bg-white rounded border mb-1" style="height: 70px;">
                                <img id="tg_prev_img_<?= $i ?>" src="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="badge bg-success-subtle text-success py-1 px-2" style="font-size: 10px;" id="tg_source_badge_<?= $i ?>">Gambar Siap</span>
                                <button type="button" class="btn btn-xs text-danger p-0 border-0" style="font-size: 11px;" onclick="clearChoiceImage(<?= $i ?>)">
                                    <i class="fa-solid fa-trash-can me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>

        <div class="mt-4 p-3 bg-white rounded-3 border">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark mb-1">
                        <i class="fa-solid fa-check-circle text-success me-1"></i> Jawaban Benar Tebak Gambar <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="correct_answer_tg" id="correct_answer_tg" class="form-control fw-bold text-success" placeholder="Otomatis mengikuti pilihan yang ditandai Kunci Benar" value="<?= clean($_POST['correct_answer_tg'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block">
                        <i class="fa-solid fa-info-circle me-1"></i> Anda dapat menandai radio <strong>Kunci Benar</strong> di salah satu kartu di atas, atau mengisi teks jawaban benar secara manual.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Jawaban Benar Umum (Jika bukan Tebak Gambar) -->
    <div class="mb-4" id="general-correct-wrapper">
        <label class="form-label small fw-bold text-dark">Jawaban Benar Utama <span class="text-danger">*</span></label>
        <input type="text" name="correct_answer" id="correct_answer_input" class="form-control" placeholder="Jawaban yang dianggap benar oleh sistem" value="<?= clean($_POST['correct_answer'] ?? '') ?>">
    </div>

    <!-- Penjelasan Edukasi -->
    <div class="mb-4">
        <label class="form-label small fw-bold text-dark">Penjelasan Edukasi Singkat</label>
        <textarea name="explanation" class="form-control" rows="2" placeholder="Pesan edukasi ramah anak yang muncul saat menjawab (misal: Dokter merawat orang sakit agar cepat sembuh!)"><?= clean($_POST['explanation'] ?? '') ?></textarea>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?= base_url('admin/questions/index.php') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
            <i class="fa-solid fa-save me-1"></i> Simpan Soal ke Database
        </button>
    </div>
</form>

<!-- Include Global Image Picker Modal -->
<?php require_once __DIR__ . '/../includes/image_picker_modal.php'; ?>

<script>
const allLevels = <?= json_encode($allLevels) ?>;
const prevSelectedLevelId = <?= (int)($_POST['level_id'] ?? $_GET['level_id'] ?? 0) ?>;

function updateLevelDropdown(gameId) {
    const levelSelect = document.getElementById('level_select');
    levelSelect.innerHTML = '';
    
    const filtered = allLevels.filter(lvl => parseInt(lvl.game_id) === parseInt(gameId));
    filtered.forEach(lvl => {
        const opt = document.createElement('option');
        opt.value = lvl.id;
        opt.textContent = lvl.name.toLowerCase().startsWith('level') ? lvl.name : `Level ${lvl.level_number}: ${lvl.name}`;
        if (prevSelectedLevelId && parseInt(lvl.id) === prevSelectedLevelId) {
            opt.selected = true;
        }
        levelSelect.appendChild(opt);
    });
}

function handleGameChange(gameId) {
    gameId = parseInt(gameId);
    updateLevelDropdown(gameId);

    document.querySelectorAll('.game-specific-section').forEach(s => s.classList.add('d-none'));
    const generalCorrect = document.getElementById('general-correct-wrapper');
    const qTextInput = document.getElementById('question_text');

    if (gameId === 1) { // Tebak Kata
        document.getElementById('section-tebak-kata').classList.remove('d-none');
        generalCorrect.classList.remove('d-none');
        qTextInput.placeholder = 'Contoh: Lengkapi kata untuk gambar berikut:';
    } else if (gameId === 2) { // Menghitung
        document.getElementById('section-menghitung').classList.remove('d-none');
        generalCorrect.classList.remove('d-none');
        qTextInput.placeholder = 'Contoh: Ada berapa jumlah objek di atas?';
    } else if (gameId === 3) { // Tebak Gambar
        document.getElementById('section-tebak-gambar').classList.remove('d-none');
        generalCorrect.classList.add('d-none');
        qTextInput.placeholder = 'Contoh: Manakah gambar GAJAH yang berbelalai panjang?';
        syncTgCorrectAnswer();
    }
}

// Sinkronisasi otomatis Kunci Jawaban Benar Tebak Gambar
function syncTgCorrectAnswer() {
    const checkedRadio = document.querySelector('input[name="tg_correct_choice"]:checked');
    if (!checkedRadio) return;
    const idx = checkedRadio.value;
    const labelInput = document.getElementById(`tg_label_${idx}`);
    const correctInput = document.getElementById('correct_answer_tg');
    if (labelInput && correctInput) {
        correctInput.value = labelInput.value.trim();
    }
}

// Preview Upload File Langsung untuk Kartu Tebak Gambar
function previewChoiceFile(fileInput, idx) {
    if (!fileInput.files || fileInput.files.length === 0) return;
    const file = fileInput.files[0];

    // Otomatis isi label jika masih kosong
    const labelInput = document.getElementById(`tg_label_${idx}`);
    if (labelInput && !labelInput.value.trim()) {
        const baseName = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
        labelInput.value = baseName.replace(/[-_]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        syncTgCorrectAnswer();
    }

    const previewBox = document.getElementById(`tg_prev_box_${idx}`);
    const previewImg = document.getElementById(`tg_prev_img_${idx}`);
    const badge = document.getElementById(`tg_source_badge_${idx}`);

    const reader = new FileReader();
    reader.onload = function(e) {
        previewImg.src = e.target.result;
        if (badge) badge.textContent = 'File Terpilih';
        previewBox.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}

function clearChoiceImage(idx) {
    const idEl = document.getElementById(`tg_img_id_${idx}`);
    if (idEl) idEl.value = '';
    const pathEl = document.getElementById(`tg_img_path_${idx}`);
    if (pathEl) pathEl.value = '';
    const fileEl = document.getElementById(`tg_file_${idx}`);
    if (fileEl) fileEl.value = '';
    const imgEl = document.getElementById(`tg_prev_img_${idx}`);
    if (imgEl) imgEl.src = '';
    const boxEl = document.getElementById(`tg_prev_box_${idx}`);
    if (boxEl) boxEl.classList.add('d-none');
}

// Preview Upload File Utama untuk Tebak Kata & Menghitung
function previewMainFileInput(fileInput, imgSelector, boxSelector) {
    if (!fileInput.files || fileInput.files.length === 0) return;
    const file = fileInput.files[0];
    const previewImg = document.querySelector(imgSelector);
    const previewBox = document.querySelector(boxSelector);

    const reader = new FileReader();
    reader.onload = function(e) {
        if (previewImg) previewImg.src = e.target.result;
        if (previewBox) previewBox.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}

function clearMainFileInput(idInputSelector, pathInputSelector, fileInputSelector, imgSelector, boxSelector) {
    const idEl = document.querySelector(idInputSelector);
    if (idEl) idEl.value = '';
    const pathEl = document.querySelector(pathInputSelector);
    if (pathEl) pathEl.value = '';
    const fileEl = document.querySelector(fileInputSelector);
    if (fileEl) fileEl.value = '';
    const imgEl = document.querySelector(imgSelector);
    if (imgEl) imgEl.src = '';
    const boxEl = document.querySelector(boxSelector);
    if (boxEl) boxEl.classList.add('d-none');
}

document.addEventListener('DOMContentLoaded', function() {
    handleGameChange(document.getElementById('game_select').value);
    
    // Pasang listener di setiap input label Tebak Gambar agar sinkron dengan kunci jawaban
    for (let i = 1; i <= 4; i++) {
        const lbl = document.getElementById(`tg_label_${i}`);
        if (lbl) {
            lbl.addEventListener('input', syncTgCorrectAnswer);
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
