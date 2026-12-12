<?php
/**
 * Admin: Edit Question (Ubah Soal)
 * RUANG PERADABAN - Integrated with Image Database Collection & Direct Upload
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ?");
$stmt->execute([$id]);
$question = $stmt->fetch();

if (!$question) {
    $_SESSION['flash_error'] = 'Soal tidak ditemukan.';
    header('Location: ' . base_url('admin/questions/index.php'));
    exit;
}

$games = $pdo->query("SELECT * FROM games ORDER BY id ASC")->fetchAll();
$levels = $pdo->prepare("SELECT * FROM levels WHERE game_id = ? ORDER BY level_number ASC");
$levels->execute([$question['game_id']]);
$currentLevels = $levels->fetchAll();

$optionsData = json_decode($question['options'], true) ?: [];
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal.';
    } else {
        $levelId = (int)$_POST['level_id'];
        $questionText = trim($_POST['question_text'] ?? '');
        $correctAnswer = trim($_POST['correct_answer'] ?? '');
        $explanation = trim($_POST['explanation'] ?? '');
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';
        
        // Handle Gambar Soal Utama (Tebak Kata & Menghitung)
        $selectedImageId = $question['image_id'];
        $questionImagePath = $question['question_image'];
        $gameId = (int)$question['game_id'];

        if ($gameId === 1) { // Tebak Kata
            // Cek file upload langsung
            if (!empty($_FILES['question_file_tk']['name'])) {
                try {
                    $uploadedRel = handle_image_upload($_FILES['question_file_tk'], QUESTIONS_UPLOAD_DIR, 'q_');
                    if ($uploadedRel) {
                        $questionImagePath = $uploadedRel;
                        $imgName = pathinfo($_FILES['question_file_tk']['name'], PATHINFO_FILENAME);
                        $imgName = ucwords(str_replace(['_', '-'], ' ', $imgName));
                        $selectedImageId = record_image_to_catalog($uploadedRel, $imgName, 'questions');
                    }
                } catch (Exception $e) {
                    $error = 'Gagal upload gambar soal: ' . $e->getMessage();
                }
            } elseif (isset($_POST['selected_image_id'])) {
                if ($_POST['selected_image_id'] !== '') {
                    $selectedImageId = (int)$_POST['selected_image_id'];
                } elseif (isset($_POST['selected_question_image']) && $_POST['selected_question_image'] === '') {
                    $selectedImageId = null;
                    $questionImagePath = null;
                }
            }
            if (isset($_POST['selected_question_image']) && $_POST['selected_question_image'] !== '') {
                $questionImagePath = trim($_POST['selected_question_image']);
            }
        } elseif ($gameId === 2) { // Menghitung
            if (!empty($_FILES['question_file_count']['name'])) {
                try {
                    $uploadedRel = handle_image_upload($_FILES['question_file_count'], QUESTIONS_UPLOAD_DIR, 'q_');
                    if ($uploadedRel) {
                        $questionImagePath = $uploadedRel;
                        $imgName = pathinfo($_FILES['question_file_count']['name'], PATHINFO_FILENAME);
                        $imgName = ucwords(str_replace(['_', '-'], ' ', $imgName));
                        $selectedImageId = record_image_to_catalog($uploadedRel, $imgName, 'questions');
                    }
                } catch (Exception $e) {
                    $error = 'Gagal upload gambar berhitung: ' . $e->getMessage();
                }
            } elseif (isset($_POST['selected_image_id_count'])) {
                if ($_POST['selected_image_id_count'] !== '') {
                    $selectedImageId = (int)$_POST['selected_image_id_count'];
                } elseif (isset($_POST['selected_question_image_count']) && $_POST['selected_question_image_count'] === '') {
                    $selectedImageId = null;
                    $questionImagePath = null;
                }
            }
            if (isset($_POST['selected_question_image_count']) && $_POST['selected_question_image_count'] !== '') {
                $questionImagePath = trim($_POST['selected_question_image_count']);
            }
        }

        // Sinkronisasi data image_id dan file_path jika ada perubahan
        if (!empty($selectedImageId) && empty($questionImagePath)) {
            $stImg = $pdo->prepare("SELECT file_path FROM images WHERE id = ?");
            $stImg->execute([$selectedImageId]);
            $questionImagePath = $stImg->fetchColumn() ?: null;
        } elseif (!empty($questionImagePath) && empty($selectedImageId)) {
            $stImg = $pdo->prepare("SELECT id FROM images WHERE file_path = ? LIMIT 1");
            $stImg->execute([$questionImagePath]);
            $selectedImageId = $stImg->fetchColumn() ?: null;
        }

        // Build updated options JSON based on game type
        if (empty($error)) {
            if ($gameId === 1) { // Tebak Kata
                $displayWord = strtoupper(trim($_POST['tk_display_word'] ?? ''));
                $fullWord = strtoupper(trim($_POST['tk_full_word'] ?? ''));
                $choicesRaw = trim($_POST['tk_choices'] ?? '');
                $choices = array_map('trim', explode(',', $choicesRaw));
                $choices = array_map('strtoupper', array_filter($choices));
                $optionsData = [
                    'display_word' => $displayWord ?: $fullWord,
                    'full_word' => $fullWord,
                    'choices' => array_values($choices)
                ];
                if (empty($correctAnswer) && !empty($_POST['correct_answer'])) {
                    $correctAnswer = strtoupper(trim($_POST['correct_answer']));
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
                    
                    // Cek jika ada upload langsung baru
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

                    if ($imgId && empty($imgPath)) {
                        $st = $pdo->prepare("SELECT file_path FROM images WHERE id = ?");
                        $st->execute([$imgId]);
                        $imgPath = $st->fetchColumn() ?: '';
                    }

                    // Otomatis isi label dari nama file jika masih kosong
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
                        if (!empty($_POST['correct_answer_tg'])) {
                            $correctAnswer = trim($_POST['correct_answer_tg']);
                        } elseif (!empty($correctChoiceLabel)) {
                            $correctAnswer = $correctChoiceLabel;
                        } else {
                            $correctAnswer = $choices[0]['label'];
                        }

                        if (!empty($correctChoiceImage)) {
                            $questionImagePath = $correctChoiceImage;
                        } else {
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
                    UPDATE questions 
                    SET level_id = ?, image_id = ?, question_text = ?, question_image = ?, correct_answer = ?, options = ?, explanation = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $levelId,
                    $selectedImageId,
                    $questionText,
                    $questionImagePath,
                    $correctAnswer,
                    json_encode($optionsData, JSON_UNESCAPED_UNICODE),
                    $explanation,
                    $status,
                    $id
                ]);

                $_SESSION['flash_success'] = 'Perubahan soal dan gambar berhasil disimpan!';
                header('Location: ' . base_url('admin/questions/index.php?game_id=' . $question['game_id'] . '&level_id=' . $levelId));
                exit;
            }
        }
    }
}

$pageTitle = 'Edit Soal Permainan #' . $question['id'];
$activePage = 'questions';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="<?= base_url('admin/questions/index.php?game_id=' . $question['game_id'] . '&level_id=' . $question['level_id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Soal
        </a>
        <h4 class="fw-bold mb-0 text-dark">Edit Soal Permainan #<?= $question['id'] ?></h4>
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
        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Level Permainan <span class="text-danger">*</span></label>
            <select name="level_id" class="form-select" required>
                <?php foreach ($currentLevels as $lvl): ?>
                    <option value="<?= $lvl['id'] ?>" <?= $lvl['id'] == $question['level_id'] ? 'selected' : '' ?>>
                        Level <?= $lvl['level_number'] ?>: <?= clean($lvl['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-bold text-dark">Status Soal</label>
            <select name="status" class="form-select">
                <option value="active" <?= $question['status'] === 'active' ? 'selected' : '' ?>>Aktif (Dapat Dimainkan)</option>
                <option value="inactive" <?= $question['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <!-- Teks Pertanyaan -->
    <div class="mb-4">
        <label class="form-label small fw-bold text-dark">Teks Pertanyaan <span class="text-danger">*</span></label>
        <input type="text" name="question_text" class="form-control" required value="<?= clean($question['question_text']) ?>">
    </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 1: Tebak Kata -->
    <!-- ======================================================== -->
    <?php if ($question['game_id'] == 1): ?>
        <div class="p-4 bg-light rounded-4 border mb-4">
            <h6 class="fw-bold text-success mb-3"><i class="fa-solid fa-spell-check me-2"></i>Pengaturan Tebak Kata</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Kata Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="tk_full_word" class="form-control" value="<?= clean($optionsData['full_word'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Kata Ditampilkan</label>
                    <input type="text" name="tk_display_word" class="form-control" value="<?= clean($optionsData['display_word'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Pilihan Huruf (Pisahkan koma)</label>
                    <input type="text" name="tk_choices" class="form-control" value="<?= clean(implode(', ', $optionsData['choices'] ?? [])) ?>">
                </div>

                <!-- Gambar Soal Tebak Kata -->
                <div class="col-md-12">
                    <label class="form-label small fw-bold d-block">Gambar Objek Soal</label>
                    <input type="hidden" name="selected_image_id" id="edit_tk_img_id" value="<?= clean($question['image_id'] ?? '') ?>">
                    <input type="hidden" name="selected_question_image" id="edit_tk_img_path" value="<?= clean($question['question_image'] ?? '') ?>">
                    
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-outline-success rounded-pill px-3 py-2 fw-semibold" onclick="openImagePicker({targetIdInput: '#edit_tk_img_id', targetPathInput: '#edit_tk_img_path', targetPreview: '#edit_tk_preview_img', targetBox: '#edit_tk_preview_box', category: 'questions', currentId: <?= (int)($question['image_id'] ?? 0) ?>, currentPath: '<?= clean($question['question_image'] ?? '') ?>'})">
                            <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                        </button>
                        <span class="small text-muted">atau ganti dengan upload file:</span>
                        <input type="file" name="question_file_tk" id="question_file_tk" accept="image/*" class="form-control form-control-sm w-auto" onchange="previewMainFileInput(this, '#edit_tk_preview_img', '#edit_tk_preview_box')">
                    </div>

                    <div class="img-preview-container d-flex align-items-center gap-3 p-2 px-3 bg-white rounded-3 border <?= empty($question['question_image']) ? 'd-none' : '' ?> shadow-sm" id="edit_tk_preview_box">
                        <img id="edit_tk_preview_img" src="<?= resolve_image_url($question['question_image'] ?? '') ?>" width="60" height="60" class="rounded border p-1" style="object-fit: contain; background: #FAFAFA;">
                        <div>
                            <div class="small text-success fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Gambar Aktif / Terpilih</div>
                            <span class="small text-muted"><?= clean($question['question_image'] ?? '') ?></span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto rounded-pill px-2 py-1" onclick="clearMainFileInput('#edit_tk_img_id', '#edit_tk_img_path', '#question_file_tk', '#edit_tk_preview_img', '#edit_tk_preview_box')">
                            <i class="fa-solid fa-trash-can me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 2: Menghitung -->
    <!-- ======================================================== -->
    <?php elseif ($question['game_id'] == 2): ?>
        <div class="p-4 bg-light rounded-4 border mb-4">
            <h6 class="fw-bold text-warning mb-3"><i class="fa-solid fa-calculator me-2"></i>Pengaturan Menghitung</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Jenis Objek</label>
                    <input type="text" name="count_obj_type" class="form-control" value="<?= clean($optionsData['object_type'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Jumlah Objek <span class="text-danger">*</span></label>
                    <input type="number" name="count_num" class="form-control" value="<?= clean($optionsData['count'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Pilihan Angka (Pisahkan koma)</label>
                    <input type="text" name="count_choices" class="form-control" value="<?= clean(implode(', ', $optionsData['choices'] ?? [])) ?>">
                </div>

                <!-- Gambar Soal Menghitung -->
                <div class="col-md-12">
                    <label class="form-label small fw-bold d-block">Gambar Kumpulan Objek Berhitung</label>
                    <input type="hidden" name="selected_image_id_count" id="edit_count_img_id" value="<?= clean($question['image_id'] ?? '') ?>">
                    <input type="hidden" name="selected_question_image_count" id="edit_count_img_path" value="<?= clean($question['question_image'] ?? '') ?>">
                    
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-outline-warning text-dark rounded-pill px-3 py-2 fw-semibold" onclick="openImagePicker({targetIdInput: '#edit_count_img_id', targetPathInput: '#edit_count_img_path', targetPreview: '#edit_count_preview_img', targetBox: '#edit_count_preview_box', category: 'questions', currentId: <?= (int)($question['image_id'] ?? 0) ?>, currentPath: '<?= clean($question['question_image'] ?? '') ?>'})">
                            <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                        </button>
                        <span class="small text-muted">atau ganti dengan upload file:</span>
                        <input type="file" name="question_file_count" id="question_file_count" accept="image/*" class="form-control form-control-sm w-auto" onchange="previewMainFileInput(this, '#edit_count_preview_img', '#edit_count_preview_box')">
                    </div>

                    <div class="img-preview-container d-flex align-items-center gap-3 p-2 px-3 bg-white rounded-3 border <?= empty($question['question_image']) ? 'd-none' : '' ?> shadow-sm" id="edit_count_preview_box">
                        <img id="edit_count_preview_img" src="<?= resolve_image_url($question['question_image'] ?? '') ?>" width="60" height="60" class="rounded border p-1" style="object-fit: contain; background: #FAFAFA;">
                        <div>
                            <div class="small text-warning fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Gambar Aktif / Terpilih</div>
                            <span class="small text-muted"><?= clean($question['question_image'] ?? '') ?></span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto rounded-pill px-2 py-1" onclick="clearMainFileInput('#edit_count_img_id', '#edit_count_img_path', '#question_file_count', '#edit_count_preview_img', '#edit_count_preview_box')">
                            <i class="fa-solid fa-trash-can me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

    <!-- ======================================================== -->
    <!-- Form Khusus Game 3: Tebak Gambar -->
    <!-- ======================================================== -->
    <?php elseif ($question['game_id'] == 3): ?>
        <div class="p-4 bg-light rounded-4 border mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-primary mb-0"><i class="fa-solid fa-images me-2"></i>Pengaturan 4 Pilihan Kartu Bergambar</h6>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Setiap pilihan wajib memiliki gambar</span>
            </div>
            
            <div class="row g-3">
                <?php 
                $choices = $optionsData['choices'] ?? [];
                for ($i = 1; $i <= 4; $i++): 
                    $ch = $choices[$i - 1] ?? [];
                    $label = is_array($ch) ? ($ch['label'] ?? '') : $ch;
                    $img = is_array($ch) ? ($ch['image'] ?? '') : '';
                    $chImgId = is_array($ch) ? ($ch['image_id'] ?? '') : '';
                    $isCorrectThisChoice = (strcasecmp((string)$label, (string)$question['correct_answer']) === 0) || ($i === 1 && empty($question['correct_answer']));
                ?>
                    <div class="col-md-3">
                        <div class="p-3 bg-white rounded-4 border h-100 d-flex flex-column shadow-sm position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-light text-dark border fw-bold">Pilihan #<?= $i ?></span>
                                <div class="form-check m-0">
                                    <input class="form-check-input tg-correct-radio" type="radio" name="tg_correct_choice" id="tg_correct_choice_<?= $i ?>" value="<?= $i ?>" <?= $isCorrectThisChoice ? 'checked' : '' ?> onchange="syncTgCorrectAnswer()">
                                    <label class="form-check-label small fw-bold text-success" for="tg_correct_choice_<?= $i ?>" style="cursor: pointer;" title="Tandai pilihan ini sebagai jawaban yang benar">
                                        Kunci Benar
                                    </label>
                                </div>
                            </div>

                            <label class="form-label small fw-bold text-dark mb-1">Nama / Label Objek <span class="text-danger">*</span></label>
                            <input type="text" name="tg_label_<?= $i ?>" id="tg_label_<?= $i ?>" class="form-control form-control-sm mb-2 fw-semibold" value="<?= clean($label) ?>" placeholder="Label pilihan" oninput="syncTgCorrectAnswer()">
                            
                            <input type="hidden" name="tg_img_id_<?= $i ?>" id="edit_tg_img_id_<?= $i ?>" value="<?= clean($chImgId) ?>">
                            <input type="hidden" name="tg_selected_img_<?= $i ?>" id="edit_tg_img_path_<?= $i ?>" value="<?= clean($img) ?>">
                            
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill w-100 py-1 mb-1 fw-semibold" style="font-size: 12px;" onclick="openImagePicker({targetIdInput: '#edit_tg_img_id_<?= $i ?>', targetPathInput: '#edit_tg_img_path_<?= $i ?>', targetPreview: '#edit_tg_prev_img_<?= $i ?>', targetBox: '#edit_tg_prev_box_<?= $i ?>', targetLabelInput: '#tg_label_<?= $i ?>', category: 'choices', currentPath: '<?= clean($img) ?>'})">
                                    <i class="fa-solid fa-images me-1"></i> Pilih dari Galeri
                                </button>
                                <div class="text-center small text-muted my-1" style="font-size: 10px;">— atau ganti upload file —</div>
                                <input type="file" name="tg_file_<?= $i ?>" id="edit_tg_file_<?= $i ?>" accept="image/*" class="form-control form-control-sm" style="font-size: 11px;" onchange="previewChoiceFile(this, <?= $i ?>)">
                            </div>

                            <div class="img-preview-container text-center p-2 bg-light rounded-3 border mt-auto <?= empty($img) ? 'd-none' : '' ?>" id="edit_tg_prev_box_<?= $i ?>">
                                <div class="d-flex align-items-center justify-content-center p-1 bg-white rounded border mb-1" style="height: 70px;">
                                    <img id="edit_tg_prev_img_<?= $i ?>" src="<?= resolve_image_url($img) ?>" style="max-height: 100%; max-width: 100%; object-fit: contain;">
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
                        <input type="text" name="correct_answer_tg" id="correct_answer_tg" class="form-control fw-bold text-success" value="<?= clean($question['correct_answer']) ?>" placeholder="Harus sama dengan salah satu label di atas">
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">
                            <i class="fa-solid fa-info-circle me-1"></i> Ditandai otomatis oleh radio <strong>Kunci Benar</strong> pada pilihan di atas.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Jawaban Benar Umum (Jika bukan Tebak Gambar) -->
    <?php if ($question['game_id'] != 3): ?>
        <div class="mb-4">
            <label class="form-label small fw-bold text-dark">Jawaban Benar Utama <span class="text-danger">*</span></label>
            <input type="text" name="correct_answer" class="form-control" required value="<?= clean($question['correct_answer']) ?>">
        </div>
    <?php endif; ?>

    <!-- Penjelasan Edukasi -->
    <div class="mb-4">
        <label class="form-label small fw-bold text-dark">Penjelasan Edukasi</label>
        <textarea name="explanation" class="form-control" rows="2"><?= clean($question['explanation'] ?? '') ?></textarea>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?= base_url('admin/questions/index.php?game_id=' . $question['game_id'] . '&level_id=' . $question['level_id']) ?>" class="btn btn-light rounded-pill px-4">Batal</a>
        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan Soal
        </button>
    </div>
</form>

<!-- Include Global Image Picker Modal -->
<?php require_once __DIR__ . '/../includes/image_picker_modal.php'; ?>

<script>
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

function previewChoiceFile(fileInput, idx) {
    if (!fileInput.files || fileInput.files.length === 0) return;
    const file = fileInput.files[0];

    const labelInput = document.getElementById(`tg_label_${idx}`);
    if (labelInput && !labelInput.value.trim()) {
        const baseName = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
        labelInput.value = baseName.replace(/[-_]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        syncTgCorrectAnswer();
    }

    const previewBox = document.getElementById(`edit_tg_prev_box_${idx}`);
    const previewImg = document.getElementById(`edit_tg_prev_img_${idx}`);
    const badge = document.getElementById(`tg_source_badge_${idx}`);

    const reader = new FileReader();
    reader.onload = function(e) {
        if (previewImg) previewImg.src = e.target.result;
        if (badge) badge.textContent = 'File Baru Terpilih';
        if (previewBox) previewBox.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}

function clearChoiceImage(idx) {
    const idEl = document.getElementById(`edit_tg_img_id_${idx}`);
    if (idEl) idEl.value = '';
    const pathEl = document.getElementById(`edit_tg_img_path_${idx}`);
    if (pathEl) pathEl.value = '';
    const fileEl = document.getElementById(`edit_tg_file_${idx}`);
    if (fileEl) fileEl.value = '';
    const imgEl = document.getElementById(`edit_tg_prev_img_${idx}`);
    if (imgEl) imgEl.src = '';
    const boxEl = document.getElementById(`edit_tg_prev_box_${idx}`);
    if (boxEl) boxEl.classList.add('d-none');
}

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
    for (let i = 1; i <= 4; i++) {
        const lbl = document.getElementById(`tg_label_${i}`);
        if (lbl) {
            lbl.addEventListener('input', syncTgCorrectAnswer);
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
