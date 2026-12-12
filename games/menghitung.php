<?php
/**
 * Game 2: Menghitung
 * RUANG PERADABAN
 */

$pageTitle = 'Menghitung Ceria';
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
                <i class="fa-solid fa-arrows-rotate me-1 text-warning"></i> Ulangi Level
            </button>
        </div>
        <div class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 rounded-pill fs-6 fw-bold" id="header-level-badge">
            <i class="fa-solid fa-calculator text-danger me-1"></i> Menghitung - Level <?= $level ?>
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
            <span class="small fw-bold text-warning">Ayo Hitung Jumlahnya!</span>
        </div>
        <div class="rp-progress">
            <div class="rp-progress-bar" id="q-progress-bar" style="width: 5%;"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="game-loading" class="rp-card p-5 text-center my-4">
        <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="fw-bold text-dark">Menyiapkan Benda-Benda Lucu...</h4>
    </div>

    <!-- Main Game Play Area -->
    <div id="game-play-area" class="d-none">
        
        <!-- Feedback Banner Pop-up -->
        <div id="answer-feedback" class="d-none mb-3"></div>

        <div class="rp-card p-4 p-md-5 text-center">
            
            <h3 class="fw-bold text-dark mb-4" id="question-text">
                Ada berapa jumlah objek di atas?
            </h3>

            <!-- Objects Collection Image (e.g. 5 apples) -->
            <div id="question-image-container" class="mb-4">
                <img id="question-image" src="" alt="Objek Berhitung" class="rounded-4 border border-3 border-warning-subtle p-2 shadow-sm" style="max-height: 220px; max-width: 100%; object-fit: contain; background: #FFF;">
            </div>

            <div class="text-secondary small fw-bold mb-3">
                Pilih angka yang tepat sesuai jumlah benda:
            </div>

            <!-- Number Choices Buttons (e.g. 3, 4, 5, 6) -->
            <div class="row g-3 justify-content-center" id="choices-container" style="max-width: 480px; margin: 0 auto;">
                <!-- Diisi otomatis oleh JavaScript -->
            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('assets/js/game_engine.js') ?>?v=<?= APP_VERSION ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const engine = new GameEngine('menghitung', <?= $level ?>);
    window.gameEngineInstance = engine;

    // Override renderer opsi khusus untuk Menghitung
    engine.onRenderOptions = function(q) {
        const choicesContainer = document.getElementById('choices-container');
        choicesContainer.innerHTML = '';

        const opt = q.options || {};
        const choices = opt.choices || ['1', '2', '3', '4'];

        choices.forEach(numberStr => {
            const col = document.createElement('div');
            col.className = 'col-6 col-sm-3';
            
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'choice-btn fs-1 text-primary';
            btn.textContent = numberStr;
            
            btn.onclick = function() {
                engine.submitAnswer(numberStr.toString(), (isCorrect, correctAns) => {
                    if (isCorrect) {
                        btn.classList.add('correct');
                    } else {
                        btn.classList.add('wrong');
                        // Sorot angka yang benar
                        document.querySelectorAll('.choice-btn').forEach(b => {
                            if (b.textContent.trim() === correctAns.toString().trim()) {
                                b.classList.add('correct');
                            }
                        });
                    }
                });
            };

            col.appendChild(btn);
            choicesContainer.appendChild(col);
        });
    };

    engine.init();
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
