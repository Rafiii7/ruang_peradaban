/**
 * Player Profile & Device Token Management for Ruang Peradaban
 * Sistem 1 Perangkat = 1 Profil Pemain (Isolasi Skor & Progres antar Perangkat)
 * RUANG PERADABAN
 */

const PlayerManager = {
    // Dapatkan atau buat token unik perangkat (64 hex characters)
    getDeviceToken() {
        let token = localStorage.getItem('rp_device_token');
        if (!token) {
            // Cek cookie jika token pernah tersimpan di cookie
            const match = document.cookie.match(/(?:^|;\s*)rp_device_token=([^;]+)/);
            if (match && match[1]) {
                token = decodeURIComponent(match[1].trim());
            }
        }
        if (!token || token.length < 16) {
            // Buat token acak kriptografis 64-karakter
            if (window.crypto && window.crypto.getRandomValues) {
                const arr = new Uint8Array(32);
                window.crypto.getRandomValues(arr);
                token = Array.from(arr, b => b.toString(16).padStart(2, '0')).join('');
            } else {
                token = 'dev_' + Date.now() + '_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
            }
        }
        
        // Simpan persisten ke localStorage dan Cookie (10 tahun)
        localStorage.setItem('rp_device_token', token);
        document.cookie = `rp_device_token=${encodeURIComponent(token)}; path=/; max-age=315360000; SameSite=Lax`;
        return token;
    },

    // Get current cached player from localStorage
    getCurrentPlayer() {
        const id = localStorage.getItem('rp_current_player_id');
        const name = localStorage.getItem('rp_current_player_name');
        const avatar = localStorage.getItem('rp_current_player_avatar') || 'bear';
        const playerCode = localStorage.getItem('rp_current_player_code') || '';
        if (id && name) {
            return { id: parseInt(id), name: name, avatar: avatar, player_code: playerCode };
        }
        return null;
    },

    // Set and cache current player
    setCurrentPlayer(player) {
        if (!player) return;
        localStorage.setItem('rp_current_player_id', player.id);
        localStorage.setItem('rp_current_player_name', player.name);
        localStorage.setItem('rp_current_player_avatar', player.avatar || 'bear');
        if (player.player_code) {
            localStorage.setItem('rp_current_player_code', player.player_code);
        }
    },

    // Clear local storage cache
    clearLocalProfile() {
        localStorage.removeItem('rp_current_player_id');
        localStorage.removeItem('rp_current_player_name');
        localStorage.removeItem('rp_current_player_avatar');
        localStorage.removeItem('rp_current_player_code');
    },

    // Fetch authoritative profile from server (by Device Token)
    async syncDeviceProfile() {
        try {
            const token = this.getDeviceToken();
            const headers = {
                'X-Device-Token': token
            };
            const cached = this.getCurrentPlayer();
            if (cached && cached.id) {
                headers['X-Player-Id-Hint'] = cached.id;
            }
            const res = await fetch(baseUrl('api/player.php?action=get_my_profile'), {
                headers: headers,
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (data.success && data.bound && data.player) {
                this.setCurrentPlayer(data.player);
                return {
                    bound: true,
                    player: data.player,
                    activeSession: data.active_session
                };
            } else {
                this.clearLocalProfile();
                return { bound: false, player: null, activeSession: null };
            }
        } catch (e) {
            console.error('Error syncDeviceProfile:', e);
            const cached = this.getCurrentPlayer();
            return { bound: !!cached, player: cached, activeSession: null };
        }
    },

    // Register player for this device (selalu buat Player ID baru jika perangkat belum terikat)
    async registerOrLogin(name, avatar = 'bear') {
        try {
            const token = this.getDeviceToken();
            const res = await fetch(baseUrl('api/player.php?action=register_first_time'), {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-Device-Token': token
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    name: name,
                    avatar: avatar,
                    device_token: token
                })
            });
            const data = await res.json();
            if (data.success && data.player) {
                if (data.device_token) {
                    localStorage.setItem('rp_device_token', data.device_token);
                    document.cookie = `rp_device_token=${encodeURIComponent(data.device_token)}; path=/; max-age=315360000; SameSite=Lax`;
                }
                this.setCurrentPlayer(data.player);
                return data;
            } else {
                throw new Error(data.message || 'Gagal mendaftarkan profil adik. Silakan coba lagi.');
            }
        } catch (e) {
            console.error('Error saat pendaftaran anak:', e);
            throw e;
        }
    },

    // Initialize header navigation pill automatically
    async initHeader() {
        const navPill = document.getElementById('nav-player-pill');
        const navAvatar = document.getElementById('nav-player-avatar');
        const navName = document.getElementById('nav-player-name');

        if (!navPill) return;

        const sync = await this.syncDeviceProfile();
        if (sync && sync.bound && sync.player) {
            const player = sync.player;
            if (navAvatar) navAvatar.src = baseUrl('assets/img/avatars/' + (player.avatar || 'bear') + '.svg');
            if (navName) navName.textContent = player.name;
            navPill.classList.remove('d-none');
            navPill.classList.add('d-flex');
        } else {
            this.clearLocalProfile();
            navPill.classList.add('d-none');
            navPill.classList.remove('d-flex');
        }
    }
};

window.PlayerManager = PlayerManager;

// Auto-init header on DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    PlayerManager.getDeviceToken();
    PlayerManager.initHeader();
});
