<?php
/**
 * Child Dashboard (Arena Bermain Anak)
 * Auto Resume System
 * RUANG PERADABAN
 */

require_once __DIR__ . '/includes/functions.php';

// Pastikan profil pemain sudah aktif
$boundPlayer = get_current_player();
if (!$boundPlayer) {
    redirect(base_url('index.php'));
}

$activeSession = get_active_game_session($boundPlayer['id']);
$pageTitle = 'Arena Bermain';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-3 py-md-4">

    <!-- Header Sapaan & Profil Anak -->
    <div class="rp-card p-3 p-sm-4 mb-4 bg-white border-3 border-success-subtle shadow-sm">
        <div class="row align-items-center g-3 text-center text-md-start">
            <div class="col-12 col-md-auto d-flex justify-content-center justify-content-md-start">
                <div class="position-relative d-inline-block">
                    <img id="dashboard-player-avatar" src="<?= base_url('assets/img/avatars/' . ($boundPlayer['avatar'] ?? 'bear') 
                    . '.svg') ?>" class="rounded-circle border border-4 border-warning shadow-sm" width="80" height="80" alt="Avatar Pemain">
                    <button class="btn btn-sm btn-light border rounded-circle position-absolute bottom-0 end-0 p-1 shadow-sm" onclick="openAvatarModal()" title="Ubah Karakter">
                        <i class="fa-solid fa-pencil text-success" style="font-size: 11px;"></i>
                    </button>
                </div>
            </div>
            <div class="col-12 col-md">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1 flex-wrap">
                    <h2 class="mb-0 text-success fw-bold fs-3 fs-md-2">
                        Halo, Adik <span id="dashboard-player-name" class="text-warning"><?= clean($boundPlayer['name']) ?></span>! ✨
                    </h2>
                </div>
                <p class="text-muted mb-0 small fw-semibold">
                    Ayo pilih permainan kesukaanmu dan kumpulkan sebanyak mungkin bintang emas!
                </p>
            </div>
            <div class="col-12 col-md-auto d-flex flex-wrap gap-2 justify-content-center justify-content-md-end mt-2 mt-md-0">
                <div class="stat-pill stat-pill-stars">
                    <i class="fa-solid fa-star fa-lg"></i>
                    <span><strong id="stat-total-stars" class="fs-5"><?= (int)$boundPlayer['total_stars'] ?></strong> Bintang</span>
                </div>
                <div class="stat-pill stat-pill-score">
                    <i class="fa-solid fa-trophy fa-lg"></i>
                    <span><strong id="stat-total-score" class="fs-5"><?= (int)$boundPlayer['total_score'] ?></strong> Poin</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Lanjutkan Permainan Terakhir (Auto Resume) -->
    <div id="resume-section-wrapper" class="<?= ($activeSession['has_active_session'] ?? false) ? '' : 'd-none' ?> mb-4">
        <div class="rp-card p-3 p-sm-4 bg-warning bg-opacity-10 border-3 border-warning shadow-sm">
            <div class="row align-items-center g-3 text-center text-md-start">
                <div class="col-12 col-md-auto d-flex justify-content-center justify-content-md-start">
                    <div class="bg-warning text-dark rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 58px; height: 58px;">
                        <i class="fa-solid fa-rotate-right fa-2x"></i>
                    </div>
                </div>
                <div class="col-12 col-md">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Permainan Belum Selesai
                        </span>
                    </div>
                    <h4 class="fw-bold text-dark mb-1">
                        Lanjutkan: <span id="resume-game-title" class="text-success"><?= clean($activeSession['game_name'] ?? '') ?> &bull; Level <?= (int)($activeSession['level_number'] ?? 1) ?></span>
                    </h4>
                    <p class="text-secondary small mb-0 fw-semibold">
                        Posisi Terakhir: <strong>Soal <span id="resume-q-num"><?= (int)($activeSession['current_question_number'] ?? 1) ?></span> dari <span id="resume-q-total"><?= (int)($activeSession['total_questions'] ?? 20) ?></span></strong> &bull; Skor Sementara: <strong class="text-success"><span id="resume-score"><?= (int)($activeSession['score'] ?? 0) ?></span> Poin</strong>
                    </p>
                </div>
                <div class="col-12 col-md-auto text-center text-md-end mt-2 mt-md-0">
                    <a id="btn-resume-game" href="<?= $activeSession['resume_url'] ?? '#' ?>" class="btn btn-rp btn-rp-green px-4 py-3 fs-5 shadow w-100 w-md-auto" onclick="Sounds.playClick()">
                        <i class="fa-solid fa-play me-2"></i> Lanjutkan Permainan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiga Pilihan Permainan Utama -->
    <div class="mb-4">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 mb-3 text-center text-sm-start">
            <h3 class="fw-bold text-dark mb-0 fs-4 fs-sm-3">
                <i class="fa-solid fa-gamepad text-success me-2"></i> Pilih Permainan Ceria
            </h3>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold">
                5 Level Tiap Game
            </span>
        </div>

        <div class="row g-4" id="games-container">
            <!-- Loading placeholder -->
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-success" role="status"></div>
                <div class="mt-2 text-muted fw-bold">Memuat permainan seru...</div>
            </div>
        </div>
    </div>

    <!-- Bagian Pencapaian & Lencana Hebat -->
    <div class="rp-card p-3 p-sm-4 mt-5 bg-white">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 mb-3 text-center text-sm-start">
            <h4 class="fw-bold text-dark mb-0 fs-5 fs-sm-4">
                <i class="fa-solid fa-award text-warning me-2"></i> Lencana &amp; Pencapaian Hebatmu
            </h4>
            <span id="badge-count-text" class="text-muted small fw-bold"></span>
        </div>
        <div class="row g-3" id="achievements-container">
            <!-- Diisi otomatis oleh JavaScript -->
        </div>
    </div>

