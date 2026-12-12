# 🌟 RUANG PERADABAN &mdash; Game Edukasi Interaktif Ceria untuk Anak-Anak

**RUANG PERADABAN** adalah platform website permainan edukasi interaktif untuk anak-anak yang dibangun menggunakan **PHP Native (PHP 8+)**, **MySQL (PDO)**, **Bootstrap 5**, **Font Awesome**, dan **JavaScript Modern**. Website ini dirancang agar anak-anak dapat belajar mengenal kata, berhitung, dan menebak gambar dengan ceria, penuh warna, dan tanpa rasa bosan.

---

## 🎨 FITUR UTAMA SISTEM

### 1. Pengalaman Bermain Ramah Anak (Frontend)
- **Tanpa Perlu Password**: Anak hanya memasukkan nama dan memilih avatar kartun lucu untuk mulai bermain.
- **Sistem Identitas Perangkat (Device Token)**: Progres, skor, bintang, dan level tersimpan di MySQL berdasarkan kombinasi token perangkat unik di `localStorage` dan profil nama. Jika website ditutup, progres anak tidak akan hilang.
- **Dukungan Multi-Pemain**: Beberapa anak dapat bermain bergantian pada perangkat yang sama tanpa mencampur data progres mereka.
- **Efek Suara Real-time (Web Audio API)**: Suara instan untuk jawaban benar (chime melodi ceria), jawaban salah (lembut), klik tombol, dan fanfare kemenangan level. Dilengkapi tombol **Efek: Aktif / Senyap**.
- **Musik Latar Ceria (BGM & Kontrol Audio)**:
  - Musik instrumental ceria anak (*Carefree*, loopable MP3) yang berputar halus khusus di seluruh halaman anak-anak.
  - **Pemutaran Berkelanjutan (Seamless Continuous Playback)**: Posisi detik lagu disimpan di `localStorage` sehingga ketika anak berpindah halaman (dari sambutan ke dashboard, ke game, atau ke hasil level), musik **tidak terputus atau mengulang dari detik ke-0**.
  - **Tombol Kontrol Musik Bulat (Kanan Atas)**: Dilengkapi panel popover berisi tombol Play/Pause, tombol Mute, dan **Slider Volume 0% - 100%** (default 30%) dengan persentase real-time tanpa perlu reload halaman.
  - **Eksklusif Halaman Anak**: Musik tidak pernah dimuat atau diputar pada seluruh halaman admin demi menjaga kenyamanan bekerja administrator.
  - **Fleksibel**: File MP3 tersimpan di `assets/sounds/bgm_playful.mp3` dan dapat diganti kapan saja dengan file audio MP3 lainnya.
- **Efek Confetti Kanvas**: Partikel animasi warna-warni saat anak berhasil lulus level.
- **Sistem Bintang & Skor**: 1–3 bintang emas berdasarkan akurasi jawaban, dan 10 poin untuk setiap jawaban benar.

### 2. Tiga Jenis Permainan Edukasi (Masing-masing 5 Level)
1. **Tebak Kata**: Melengkapi huruf vokal/konsonan yang hilang sesuai gambar ilustrasi (misal: `B_TU` &rarr; `A` &rarr; `BATU`).
2. **Menghitung**: Menghitung jumlah objek lucu di layar (apel, jeruk, bintang, bola, dll.) dan memilih angka yang tepat.
3. **Tebak Gambar**: Memilih salah satu dari 4 pilihan kartu gambar yang sesuai dengan pertanyaan teks.

### 3. Sistem Level & Kelulusan (Passing Score)
- Setiap game memiliki **5 Level** terpisah.
- Standar kelulusan: minimal **15 jawaban benar dari 20 soal** (dapat diubah oleh Admin).
- Jika lulus: level berikutnya terbuka dan anak mendapatkan bintang serta lencana pencapaian.
- Jika belum lulus: skor tetap tercatat dalam riwayat dan anak dapat mengulangi level tersebut.

### 4. Dashboard Administrator Lengkap (Modern & Profesional)
- **Statistik & Grafik Interaktif**: Grafik Chart.js tren aktivitas bermain dan distribusi permainan.
- **Data Pemain**: Kelola daftar anak, statistik skor/bintang, riwayat permainan, detail per anak, dan hapus profil.
- **Kelola Soal**: CRUD lengkap bank soal, preview soal, form dinamis per jenis game, aktif/nonaktifkan soal.
- **Kelola Gambar**: Upload gambar (JPG, PNG, WEBP, SVG) dengan validasi MIME dan proteksi keamanan, galeri terorganisir per kategori (`questions`, `choices`, `general`).
- **Kelola Level**: Konfigurasi 5 level per game, nama level, jumlah soal per sesi, dan minimal skor kelulusan.
- **Hasil Permainan**: Laporan komprehensif seluruh sesi, filter tanggal/nama/game/kelulusan, rincian jawaban per nomor soal, dan **Export ke file Excel / CSV**.
- **Pengaturan Sistem**: Pengaturan nama platform, batas nilai lulus default, batas tier bintang (1-3), dan fitur ganti password admin.

