<?php
/**
 * Global Image Picker & Quick Upload Modal Component
 * RUANG PERADABAN
 * Integrasi Penuh dengan Database Menu Kelola Gambar & Fitur Upload Langsung
 */
?>
<!-- Modal Pemilih Koleksi Gambar & Upload Cepat -->
<div class="modal fade" id="globalImagePickerModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            
            <div class="modal-header border-bottom py-3 bg-light">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success-subtle text-success p-2 rounded-circle fs-6">
                        <i class="fa-solid fa-photo-film"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Pilih / Unggah Gambar</h5>
                        <small class="text-muted">Gunakan gambar dari galeri atau unggah file baru langsung dari perangkat</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Tab Navigasi: Galeri vs Upload Baru -->
            <div class="px-3 pt-3 bg-white border-bottom">
                <ul class="nav nav-tabs border-0" id="pickerModalTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-dark border-0 border-bottom border-3 border-success py-2 px-3" id="tab-picker-gallery-btn" data-bs-toggle="tab" data-bs-target="#tab-picker-gallery" type="button" role="tab">
                            <i class="fa-solid fa-images text-success me-2"></i>Pilih dari Galeri Koleksi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-muted border-0 py-2 px-3" id="tab-picker-upload-btn" data-bs-toggle="tab" data-bs-target="#tab-picker-upload" type="button" role="tab">
                            <i class="fa-solid fa-cloud-arrow-up text-primary me-2"></i>Unggah Gambar Baru dari Perangkat
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content">
                <!-- TAB 1: GALERI -->
                <div class="tab-pane fade show active" id="tab-picker-gallery" role="tabpanel">
                    <!-- Header Filter & Pencarian -->
                    <div class="p-3 bg-white border-bottom">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-search text-muted"></i></span>
                                    <input type="text" id="picker-search-input" class="form-control border-start-0" placeholder="Ketik nama gambar untuk mencari..." oninput="handlePickerSearch()">
                                    <button type="button" class="btn btn-outline-secondary border-start-0" onclick="clearPickerSearch()" title="Reset pencarian">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="d-flex gap-1 flex-wrap align-items-center justify-content-md-end" id="picker-cat-buttons">
                                    <span class="small fw-bold text-muted me-1 d-none d-lg-inline">Kategori:</span>
                                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 picker-cat-btn active" data-cat="all" onclick="filterPickerCategory('all', this)">Semua</button>
                                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 picker-cat-btn" data-cat="questions" onclick="filterPickerCategory('questions', this)">Soal</button>
                                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 picker-cat-btn" data-cat="choices" onclick="filterPickerCategory('choices', this)">Pilihan</button>
                                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 picker-cat-btn" data-cat="avatars" onclick="filterPickerCategory('avatars', this)">Avatar</button>
                                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 picker-cat-btn" data-cat="general" onclick="filterPickerCategory('general', this)">Umum</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-body p-3 bg-light">
                        <!-- Grid Gambar -->
                        <div id="picker-images-grid" class="row g-3" style="min-height: 320px; max-height: 480px; overflow-y: auto;">
                            <div class="col-12 text-center py-5">
                                <div class="spinner-border text-success" role="status"></div>
                                <div class="small text-muted mt-2">Memuat koleksi gambar dari database...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: UNGGAH GAMBAR BARU -->
                <div class="tab-pane fade" id="tab-picker-upload" role="tabpanel">
                    <div class="modal-body p-4 bg-light">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mx-auto" style="max-width: 650px;">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-file-arrow-up text-primary me-2"></i>Unggah Berkas Gambar Langsung</h6>
                            
                            <div id="modal-upload-alert" class="alert d-none rounded-3 py-2 px-3 mb-3"></div>

                            <!-- Area Drag & Drop / Pilih File -->
                            <div class="p-4 text-center rounded-4 border border-2 border-dashed bg-light mb-3" id="modal-dropzone" style="border-color: #64B5F6 !important; cursor: pointer;" onclick="document.getElementById('modal-upload-input').click()">
                                <input type="file" id="modal-upload-input" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="d-none" onchange="handleModalFileSelect(this)">
                                
                                <div id="modal-dropzone-prompt">
                                    <i class="fa-solid fa-cloud-arrow-up fa-3x text-primary opacity-75 mb-2"></i>
                                    <div class="fw-bold text-dark">Klik untuk Memilih File atau Tarik Gambar ke Sini</div>
                                    <small class="text-muted">Mendukung file JPG, PNG, WEBP, atau SVG (Maksimal 3MB)</small>
                                </div>

                                <div id="modal-dropzone-preview" class="d-none mt-2">
                                    <img id="modal-dropzone-preview-img" src="" class="rounded border p-1 bg-white mb-2" style="max-height: 120px; max-width: 100%; object-fit: contain;">
                                    <div class="small fw-bold text-success" id="modal-dropzone-filename"></div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-7">
                                    <label class="form-label small fw-bold text-dark">Nama / Label Gambar <span class="text-danger">*</span></label>
                                    <input type="text" id="modal-upload-name" class="form-control" placeholder="Contoh: Dokter, Jeruk, Kucing">
                                    <small class="text-muted" style="font-size: 11px;">Otomatis menjadi label pilihan jika belum diisi.</small>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-dark">Kategori Gambar</label>
                                    <select id="modal-upload-cat" class="form-select">
                                        <option value="choices" selected>Pilihan (Jawaban)</option>
                                        <option value="questions">Soal (Objek Utama)</option>
                                        <option value="general">Umum</option>
                                        <option value="avatars">Avatar</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="document.getElementById('tab-picker-gallery-btn').click()">
                                    Kembali ke Galeri
                                </button>
                                <button type="button" id="modal-btn-do-upload" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="executeModalUpload()">
                                    <i class="fa-solid fa-upload me-1"></i> Unggah &amp; Pilih Gambar Ini
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer: Indikator Pilihan & Tombol Aksi -->
            <div class="modal-footer border-top py-2 px-3 bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 overflow-hidden me-2">
                    <div id="picker-selected-thumb" class="rounded border p-1 bg-light d-none" style="width: 38px; height: 38px; min-width: 38px;">
                        <img id="picker-selected-thumb-img" src="" style="width: 100%; height: 100%; object-fit: contain;">
                    </div>
                    <div>
                        <div class="small text-muted lh-1" style="font-size: 11px;">Gambar Terpilih:</div>
                        <div id="picker-selected-label" class="fw-bold text-success text-truncate" style="max-width: 320px; font-size: 13px;">
                            Belum ada gambar yang dipilih
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button" id="picker-btn-confirm" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" disabled onclick="confirmPickerSelection()">
                        <i class="fa-solid fa-check me-1"></i> Pilih Gambar Ini
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.picker-img-card {
    border: 2px solid #E0E0E0;
    border-radius: 12px;
    padding: 8px;
    background: #FFFFFF;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.165, 0.84, 0.44, 1);
    text-align: center;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.picker-img-card:hover {
    border-color: #4CAF50;
    transform: translateY(-3px);
    box-shadow: 0 6px 14px rgba(76, 175, 80, 0.18);
    background: #F9FBE7;
}
.picker-img-card.selected {
    border-color: #2E7D32 !important;
    background: #E8F5E9 !important;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.25) !important;
}
.picker-img-card .img-preview-wrap {
    height: 85px;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FAFAFA;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 6px;
    padding: 4px;
}
.picker-img-card img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
}
.picker-img-card .img-title {
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #263238;
}
.picker-img-card .img-cat {
    font-size: 10px;
    color: #78909C;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.picker-img-card .picker-check-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #2E7D32;
    color: #FFFFFF;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    border: 2px solid #FFFFFF;
}
#pickerModalTabs .nav-link {
    transition: all 0.2s ease;
}
#pickerModalTabs .nav-link.active {
    border-bottom: 3px solid #2E7D32 !important;
    color: #2E7D32 !important;
}
</style>

