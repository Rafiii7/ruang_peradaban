/**
 * Background Music (BGM) Manager for Ruang Peradaban
 * Specifically for child pages. Never runs in admin.
 * Features:
 * - Single unified audio control panel
 * - Continuous playback across page transitions using saved playback time
 * - Volume slider (0-100%, live percentage update)
 * - Play / Pause ("Putar" / "Jeda") toggle
 * - Speaker Mute / Unmute toggle
 * - LocalStorage persistence (status, volume, mute, playback time)
 * - Compliant with modern browser autoplay policies
 */

class BackgroundMusicManager {
    constructor() {
        // Strict guard: Never run on admin pages
        if (window.location.pathname.indexOf('/admin/') !== -1) {
            return;
        }

        // Configuration
        this.src = window.RP_BGM_SRC || baseUrl('assets/sounds/bgm_playful.mp3');
        this.defaultVolume = 0.3; // 30%

        // State from LocalStorage
        const storedEnabled = localStorage.getItem('rp_bgm_enabled');
        this.isEnabled = storedEnabled !== null ? (storedEnabled === 'true') : true;

        const storedMuted = localStorage.getItem('rp_bgm_muted') === 'true';
        const storedSavedVol = localStorage.getItem('rp_bgm_saved_volume');
        this.savedVolumeBeforeMute = storedSavedVol !== null ? Math.max(0.1, parseFloat(storedSavedVol)) : this.defaultVolume;

        const storedVol = localStorage.getItem('rp_bgm_volume');
        if (storedMuted) {
            this.volume = 0;
            this.isMuted = true;
        } else if (storedVol !== null) {
            this.volume = Math.min(1, Math.max(0, parseFloat(storedVol)));
            this.isMuted = (this.volume === 0);
        } else {
            this.volume = this.defaultVolume;
            this.isMuted = false;
        }

        const storedTime = localStorage.getItem('rp_bgm_time');
        this.savedTime = storedTime !== null ? Math.max(0, parseFloat(storedTime)) : 0;

        this.isPlaying = false;
        this.waitingForInteraction = false;
        this.lastSaveTime = 0;

        this.initAudio();
        this.initUI();
    }

    initAudio() {
        this.audio = new Audio();
        this.audio.src = this.src;
        this.audio.loop = true;
        this.audio.volume = this.volume;
        this.audio.preload = 'auto';

        // Set playback position from previous page
        this.audio.addEventListener('loadedmetadata', () => {
            if (this.savedTime > 0 && this.savedTime < this.audio.duration) {
                this.audio.currentTime = this.savedTime;
            }
        });

        // Continuously persist current playback position (throttled every 500ms)
        this.audio.addEventListener('timeupdate', () => {
            const now = Date.now();
            if (now - this.lastSaveTime > 500) {
                this.lastSaveTime = now;
                if (!isNaN(this.audio.currentTime)) {
                    localStorage.setItem('rp_bgm_time', this.audio.currentTime);
                }
            }
        });

        // Save position on page unload / navigation
        const savePosition = () => {
            if (this.audio && !isNaN(this.audio.currentTime)) {
                localStorage.setItem('rp_bgm_time', this.audio.currentTime);
            }
        };
        window.addEventListener('beforeunload', savePosition);
        window.addEventListener('pagehide', savePosition);

        // Update internal state on play/pause
        this.audio.addEventListener('play', () => {
            this.isPlaying = true;
            this.updateUI();
        });
        this.audio.addEventListener('pause', () => {
            this.isPlaying = false;
            this.updateUI();
        });

        // Try playing if enabled
        if (this.isEnabled) {
            this.attemptPlay();
        }
    }

    attemptPlay() {
        if (!this.audio) return;
        
        const playPromise = this.audio.play();
        if (playPromise !== undefined) {
            playPromise.then(() => {
                this.isPlaying = true;
                this.waitingForInteraction = false;
                this.updateUI();
            }).catch(() => {
                // Autoplay blocked by browser policy: wait for first user interaction
                this.isPlaying = false;
                this.waitingForInteraction = true;
                this.updateUI();
                this.attachInteractionUnlock();
            });
        }
    }

