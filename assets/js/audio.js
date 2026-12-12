/**
 * Audio Synthesizer & Sound Effects for Ruang Peradaban
 * Uses Web Audio API for fast, 100% reliable, zero-latency sounds
 */

class SoundSystem {
    constructor() {
        this.ctx = null;
        this.enabled = localStorage.getItem('rp_sound_enabled') !== 'false'; // default true
        this.initEventListeners();
    }

    initContext() {
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                this.ctx = new AudioCtx();
            }
        }
        if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume();
        }
    }

    toggle() {
        this.enabled = !this.enabled;
        localStorage.setItem('rp_sound_enabled', this.enabled ? 'true' : 'false');
        this.updateButtons();
        if (this.enabled) {
            this.playClick();
        }
        return this.enabled;
    }

    updateButtons() {
        const btns = document.querySelectorAll('.sound-toggle-btn');
        if (btns.length === 0) return;
        btns.forEach(btn => {
            if (this.enabled) {
                btn.innerHTML = '<i class="fa-solid fa-volume-high"></i> Suara: Aktif';
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-warning');
            } else {
                btn.innerHTML = '<i class="fa-solid fa-volume-xmark"></i> Suara: Senyap';
                btn.classList.remove('btn-warning');
                btn.classList.add('btn-secondary');
            }
        });
    }

    initEventListeners() {
        document.addEventListener('DOMContentLoaded', () => {
            this.updateButtons();
            // Unlock audio on first user touch / click
            const unlockAudio = () => {
                this.initContext();
                document.removeEventListener('click', unlockAudio);
                document.removeEventListener('touchstart', unlockAudio);
            };
            document.addEventListener('click', unlockAudio);
            document.addEventListener('touchstart', unlockAudio);
        });
    }

    // Play a single tone
    playTone(freq, duration, type = 'sine', startTime = 0, gainLevel = 0.2) {
        if (!this.enabled) return;
        this.initContext();
        if (!this.ctx) return;

        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, this.ctx.currentTime + startTime);

        gain.gain.setValueAtTime(gainLevel, this.ctx.currentTime + startTime);
        gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + startTime + duration);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start(this.ctx.currentTime + startTime);
        osc.stop(this.ctx.currentTime + startTime + duration);
    }

    // Jawaban Benar (Melodi Ceria C5 -> E5 -> G5)
    playCorrect() {
        if (!this.enabled) return;
        this.playTone(523.25, 0.15, 'triangle', 0.0, 0.25); // C5
        this.playTone(659.25, 0.15, 'triangle', 0.1, 0.25); // E5
        this.playTone(783.99, 0.35, 'triangle', 0.2, 0.3);  // G5
    }

    // Jawaban Salah (Nada Rendah Lembut)
    playWrong() {
        if (!this.enabled) return;
        this.playTone(220, 0.25, 'sawtooth', 0.0, 0.15);
        this.playTone(196, 0.35, 'sawtooth', 0.15, 0.15);
    }

    // Efek Tombol Diklik (Pop)
    playClick() {
        if (!this.enabled) return;
        this.playTone(880, 0.08, 'sine', 0.0, 0.15);
    }

    // Selesai Level / Lulus (Fanfare Kemenangan Ceria)
    playFanfare() {
        if (!this.enabled) return;
        const notes = [
            { f: 523.25, d: 0.15, t: 0.00 }, // C5
            { f: 659.25, d: 0.15, t: 0.15 }, // E5
            { f: 783.99, d: 0.18, t: 0.30 }, // G5
            { f: 1046.50, d: 0.50, t: 0.45 } // C6
        ];
        notes.forEach(n => {
            this.playTone(n.f, n.d, 'triangle', n.t, 0.3);
        });
    }

    // Belum Lulus (Melodi Lembut Semangat)
    playEncouragement() {
        if (!this.enabled) return;
        this.playTone(440, 0.2, 'sine', 0.0, 0.2);
        this.playTone(392, 0.3, 'sine', 0.2, 0.2);
        this.playTone(440, 0.4, 'sine', 0.4, 0.2);
    }
}

const Sounds = new SoundSystem();
window.Sounds = Sounds;
