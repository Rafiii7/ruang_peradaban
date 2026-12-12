<?php
/**
 * Game 1: Tebak Kata
 * RUANG PERADABAN
 */

$pageTitle = 'Tebak Kata';
require_once __DIR__ . '/../includes/header.php';
$level = isset($_GET['level']) ? (int)$_GET['level'] : 1;
?>

<div class="container py-4">

    <!-- Top Bar: Tombol Kembali, Info Level & Status -->
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('home.php') ?>" class="btn btn-sm btn-rp btn-rp-white px-3" onclick="Sounds.playClick()">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Menu
            </a>
            <button type="button" class="btn btn-sm btn-rp btn-rp-white px-3 text-secondary" onclick="window.gameEngineInstance && window.gameEngineInstance.restartSession()" title="Mulai ulang sesi level ini dari soal pertama">
                <i class="fa-solid fa-arrows-rotate me-1 text-success"></i> Ulangi Level
            </button>
        </div>
        <div class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill fs-6 fw-bold" id="header-level-badge">
            <i class="fa-solid fa-spell-check text-warning me-1"></i> Tebak Kata - Level <?= $level ?>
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
            <span class="small fw-bold text-success">Ayo Lengkapi Hurufnya!</span>
        </div>
        <div class="rp-progress">
            <div class="rp-progress-bar" id="q-progress-bar" style="width: 5%;"></div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="game-loading" class="rp-card p-5 text-center my-4">
        <div class="spinner-border text-success mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="fw-bold text-success">Menyiapkan Kata-Kata Seru...</h4>
    </div>

    <!-- Main Game Play Area -->
    <div id="game-play-area" class="d-none">
        
        <!-- Feedback Banner Pop-up -->
        <div id="answer-feedback" class="d-none mb-3"></div>

        <div class="rp-card p-4 p-md-5 text-center">
            
            <h4 class="fw-bold text-dark mb-3" id="question-text">
                Lengkapi kata untuk gambar berikut:
            </h4>

            <!-- Clue Image -->
            <div id="question-image-container" class="mb-3">
                <img id="question-image" src="" alt="Gambar Soal" class="rounded-4 border border-3 border-success-subtle p-2 shadow-sm" style="max-height: 180px; max-width: 100%; object-fit: contain; background: #FFF;">
            </div>

            <!-- Incomplete Word Display (e.g. B _ T U) -->
            <div class="my-4">
                <div class="text-muted small mb-2 fw-bold">Kata yang harus dilengkapi:</div>
                <div id="word-display-container" class="word-display-box">
                    <!-- Huruf slots -->
                </div>
            </div>

            <div class="text-secondary small fw-bold mb-3">
                Pilih satu huruf yang hilang di bawah ini:
            </div>

            <!-- Letter Choices Buttons -->
            <div class="row g-3 justify-content-center" id="choices-container" style="max-width: 500px; margin: 0 auto;">
                <!-- Diisi otomatis oleh JavaScript -->
            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('assets/js/game_engine.js') ?>?v=<?= APP_VERSION ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const engine = new GameEngine('tebak-kata', <?= $level ?>);
    window.gameEngineInstance = engine;

    // Override renderer opsi khusus untuk Tebak Kata
    engine.onRenderOptions = function(q) {
        const wordContainer = document.getElementById('word-display-container');
        wordContainer.innerHTML = '';

        const opt = q.options || {};
        const displayWord = opt.display_word || '????';
        const choices = opt.choices || ['A', 'B', 'C', 'D'];

        // Tampilkan kotak-kotak huruf
        for (let i = 0; i < displayWord.length; i++) {
            const char = displayWord[i];
            const slot = document.createElement('div');
            if (char === '_') {
                slot.className = 'letter-slot blank';
                slot.id = 'target-blank-slot';
                slot.textContent = '?';
            } else {
                slot.className = 'letter-slot';
                slot.textContent = char;
            }
            wordContainer.appendChild(slot);
        }

        // Tampilkan pilihan huruf (tombol besar)
        const choicesContainer = document.getElementById('choices-container');
        choicesContainer.innerHTML = '';

        choices.forEach(letter => {
            const col = document.createElement('div');
            col.className = 'col-3 col-sm-3';
            
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'choice-btn';
            btn.textContent = letter;
            
            btn.onclick = function() {
                // Tampilkan huruf yang dipilih di slot kosong
                const blankSlot = document.getElementById('target-blank-slot');
                if (blankSlot) blankSlot.textContent = letter;

                engine.submitAnswer(letter, (isCorrect, correctAns) => {
                    if (isCorrect) {
                        btn.classList.add('correct');
                        if (blankSlot) {
                            blankSlot.classList.remove('blank');
                            blankSlot.classList.add('correct');
                        }
                    } else {
                        btn.classList.add('wrong');
                        // Sorot tombol jawaban yang benar
                        document.querySelectorAll('.choice-btn').forEach(b => {
                            if (b.textContent.trim().toUpperCase() === correctAns.trim().toUpperCase()) {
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