    attachInteractionUnlock() {
        const unlock = () => {
            if (this.isEnabled && !this.isPlaying && this.audio) {
                this.audio.play().then(() => {
                    this.isPlaying = true;
                    this.waitingForInteraction = false;
                    this.updateUI();
                }).catch(() => {});
            }
            document.removeEventListener('click', unlock);
            document.removeEventListener('touchstart', unlock);
            document.removeEventListener('keydown', unlock);
        };
        document.addEventListener('click', unlock, { once: true });
        document.addEventListener('touchstart', unlock, { once: true });
        document.addEventListener('keydown', unlock, { once: true });
    }

    play() {
        this.isEnabled = true;
        localStorage.setItem('rp_bgm_enabled', 'true');
        if (this.audio) {
            this.audio.volume = this.volume;
            this.attemptPlay();
        }
        this.updateUI();
    }

    pause() {
        this.isEnabled = false;
        localStorage.setItem('rp_bgm_enabled', 'false');
        if (this.audio) {
            this.audio.pause();
        }
        this.isPlaying = false;
        this.updateUI();
    }

    togglePlay() {
        if (this.isPlaying) {
            this.pause();
        } else {
            this.play();
        }
    }

    setVolume(newVolPercent) {
        // newVolPercent is integer 0 to 100
        const percent = Math.min(100, Math.max(0, parseInt(newVolPercent) || 0));
        this.volume = percent / 100;

        if (percent === 0) {
            this.isMuted = true;
            localStorage.setItem('rp_bgm_muted', 'true');
        } else {
            this.isMuted = false;
            this.savedVolumeBeforeMute = this.volume;
            localStorage.setItem('rp_bgm_muted', 'false');
            localStorage.setItem('rp_bgm_saved_volume', this.volume);
            
            // If currently paused, play if user drags volume up
            if (!this.isPlaying && !this.isEnabled) {
                this.play();
            }
        }

        localStorage.setItem('rp_bgm_volume', this.volume);

        if (this.audio) {
            this.audio.volume = this.volume;
        }

        this.updateUI();
    }

    toggleMute() {
        if (!this.isMuted && this.volume > 0) {
            // Mute
            this.savedVolumeBeforeMute = this.volume > 0 ? this.volume : (this.savedVolumeBeforeMute || this.defaultVolume);
            localStorage.setItem('rp_bgm_saved_volume', this.savedVolumeBeforeMute);
            this.isMuted = true;
            localStorage.setItem('rp_bgm_muted', 'true');
            this.setVolume(0);
        } else {
            // Unmute
            this.isMuted = false;
            localStorage.setItem('rp_bgm_muted', 'false');
            const restored = (this.savedVolumeBeforeMute && this.savedVolumeBeforeMute > 0) 
                ? Math.round(this.savedVolumeBeforeMute * 100) 
                : 30;
            this.setVolume(restored);
        }
    }

    initUI() {
        document.addEventListener('DOMContentLoaded', () => {
            this.updateUI();
            
            // Close music popover when clicking outside
            document.addEventListener('click', (e) => {
                const popover = document.getElementById('bgm-popover-panel');
                const toggleBtn = document.getElementById('bgm-main-toggle-btn');
                if (popover && toggleBtn && popover.classList.contains('show')) {
                    if (!popover.contains(e.target) && !toggleBtn.contains(e.target)) {
                        this.closePanel();
                    }
                }
            });
        });
    }

    togglePanel() {
        const popover = document.getElementById('bgm-popover-panel');
        if (popover) {
            popover.classList.toggle('show');
        }
    }

    closePanel() {
        const popover = document.getElementById('bgm-popover-panel');
        if (popover) {
            popover.classList.remove('show');
        }
    }

