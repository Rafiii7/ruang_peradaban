<?php
/**
 * Admin: Image Management (Kelola Galeri Gambar)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$error = '';

// Sinkronisasi otomatis saat halaman dibuka agar gambar dari soal selalu up to date
sync_images_catalog();

// 1. Handle Upload Gambar Baru
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal.';
    } else {
        $name = trim($_POST['image_name'] ?? '');
        $category = trim($_POST['category'] ?? 'general');
        
        if (empty($name)) {
            $error = 'Nama gambar wajib diisi.';
        } elseif (empty($_FILES['image_file']['name'])) {
            $error = 'Pilih file gambar untuk diunggah.';
        } else {
            try {
                $targetDir = IMAGES_UPLOAD_DIR;
                if ($category === 'questions') $targetDir = QUESTIONS_UPLOAD_DIR;
                if ($category === 'choices') $targetDir = CHOICES_UPLOAD_DIR;

                $relPath = handle_image_upload($_FILES['image_file'], $targetDir, 'lib_');
                record_image_to_catalog($relPath, $name, $category);

                $_SESSION['flash_success'] = 'Gambar berhasil diunggah dan disimpan ke galeri!';
                header('Location: ' . base_url('admin/images/index.php'));
                exit;
            } catch (Exception $e) {
                $error = 'Gagal upload gambar: ' . $e->getMessage();
            }
        }
    }
}

// 2. Handle Edit Nama & Kategori Gambar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_image') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal.';
    } else {
        $imgId = (int)($_POST['image_id'] ?? 0);
        $name = trim($_POST['image_name'] ?? '');
        $category = trim($_POST['category'] ?? 'general');

        if ($imgId > 0 && !empty($name)) {
            $stmt = $pdo->prepare("UPDATE images SET name = ?, category = ? WHERE id = ?");
            $stmt->execute([$name, $category, $imgId]);
            $_SESSION['flash_success'] = 'Informasi gambar berhasil diperbarui.';
        } else {
            $error = 'Nama gambar tidak boleh kosong.';
        }
    }
    header('Location: ' . base_url('admin/images/index.php?' . http_build_query($_GET)));
    exit;
}

// 3. Handle Hapus Gambar (Dengan Proteksi Keamanan Relasi Soal)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
    } else {
        $imgId = (int)$_POST['image_id'];
        $stmt = $pdo->prepare("SELECT * FROM images WHERE id = ?");
        $stmt->execute([$imgId]);
        $img = $stmt->fetch();

        if ($img) {
            // Cek apakah gambar sedang digunakan oleh soal
            $usage = get_image_usage($img['file_path']);
            if (!empty($usage)) {
                $questionIds = array_column($usage, 'id');
                $_SESSION['flash_error'] = 'PERINGATAN: Gambar "' . clean($img['name']) . '" tidak dapat dihapus karena sedang aktif digunakan pada Soal #' . implode(', #', $questionIds) . '! Silakan ganti gambar pada soal tersebut terlebih dahulu.';
            } else {
                // Gambar aman dihapus jika hanya di uploads/ dan tidak dipakai
                if (strpos($img['file_path'], 'uploads/') === 0) {
                    $fullPath = dirname(dirname(__DIR__)) . '/' . ltrim($img['file_path'], '/');
                    if (file_exists($fullPath)) {
                        @unlink($fullPath);
                    }
                }
                $del = $pdo->prepare("DELETE FROM images WHERE id = ?");
                $del->execute([$imgId]);
                $_SESSION['flash_success'] = 'Gambar berhasil dihapus dari galeri.';
            }
        }
    }
    header('Location: ' . base_url('admin/images/index.php?' . http_build_query($_GET)));
    exit;
}

// 4. Handle Sinkronisasi Manual
if (isset($_GET['sync']) && $_GET['sync'] === '1') {
    $synced = sync_images_catalog();
    $_SESSION['flash_success'] = 'Katalog gambar berhasil disinkronkan!';
    header('Location: ' . base_url('admin/images/index.php'));
    exit;
}

$pageTitle = 'Kelola Galeri Gambar';
$activePage = 'images';
require_once __DIR__ . '/../includes/header.php';

// Filter & Pencarian
$categoryFilter = trim($_GET['cat'] ?? '');
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$limit = 24;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];
if (!empty($categoryFilter)) {
    $where[] = "category = ?";
    $params[] = $categoryFilter;
}
if (!empty($search)) {
    $where[] = "(name LIKE ? OR file_path LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Count Total
$stmt = $pdo->prepare("SELECT COUNT(*) FROM images $whereSql");
$stmt->execute($params);
$totalRows = (int)$stmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Fetch Images
$sql = "SELECT * FROM images $whereSql ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$images = $stmt->fetchAll();

// Hitung total gambar per kategori
$catCountsRaw = $pdo->query("SELECT category, COUNT(*) as cnt FROM images GROUP BY category")->fetchAll();
$catCounts = ['questions' => 0, 'choices' => 0, 'avatars' => 0, 'general' => 0];
$totalAllImgs = 0;
foreach ($catCountsRaw as $cc) {
    $catCounts[$cc['category']] = (int)$cc['cnt'];
    $totalAllImgs += (int)$cc['cnt'];
}
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-images text-success me-2"></i>Kelola Galeri Gambar</h5>
                <p class="text-muted small mb-0">Total <strong><?= number_format($totalAllImgs) ?></strong> gambar tersedia dan terintegrasi dengan bank soal.</p>
            </div>
            
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= base_url('admin/images/index.php?sync=1') ?>" class="btn btn-outline-secondary rounded-pill px-3" title="Sinkronkan ulang gambar dari file &amp; soal">
                    <i class="fa-solid fa-arrows-rotate me-1"></i> Sinkronkan Gambar
                </a>
                <button class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadImageModal">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Unggah Gambar Baru
                </button>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger rounded-4 mb-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Baris Pencarian & Kategori -->
        <div class="row g-3 align-items-center mb-4">
            <!-- Filter Tab Kategori -->
            <div class="col-lg-7">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="?<?= http_build_query(array_merge($_GET, ['cat' => '', 'p' => 1])) ?>" class="btn btn-sm <?= empty($categoryFilter) ? 'btn-success' : 'btn-light border' ?> rounded-pill px-3">
                        Semua (<?= $totalAllImgs ?>)
                    </a>
                    <a href="?<?= http_build_query(array_merge($_GET, ['cat' => 'questions', 'p' => 1])) ?>" class="btn btn-sm <?= $categoryFilter === 'questions' ? 'btn-success' : 'btn-light border' ?> rounded-pill px-3">
                        Soal &amp; Objek (<?= $catCounts['questions'] ?? 0 ?>)
                    </a>
                    <a href="?<?= http_build_query(array_merge($_GET, ['cat' => 'choices', 'p' => 1])) ?>" class="btn btn-sm <?= $categoryFilter === 'choices' ? 'btn-success' : 'btn-light border' ?> rounded-pill px-3">
                        Pilihan Jawaban (<?= $catCounts['choices'] ?? 0 ?>)
                    </a>
                    <a href="?<?= http_build_query(array_merge($_GET, ['cat' => 'avatars', 'p' => 1])) ?>" class="btn btn-sm <?= $categoryFilter === 'avatars' ? 'btn-success' : 'btn-light border' ?> rounded-pill px-3">
                        Karakter / Avatar (<?= $catCounts['avatars'] ?? 0 ?>)
                    </a>
                    <a href="?<?= http_build_query(array_merge($_GET, ['cat' => 'general', 'p' => 1])) ?>" class="btn btn-sm <?= $categoryFilter === 'general' ? 'btn-success' : 'btn-light border' ?> rounded-pill px-3">
                        Umum (<?= $catCounts['general'] ?? 0 ?>)
                    </a>
                </div>
            </div>

            <!-- Form Pencarian -->
            <div class="col-lg-5">
                <form method="GET" action="" class="d-flex gap-2">
                    <?php if (!empty($categoryFilter)): ?>
                        <input type="hidden" name="cat" value="<?= clean($categoryFilter) ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari nama gambar..." value="<?= clean($search) ?>">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="?cat=<?= urlencode($categoryFilter) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Grid Galeri Gambar -->
        <div class="row g-3">
            <?php if (empty($images)): ?>
                <div class="col-12 text-center py-5 text-muted">
                    <i class="fa-solid fa-image fa-3x mb-3 text-secondary opacity-50"></i>
                    <div>Tidak ada gambar yang cocok dengan filter atau kata kunci.</div>
                    <button class="btn btn-sm btn-outline-success rounded-pill mt-3" data-bs-toggle="modal" data-bs-target="#uploadImageModal">
                        Unggah Gambar Sekarang
                    </button>
                </div>
            <?php else: ?>
                <?php foreach ($images as $img): ?>
                    <?php 
                    $imgUrl = resolve_image_url($img['file_path']);
                    $catBadgeColor = 'bg-secondary';
                    if ($img['category'] === 'questions') $catBadgeColor = 'bg-success';
                    if ($img['category'] === 'choices') $catBadgeColor = 'bg-primary';
                    if ($img['category'] === 'avatars') $catBadgeColor = 'bg-warning text-dark';
                    ?>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <div class="card h-100 border rounded-4 overflow-hidden shadow-sm position-relative">
                            
                            <!-- Thumbnail Gambar -->
                            <div class="p-2 text-center bg-light position-relative" style="height: 130px; display:flex; align-items:center; justify-content:center; cursor: pointer;" onclick="openPreviewModal('<?= clean($img['name']) ?>', '<?= $imgUrl ?>', '<?= clean($img['category']) ?>', '<?= clean($img['file_path']) ?>')">
                                <img src="<?= $imgUrl ?>" alt="<?= clean($img['name']) ?>" class="img-fluid" style="max-height: 110px; object-fit: contain; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                                
                                <span class="badge position-absolute top-0 end-0 m-2 <?= $catBadgeColor ?>" style="font-size: 10px;">
                                    <?= clean($img['category']) ?>
                                </span>
                            </div>

                            <!-- Detail & Aksi -->
                            <div class="p-2 d-flex flex-column flex-grow-1">
                                <div class="fw-bold small text-truncate" title="<?= clean($img['name']) ?>"><?= clean($img['name']) ?></div>
                                <div class="text-muted" style="font-size: 10px;">
                                    <?= date('d M Y', strtotime($img['created_at'])) ?>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                    <!-- Tombol Preview -->
                                    <button class="btn btn-sm btn-light p-1 border text-primary" onclick="openPreviewModal('<?= clean($img['name']) ?>', '<?= $imgUrl ?>', '<?= clean($img['category']) ?>', '<?= clean($img['file_path']) ?>')" title="Lihat Preview">
                                        <i class="fa-solid fa-eye" style="font-size: 11px;"></i>
                                    </button>

                                    <!-- Tombol Edit Nama / Kategori -->
                                    <button class="btn btn-sm btn-light p-1 border text-warning" onclick="openEditModal(<?= $img['id'] ?>, '<?= addslashes(clean($img['name'])) ?>', '<?= clean($img['category']) ?>')" title="Edit Nama / Kategori">
                                        <i class="fa-solid fa-pen-to-square" style="font-size: 11px;"></i>
                                    </button>

                                    <!-- Tombol Salin Path -->
                                    <button class="btn btn-sm btn-light p-1 border" onclick="copyImagePath('<?= clean($img['file_path']) ?>')" title="Salin Path">
                                        <i class="fa-solid fa-copy text-muted" style="font-size: 11px;"></i>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form method="POST" action="" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gambar ini? Sistem akan memeriksa apakah gambar sedang aktif dipakai dalam soal.');">
                                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-light p-1 border text-danger" title="Hapus">
                                            <i class="fa-solid fa-trash" style="font-size: 11px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?p=<?= $i ?>&cat=<?= urlencode($categoryFilter) ?>&q=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Modal Upload Gambar Baru -->
<div class="modal fade" id="uploadImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="" enctype="multipart/form-data" class="modal-content rounded-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <input type="hidden" name="action" value="upload">

            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-cloud-arrow-up text-success me-2"></i>Unggah Gambar ke Galeri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama / Judul Gambar <span class="text-danger">*</span></label>
                    <input type="text" name="image_name" class="form-control" required placeholder="Misal: Apel Merah Segar">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kategori Gambar <span class="text-danger">*</span></label>
                    <select name="category" class="form-select">
                        <option value="questions">Soal &amp; Objek Berhitung</option>
                        <option value="choices">Pilihan Gambar Jawaban</option>
                        <option value="avatars">Karakter / Avatar</option>
                        <option value="general" selected>Umum</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih File Gambar (Maks 3MB) <span class="text-danger">*</span></label>
                    <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp,image/svg+xml" required onchange="previewUploadFile(this)">
                    <div class="form-text" style="font-size: 11px;">Format yang didukung: JPG, PNG, WEBP, SVG.</div>
                </div>
                <!-- Box Preview File Upload -->
                <div id="upload-preview-box" class="text-center p-2 bg-light rounded-3 border d-none">
                    <img id="upload-preview-img" src="" style="max-height: 120px; object-fit: contain;">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Unggah Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Nama & Kategori Gambar -->
<div class="modal fade" id="editImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="" class="modal-content rounded-4">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
            <input type="hidden" name="action" value="edit_image">
            <input type="hidden" name="image_id" id="edit_image_id" value="">

            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Ubah Informasi Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Gambar <span class="text-danger">*</span></label>
                    <input type="text" name="image_name" id="edit_image_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kategori Gambar <span class="text-danger">*</span></label>
                    <select name="category" id="edit_image_cat" class="form-select">
                        <option value="questions">Soal &amp; Objek Berhitung</option>
                        <option value="choices">Pilihan Gambar Jawaban</option>
                        <option value="avatars">Karakter / Avatar</option>
                        <option value="general">Umum</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="previewImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="preview_title">Preview Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="p-3 bg-light rounded-4 border mb-3 d-flex align-items-center justify-content-center" style="min-height: 220px;">
                    <img id="preview_img" src="" alt="Preview" class="img-fluid" style="max-height: 250px; object-fit: contain;">
                </div>
                <div class="text-start bg-light p-3 rounded-3 border small">
                    <div class="mb-1"><strong>Kategori:</strong> <span id="preview_category" class="badge bg-success"></span></div>
                    <div class="mb-1 text-break"><strong>Path:</strong> <code id="preview_path"></code></div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success rounded-pill px-3" onclick="copyImagePath(document.getElementById('preview_path').textContent)">
                    <i class="fa-solid fa-copy me-1"></i> Salin Path
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function copyImagePath(path) {
    navigator.clipboard.writeText(path).then(() => {
        alert('Path gambar berhasil disalin ke clipboard:\n' + path);
    });
}

function openPreviewModal(name, url, category, path) {
    document.getElementById('preview_title').textContent = name;
    document.getElementById('preview_img').src = url;
    document.getElementById('preview_category').textContent = category;
    document.getElementById('preview_path').textContent = path;
    const modal = new bootstrap.Modal(document.getElementById('previewImageModal'));
    modal.show();
}

function openEditModal(id, name, category) {
    document.getElementById('edit_image_id').value = id;
    document.getElementById('edit_image_name').value = name;
    document.getElementById('edit_image_cat').value = category;
    const modal = new bootstrap.Modal(document.getElementById('editImageModal'));
    modal.show();
}

function previewUploadFile(input) {
    const box = document.getElementById('upload-preview-box');
    const img = document.getElementById('upload-preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            box.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        box.classList.add('d-none');
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