---

## 🛠️ PANDUAN INSTALASI DI XAMPP

### 1. Letak Folder Project
Pastikan folder project ini berada di dalam direktori `htdocs` XAMPP Anda:
```text
C:\xampp\htdocs\Ruang Peradaban\
```

### 2. Menjalankan Apache dan MySQL
Buka aplikasi **XAMPP Control Panel**, lalu klik tombol **Start** pada modul:
- **Apache**
- **MySQL**

### 3. Membuat Database MySQL
1. Buka browser dan akses **phpMyAdmin**:
   ```
   http://localhost/phpmyadmin/
   ```
2. Klik menu **Databases** (Basis Data).
3. Buat database baru bernama:
   ```sql
   ruang_peradaban
   ```
4. Pilih collation: `utf8mb4_unicode_ci` lalu klik **Create**.

### 4. Import `database.sql`
1. Di phpMyAdmin, pilih database `ruang_peradaban` yang baru dibuat.
2. Klik tab **Import** di bagian atas.
3. Klik tombol **Choose File** (Pilih File) dan pilih file:
   ```
   C:\xampp\htdocs\Ruang Peradaban\database.sql
   ```
4. Gulir ke bawah lalu klik tombol **Import** (Kirim).
5. Tunggu hingga muncul pesan hijau sukses. Database sudah terisi dengan 13 tabel dan seluruh seed data awal (soal, level, lencana, pengaturan, dan akun admin).

*Catatan (Alternatif via Terminal/Command Prompt):*
```bash
cd C:\xampp\mysql\bin
mysql -u root < "C:\xampp\htdocs\Ruang Peradaban\database.sql"
```