    updateUI() {
        // 1. Tombol bulat utama di header
        const mainBtn = document.getElementById('bgm-main-toggle-btn');
        const mainIcon = document.getElementById('bgm-main-icon');
        const eqAnim = document.getElementById('bgm-eq-anim');

        if (mainBtn && mainIcon) {
            if (this.isPlaying && this.volume > 0 && !this.isMuted) {
                mainIcon.className = 'fa-solid fa-music text-dark fs-5 fa-bounce-subtle';
                mainBtn.className = 'btn btn-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm bgm-btn-active';
                if (eqAnim) {
                    eqAnim.textContent = 'ON';
                    eqAnim.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success border border-light';
                    eqAnim.classList.remove('d-none');
                }
            } else if (this.volume === 0 || this.isMuted) {
                mainIcon.className = 'fa-solid fa-volume-xmark text-danger fs-5';
                mainBtn.className = 'btn btn-light border border-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm bgm-btn-muted';
                if (eqAnim) {
                    eqAnim.textContent = 'MUTE';
                    eqAnim.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light';
                    eqAnim.classList.remove('d-none');
                }
            } else if (this.waitingForInteraction) {
                mainIcon.className = 'fa-solid fa-music text-dark fs-5';
                mainBtn.className = 'btn btn-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm';
                if (eqAnim) {
                    eqAnim.textContent = 'ON';
                    eqAnim.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-light';
                    eqAnim.classList.remove('d-none');
                }
            } else {
                // Paused
                mainIcon.className = 'fa-solid fa-music text-secondary fs-5';
                mainBtn.className = 'btn btn-light border border-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm bgm-btn-muted';
                if (eqAnim) {
                    eqAnim.textContent = 'OFF';
                    eqAnim.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary border border-light';
                    eqAnim.classList.remove('d-none');
                }
            }
        }

        // 2. Play / Pause button di panel popover
        const playBtn = document.getElementById('bgm-panel-play-btn');
        if (playBtn) {
            if (this.isPlaying) {
                playBtn.className = 'btn btn-warning rounded-pill px-3 py-2 fw-bold flex-grow-1 d-flex align-items-center justify-content-center gap-2 shadow-sm';
                playBtn.innerHTML = '<i class="fa-solid fa-pause"></i> <span>Jeda</span>';
                playBtn.title = 'Jeda Musik';
            } else {
                playBtn.className = 'btn btn-success rounded-pill px-3 py-2 fw-bold flex-grow-1 d-flex align-items-center justify-content-center gap-2 shadow-sm';
                playBtn.innerHTML = '<i class="fa-solid fa-play"></i> <span>Putar</span>';
                playBtn.title = 'Putar Musik';
            }
        }

        // 3. Tombol Speaker (Mute / Unmute)
        const muteBtn = document.getElementById('bgm-panel-mute-btn');
        const speakerIcon = document.getElementById('bgm-speaker-icon');
        const currentPercent = Math.round(this.volume * 100);

        if (muteBtn && speakerIcon) {
            if (currentPercent === 0 || this.isMuted) {
                muteBtn.className = 'btn btn-outline-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm';
                muteBtn.title = 'Aktifkan Suara';
                speakerIcon.className = 'fa-solid fa-volume-xmark fs-5 text-danger';
            } else if (currentPercent < 50) {
                muteBtn.className = 'btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center shadow-sm';
                muteBtn.title = 'Matikan Suara (Mute)';
                speakerIcon.className = 'fa-solid fa-volume-low fs-5 text-success';
            } else {
                muteBtn.className = 'btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center shadow-sm';
                muteBtn.title = 'Matikan Suara (Mute)';
                speakerIcon.className = 'fa-solid fa-volume-high fs-5 text-success';
            }
        }

        // 4. Slider Volume & Persentase
        const volSlider = document.getElementById('bgm-volume-slider');
        const volPercentText = document.getElementById('bgm-volume-percent');

        if (volSlider && parseInt(volSlider.value) !== currentPercent) {
            volSlider.value = currentPercent;
        }

        if (volPercentText) {
            volPercentText.textContent = `${currentPercent}%`;
        }
    }
}

// Global BGM Singleton
const BGM = new BackgroundMusicManager();
window.BGM = BGM;
