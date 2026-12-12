<?php
/**
 * Game 3: Tebak Gambar
 * RUANG PERADABAN
 */

$pageTitle = 'Tebak Gambar';
require_once __DIR__ . '/../includes/header.php';
$level = isset($_GET['level']) ? (int)$_GET['level'] : 1;
?>

<div class="container py-4">

    <!-- Top Bar -->
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('home.php') ?>" class="btn btn-sm btn-rp btn-rp-white px-3" onclick="Sounds.playClick()">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Menu
            </a>
            <button type="button" class="btn btn-sm btn-rp btn-rp-white px-3 text-secondary" onclick="window.gameEngineInstance && window.gameEngineInstance.restartSession()" title="Mulai ulang sesi level ini dari soal pertama">
                <i class="fa-solid fa-arrows-rotate me-1 text-primary"></i> Ulangi Level
            </button>
        </div>
        <div class="badge bg-primary-subtle text-primary border border-primary px-3 py-2 rounded-pill fs-6 fw-bold" id="header-level-badge">
            <i class="fa-solid fa-image text-primary me-1"></i> Tebak Gambar - Level <?= $level ?>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="stat-pill stat-pill-stars py-1 px-3">
                <i class="fa-solid fa-check text-success"></i> Benar: <strong id="live-correct">0</strong>
            </div>
            <div class="stat-pill stat-pill-score py-1 px-3">
                <i class="fa-solid fa-trophy"></i> Skor: <strong id="live-score">0</strong>
            </div>
        </div>
    </div>

    <!-- Progress Bar Soal -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-bold text-muted" id="q-counter">Soal 1 dari 20</span>
            <span class="small fw-bold text-primary">Pilih Gambar yang Cocok!</span>
        </div>
        <div class="rp-progress">
            <div class="rp-progress-bar" id="q-progress-bar" style="width: 5%;"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="game-loading" class="rp-card p-5 text-center my-4">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="fw-bold text-dark">Menyiapkan Gambar-Gambar Menarik...</h4>
    </div>

    <!-- Main Game Play Area -->
    <div id="game-play-area" class="d-none">
        
        <!-- Feedback Banner Pop-up -->
        <div id="answer-feedback" class="d-none mb-3"></div>

        <div class="rp-card p-4 p-md-5 text-center">
            
            <h3 class="fw-bold text-dark mb-4" id="question-text">
                Manakah gambar yang sesuai?
            </h3>

            <!-- 4 Image Choices Grid -->
            <div class="row g-3 g-md-4 justify-content-center" id="choices-container" style="max-width: 650px; margin: 0 auto;">
                <!-- 4 Pilihan Gambar Diisi oleh JavaScript -->
            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('assets/js/game_engine.js') ?>?v=<?= APP_VERSION ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const engine = new GameEngine('tebak-gambar', <?= $level ?>);
    window.gameEngineInstance = engine;

    // Override renderer opsi khusus untuk Tebak Gambar (4 kartu bergambar)
    engine.onRenderOptions = function(q) {
        const choicesContainer = document.getElementById('choices-container');
        choicesContainer.innerHTML = '';

        const opt = q.options || {};
        const choices = opt.choices || [];

        choices.forEach(ch => {
            const label = typeof ch === 'object' ? ch.label : ch;
            let rawPath = (typeof ch === 'object') ? (ch.image_url || ch.image || '') : '';
            let imgPath = '';
            
            if (rawPath) {
                if (rawPath.indexOf('http://') === 0 || rawPath.indexOf('https://') === 0) {
                    imgPath = rawPath;
                } else {
                    imgPath = baseUrl(rawPath);
                }
            } else {
                imgPath = baseUrl('assets/img/placeholder.svg');
            }

            const col = document.createElement('div');
            col.className = 'col-6 col-sm-6';
            
            const card = document.createElement('div');
            card.className = 'choice-image-card h-100 d-flex align-items-center justify-content-center p-2 p-md-3';
            card.dataset.label = label;
            
            const placeholderUrl = baseUrl('assets/img/placeholder.svg');
            
            // Kartu murni menampilkan gambar tanpa teks nama hewan
            card.innerHTML = `
                <div class="choice-img-box w-100 d-flex align-items-center justify-content-center rounded-3">
                    <img src="${imgPath}" alt="Pilihan Gambar" class="choice-img img-fluid" onerror="this.onerror=null; this.src='${placeholderUrl}';">
                </div>
            `;
            
            card.onclick = function() {
                engine.submitAnswer(label, (isCorrect, correctAns) => {
                    if (isCorrect) {
                        card.classList.add('correct');
                    } else {
                        card.classList.add('wrong');
                        // Sorot kartu gambar yang benar
                        document.querySelectorAll('.choice-image-card').forEach(c => {
                            if (c.dataset.label.trim().toLowerCase() === correctAns.trim().toLowerCase()) {
                                c.classList.add('correct');
                            }
                        });
                    }
                });
            };

            col.appendChild(card);
            choicesContainer.appendChild(col);
        });
    };

    engine.init();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