</div>

<!-- Modal Pilih Level Permainan -->
<div class="modal fade" id="levelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-3 border-success-subtle shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title fw-bold text-success" id="levelModalLabel">Pilih Level</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3" id="levelModalDesc">Selesaikan setiap level dengan minimal 15 jawaban benar untuk membuka level selanjutnya!</p>
                <div class="d-flex flex-column gap-3" id="levelButtonsContainer">
                    <!-- Tombol 5 Level dinamis -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Avatar -->
<div class="modal fade" id="avatarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-4 border-3 border-warning shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Pilih Karaktermu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex flex-wrap justify-content-center gap-3 py-2">
                    <?php 
                    $charList = ['bear' => 'Beruang', 'cat' => 'Kucing', 'rabbit' => 'Kelinci', 'panda' => 'Panda', 'lion' => 'Singa', 'star' => 'Bintang'];
                    foreach ($charList as $k => $label): ?>
                        <div class="text-center" style="cursor: pointer;" onclick="changeAvatar('<?= $k ?>')">
                            <img src="<?= base_url('assets/img/avatars/' . $k . '.svg') ?>" class="rounded-circle border border-3 border-light p-1 shadow-sm avatar-pick-img" width="58" height="58" alt="<?= $label ?>">
                            <div class="small fw-bold text-muted mt-1"><?= $label ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentPlayerData = null;
let currentGameSelected = null;

document.addEventListener('DOMContentLoaded', async function() {
    // Sinkronisasi profil anak dari server berdasarkan token perangkat
    const sync = await PlayerManager.syncDeviceProfile();
    if (!sync.bound || !sync.player) {
        window.location.href = baseUrl('index.php');
        return;
    }
    loadPlayerDashboard(sync.player.id);
});

