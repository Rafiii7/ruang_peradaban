<?php
/**
 * Welcome Page (Halaman Sambutan)
 * Strict Device Lock: 1 PERANGKAT = 1 ANAK
 * RUANG PERADABAN
 */

require_once __DIR__ . '/includes/functions.php';

// Jika sudah ada profil pemain yang aktif, langsung alihkan ke Arena Bermain
$boundPlayer = get_current_player();
if ($boundPlayer) {
    redirect(base_url('home.php'));
}

$pageTitle = 'Selamat Datang';
$hideNavPlayer = true; // Sembunyikan pill profil di navbar saat belum masuk
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4 py-md-5">
    <div class="row align-items-center g-4 g-lg-5">
        
        <!-- Kolom Kiri: Ilustrasi & Sambutan Ceria -->
        <div class="col-lg-6 text-center text-lg-start">
            <div class="d-inline-flex align-items-center gap-2 bg-warning-subtle text-dark border border-warning px-3 py-1 rounded-pill mb-3 fw-bold shadow-sm">
                <i class="fa-solid fa-star text-warning"></i> Platform Belajar Ceria Anak
            </div>
            <h1 class="display-4 fw-bold text-success mb-3">
    Selamat Datang di <br><span class="text-warning"><?= clean(get_setting('app_name', 'Ruang Peradaban')) ?>!</span>
</h1>
            <p class="lead text-secondary mb-4 fw-semibold">
                Belajar Jadi Lebih Seru dengan Bermain! Tebak kata, asik berhitung, dan mengenal gambar bersama teman-teman baru.
            </p>

            <!-- Kartun Maskot Lucu -->
            <div class="p-3 bg-white rounded-4 shadow-sm border border-success-subtle d-inline-block text-center mb-3">
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <img src="<?= base_url('assets/img/avatars/bear.svg') ?>" width="64" height="64" class="floating-icon" alt="Maskot Beruang">
                    <img src="<?= base_url('assets/img/avatars/rabbit.svg') ?>" width="64" height="64" class="floating-icon" style="animation-delay: 0.5s;" alt="Maskot Kelinci">
                    <img src="<?= base_url('assets/img/avatars/star.svg') ?>" width="64" height="64" class="floating-icon" style="animation-delay: 1s;" alt="Maskot Bintang">
                    <img src="<?= base_url('assets/img/avatars/cat.svg') ?>" width="64" height="64" class="floating-icon" style="animation-delay: 1.5s;" alt="Maskot Kucing">
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Card Masuk Profil Anak Pertama Kali -->
        <div class="col-lg-6">
            <div class="rp-card p-4 p-md-5 shadow-sm border-3 border-success-subtle">
                
                <h3 class="text-center text-success mb-2 fw-bold">Siapa Namamu, Adik Hebat?</h3>
                <p class="text-center text-muted mb-4 small">Masukkan namamu dan mulai mengumpulkan bintang emas!</p>

                <!-- Form Input Nama -->
                <form id="form-player-start" onsubmit="handleStartPlay(event)">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark fs-5">
                            <i class="fa-solid fa-signature text-warning me-1"></i> Namamu:
                        </label>
                        <input type="text" id="player-name-input" class="form-control form-control-lg rounded-pill border-2 border-success-subtle text-center fw-bold fs-4 text-success py-3" placeholder="Misal: Budi / Siti" required autocomplete="off" maxlength="30">
                    </div>

                    <!-- Pilih Avatar Lucu -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark d-block text-center small text-muted">
                            Pilih Karakter Favoritmu:
                        </label>
                        <div class="d-flex justify-content-center gap-2 flex-wrap" id="avatar-selector">
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="bear" checked class="d-none">
                                <img src="<?= base_url('assets/img/avatars/bear.svg') ?>" class="avatar-img-choice active rounded-circle p-1 border border-3 border-warning" width="52" height="52" alt="Bear">
                            </label>
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="cat" class="d-none">
                                <img src="<?= base_url('assets/img/avatars/cat.svg') ?>" class="avatar-img-choice rounded-circle p-1 border border-2 border-light" width="52" height="52" alt="Cat">
                            </label>
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="rabbit" class="d-none">
                                <img src="<?= base_url('assets/img/avatars/rabbit.svg') ?>" class="avatar-img-choice rounded-circle p-1 border border-2 border-light" width="52" height="52" alt="Rabbit">
                            </label>
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="panda" class="d-none">
                                <img src="<?= base_url('assets/img/avatars/panda.svg') ?>" class="avatar-img-choice rounded-circle p-1 border border-2 border-light" width="52" height="52" alt="Panda">
                            </label>
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="lion" class="d-none">
                                <img src="<?= base_url('assets/img/avatars/lion.svg') ?>" class="avatar-img-choice rounded-circle p-1 border border-2 border-light" width="52" height="52" alt="Lion">
                            </label>
                            <label class="avatar-option">
                                <input type="radio" name="selected_avatar" value="star" class="d-none">
                                <img src="<?= base_url('assets/img/avatars/star.svg') ?>" class="avatar-img-choice rounded-circle p-1 border border-2 border-light" width="52" height="52" alt="Star">
                            </label>
                        </div>
                    </div>

                    <!-- Pesan Error Dinamis -->
                    <div id="reg-error-box" class="alert alert-danger py-2 px-3 rounded-4 mb-3 d-none align-items-center gap-2 small fw-bold">
                        <i class="fa-solid fa-circle-exclamation text-danger fs-5"></i>
                        <span id="reg-error-text"></span>
                    </div>

                    <button type="submit" id="btn-start" class="btn btn-rp btn-rp-green w-100 py-3 fs-4 shadow">
                        <i class="fa-solid fa-rocket me-2"></i> Mulai Bermain!
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