### 5. Mengatur Koneksi Database
Buka file `config/database.php` jika Anda menggunakan konfigurasi non-default (misalnya MySQL Anda memiliki password):
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'ruang_peradaban');
define('DB_USER', 'root');
define('DB_PASS', ''); // Isi password jika MySQL Anda menggunakan password
```

---

## 🌐 ALAMAT URL WEBSITE

| Halaman | Alamat URL | Keterangan |
| :--- | :--- | :--- |
| **Halaman Sambutan (Frontend)** | [http://localhost/Ruang%20Peradaban/](http://localhost/Ruang%20Peradaban/) | Masukkan nama anak & avatar |
| **Arena Bermain Anak (Home)** | [http://localhost/Ruang%20Peradaban/home.php](http://localhost/Ruang%20Peradaban/home.php) | Dashboard pilihan game & bintang |
| **Login Admin** | [http://localhost/Ruang%20Peradaban/admin/login.php](http://localhost/Ruang%20Peradaban/admin/login.php) | Portal masuk pengajar / administrator |
| **Dashboard Admin** | [http://localhost/Ruang%20Peradaban/admin/dashboard.php](http://localhost/Ruang%20Peradaban/admin/dashboard.php) | Statistik & grafik |

---

## 🔑 AKUN ADMINISTRATOR DEFAULT

- **Username**: `admin`
- **Password**: `admin123`

*(Kata sandi dapat diubah kapan saja melalui menu **Pengaturan** di dashboard admin).*

---

## 📖 CARA PENGGUNAAN FITUR ADMIN

### 1. Cara Menambahkan Soal Baru
1. Login ke panel Admin lalu klik menu **Kelola Soal** &rarr; **Tambah Soal Baru**.
2. Pilih **Jenis Permainan** (Tebak Kata, Menghitung, atau Tebak Gambar).
3. Pilih **Level Permainan** (Level 1 sampai 5).
4. Form otomatis menyesuaikan dengan jenis permainan:
   - **Tebak Kata**: Isi kata lengkap (misal `BATU`), kata dengan slot kosong (misal `B_TU`), pilihan huruf (misal `A, O, I, U`), huruf jawaban benar (`A`), dan upload gambar ilustrasi objek.
   - **Menghitung**: Isi jenis objek (misal `Apel Merah`), jumlah objek (misal `5`), pilihan angka (misal `3, 4, 5, 6`), dan upload gambar kumpulan objek.
   - **Tebak Gambar**: Isi pertanyaan (misal `Manakah gambar KUCING?`), isi 4 label gambar beserta file gambarnya, lalu tentukan label jawaban yang benar.
5. Masukkan teks **Penjelasan Edukasi** ramah anak.
6. Klik tombol **Simpan Soal ke Database**.

### 2. Cara Mengunggah & Mengelola Gambar
1. Di sidebar admin, pilih menu **Kelola Gambar**.
2. Klik tombol **Unggah Gambar Baru**.
3. Masukkan nama gambar, pilih kategori (`Soal & Objek`, `Pilihan Jawaban`, atau `Umum`), dan pilih file gambar (JPG, PNG, WEBP, atau SVG maksimal 3MB).
4. Klik **Unggah Sekarang**.
5. Pada galeri, Anda dapat mengklik tombol **Salin Path** untuk menggunakan path gambar tersebut pada form pembuatan soal.

### 3. Cara Mengelola Level & Batas Kelulusan
1. Di sidebar admin, klik menu **Kelola Level**.
2. Anda akan melihat 5 level untuk masing-masing permainan (Tebak Kata, Menghitung, Tebak Gambar).
3. Klik tombol **Edit** pada level yang ingin disesuaikan.
4. Anda dapat mengubah:
   - Nama & deskripsi level.
   - Jumlah target soal per sesi (default 20).
   - Minimal jawaban benar agar lulus (default 15).
   - Status level (Aktif / Nonaktif).
5. Klik **Simpan Level**.

### 4. Cara Melihat & Mengunduh Laporan Hasil Permainan
1. Klik menu **Hasil Permainan**.
2. Anda dapat memfilter hasil berdasarkan nama pemain, jenis game, level, status lulus/belum lulus, atau rentang tanggal.
3. Klik tombol **Rincian Jawaban** pada sesi mana saja untuk memeriksa jawaban pemain nomor demi nomor (jawaban anak vs jawaban benar).
4. Klik tombol **Export Laporan ke Excel / CSV** untuk mengunduh laporan berformat CSV yang kompatibel langsung dengan Microsoft Excel.

---

## 📁 STRUKTUR DIREKTORI PROJECT

```text
Ruang Peradaban/
├── admin/                     # Dashboard & modul pengelolaan admin
│   ├── dashboard.php          # Statistik utama & grafik interaktif
│   ├── login.php              # Autentikasi admin aman (CSRF & bcrypt)
│   ├── logout.php             # Logout session admin
│   ├── games/                 # Kelola status & tema game
│   ├── images/                # Kelola galeri & upload gambar
│   ├── includes/              # Header & footer layout admin
│   ├── levels/                # Kelola 5 level per game & passing score
│   ├── players/               # Data anak, progres, & riwayat
│   ├── questions/             # Bank soal & CRUD dinamis
│   ├── results/               # Laporan hasil & export CSV
│   └── settings/              # Konfigurasi sistem & ganti password
├── api/                       # RESTful JSON endpoint
│   ├── answers.php            # Validasi & pencatatan jawaban anak
│   ├── player.php             # Registrasi device & profil anak
│   ├── progress.php           # Evaluasi kelulusan level & bintang
│   └── questions.php          # Acak soal & inisialisasi sesi
├── assets/                    # Aset statis website
│   ├── css/
│   │   └── style.css          # Tema ceria anak (Green, Yellow, Pastel)
│   ├── img/                   # Logo utama & ilustrasi vektor
│   │   ├── avatars/           # Karakter anak (Bear, Cat, Panda, dll.)
│   │   ├── choices/           # Gambar pilihan soal tebak gambar
│   │   ├── questions/         # Gambar soal & objek berhitung
│   │   └── logo.png           # Logo utama Ruang Peradaban
│   └── js/
│       ├── audio.js           # Web Audio API synthesizer
│       ├── confetti.js        # Animasi confetti kemenangan
│       ├── game_engine.js     # Engine permainan & state flow
│       └── player.js          # Pengelola device token & local profile
├── config/                    # Konfigurasi database & app
│   ├── app.php                # Base URL dinamis & paths
│   └── database.php           # PDO connection instance
├── games/                     # Halaman frontend 3 permainan
│   ├── menghitung.php         # Game 2: Menghitung Objek
│   ├── tebak-gambar.php       # Game 3: Tebak Gambar
│   └── tebak-kata.php         # Game 1: Tebak Kata
├── includes/                  # Template frontend anak
│   ├── auth.php               # Guard helper autentikasi admin
│   ├── footer.php             # Footer ceria & scripts
│   ├── functions.php          # Global helpers, sanitasi, achievements
│   └── header.php             # Navbar, logo, & audio controller
├── uploads/                   # Folder file upload tersimpan
│   ├── choices/
│   ├── images/
│   └── questions/
├── database.sql               # Skema database & seed data lengkap
├── home.php                   # Arena bermain & dashboard anak
├── index.php                  # Halaman sambutan awal
├── README.md                  # Dokumentasi lengkap sistem
└── result.php                 # Halaman hasil kelulusan level
```

---

## 🔒 KEAMANAN SISTEM
- Seluruh interaksi database menggunakan **PDO Prepared Statements** untuk mencegah SQL Injection.
- Autentikasi admin diamankan dengan **bcrypt (`password_hash`)** dan **CSRF Token** pada setiap form perubahan data.
- Output teks selalu disanitasi menggunakan `htmlspecialchars()`.
- Validasi unggahan berkas gambar memeriksa ekstensi, MIME type asli dengan `finfo`, batas ukuran berkas (3MB), dan menggunakan penamaan file acak yang aman.
- Endpoint API permainan memvalidasi jawaban di sisi server (backend) sehingga jawaban benar tidak dapat diintip melalui inspect element browser.

---

*Selamat belajar dan bermain di **Ruang Peradaban**!* 🚀✨