async function loadPlayerDashboard(playerId) {
    try {
        const res = await fetch(baseUrl(`api/player.php?action=get_player_details&player_id=${playerId}`));
        const data = await res.json();
        if (!data.success) {
            window.location.href = baseUrl('index.php');
            return;
        }

        currentPlayerData = data;
        
        // Update Profil & Stats
        document.getElementById('dashboard-player-name').textContent = data.player.name;
        document.getElementById('dashboard-player-avatar').src = baseUrl('assets/img/avatars/' + (data.player.avatar || 'bear') + '.svg');
        document.getElementById('stat-total-stars').textContent = data.stats.total_stars;
        document.getElementById('stat-total-score').textContent = data.stats.total_score;

        // Render Tombol Lanjutkan Permainan (Auto Resume)
        updateResumeSection(data.active_session);

        // Render Games
        renderGames(data.games);

        // Render Achievements
        renderAchievements(data.all_achievements, data.earned_achievements);

    } catch (e) {
        console.error('Error loadPlayerDashboard:', e);
    }
}

function updateResumeSection(active) {
    const wrapper = document.getElementById('resume-section-wrapper');
    if (!wrapper) return;

    if (active && active.has_active_session) {
        wrapper.classList.remove('d-none');
        document.getElementById('resume-game-title').textContent = `${active.game_name} • Level ${active.level_number}`;
        document.getElementById('resume-q-num').textContent = active.current_question_number;
        document.getElementById('resume-q-total').textContent = active.total_questions;
        document.getElementById('resume-score').textContent = active.score;
        document.getElementById('btn-resume-game').href = active.resume_url;
    } else {
        wrapper.classList.add('d-none');
    }
}

