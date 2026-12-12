/**
 * Unified Game Engine for Ruang Peradaban
 * Manages question flow, state, answer submission, score calculation, and result transition
 */

class GameEngine {
    constructor(gameSlug, levelNumber) {
        this.gameSlug = gameSlug;
        this.levelNumber = parseInt(levelNumber) || 1;
        this.sessionId = null;
        this.questions = [];
        this.currentIndex = 0;
        this.correctCount = 0;
        this.wrongCount = 0;
        this.currentScore = 0;
        this.isAnswering = false;
        this.player = PlayerManager.getCurrentPlayer();
        
        if (!this.player) {
            window.location.href = baseUrl('index.php');
            return;
        }
    }

    async init() {
        const loadingEl = document.getElementById('game-loading');
        const playEl = document.getElementById('game-play-area');
        
        try {
            const res = await fetch(baseUrl('api/questions.php?action=start_session'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Device-Token': PlayerManager.getDeviceToken()
                },
                body: JSON.stringify({
                    player_id: this.player.id,
                    game_slug: this.gameSlug,
                    level_number: this.levelNumber
                })
            });
            const data = await res.json();

            if (!data.success) {
                alert(data.message || 'Gagal memulai permainan.');
                window.location.href = baseUrl('home.php');
                return;
            }

            this.sessionId = data.session_id;
            this.questions = data.questions;
            this.levelInfo = data.level;
            this.totalQuestions = data.questions.length;
            this.currentIndex = data.current_index || 0;
            this.currentScore = data.current_score || 0;
            this.correctCount = data.correct_count || 0;
            this.wrongCount = data.wrong_count || 0;

            if (loadingEl) loadingEl.classList.add('d-none');
            if (playEl) playEl.classList.remove('d-none');

            // Update UI Level Header
            const lvlBadge = document.getElementById('header-level-badge');
            if (lvlBadge) lvlBadge.textContent = `Level ${this.levelNumber}: ${this.levelInfo.name}`;

            if (data.resumed && this.currentIndex > 0) {
                const feedbackEl = document.getElementById('answer-feedback');
                if (feedbackEl) {
                    feedbackEl.classList.remove('d-none');
                    feedbackEl.className = 'alert alert-info rounded-4 d-flex align-items-center gap-3 p-3 shadow-sm border-2 border-info mb-3';
                    feedbackEl.innerHTML = `
                        <div class="fs-2"><i class="fa-solid fa-rotate-right text-info"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 text-info">Melanjutkan Permainan!</h6>
                            <div class="small text-dark">Permainan dilanjutkan otomatis dari soal nomor ${this.currentIndex + 1} dengan skor sementara ${this.currentScore}. Semangat! 🌟</div>
                        </div>
                    `;
                    setTimeout(() => {
                        feedbackEl.classList.add('d-none');
                    }, 4000);
                }
            }

            this.renderQuestion();
        } catch (e) {
            console.error('Error starting game session:', e);
            alert('Terjadi gangguan saat memuat soal.');
            window.location.href = baseUrl('home.php');
        }
    }

    async restartSession() {
        if (!confirm('Apakah kamu ingin mengulangi level ini dari soal awal?')) return;
        Sounds.playClick();
        const loadingEl = document.getElementById('game-loading');
        const playEl = document.getElementById('game-play-area');
        if (loadingEl) loadingEl.classList.remove('d-none');
        if (playEl) playEl.classList.add('d-none');

        try {
            const res = await fetch(baseUrl('api/questions.php?action=start_session'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Device-Token': PlayerManager.getDeviceToken()
                },
                body: JSON.stringify({
                    player_id: this.player.id,
                    game_slug: this.gameSlug,
                    level_number: this.levelNumber,
                    restart: 1
                })
            });
            const data = await res.json();
            if (data.success) {
                this.sessionId = data.session_id;
                this.questions = data.questions;
                this.levelInfo = data.level;
                this.totalQuestions = data.questions.length;
                this.currentIndex = 0;
                this.currentScore = 0;
                this.correctCount = 0;
                this.wrongCount = 0;
                if (loadingEl) loadingEl.classList.add('d-none');
                if (playEl) playEl.classList.remove('d-none');
                this.renderQuestion();
            } else {
                alert(data.message || 'Gagal mengulangi sesi level.');
                if (loadingEl) loadingEl.classList.add('d-none');
                if (playEl) playEl.classList.remove('d-none');
            }
        } catch (e) {
            console.error('Error restarting session:', e);
            if (loadingEl) loadingEl.classList.add('d-none');
            if (playEl) playEl.classList.remove('d-none');
        }
    }

    renderQuestion() {
        if (this.currentIndex >= this.totalQuestions) {
            this.finishGame();
            return;
        }

        this.isAnswering = false;
        const q = this.questions[this.currentIndex];

        // Update Progress & Counts
        const currentQNum = this.currentIndex + 1;
        document.getElementById('q-counter').textContent = `Soal ${currentQNum} dari ${this.totalQuestions}`;
        
        const percent = Math.round((this.currentIndex / this.totalQuestions) * 100);
        document.getElementById('q-progress-bar').style.width = `${percent}%`;

        document.getElementById('live-score').textContent = this.currentScore;
        document.getElementById('live-correct').textContent = this.correctCount;

        // Render question text & question image
        const questionTextEl = document.getElementById('question-text');
        if (questionTextEl) questionTextEl.textContent = q.text;

        const imgContainer = document.getElementById('question-image-container');
        const imgEl = document.getElementById('question-image');
        if (imgContainer && imgEl) {
            if (q.image) {
                imgEl.src = ''; // Bersihkan gambar sebelumnya agar tidak tertinggal
                imgEl.src = q.image;
                imgEl.alt = q.text || 'Gambar Soal';
                imgContainer.classList.remove('d-none');
            } else {
                imgEl.src = '';
                imgContainer.classList.add('d-none');
            }
        }

        // Delegasikan render opsi sesuai tipe game
        if (typeof this.onRenderOptions === 'function') {
            this.onRenderOptions(q);
        }

        // Reset feedback container
        const feedbackEl = document.getElementById('answer-feedback');
        if (feedbackEl) {
            feedbackEl.classList.add('d-none');
            feedbackEl.innerHTML = '';
        }
    }

    async submitAnswer(selectedAnswer, callbackOnFinish) {
        if (this.isAnswering) return;
        this.isAnswering = true;
        Sounds.playClick();

        const q = this.questions[this.currentIndex];

        try {
            const res = await fetch(baseUrl('api/answers.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    session_id: this.sessionId,
                    question_id: q.id,
                    player_answer: selectedAnswer
                })
            });
            const data = await res.json();

            if (!data.success) {
                alert(data.message || 'Gagal mengirim jawaban.');
                this.isAnswering = false;
                return;
            }

            const isCorrect = data.is_correct;
            if (isCorrect) {
                Sounds.playCorrect();
                this.correctCount++;
                this.currentScore = data.current_stats.score;
            } else {
                Sounds.playWrong();
                this.wrongCount++;
            }

            // Panggil callback visual tombol (hijau/merah)
            if (typeof callbackOnFinish === 'function') {
                callbackOnFinish(isCorrect, data.correct_answer, data.explanation);
            }

            // Tampilkan Feedback Banner
            const feedbackEl = document.getElementById('answer-feedback');
            if (feedbackEl) {
                feedbackEl.classList.remove('d-none');
                if (isCorrect) {
                    feedbackEl.className = 'alert alert-success rounded-4 d-flex align-items-center gap-3 p-3 shadow-sm border-2 border-success';
                    feedbackEl.innerHTML = `
                        <div class="display-6"><i class="fa-solid fa-circle-check text-success"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 text-success">Hebat! Jawabanmu Benar! 🎉</h5>
                            <div class="small text-dark">${data.explanation || 'Kamu pintar sekali!'} (+10 Poin)</div>
                        </div>
                    `;
                } else {
                    feedbackEl.className = 'alert alert-danger rounded-4 d-flex align-items-center gap-3 p-3 shadow-sm border-2 border-danger';
                    feedbackEl.innerHTML = `
                        <div class="display-6"><i class="fa-solid fa-circle-xmark text-danger"></i></div>
                        <div>
                            <h5 class="fw-bold mb-1 text-danger">Yuk, Coba Lagi! 💪</h5>
                            <div class="small text-dark">${data.explanation || 'Jawaban yang tepat adalah: ' + data.correct_answer}</div>
                        </div>
                    `;
                }
            }

            // Lanjut ke soal berikutnya setelah jeda 1.5 detik
            setTimeout(() => {
                this.currentIndex++;
                this.renderQuestion();
            }, 1600);

        } catch (e) {
            console.error('Error submitAnswer:', e);
            this.isAnswering = false;
        }
    }

    async finishGame() {
        // Tampilkan loading penyelesaian
        const playEl = document.getElementById('game-play-area');
        if (playEl) {
            playEl.innerHTML = `
                <div class="rp-card p-5 text-center">
                    <div class="spinner-border text-success mb-3" style="width: 3.5rem; height: 3.5rem;" role="status"></div>
                    <h3 class="fw-bold text-success">Menghitung Hasil Permainan...</h3>
                    <p class="text-muted">Hebat! Kamu telah menyelesaikan semua soal!</p>
                </div>
            `;
        }

        try {
            const res = await fetch(baseUrl('api/progress.php'), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ session_id: this.sessionId })
            });
            const data = await res.json();
            
            // Redirect ke halaman result
            window.location.href = baseUrl(`result.php?session_id=${this.sessionId}`);
        } catch (e) {
            console.error('Error completing session:', e);
            window.location.href = baseUrl(`result.php?session_id=${this.sessionId}`);
        }
    }
}

window.GameEngine = GameEngine;