<style>
.avatar-img-choice {
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease;
}
.avatar-img-choice:hover {
    transform: scale(1.15);
}
.avatar-img-choice.active {
    border-color: #FF9800 !important;
    background-color: #FFF9C4;
    transform: scale(1.12);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    // 1. Setup avatar selection
    const avatarInputs = document.querySelectorAll('input[name="selected_avatar"]');
    avatarInputs.forEach(input => {
        input.addEventListener('change', function() {
            document.querySelectorAll('.avatar-img-choice').forEach(img => {
                img.classList.remove('active', 'border-warning');
                img.classList.add('border-light');
            });
            const selectedImg = this.closest('label').querySelector('.avatar-img-choice');
            selectedImg.classList.add('active', 'border-warning');
            selectedImg.classList.remove('border-light');
            Sounds.playClick();
        });
    });

    // 2. Client-side check profil aktif
    const sync = await PlayerManager.syncDeviceProfile();
    if (sync.bound && sync.player) {
        window.location.href = baseUrl('home.php');
    } else {
        PlayerManager.clearLocalProfile();
    }
});

async function handleStartPlay(e) {
    e.preventDefault();
    const errorBox = document.getElementById('reg-error-box');
    const errorText = document.getElementById('reg-error-text');
    if (errorBox) {
        errorBox.classList.add('d-none');
        errorBox.classList.remove('d-flex');
    }

    const nameInput = document.getElementById('player-name-input');
    const name = nameInput.value.trim();
    if (!name) {
        if (errorBox && errorText) {
            errorText.textContent = 'Silakan tuliskan namamu terlebih dahulu ya!';
            errorBox.classList.remove('d-none');
            errorBox.classList.add('d-flex');
        }
        nameInput.focus();
        return;
    }

    const selectedAvatarRadio = document.querySelector('input[name="selected_avatar"]:checked');
    const avatar = selectedAvatarRadio ? selectedAvatarRadio.value : 'bear';

    const btn = document.getElementById('btn-start');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Menyiapkan Permainan...';

    try {
        Sounds.playClick();
        const res = await PlayerManager.registerOrLogin(name, avatar);
        Sounds.playCorrect();
        window.location.href = baseUrl('home.php');
    } catch (err) {
        const msg = err.message || 'Terjadi kesalahan saat memulai permainan.';
        if (errorBox && errorText) {
            errorText.textContent = msg;
            errorBox.classList.remove('d-none');
            errorBox.classList.add('d-flex');
        } else {
            alert(msg);
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-rocket me-2"></i> Mulai Bermain!';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