function renderGames(games) {
    const container = document.getElementById('games-container');
    container.innerHTML = '';

    games.forEach(g => {
        const highestUnlocked = parseInt(g.highest_unlocked_level) || 1;
        const totalScore = parseInt(g.total_score) || 0;
        const totalStars = parseInt(g.total_stars) || 0;

        let cardImg = baseUrl(g.image || 'assets/img/placeholder.svg');
        if (g.slug === 'tebak-kata') cardImg = baseUrl('assets/img/game_word.svg');
        if (g.slug === 'menghitung') cardImg = baseUrl('assets/img/game_math.svg');
        if (g.slug === 'tebak-gambar') cardImg = baseUrl('assets/img/game_picture.svg');

        const col = document.createElement('div');
        col.className = 'col-md-4';
        col.innerHTML = `
            <div class="rp-card h-100 d-flex flex-column">
                <img src="${cardImg}" class="game-card-img" alt="${g.game_name}">
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h4 class="fw-bold mb-0 text-dark">${g.game_name}</h4>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                            Level Terbuka: ${highestUnlocked}/5
                        </span>
                    </div>
                    <p class="text-secondary small mb-3 flex-grow-1">${g.description || ''}</p>
                    
                    <div class="d-flex align-items-center justify-content-between py-2 px-3 bg-light rounded-4 mb-3 border">
                        <span class="small fw-bold text-muted">
                            <i class="fa-solid fa-star text-warning"></i> ${totalStars} Bintang
                        </span>
                        <span class="small fw-bold text-success">
                            <i class="fa-solid fa-trophy"></i> Skor: ${totalScore}
                        </span>
                    </div>

                    <button class="btn btn-rp btn-rp-green w-100 py-3 fs-5" onclick="openLevelPicker('${g.slug}', '${g.game_name}', ${highestUnlocked})">
                        <i class="fa-solid fa-play me-2"></i> Mainkan Sekarang
                    </button>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

function openLevelPicker(slug, name, highestUnlocked) {
    Sounds.playClick();
    currentGameSelected = { slug: slug, name: name, highest: highestUnlocked };
    
    document.getElementById('levelModalLabel').innerHTML = `<i class="fa-solid fa-gamepad text-warning me-2"></i> Level Permainan: ${name}`;
    const container = document.getElementById('levelButtonsContainer');
    container.innerHTML = '';

    for (let lvl = 1; lvl <= 5; lvl++) {
        const isUnlocked = lvl <= highestUnlocked;
        const btn = document.createElement('div');
        btn.className = `p-3 rounded-4 d-flex align-items-center justify-content-between border-2 ${isUnlocked ? 'border-success bg-white shadow-sm' : 'border-secondary-subtle bg-light opacity-50'}`;
        btn.style.cursor = isUnlocked ? 'pointer' : 'not-allowed';

        if (isUnlocked) {
            btn.onclick = () => {
                Sounds.playClick();
                window.location.href = baseUrl(`games/${slug}.php?level=${lvl}`);
            };
        }

        btn.innerHTML = `
            <div class="d-flex align-items-center gap-3">
                <span class="badge ${isUnlocked ? 'bg-success' : 'bg-secondary'} rounded-circle p-3 fs-6" style="width: 44px; height: 44px; display:flex; align-items:center; justify-content:center;">
                    ${lvl}
                </span>
                <div>
                    <h6 class="mb-0 fw-bold ${isUnlocked ? 'text-dark' : 'text-muted'}">Level ${lvl}</h6>
                    <small class="text-muted">Target: Minimal 15 dari 20 Benar</small>
                </div>
            </div>
            <div>
                ${isUnlocked 
                    ? '<span class="btn btn-sm btn-rp btn-rp-yellow py-1 px-3">Mulai <i class="fa-solid fa-arrow-right"></i></span>' 
                    : '<i class="fa-solid fa-lock text-muted fs-4"></i>'}
            </div>
        `;
        container.appendChild(btn);
    }

    const modal = new bootstrap.Modal(document.getElementById('levelModal'));
    modal.show();
}

function renderAchievements(all, earned) {
    const container = document.getElementById('achievements-container');
    container.innerHTML = '';
    const earnedIds = new Set(earned.map(e => parseInt(e.id)));

    document.getElementById('badge-count-text').textContent = `${earned.length} dari ${all.length} Lencana Terkumpul`;

    all.forEach(ach => {
        const isEarned = earnedIds.has(parseInt(ach.id));
        const col = document.createElement('div');
        col.className = 'col-6 col-sm-4 col-md-2 text-center';
        col.innerHTML = `
            <div class="achievement-badge h-100 ${isEarned ? 'earned' : 'locked'}">
                <div class="mb-2">
                    <span class="badge-icon-box d-inline-flex align-items-center justify-content-center rounded-circle p-3 ${isEarned ? 'bg-warning text-white' : 'bg-light border text-secondary'}" style="width: 52px; height: 52px;">
                        <i class="fa-solid ${ach.icon || 'fa-award'} fa-lg"></i>
                    </span>
                </div>
                <div class="achievement-title fw-bold small text-dark mb-1">${ach.name}</div>
                <div class="achievement-desc text-secondary" style="font-size: 11.5px; line-height: 1.35;">${ach.description}</div>
            </div>
        `;
        container.appendChild(col);
    });
}

function openAvatarModal() {
    Sounds.playClick();
    const modal = new bootstrap.Modal(document.getElementById('avatarModal'));
    modal.show();
}

async function changeAvatar(avatarKey) {
    Sounds.playClick();
    const player = PlayerManager.getCurrentPlayer();
    if (!player) return;

    try {
        const res = await fetch(baseUrl('api/player.php?action=update_avatar'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ player_id: player.id, avatar: avatarKey })
        });
        const data = await res.json();
        if (data.success) {
            PlayerManager.setCurrentPlayer({ id: player.id, name: player.name, avatar: avatarKey });
            document.getElementById('dashboard-player-avatar').src = baseUrl('assets/img/avatars/' + avatarKey + '.svg');
            const navAvatar = document.getElementById('nav-player-avatar');
            if (navAvatar) navAvatar.src = baseUrl('assets/img/avatars/' + avatarKey + '.svg');
            
            bootstrap.Modal.getInstance(document.getElementById('avatarModal')).hide();
            Sounds.playCorrect();
        }
    } catch (e) {
        console.error('Gagal ganti avatar:', e);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