<script>
let currentPickerOptions = {
    targetIdInput: null,
    targetPathInput: null,
    targetPreview: null,
    targetBox: null,
    targetLabelInput: null,
    category: 'all',
    currentId: null,
    currentPath: null,
    onSelect: null
};

let cachedPickerImages = [];
let currentlySelectedImage = null;

function openImagePicker(options) {
    currentPickerOptions = Object.assign({
        targetIdInput: null,
        targetPathInput: null,
        targetPreview: null,
        targetBox: null,
        targetLabelInput: null,
        category: 'all',
        currentId: null,
        currentPath: null,
        onSelect: null
    }, options);

    // Ambil nilai path atau ID saat ini jika ada
    if (!currentPickerOptions.currentPath && currentPickerOptions.targetPathInput) {
        const pEl = document.querySelector(currentPickerOptions.targetPathInput);
        if (pEl && pEl.value) currentPickerOptions.currentPath = pEl.value;
    }
    if (!currentPickerOptions.currentId && currentPickerOptions.targetIdInput) {
        const idEl = document.querySelector(currentPickerOptions.targetIdInput);
        if (idEl && idEl.value) currentPickerOptions.currentId = parseInt(idEl.value);
    }

    // Reset pilihan sementara
    currentlySelectedImage = null;
    updatePickerFooterSelection(null);

    // Pastikan tab galeri aktif saat dibuka
    const galleryTabBtn = document.getElementById('tab-picker-gallery-btn');
    if (galleryTabBtn) {
        const tab = bootstrap.Tab.getOrCreateInstance(galleryTabBtn);
        tab.show();
    }

    // Sesuaikan default kategori upload
    const uploadCatSelect = document.getElementById('modal-upload-cat');
    if (uploadCatSelect && currentPickerOptions.category && currentPickerOptions.category !== 'all') {
        uploadCatSelect.value = currentPickerOptions.category;
    }

    // Reset input upload
    resetModalUploadForm();

    // Buka modal
    const modalEl = document.getElementById('globalImagePickerModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();

    // Reset input pencarian
    const searchInput = document.getElementById('picker-search-input');
    if (searchInput) searchInput.value = '';

    // Set tombol filter aktif
    const defaultCat = currentPickerOptions.category || 'all';
    document.querySelectorAll('.picker-cat-btn').forEach(btn => {
        if (btn.dataset.cat === defaultCat) {
            btn.classList.add('btn-success', 'active');
            btn.classList.remove('btn-light', 'border');
        } else {
            btn.classList.remove('btn-success', 'active');
            btn.classList.add('btn-light', 'border');
        }
    });

    loadPickerImages(defaultCat, '');
}

async function loadPickerImages(category = 'all', searchQuery = '') {
    const grid = document.getElementById('picker-images-grid');
    grid.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="spinner-border spinner-border-sm text-success" role="status"></div>
            <div class="small text-muted mt-2">Memuat koleksi gambar...</div>
        </div>
    `;

    try {
        let url = `<?= base_url('api/images.php') ?>?category=${encodeURIComponent(category)}`;
        if (searchQuery) url += `&q=${encodeURIComponent(searchQuery)}`;

        const res = await fetch(url);
        const data = await res.json();
        
        if (data.success && Array.isArray(data.images)) {
            cachedPickerImages = data.images;
            renderPickerGrid(data.images);
        } else {
            renderPickerEmptyState('Gagal memuat koleksi gambar.');
        }
    } catch (e) {
        renderPickerEmptyState('Terjadi kesalahan koneksi saat memuat koleksi gambar.');
    }
}

function renderPickerEmptyState(customMsg = '') {
    const grid = document.getElementById('picker-images-grid');
    const message = customMsg || 'Belum ada gambar pada kategori ini. Anda dapat mengunggah gambar baru sekarang.';
    grid.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="p-4 bg-white rounded-4 border d-inline-block shadow-sm" style="max-width: 480px;">
                <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                <h6 class="fw-bold text-dark mb-1">Belum Ada Gambar</h6>
                <p class="small text-muted mb-3">${message}</p>
                <button type="button" onclick="document.getElementById('tab-picker-upload-btn').click()" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Unggah Gambar Baru
                </button>
            </div>
        </div>
    `;
    updatePickerFooterSelection(null);
}

function renderPickerGrid(images) {
    const grid = document.getElementById('picker-images-grid');
    grid.innerHTML = '';

    if (images.length === 0) {
        renderPickerEmptyState();
        return;
    }

    images.forEach(img => {
        const col = document.createElement('div');
        col.className = 'col-6 col-sm-4 col-md-3 col-lg-2';
        
        const isSelected = (currentlySelectedImage && currentlySelectedImage.id === img.id) ||
                           (!currentlySelectedImage && currentPickerOptions.currentId && currentPickerOptions.currentId === img.id) ||
                           (!currentlySelectedImage && currentPickerOptions.currentPath && currentPickerOptions.currentPath === img.file_path);

        if (isSelected && !currentlySelectedImage) {
            currentlySelectedImage = img;
            updatePickerFooterSelection(img);
        }

        const card = document.createElement('div');
        card.className = 'picker-img-card' + (isSelected ? ' selected' : '');
        card.dataset.id = img.id;
        card.title = `${img.name} (${img.file_path})`;

        card.innerHTML = `
            ${isSelected ? '<span class="picker-check-badge"><i class="fa-solid fa-check"></i></span>' : ''}
            <div class="img-preview-wrap">
                <img src="${img.url}" alt="${img.name}" loading="lazy">
            </div>
            <div class="img-title">${img.name}</div>
            <div class="img-cat">${img.category || 'umum'}</div>
        `;

        // Klik tunggal: Tandai pilihan
        card.onclick = () => {
            selectPickerCard(img, card);
        };

        // Dobel klik: Langsung konfirmasi
        card.ondblclick = () => {
            selectPickerCard(img, card);
            confirmPickerSelection();
        };

        col.appendChild(card);
        grid.appendChild(col);
    });
}

function selectPickerCard(img, cardElement) {
    document.querySelectorAll('.picker-img-card').forEach(c => {
        c.classList.remove('selected');
        const badge = c.querySelector('.picker-check-badge');
        if (badge) badge.remove();
    });

    cardElement.classList.add('selected');
    const badge = document.createElement('span');
    badge.className = 'picker-check-badge';
    badge.innerHTML = '<i class="fa-solid fa-check"></i>';
    cardElement.appendChild(badge);

    currentlySelectedImage = img;
    updatePickerFooterSelection(img);
}

function updatePickerFooterSelection(img) {
    const label = document.getElementById('picker-selected-label');
    const btn = document.getElementById('picker-btn-confirm');
    const thumbBox = document.getElementById('picker-selected-thumb');
    const thumbImg = document.getElementById('picker-selected-thumb-img');

    if (img) {
        label.textContent = `${img.name} (${img.file_path})`;
        label.classList.remove('text-muted');
        label.classList.add('text-success');
        btn.disabled = false;
        if (thumbBox && thumbImg) {
            thumbImg.src = img.url;
            thumbBox.classList.remove('d-none');
        }
    } else {
        label.textContent = 'Belum ada gambar yang dipilih';
        label.classList.add('text-muted');
        label.classList.remove('text-success');
        btn.disabled = true;
        if (thumbBox) thumbBox.classList.add('d-none');
    }
}

function confirmPickerSelection() {
    if (!currentlySelectedImage) return;

    const img = currentlySelectedImage;

    // 1. Update target hidden input ID
    if (currentPickerOptions.targetIdInput) {
        const idInput = typeof currentPickerOptions.targetIdInput === 'string'
            ? document.querySelector(currentPickerOptions.targetIdInput)
            : currentPickerOptions.targetIdInput;
        if (idInput) {
            idInput.value = img.id;
            idInput.dispatchEvent(new Event('change'));
        }
    }

    // 2. Update target hidden input Path
    if (currentPickerOptions.targetPathInput) {
        const pathInput = typeof currentPickerOptions.targetPathInput === 'string'
            ? document.querySelector(currentPickerOptions.targetPathInput)
            : currentPickerOptions.targetPathInput;
        if (pathInput) {
            pathInput.value = img.file_path;
            pathInput.dispatchEvent(new Event('change'));
        }
    }

    // 3. Update target preview image
    if (currentPickerOptions.targetPreview) {
        const prevImg = typeof currentPickerOptions.targetPreview === 'string'
            ? document.querySelector(currentPickerOptions.targetPreview)
            : currentPickerOptions.targetPreview;
        if (prevImg) {
            prevImg.src = img.url;
            prevImg.classList.remove('d-none');
        }
    }

    // 4. Tampilkan kontainer preview box jika ada
    if (currentPickerOptions.targetBox) {
        const box = typeof currentPickerOptions.targetBox === 'string'
            ? document.querySelector(currentPickerOptions.targetBox)
            : currentPickerOptions.targetBox;
        if (box) box.classList.remove('d-none');
    }

    // 5. Otomatis isi Target Label Input jika kosong
    if (currentPickerOptions.targetLabelInput) {
        const lblInput = typeof currentPickerOptions.targetLabelInput === 'string'
            ? document.querySelector(currentPickerOptions.targetLabelInput)
            : currentPickerOptions.targetLabelInput;
        if (lblInput && !lblInput.value.trim()) {
            lblInput.value = img.name;
            lblInput.dispatchEvent(new Event('input'));
            lblInput.dispatchEvent(new Event('change'));
        }
    }

    // 6. Callback kustom jika ada
    if (typeof currentPickerOptions.onSelect === 'function') {
        currentPickerOptions.onSelect(img);
    }

    // Tutup modal
    const modalEl = document.getElementById('globalImagePickerModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) modal.hide();
}

function filterPickerCategory(cat, btn) {
    document.querySelectorAll('.picker-cat-btn').forEach(b => {
        b.classList.remove('btn-success', 'active');
        b.classList.add('btn-light', 'border');
    });
    btn.classList.add('btn-success', 'active');
    btn.classList.remove('btn-light', 'border');

    currentPickerOptions.category = cat;
    const q = document.getElementById('picker-search-input').value.trim();
    loadPickerImages(cat, q);
}

let searchDebounceTimeout = null;
function handlePickerSearch() {
    clearTimeout(searchDebounceTimeout);
    searchDebounceTimeout = setTimeout(() => {
        const q = document.getElementById('picker-search-input').value.trim();
        loadPickerImages(currentPickerOptions.category, q);
    }, 250);
}

function clearPickerSearch() {
    const input = document.getElementById('picker-search-input');
    if (input) {
        input.value = '';
        loadPickerImages(currentPickerOptions.category, '');
    }
}

// -------------------------------------------------------------
// LOGIKA UPLOAD LANGSUNG DI MODAL
// -------------------------------------------------------------
function handleModalFileSelect(fileInput) {
    if (!fileInput.files || fileInput.files.length === 0) return;
    const file = fileInput.files[0];
    
    // Auto-fill nama jika masih kosong
    const nameInput = document.getElementById('modal-upload-name');
    if (nameInput && !nameInput.value.trim()) {
        const baseName = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
        nameInput.value = baseName.replace(/[-_]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    // Preview gambar
    const previewBox = document.getElementById('modal-dropzone-preview');
    const previewImg = document.getElementById('modal-dropzone-preview-img');
    const promptBox = document.getElementById('modal-dropzone-prompt');
    const filenameEl = document.getElementById('modal-dropzone-filename');

    const reader = new FileReader();
    reader.onload = function(e) {
        previewImg.src = e.target.result;
        filenameEl.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
        promptBox.classList.add('d-none');
        previewBox.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}

function resetModalUploadForm() {
    const fileInput = document.getElementById('modal-upload-input');
    if (fileInput) fileInput.value = '';
    const nameInput = document.getElementById('modal-upload-name');
    if (nameInput) nameInput.value = '';
    const alertBox = document.getElementById('modal-upload-alert');
    if (alertBox) {
        alertBox.className = 'alert d-none py-2 px-3 mb-3';
        alertBox.textContent = '';
    }
    const previewBox = document.getElementById('modal-dropzone-preview');
    const promptBox = document.getElementById('modal-dropzone-prompt');
    if (previewBox) previewBox.classList.add('d-none');
    if (promptBox) promptBox.classList.remove('d-none');
    const btn = document.getElementById('modal-btn-do-upload');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-upload me-1"></i> Unggah &amp; Pilih Gambar Ini';
    }
}

async function executeModalUpload() {
    const fileInput = document.getElementById('modal-upload-input');
    const nameInput = document.getElementById('modal-upload-name');
    const catSelect = document.getElementById('modal-upload-cat');
    const alertBox = document.getElementById('modal-upload-alert');
    const btn = document.getElementById('modal-btn-do-upload');

    if (!fileInput.files || fileInput.files.length === 0) {
        alertBox.className = 'alert alert-danger py-2 px-3 mb-3';
        alertBox.textContent = 'Silakan pilih berkas gambar terlebih dahulu!';
        alertBox.classList.remove('d-none');
        return;
    }

    const file = fileInput.files[0];
    const name = nameInput.value.trim() || file.name;
    const cat = catSelect.value || 'choices';

    const formData = new FormData();
    formData.append('image_file', file);
    formData.append('name', name);
    formData.append('category', cat);

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengunggah ke server...';
    alertBox.classList.add('d-none');

    try {
        const response = await fetch('<?= base_url('api/images.php') ?>', {
            method: 'POST',
            body: formData
        });
        const res = await response.json();

        if (res.success && res.image) {
            alertBox.className = 'alert alert-success py-2 px-3 mb-3';
            alertBox.textContent = 'Gambar berhasil diunggah!';
            alertBox.classList.remove('d-none');

            // Tambahkan ke koleksi lokal dan pilih gambar baru
            currentlySelectedImage = res.image;
            cachedPickerImages.unshift(res.image);

            // Langsung terapkan pemilihan ke form
            setTimeout(() => {
                confirmPickerSelection();
            }, 300);
        } else {
            alertBox.className = 'alert alert-danger py-2 px-3 mb-3';
            alertBox.textContent = res.message || 'Gagal mengunggah gambar ke server.';
            alertBox.classList.remove('d-none');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-upload me-1"></i> Coba Unggah Lagi';
        }
    } catch (err) {
        alertBox.className = 'alert alert-danger py-2 px-3 mb-3';
        alertBox.textContent = 'Terjadi kesalahan jaringan saat mengunggah gambar.';
        alertBox.classList.remove('d-none');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-upload me-1"></i> Coba Unggah Lagi';
    }
}
</script>
