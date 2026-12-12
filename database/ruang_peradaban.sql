-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 07:24 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ruang_peradaban`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `condition_type` varchar(50) NOT NULL,
  `condition_value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `achievements`
--

INSERT INTO `achievements` (`id`, `name`, `description`, `icon`, `condition_type`, `condition_value`) VALUES
(1, 'Bintang Pertama', 'Kamu berhasil mendapatkan bintang pertamamu!', 'fa-star', 'first_star', 1),
(2, 'Juara Level 1', 'Berhasil lulus dan menyelesaikan Level 1 pada permainan apa saja!', 'fa-trophy', 'pass_level_1', 1),
(3, 'Penjawab Cerdas', 'Menjawab 10 soal dengan benar!', 'fa-brain', 'correct_10', 10),
(4, 'Penjelajah Hebat', 'Mencoba dan memainkan ketiga permainan yang ada!', 'fa-compass', 'play_all_games', 3),
(5, 'Kolektor Bintang', 'Mengumpulkan total 15 bintang di Ruang Peradaban!', 'fa-award', 'total_stars_15', 15),
(6, 'Juara Sejati', 'Menyelesaikan Level 5 dengan skor sempurna!', 'fa-crown', 'perfect_level_5', 1);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT 'Administrator',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `created_at`) VALUES
(1, 'admin', '$2y$10$0A5zSQDWeDZdgsOAMiXelOVhWSRQkknPSi6CjFuW4Kxz6mhdSqf4m', 'Administrator Ruang Peradaban', '2026-11-25 18:38:32');

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` int(11) NOT NULL,
  `device_token_hash` varchar(64) NOT NULL,
  `device_code` varchar(20) DEFAULT NULL,
  `player_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('active','reset') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `last_seen` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`id`, `device_token_hash`, `device_code`, `player_id`, `ip_address`, `user_agent`, `status`, `created_at`, `last_seen`) VALUES
(4, 'aae84572d0a074dba0f1de91d55562197f1c52957f92263376efd1c4f2389ed6', 'DEVICE004', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'active', '2026-11-27 09:59:21', '2026-11-29 13:23:18');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `badge_color` varchar(20) DEFAULT '#28a745',
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `slug`, `description`, `image`, `badge_color`, `status`) VALUES
(1, 'Tebak Kata', 'tebak-kata', 'Lengkapi huruf yang hilang sesuai dengan gambar yang tampil! Sangat seru untuk mengenal kosa kata.', 'assets/img/game_word.png', '#198754', 'active'),
(2, 'Menghitung', 'menghitung', 'Hitung jumlah objek lucu di layar dan pilih angka yang tepat! Melatih kecerdasan berhitung anak.', 'assets/img/game_math.png', '#FF9800', 'active'),
(3, 'Tebak Gambar', 'tebak-gambar', 'Pilih salah satu dari 4 gambar yang sesuai dengan pertanyaan! Mengasah ketelitian dan pengetahuan visual.', 'assets/img/game_picture.png', '#2196F3', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `game_sessions`
--

CREATE TABLE `game_sessions` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `attempt_number` int(11) DEFAULT 1,
  `total_questions` int(11) DEFAULT 20,
  `current_question_index` int(11) NOT NULL DEFAULT 0,
  `questions_order` text DEFAULT NULL,
  `correct_answers` int(11) DEFAULT 0,
  `wrong_answers` int(11) DEFAULT 0,
  `score` int(11) DEFAULT 0,
  `stars` int(11) DEFAULT 0,
  `is_passed` tinyint(1) DEFAULT 0,
  `started_at` datetime DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  `last_played_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('in_progress','completed','abandoned') DEFAULT 'in_progress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `category` varchar(50) DEFAULT 'general',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `name`, `file_path`, `category`, `created_at`) VALUES
(1, 'Batu', 'assets/img/questions/batu.svg', 'questions', '2026-11-25 19:10:25'),
(2, 'Buku', 'assets/img/questions/buku.svg', 'questions', '2026-11-25 19:10:25'),
(3, 'Bola', 'assets/img/questions/bola.svg', 'questions', '2026-11-25 19:10:25'),
(4, 'Apel', 'assets/img/questions/apel.svg', 'questions', '2026-11-25 19:10:25'),
(5, 'Ikan', 'assets/img/questions/ikan.svg', 'questions', '2026-11-25 19:10:25'),
(6, 'Rusa', 'assets/img/questions/rusa.svg', 'questions', '2026-11-25 19:10:25'),
(7, 'Kuda', 'assets/img/questions/kuda.svg', 'questions', '2026-11-25 19:10:25'),
(8, 'Ayam', 'assets/img/questions/ayam.svg', 'questions', '2026-11-25 19:10:25'),
(9, 'Meja', 'assets/img/questions/meja.svg', 'questions', '2026-11-25 19:10:25'),
(10, 'Topi', 'assets/img/questions/topi.svg', 'questions', '2026-11-25 19:10:25'),
(11, 'Sapu', 'assets/img/questions/sapu.svg', 'questions', '2026-11-25 19:10:26'),
(12, 'Kaki', 'assets/img/questions/kaki.svg', 'questions', '2026-11-25 19:10:26'),
(13, 'Mata', 'assets/img/questions/mata.svg', 'questions', '2026-11-25 19:10:26'),
(14, 'Gigi', 'assets/img/questions/gigi.svg', 'questions', '2026-11-25 19:10:26'),
(15, 'Susu', 'assets/img/questions/susu.svg', 'questions', '2026-11-25 19:10:26'),
(16, 'Roti', 'assets/img/questions/roti.svg', 'questions', '2026-11-25 19:10:26'),
(17, 'Tali', 'assets/img/questions/tali.svg', 'questions', '2026-11-25 19:10:26'),
(18, 'Labu', 'assets/img/questions/labu.svg', 'questions', '2026-11-25 19:10:26'),
(19, 'Daun', 'assets/img/questions/daun.svg', 'questions', '2026-11-25 19:10:26'),
(20, 'Padi', 'assets/img/questions/padi.svg', 'questions', '2026-11-25 19:10:26'),
(21, 'Count Apple 1', 'assets/img/questions/count_apple_1.svg', 'questions', '2026-11-25 19:10:26'),
(22, 'Count Star 2', 'assets/img/questions/count_star_2.svg', 'questions', '2026-11-25 19:10:26'),
(23, 'Count Orange 3', 'assets/img/questions/count_orange_3.svg', 'questions', '2026-11-25 19:10:26'),
(24, 'Count Ball 4', 'assets/img/questions/count_ball_4.svg', 'questions', '2026-11-25 19:10:26'),
(25, 'Count Banana 5', 'assets/img/questions/count_banana_5.svg', 'questions', '2026-11-25 19:10:26'),
(26, 'Count Fish 2', 'assets/img/questions/count_fish_2.svg', 'questions', '2026-11-25 19:10:26'),
(27, 'Count Candy 3', 'assets/img/questions/count_candy_3.svg', 'questions', '2026-11-25 19:10:26'),
(28, 'Count Balloon 4', 'assets/img/questions/count_balloon_4.svg', 'questions', '2026-11-25 19:10:26'),
(29, 'Count Flower 5', 'assets/img/questions/count_flower_5.svg', 'questions', '2026-11-25 19:10:26'),
(30, 'Count Car 1', 'assets/img/questions/count_car_1.svg', 'questions', '2026-11-25 19:10:26'),
(31, 'Count Strawberry 3', 'assets/img/questions/count_strawberry_3.svg', 'questions', '2026-11-25 19:10:26'),
(32, 'Count Hat 4', 'assets/img/questions/count_hat_4.svg', 'questions', '2026-11-25 19:10:26'),
(33, 'Count Book 2', 'assets/img/questions/count_book_2.svg', 'questions', '2026-11-25 19:10:26'),
(34, 'Count Bird 5', 'assets/img/questions/count_bird_5.svg', 'questions', '2026-11-25 19:10:26'),
(35, 'Count Butterfly 3', 'assets/img/questions/count_butterfly_3.svg', 'questions', '2026-11-25 19:10:26'),
(36, 'Count Carrot 4', 'assets/img/questions/count_carrot_4.svg', 'questions', '2026-11-25 19:10:26'),
(37, 'Count Turtle 1', 'assets/img/questions/count_turtle_1.svg', 'questions', '2026-11-25 19:10:26'),
(38, 'Count Donut 5', 'assets/img/questions/count_donut_5.svg', 'questions', '2026-11-25 19:10:26'),
(39, 'Count Chick 2', 'assets/img/questions/count_chick_2.svg', 'questions', '2026-11-25 19:10:26'),
(40, 'Count Pencil 4', 'assets/img/questions/count_pencil_4.svg', 'questions', '2026-11-25 19:10:26'),
(41, 'Count Candy 6', 'assets/img/questions/count_candy_6.svg', 'questions', '2026-11-25 19:10:26'),
(42, 'Count Star 7', 'assets/img/questions/count_star_7.svg', 'questions', '2026-11-25 19:10:26'),
(43, 'Count Orange 8', 'assets/img/questions/count_orange_8.svg', 'questions', '2026-11-25 19:10:26'),
(44, 'Count Apple 5', 'assets/img/questions/count_apple_5.svg', 'questions', '2026-11-25 19:10:26'),
(45, 'Count Star 8', 'assets/img/questions/count_star_8.svg', 'questions', '2026-11-25 19:10:26'),
(46, 'Count Balloon 10', 'assets/img/questions/count_balloon_10.svg', 'questions', '2026-11-25 19:10:26'),
(47, 'Pilihan Kucing', 'assets/img/choices/kucing.svg', 'choices', '2026-11-25 19:10:26'),
(48, 'Pilihan Anjing', 'assets/img/choices/anjing.svg', 'choices', '2026-11-25 19:10:26'),
(49, 'Pilihan Kelinci', 'assets/img/choices/kelinci.svg', 'choices', '2026-11-25 19:10:26'),
(50, 'Pilihan Ayam', 'assets/img/choices/ayam.svg', 'choices', '2026-11-25 19:10:26'),
(51, 'Pilihan Kuda', 'assets/img/choices/kuda.svg', 'choices', '2026-11-25 19:10:26'),
(53, 'Pilihan Bebek', 'assets/img/choices/bebek.svg', 'choices', '2026-11-25 19:10:26'),
(54, 'Pilihan Sapi', 'assets/img/choices/sapi.svg', 'choices', '2026-11-25 19:10:26'),
(55, 'Pilihan Jerapah', 'assets/img/choices/jerapah.svg', 'choices', '2026-11-25 19:10:26'),
(56, 'Pilihan Singa', 'assets/img/choices/singa.svg', 'choices', '2026-11-25 19:10:26'),
(57, 'Pilihan Gajah', 'assets/img/choices/gajah.svg', 'choices', '2026-11-25 19:10:26'),
(58, 'Pilihan Monyet', 'assets/img/choices/monyet.svg', 'choices', '2026-11-25 19:10:26'),
(60, 'Pilihan Zebra', 'assets/img/choices/zebra.svg', 'choices', '2026-11-25 19:10:26'),
(62, 'Pilihan Rusa', 'assets/img/choices/rusa.svg', 'choices', '2026-11-25 19:10:26'),
(66, 'Pilihan Beruang', 'assets/img/choices/beruang.svg', 'choices', '2026-11-25 19:10:26'),
(71, 'Pilihan Burung', 'assets/img/choices/burung.svg', 'choices', '2026-11-25 19:10:26'),
(72, 'Pilihan Ikan', 'assets/img/choices/ikan.svg', 'choices', '2026-11-25 19:10:26'),
(73, 'Pilihan Kupu-kupu', 'assets/img/choices/kupu.svg', 'choices', '2026-11-25 19:10:26'),
(76, 'Pilihan Kambing', 'assets/img/choices/kambing.svg', 'choices', '2026-11-25 19:10:26'),
(105, 'Pilihan Lebah', 'assets/img/choices/lebah.svg', 'choices', '2026-11-25 19:10:26'),
(119, 'Pilihan Kura-kura', 'assets/img/choices/kurakura.svg', 'choices', '2026-11-25 19:10:26'),
(125, 'Pilihan Pinguin', 'assets/img/choices/pinguin.svg', 'choices', '2026-11-25 19:10:26'),
(127, 'Pilihan Apel', 'assets/img/choices/apel.svg', 'choices', '2026-11-25 19:10:26'),
(128, 'Pilihan Pisang', 'assets/img/choices/pisang.svg', 'choices', '2026-11-25 19:10:26'),
(129, 'Pilihan Jeruk', 'assets/img/choices/jeruk.svg', 'choices', '2026-11-25 19:10:26'),
(130, 'Pilihan Anggur', 'assets/img/choices/anggur.svg', 'choices', '2026-11-25 19:10:26'),
(134, 'Pilihan Semangka', 'assets/img/choices/semangka.svg', 'choices', '2026-11-25 19:10:26'),
(135, 'Pilihan Mobil', 'assets/img/choices/mobil.svg', 'choices', '2026-11-25 19:10:26'),
(136, 'Pilihan Pesawat', 'assets/img/choices/pesawat.svg', 'choices', '2026-11-25 19:10:26'),
(137, 'Pilihan Kapal', 'assets/img/choices/kapal.svg', 'choices', '2026-11-25 19:10:26'),
(138, 'Pilihan Sepeda', 'assets/img/choices/sepeda.svg', 'choices', '2026-11-25 19:10:26'),
(139, 'Pilihan Lingkaran', 'assets/img/choices/lingkaran.svg', 'choices', '2026-11-25 19:10:26'),
(140, 'Pilihan Segitiga', 'assets/img/choices/segitiga.svg', 'choices', '2026-11-25 19:10:26'),
(141, 'Pilihan Kotak', 'assets/img/choices/kotak.svg', 'choices', '2026-11-25 19:10:26'),
(142, 'Pilihan Bintang', 'assets/img/choices/bintang.svg', 'choices', '2026-11-25 19:10:26'),
(143, 'Pilihan Pensil', 'assets/img/choices/pensil.svg', 'choices', '2026-11-25 19:10:26'),
(144, 'Pilihan Buku', 'assets/img/choices/buku.svg', 'choices', '2026-11-25 19:10:26'),
(145, 'Pilihan Penggaris', 'assets/img/choices/penggaris.svg', 'choices', '2026-11-25 19:10:26'),
(146, 'Pilihan Tas', 'assets/img/choices/tas.svg', 'choices', '2026-11-25 19:10:26'),
(230, 'Karakter Bear', 'assets/img/avatars/bear.svg', 'avatars', '2026-11-25 19:10:26'),
(231, 'Karakter Cat', 'assets/img/avatars/cat.svg', 'avatars', '2026-11-25 19:10:26'),
(232, 'Karakter Lion', 'assets/img/avatars/lion.svg', 'avatars', '2026-11-25 19:10:26'),
(233, 'Karakter Panda', 'assets/img/avatars/panda.svg', 'avatars', '2026-11-25 19:10:26'),
(234, 'Karakter Rabbit', 'assets/img/avatars/rabbit.svg', 'avatars', '2026-11-25 19:10:26'),
(235, 'Karakter Star', 'assets/img/avatars/star.svg', 'avatars', '2026-11-25 19:10:26'),
(1653, 'Pensil', 'assets/img/questions/pensil.svg', 'questions', '2026-11-25 20:27:02'),
(1654, 'Kursi', 'assets/img/questions/kursi.svg', 'questions', '2026-11-25 20:27:02'),
(1655, 'Tas', 'assets/img/questions/tas.svg', 'questions', '2026-11-25 20:27:02'),
(1656, 'Singa', 'assets/img/questions/singa.svg', 'questions', '2026-11-25 20:27:02'),
(1657, 'Mangga', 'assets/img/questions/mangga.svg', 'questions', '2026-11-25 20:27:02'),
(1658, 'Bintang', 'assets/img/questions/bintang.svg', 'questions', '2026-11-25 20:27:02'),
(1959, 'Jam', 'assets/img/questions/jam.svg', 'questions', '2026-11-25 21:02:40'),
(1960, 'Pintu', 'assets/img/questions/pintu.svg', 'questions', '2026-11-25 21:02:40'),
(1961, 'Sepatu', 'assets/img/questions/sepatu.svg', 'questions', '2026-11-25 21:02:40'),
(1962, 'Sendok', 'assets/img/questions/sendok.svg', 'questions', '2026-11-25 21:02:40'),
(1963, 'Garpu', 'assets/img/questions/garpu.svg', 'questions', '2026-11-25 21:02:40'),
(1964, 'Piring', 'assets/img/questions/piring.svg', 'questions', '2026-11-25 21:02:40'),
(1965, 'Gelas', 'assets/img/questions/gelas.svg', 'questions', '2026-11-25 21:02:40'),
(1966, 'Lampu', 'assets/img/questions/lampu.svg', 'questions', '2026-11-25 21:02:40'),
(1967, 'Rumah', 'assets/img/questions/rumah.svg', 'questions', '2026-11-25 21:02:40'),
(1968, 'Kasur', 'assets/img/questions/kasur.svg', 'questions', '2026-11-25 21:02:40'),
(1969, 'Sabun', 'assets/img/questions/sabun.svg', 'questions', '2026-11-25 21:02:40'),
(1970, 'Handuk', 'assets/img/questions/handuk.svg', 'questions', '2026-11-25 21:02:40'),
(1971, 'Kipas', 'assets/img/questions/kipas.svg', 'questions', '2026-11-25 21:02:40'),
(1972, 'Sisir', 'assets/img/questions/sisir.svg', 'questions', '2026-11-25 21:02:40'),
(1973, 'Ember', 'assets/img/questions/ember.svg', 'questions', '2026-11-25 21:02:40'),
(1974, 'Payung', 'assets/img/questions/payung.svg', 'questions', '2026-11-25 21:02:40'),
(1975, 'Botol', 'assets/img/questions/botol.svg', 'questions', '2026-11-25 21:02:40'),
(1983, 'Pisang', 'assets/img/questions/pisang.svg', 'questions', '2026-11-25 21:02:40'),
(1984, 'Jeruk', 'assets/img/questions/jeruk.svg', 'questions', '2026-11-25 21:02:40'),
(1985, 'Anggur', 'assets/img/questions/anggur.svg', 'questions', '2026-11-25 21:02:40'),
(1986, 'Nanas', 'assets/img/questions/nanas.svg', 'questions', '2026-11-25 21:02:40'),
(1987, 'Melon', 'assets/img/questions/melon.svg', 'questions', '2026-11-25 21:02:40'),
(1988, 'Pepaya', 'assets/img/questions/pepaya.svg', 'questions', '2026-11-25 21:02:40'),
(1989, 'Semangka', 'assets/img/questions/semangka.svg', 'questions', '2026-11-25 21:02:40'),
(1990, 'Stroberi', 'assets/img/questions/stroberi.svg', 'questions', '2026-11-25 21:02:40'),
(1995, 'Pelangi', 'assets/img/questions/pelangi.svg', 'questions', '2026-11-25 21:02:40'),
(1996, 'Hati', 'assets/img/questions/hati.svg', 'questions', '2026-11-25 21:02:40'),
(1997, 'Bunga', 'assets/img/questions/bunga.svg', 'questions', '2026-11-25 21:02:40'),
(1998, 'Guru', 'assets/img/questions/guru.svg', 'questions', '2026-11-25 21:02:40'),
(1999, 'Komputer', 'assets/img/questions/komputer.svg', 'questions', '2026-11-25 21:02:40'),
(2000, 'Matahari', 'assets/img/questions/matahari.svg', 'questions', '2026-11-25 21:02:40'),
(2001, 'Bulan', 'assets/img/questions/bulan.svg', 'questions', '2026-11-25 21:02:40'),
(2002, 'Roket', 'assets/img/questions/roket.svg', 'questions', '2026-11-25 21:02:40'),
(2003, 'Kapal', 'assets/img/questions/kapal.svg', 'questions', '2026-11-25 21:02:40'),
(2004, 'Gunung', 'assets/img/questions/gunung.svg', 'questions', '2026-11-25 21:02:40'),
(2005, 'Pohon', 'assets/img/questions/pohon.svg', 'questions', '2026-11-25 21:02:40'),
(2006, 'Perahu', 'assets/img/questions/perahu.svg', 'questions', '2026-11-25 21:02:40'),
(2007, 'Bendera', 'assets/img/questions/bendera.svg', 'questions', '2026-11-25 21:02:41'),
(2008, 'Garuda', 'assets/img/questions/garuda.svg', 'questions', '2026-11-25 21:02:41'),
(2009, 'Robot', 'assets/img/questions/robot.svg', 'questions', '2026-11-25 21:02:41'),
(2010, 'Kereta', 'assets/img/questions/kereta.svg', 'questions', '2026-11-25 21:02:41'),
(2011, 'Pesawat', 'assets/img/questions/pesawat.svg', 'questions', '2026-11-25 21:02:41'),
(2012, 'Sepeda', 'assets/img/questions/sepeda.svg', 'questions', '2026-11-25 21:02:41'),
(2013, 'Mobil', 'assets/img/questions/mobil.svg', 'questions', '2026-11-25 21:02:41'),
(2014, 'Count Apple 6', 'assets/img/questions/count_apple_6.svg', 'questions', '2026-11-25 21:02:41'),
(2015, 'Count Ball 6', 'assets/img/questions/count_ball_6.svg', 'questions', '2026-11-25 21:02:41'),
(2016, 'Count Flower 7', 'assets/img/questions/count_flower_7.svg', 'questions', '2026-11-25 21:02:41'),
(2017, 'Count Balloon 7', 'assets/img/questions/count_balloon_7.svg', 'questions', '2026-11-25 21:02:41'),
(2018, 'Count Candy 8', 'assets/img/questions/count_candy_8.svg', 'questions', '2026-11-25 21:02:41'),
(2019, 'Count Apple 8', 'assets/img/questions/count_apple_8.svg', 'questions', '2026-11-25 21:02:41'),
(2020, 'Count Star 9', 'assets/img/questions/count_star_9.svg', 'questions', '2026-11-25 21:02:41'),
(2021, 'Count Apple 9', 'assets/img/questions/count_apple_9.svg', 'questions', '2026-11-25 21:02:41'),
(2022, 'Count Orange 9', 'assets/img/questions/count_orange_9.svg', 'questions', '2026-11-25 21:02:41'),
(2023, 'Count Candy 9', 'assets/img/questions/count_candy_9.svg', 'questions', '2026-11-25 21:02:41'),
(2024, 'Count Star 10', 'assets/img/questions/count_star_10.svg', 'questions', '2026-11-25 21:02:41'),
(2025, 'Count Flower 10', 'assets/img/questions/count_flower_10.svg', 'questions', '2026-11-25 21:02:41'),
(2026, 'Count Apple 10', 'assets/img/questions/count_apple_10.svg', 'questions', '2026-11-25 21:02:41'),
(2027, 'Add 2 1 Apel', 'assets/img/questions/add_2_1_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2028, 'Add 2 2 Bintang', 'assets/img/questions/add_2_2_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2029, 'Add 3 1 Jeruk', 'assets/img/questions/add_3_1_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2030, 'Add 3 3 Bunga', 'assets/img/questions/add_3_3_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2031, 'Add 4 2 Balon', 'assets/img/questions/add_4_2_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2032, 'Add 4 3 Permen', 'assets/img/questions/add_4_3_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2033, 'Add 5 2 Bintang', 'assets/img/questions/add_5_2_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2034, 'Add 4 4 Apel', 'assets/img/questions/add_4_4_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2035, 'Add 5 3 Jeruk', 'assets/img/questions/add_5_3_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2036, 'Add 5 4 Balon', 'assets/img/questions/add_5_4_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2037, 'Add 6 3 Bunga', 'assets/img/questions/add_6_3_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2038, 'Add 5 5 Permen', 'assets/img/questions/add_5_5_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2039, 'Add 6 4 Bintang', 'assets/img/questions/add_6_4_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2040, 'Add 7 4 Apel', 'assets/img/questions/add_7_4_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2041, 'Add 6 6 Jeruk', 'assets/img/questions/add_6_6_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2042, 'Add 8 4 Bunga', 'assets/img/questions/add_8_4_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2043, 'Add 7 6 Balon', 'assets/img/questions/add_7_6_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2044, 'Add 8 6 Permen', 'assets/img/questions/add_8_6_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2045, 'Add 9 6 Bintang', 'assets/img/questions/add_9_6_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2046, 'Add 7 5 Apel', 'assets/img/questions/add_7_5_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2047, 'Add 8 5 Jeruk', 'assets/img/questions/add_8_5_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2048, 'Add 9 4 Bintang', 'assets/img/questions/add_9_4_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2049, 'Add 8 6 Bunga', 'assets/img/questions/add_8_6_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2050, 'Add 10 4 Balon', 'assets/img/questions/add_10_4_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2051, 'Add 9 6 Permen', 'assets/img/questions/add_9_6_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2052, 'Add 10 5 Apel', 'assets/img/questions/add_10_5_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2053, 'Add 8 8 Jeruk', 'assets/img/questions/add_8_8_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2054, 'Add 9 7 Bintang', 'assets/img/questions/add_9_7_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2055, 'Add 10 6 Bunga', 'assets/img/questions/add_10_6_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2056, 'Add 9 8 Balon', 'assets/img/questions/add_9_8_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2057, 'Add 10 7 Permen', 'assets/img/questions/add_10_7_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2058, 'Add 9 9 Apel', 'assets/img/questions/add_9_9_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2059, 'Add 10 8 Jeruk', 'assets/img/questions/add_10_8_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2060, 'Add 11 7 Bintang', 'assets/img/questions/add_11_7_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2061, 'Add 10 9 Bunga', 'assets/img/questions/add_10_9_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2062, 'Add 12 7 Balon', 'assets/img/questions/add_12_7_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2063, 'Add 10 10 Permen', 'assets/img/questions/add_10_10_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2064, 'Add 12 8 Apel', 'assets/img/questions/add_12_8_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2065, 'Add 11 10 Bintang', 'assets/img/questions/add_11_10_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2066, 'Add 12 10 Apel', 'assets/img/questions/add_12_10_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2067, 'Add 15 7 Jeruk', 'assets/img/questions/add_15_7_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2068, 'Add 14 9 Bunga', 'assets/img/questions/add_14_9_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2069, 'Add 15 8 Balon', 'assets/img/questions/add_15_8_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2070, 'Add 16 8 Permen', 'assets/img/questions/add_16_8_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2071, 'Add 12 12 Apel', 'assets/img/questions/add_12_12_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2072, 'Add 15 10 Jeruk', 'assets/img/questions/add_15_10_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2073, 'Add 20 5 Bintang', 'assets/img/questions/add_20_5_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2074, 'Add 16 10 Bunga', 'assets/img/questions/add_16_10_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2075, 'Add 18 8 Balon', 'assets/img/questions/add_18_8_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2076, 'Add 17 10 Permen', 'assets/img/questions/add_17_10_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2077, 'Add 20 7 Apel', 'assets/img/questions/add_20_7_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2078, 'Add 18 10 Jeruk', 'assets/img/questions/add_18_10_jeruk.svg', 'questions', '2026-11-25 21:02:41'),
(2079, 'Add 20 8 Bintang', 'assets/img/questions/add_20_8_bintang.svg', 'questions', '2026-11-25 21:02:41'),
(2080, 'Add 19 10 Bunga', 'assets/img/questions/add_19_10_bunga.svg', 'questions', '2026-11-25 21:02:41'),
(2081, 'Add 20 9 Balon', 'assets/img/questions/add_20_9_balon.svg', 'questions', '2026-11-25 21:02:41'),
(2082, 'Add 15 15 Permen', 'assets/img/questions/add_15_15_permen.svg', 'questions', '2026-11-25 21:02:41'),
(2083, 'Add 20 10 Apel', 'assets/img/questions/add_20_10_apel.svg', 'questions', '2026-11-25 21:02:41'),
(2191, 'Pilihan Nanas', 'assets/img/choices/nanas.svg', 'choices', '2026-11-25 21:02:41'),
(2193, 'Pilihan Melon', 'assets/img/choices/melon.svg', 'choices', '2026-11-25 21:02:41'),
(2196, 'Pilihan Stroberi', 'assets/img/choices/stroberi.svg', 'choices', '2026-11-25 21:02:41'),
(2197, 'Pilihan Ceri', 'assets/img/choices/ceri.svg', 'choices', '2026-11-25 21:02:41'),
(2201, 'Pilihan Durian', 'assets/img/choices/durian.svg', 'choices', '2026-11-25 21:02:41'),
(2203, 'Pilihan Pepaya', 'assets/img/choices/pepaya.svg', 'choices', '2026-11-25 21:02:41'),
(2209, 'Pilihan Mangga', 'assets/img/choices/mangga.svg', 'choices', '2026-11-25 21:02:41'),
(2215, 'Pilihan Alpukat', 'assets/img/choices/alpukat.svg', 'choices', '2026-11-25 21:02:41'),
(2217, 'Pilihan Wortel', 'assets/img/choices/wortel.svg', 'choices', '2026-11-25 21:02:41'),
(2218, 'Pilihan Tomat', 'assets/img/choices/tomat.svg', 'choices', '2026-11-25 21:02:41'),
(2219, 'Pilihan Jagung', 'assets/img/choices/jagung.svg', 'choices', '2026-11-25 21:02:41'),
(2222, 'Pilihan Cabai', 'assets/img/choices/cabai.svg', 'choices', '2026-11-25 21:02:41'),
(2246, 'Pilihan Kelapa', 'assets/img/choices/kelapa.svg', 'choices', '2026-11-25 21:02:41'),
(2252, 'Pilihan Lemon', 'assets/img/choices/lemon.svg', 'choices', '2026-11-25 21:02:41'),
(2257, 'Pilihan Helikopter', 'assets/img/choices/helikopter.svg', 'choices', '2026-11-25 21:02:41'),
(2261, 'Pilihan Perahu', 'assets/img/choices/perahu.svg', 'choices', '2026-11-25 21:02:41'),
(2265, 'Pilihan Motor', 'assets/img/choices/motor.svg', 'choices', '2026-11-25 21:02:41'),
(2266, 'Pilihan Skuter', 'assets/img/choices/skuter.svg', 'choices', '2026-11-25 21:02:41'),
(2267, 'Pilihan Becak', 'assets/img/choices/becak.svg', 'choices', '2026-11-25 21:02:41'),
(2268, 'Pilihan Kereta', 'assets/img/choices/kereta.svg', 'choices', '2026-11-25 21:02:41'),
(2269, 'Pilihan Bus', 'assets/img/choices/bus.svg', 'choices', '2026-11-25 21:02:41'),
(2271, 'Pilihan Truk', 'assets/img/choices/truk.svg', 'choices', '2026-11-25 21:02:41'),
(2274, 'Pilihan Taksi', 'assets/img/choices/taksi.svg', 'choices', '2026-11-25 21:02:42'),
(2278, 'Pilihan Traktor', 'assets/img/choices/traktor.svg', 'choices', '2026-11-25 21:02:42'),
(2286, 'Pilihan Roket', 'assets/img/choices/roket.svg', 'choices', '2026-11-25 21:02:42'),
(2298, 'Pilihan Bajaj', 'assets/img/choices/bajaj.svg', 'choices', '2026-11-25 21:02:42'),
(2304, 'Pilihan Ambulans', 'assets/img/choices/ambulans.svg', 'choices', '2026-11-25 21:02:42'),
(2341, 'Pilihan Hati', 'assets/img/choices/hati.svg', 'choices', '2026-11-25 21:02:42'),
(2348, 'Pilihan Jam', 'assets/img/choices/jam.svg', 'choices', '2026-11-25 21:02:42'),
(2349, 'Pilihan Lampu', 'assets/img/choices/lampu.svg', 'choices', '2026-11-25 21:02:42'),
(2350, 'Pilihan Cermin', 'assets/img/choices/cermin.svg', 'choices', '2026-11-25 21:02:42'),
(2351, 'Pilihan Kacamata', 'assets/img/choices/kacamata.svg', 'choices', '2026-11-25 21:02:42'),
(2354, 'Pilihan Pintu', 'assets/img/choices/pintu.svg', 'choices', '2026-11-25 21:02:42'),
(2355, 'Pilihan Kunci', 'assets/img/choices/kunci.svg', 'choices', '2026-11-25 21:02:42'),
(2369, 'Pilihan Sepatu', 'assets/img/choices/sepatu.svg', 'choices', '2026-11-25 21:02:42'),
(2370, 'Pilihan Payung', 'assets/img/choices/payung.svg', 'choices', '2026-11-25 21:02:42'),
(2387, 'Pilihan Sisir', 'assets/img/choices/sisir.svg', 'choices', '2026-11-25 21:02:42'),
(2388, 'Pilihan Gunting', 'assets/img/choices/gunting.svg', 'choices', '2026-11-25 21:02:42'),
(2400, 'Pilihan Ember', 'assets/img/choices/ember.svg', 'choices', '2026-11-25 21:02:42'),
(2416, 'Pilihan Gunung', 'assets/img/choices/gunung.svg', 'choices', '2026-11-25 21:02:42'),
(2417, 'Pilihan Pohon', 'assets/img/choices/pohon.svg', 'choices', '2026-11-25 21:02:42'),
(2418, 'Pilihan Rumah', 'assets/img/choices/rumah.svg', 'choices', '2026-11-25 21:02:42'),
(2419, 'Pilihan Pelangi', 'assets/img/choices/pelangi.svg', 'choices', '2026-11-25 21:02:42'),
(2421, 'Pilihan Matahari', 'assets/img/choices/matahari.svg', 'choices', '2026-11-25 21:02:42'),
(2422, 'Pilihan Bulan', 'assets/img/choices/bulan.svg', 'choices', '2026-11-25 21:02:42'),
(2432, 'Pilihan Bunga', 'assets/img/choices/bunga.svg', 'choices', '2026-11-25 21:02:42'),
(2443, 'Pilihan Komputer', 'assets/img/choices/komputer.svg', 'choices', '2026-11-25 21:02:42'),
(2445, 'Pilihan Robot', 'assets/img/choices/robot.svg', 'choices', '2026-11-25 21:02:42'),
(2452, 'Pilihan Bendera', 'assets/img/choices/bendera.svg', 'choices', '2026-11-25 21:02:42'),
(2453, 'Pilihan Garuda', 'assets/img/choices/garuda.svg', 'choices', '2026-11-25 21:02:42'),
(2456, 'Pilihan Guru', 'assets/img/choices/guru.svg', 'choices', '2026-11-25 21:02:42'),
(2457, 'Pilihan Dokter', 'assets/img/choices/dokter.svg', 'choices', '2026-11-25 21:02:42'),
(2458, 'Pilihan Polisi', 'assets/img/choices/polisi.svg', 'choices', '2026-11-25 21:02:42'),
(2459, 'Pilihan Koki', 'assets/img/choices/koki.svg', 'choices', '2026-11-25 21:02:42'),
(2463, 'Pilihan Pilot', 'assets/img/choices/pilot.svg', 'choices', '2026-11-25 21:02:42'),
(2465, 'Pilihan Tentara', 'assets/img/choices/tentara.svg', 'choices', '2026-11-25 21:02:42'),
(2469, 'Pilihan Pelaut', 'assets/img/choices/pelaut.svg', 'choices', '2026-11-25 21:02:42'),
(2474, 'Pilihan Petani', 'assets/img/choices/petani.svg', 'choices', '2026-11-25 21:02:42'),
(2541, 'Alpukat', 'assets/img/questions/alpukat.svg', 'questions', '2026-11-25 21:02:43'),
(2542, 'Ambulans', 'assets/img/questions/ambulans.svg', 'questions', '2026-11-25 21:02:43'),
(2545, 'Arsitek', 'assets/img/questions/arsitek.svg', 'questions', '2026-11-25 21:02:43'),
(2547, 'Bajaj', 'assets/img/questions/bajaj.svg', 'questions', '2026-11-25 21:02:43'),
(2549, 'Becak', 'assets/img/questions/becak.svg', 'questions', '2026-11-25 21:02:43'),
(2553, 'Bus', 'assets/img/questions/bus.svg', 'questions', '2026-11-25 21:02:43'),
(2554, 'Cabai', 'assets/img/questions/cabai.svg', 'questions', '2026-11-25 21:02:43'),
(2555, 'Ceri', 'assets/img/questions/ceri.svg', 'questions', '2026-11-25 21:02:43'),
(2556, 'Cermin', 'assets/img/questions/cermin.svg', 'questions', '2026-11-25 21:02:43'),
(2597, 'Dokter', 'assets/img/questions/dokter.svg', 'questions', '2026-11-25 21:02:43'),
(2598, 'Durian', 'assets/img/questions/durian.svg', 'questions', '2026-11-25 21:02:43'),
(2601, 'Gunting', 'assets/img/questions/gunting.svg', 'questions', '2026-11-25 21:02:43'),
(2604, 'Helikopter', 'assets/img/questions/helikopter.svg', 'questions', '2026-11-25 21:02:43'),
(2606, 'Jagung', 'assets/img/questions/jagung.svg', 'questions', '2026-11-25 21:02:43'),
(2608, 'Kacamata', 'assets/img/questions/kacamata.svg', 'questions', '2026-11-25 21:02:43'),
(2610, 'Kelapa', 'assets/img/questions/kelapa.svg', 'questions', '2026-11-25 21:02:43'),
(2611, 'Koki', 'assets/img/questions/koki.svg', 'questions', '2026-11-25 21:02:43'),
(2613, 'Kunci', 'assets/img/questions/kunci.svg', 'questions', '2026-11-25 21:02:43'),
(2616, 'Lemon', 'assets/img/questions/lemon.svg', 'questions', '2026-11-25 21:02:43'),
(2621, 'Motor', 'assets/img/questions/motor.svg', 'questions', '2026-11-25 21:02:43'),
(2624, 'Pelaut', 'assets/img/questions/pelaut.svg', 'questions', '2026-11-25 21:02:43'),
(2625, 'Pemadam', 'assets/img/questions/pemadam.svg', 'questions', '2026-11-25 21:02:43'),
(2629, 'Petani', 'assets/img/questions/petani.svg', 'questions', '2026-11-25 21:02:43'),
(2630, 'Pilot', 'assets/img/questions/pilot.svg', 'questions', '2026-11-25 21:02:43'),
(2632, 'Polisi', 'assets/img/questions/polisi.svg', 'questions', '2026-11-25 21:02:43'),
(2638, 'Skuter', 'assets/img/questions/skuter.svg', 'questions', '2026-11-25 21:02:43'),
(2641, 'Taksi', 'assets/img/questions/taksi.svg', 'questions', '2026-11-25 21:02:43'),
(2644, 'Tentara', 'assets/img/questions/tentara.svg', 'questions', '2026-11-25 21:02:43'),
(2645, 'Tomat', 'assets/img/questions/tomat.svg', 'questions', '2026-11-25 21:02:43'),
(2647, 'Traktor', 'assets/img/questions/traktor.svg', 'questions', '2026-11-25 21:02:43'),
(2648, 'Truk', 'assets/img/questions/truk.svg', 'questions', '2026-11-25 21:02:43'),
(2649, 'Wortel', 'assets/img/questions/wortel.svg', 'questions', '2026-11-25 21:02:43'),
(2655, 'Arsitek', 'assets/img/choices/arsitek.svg', 'choices', '2026-11-25 21:02:43'),
(2701, 'Pemadam', 'assets/img/choices/pemadam.svg', 'choices', '2026-11-25 21:02:43'),
(3371, 'Anjing', 'assets/img/questions/anjing.svg', 'questions', '2026-11-25 21:05:42'),
(3377, 'Bebek', 'assets/img/questions/bebek.svg', 'questions', '2026-11-25 21:05:42'),
(3380, 'Beruang', 'assets/img/questions/beruang.svg', 'questions', '2026-11-25 21:05:42'),
(3387, 'Burung', 'assets/img/questions/burung.svg', 'questions', '2026-11-25 21:05:42'),
(3435, 'Gajah', 'assets/img/questions/gajah.svg', 'questions', '2026-11-25 21:05:42'),
(3449, 'Jerapah', 'assets/img/questions/jerapah.svg', 'questions', '2026-11-25 21:05:42'),
(3453, 'Kambing', 'assets/img/questions/kambing.svg', 'questions', '2026-11-25 21:05:42'),
(3457, 'Kelinci', 'assets/img/questions/kelinci.svg', 'questions', '2026-11-25 21:05:42'),
(3462, 'Kotak', 'assets/img/questions/kotak.svg', 'questions', '2026-11-25 21:05:42'),
(3463, 'Kucing', 'assets/img/questions/kucing.svg', 'questions', '2026-11-25 21:05:42'),
(3466, 'Kupu', 'assets/img/questions/kupu.svg', 'questions', '2026-11-25 21:05:42'),
(3467, 'Kurakura', 'assets/img/questions/kurakura.svg', 'questions', '2026-11-25 21:05:42'),
(3471, 'Lebah', 'assets/img/questions/lebah.svg', 'questions', '2026-11-25 21:05:42'),
(3473, 'Lingkaran', 'assets/img/questions/lingkaran.svg', 'questions', '2026-11-25 21:05:42'),
(3480, 'Monyet', 'assets/img/questions/monyet.svg', 'questions', '2026-11-25 21:05:43'),
(3488, 'Penggaris', 'assets/img/questions/penggaris.svg', 'questions', '2026-11-25 21:05:43'),
(3495, 'Pinguin', 'assets/img/questions/pinguin.svg', 'questions', '2026-11-25 21:05:43'),
(3507, 'Sapi', 'assets/img/questions/sapi.svg', 'questions', '2026-11-25 21:05:43'),
(3509, 'Segitiga', 'assets/img/questions/segitiga.svg', 'questions', '2026-11-25 21:05:43'),
(3528, 'Zebra', 'assets/img/questions/zebra.svg', 'questions', '2026-11-25 21:05:43'),
(3529, 'Add 10 10 Permen', 'assets/img/choices/add_10_10_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3530, 'Add 10 4 Balon', 'assets/img/choices/add_10_4_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3531, 'Add 10 5 Apel', 'assets/img/choices/add_10_5_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3532, 'Add 10 6 Bunga', 'assets/img/choices/add_10_6_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3533, 'Add 10 7 Permen', 'assets/img/choices/add_10_7_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3534, 'Add 10 8 Jeruk', 'assets/img/choices/add_10_8_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3535, 'Add 10 9 Bunga', 'assets/img/choices/add_10_9_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3536, 'Add 11 10 Bintang', 'assets/img/choices/add_11_10_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3537, 'Add 11 7 Bintang', 'assets/img/choices/add_11_7_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3538, 'Add 12 10 Apel', 'assets/img/choices/add_12_10_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3539, 'Add 12 12 Apel', 'assets/img/choices/add_12_12_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3540, 'Add 12 7 Balon', 'assets/img/choices/add_12_7_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3541, 'Add 12 8 Apel', 'assets/img/choices/add_12_8_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3542, 'Add 14 9 Bunga', 'assets/img/choices/add_14_9_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3543, 'Add 15 10 Jeruk', 'assets/img/choices/add_15_10_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3544, 'Add 15 15 Permen', 'assets/img/choices/add_15_15_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3545, 'Add 15 7 Jeruk', 'assets/img/choices/add_15_7_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3546, 'Add 15 8 Balon', 'assets/img/choices/add_15_8_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3547, 'Add 16 10 Bunga', 'assets/img/choices/add_16_10_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3548, 'Add 16 8 Permen', 'assets/img/choices/add_16_8_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3549, 'Add 17 10 Permen', 'assets/img/choices/add_17_10_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3550, 'Add 18 10 Jeruk', 'assets/img/choices/add_18_10_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3551, 'Add 18 8 Balon', 'assets/img/choices/add_18_8_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3552, 'Add 19 10 Bunga', 'assets/img/choices/add_19_10_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3553, 'Add 20 10 Apel', 'assets/img/choices/add_20_10_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3554, 'Add 20 5 Bintang', 'assets/img/choices/add_20_5_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3555, 'Add 20 7 Apel', 'assets/img/choices/add_20_7_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3556, 'Add 20 8 Bintang', 'assets/img/choices/add_20_8_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3557, 'Add 20 9 Balon', 'assets/img/choices/add_20_9_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3558, 'Add 2 1 Apel', 'assets/img/choices/add_2_1_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3559, 'Add 2 2 Bintang', 'assets/img/choices/add_2_2_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3560, 'Add 3 1 Jeruk', 'assets/img/choices/add_3_1_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3561, 'Add 3 3 Bunga', 'assets/img/choices/add_3_3_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3562, 'Add 4 2 Balon', 'assets/img/choices/add_4_2_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3563, 'Add 4 3 Permen', 'assets/img/choices/add_4_3_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3564, 'Add 4 4 Apel', 'assets/img/choices/add_4_4_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3565, 'Add 5 2 Bintang', 'assets/img/choices/add_5_2_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3566, 'Add 5 3 Jeruk', 'assets/img/choices/add_5_3_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3567, 'Add 5 4 Balon', 'assets/img/choices/add_5_4_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3568, 'Add 5 5 Permen', 'assets/img/choices/add_5_5_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3569, 'Add 6 3 Bunga', 'assets/img/choices/add_6_3_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3570, 'Add 6 4 Bintang', 'assets/img/choices/add_6_4_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3571, 'Add 6 6 Jeruk', 'assets/img/choices/add_6_6_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3572, 'Add 7 4 Apel', 'assets/img/choices/add_7_4_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3573, 'Add 7 5 Apel', 'assets/img/choices/add_7_5_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3574, 'Add 7 6 Balon', 'assets/img/choices/add_7_6_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3575, 'Add 8 4 Bunga', 'assets/img/choices/add_8_4_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3576, 'Add 8 5 Jeruk', 'assets/img/choices/add_8_5_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3577, 'Add 8 6 Bunga', 'assets/img/choices/add_8_6_bunga.svg', 'choices', '2026-11-25 21:05:43'),
(3578, 'Add 8 6 Permen', 'assets/img/choices/add_8_6_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3579, 'Add 8 8 Jeruk', 'assets/img/choices/add_8_8_jeruk.svg', 'choices', '2026-11-25 21:05:43'),
(3580, 'Add 9 4 Bintang', 'assets/img/choices/add_9_4_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3581, 'Add 9 6 Bintang', 'assets/img/choices/add_9_6_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3582, 'Add 9 6 Permen', 'assets/img/choices/add_9_6_permen.svg', 'choices', '2026-11-25 21:05:43'),
(3583, 'Add 9 7 Bintang', 'assets/img/choices/add_9_7_bintang.svg', 'choices', '2026-11-25 21:05:43'),
(3584, 'Add 9 8 Balon', 'assets/img/choices/add_9_8_balon.svg', 'choices', '2026-11-25 21:05:43'),
(3585, 'Add 9 9 Apel', 'assets/img/choices/add_9_9_apel.svg', 'choices', '2026-11-25 21:05:43'),
(3594, 'Batu', 'assets/img/choices/batu.svg', 'choices', '2026-11-25 21:05:43'),
(3600, 'Bola', 'assets/img/choices/bola.svg', 'choices', '2026-11-25 21:05:43'),
(3601, 'Botol', 'assets/img/choices/botol.svg', 'choices', '2026-11-25 21:05:43'),
(3610, 'Count Apple 1', 'assets/img/choices/count_apple_1.svg', 'choices', '2026-11-25 21:05:43'),
(3611, 'Count Apple 10', 'assets/img/choices/count_apple_10.svg', 'choices', '2026-11-25 21:05:43'),
(3612, 'Count Apple 5', 'assets/img/choices/count_apple_5.svg', 'choices', '2026-11-25 21:05:43'),
(3613, 'Count Apple 6', 'assets/img/choices/count_apple_6.svg', 'choices', '2026-11-25 21:05:43'),
(3614, 'Count Apple 8', 'assets/img/choices/count_apple_8.svg', 'choices', '2026-11-25 21:05:43'),
(3615, 'Count Apple 9', 'assets/img/choices/count_apple_9.svg', 'choices', '2026-11-25 21:05:43'),
(3616, 'Count Ball 4', 'assets/img/choices/count_ball_4.svg', 'choices', '2026-11-25 21:05:43'),
(3617, 'Count Ball 6', 'assets/img/choices/count_ball_6.svg', 'choices', '2026-11-25 21:05:43'),
(3618, 'Count Balloon 10', 'assets/img/choices/count_balloon_10.svg', 'choices', '2026-11-25 21:05:43'),
(3619, 'Count Balloon 4', 'assets/img/choices/count_balloon_4.svg', 'choices', '2026-11-25 21:05:43'),
(3620, 'Count Balloon 7', 'assets/img/choices/count_balloon_7.svg', 'choices', '2026-11-25 21:05:43'),
(3621, 'Count Banana 5', 'assets/img/choices/count_banana_5.svg', 'choices', '2026-11-25 21:05:43'),
(3622, 'Count Bird 5', 'assets/img/choices/count_bird_5.svg', 'choices', '2026-11-25 21:05:43'),
(3623, 'Count Book 2', 'assets/img/choices/count_book_2.svg', 'choices', '2026-11-25 21:05:43'),
(3624, 'Count Butterfly 3', 'assets/img/choices/count_butterfly_3.svg', 'choices', '2026-11-25 21:05:43'),
(3625, 'Count Candy 3', 'assets/img/choices/count_candy_3.svg', 'choices', '2026-11-25 21:05:43'),
(3626, 'Count Candy 6', 'assets/img/choices/count_candy_6.svg', 'choices', '2026-11-25 21:05:43'),
(3627, 'Count Candy 8', 'assets/img/choices/count_candy_8.svg', 'choices', '2026-11-25 21:05:43'),
(3628, 'Count Candy 9', 'assets/img/choices/count_candy_9.svg', 'choices', '2026-11-25 21:05:43'),
(3629, 'Count Car 1', 'assets/img/choices/count_car_1.svg', 'choices', '2026-11-25 21:05:43'),
(3630, 'Count Carrot 4', 'assets/img/choices/count_carrot_4.svg', 'choices', '2026-11-25 21:05:43'),
(3631, 'Count Chick 2', 'assets/img/choices/count_chick_2.svg', 'choices', '2026-11-25 21:05:43'),
(3632, 'Count Donut 5', 'assets/img/choices/count_donut_5.svg', 'choices', '2026-11-25 21:05:43'),
(3633, 'Count Fish 2', 'assets/img/choices/count_fish_2.svg', 'choices', '2026-11-25 21:05:43'),
(3634, 'Count Flower 10', 'assets/img/choices/count_flower_10.svg', 'choices', '2026-11-25 21:05:43'),
(3635, 'Count Flower 5', 'assets/img/choices/count_flower_5.svg', 'choices', '2026-11-25 21:05:43'),
(3636, 'Count Flower 7', 'assets/img/choices/count_flower_7.svg', 'choices', '2026-11-25 21:05:43'),
(3637, 'Count Hat 4', 'assets/img/choices/count_hat_4.svg', 'choices', '2026-11-25 21:05:43'),
(3638, 'Count Orange 3', 'assets/img/choices/count_orange_3.svg', 'choices', '2026-11-25 21:05:43'),
(3639, 'Count Orange 8', 'assets/img/choices/count_orange_8.svg', 'choices', '2026-11-25 21:05:43'),
(3640, 'Count Orange 9', 'assets/img/choices/count_orange_9.svg', 'choices', '2026-11-25 21:05:43'),
(3641, 'Count Pencil 4', 'assets/img/choices/count_pencil_4.svg', 'choices', '2026-11-25 21:05:43'),
(3642, 'Count Star 10', 'assets/img/choices/count_star_10.svg', 'choices', '2026-11-25 21:05:43'),
(3643, 'Count Star 2', 'assets/img/choices/count_star_2.svg', 'choices', '2026-11-25 21:05:43'),
(3644, 'Count Star 7', 'assets/img/choices/count_star_7.svg', 'choices', '2026-11-25 21:05:43'),
(3645, 'Count Star 8', 'assets/img/choices/count_star_8.svg', 'choices', '2026-11-25 21:05:43'),
(3646, 'Count Star 9', 'assets/img/choices/count_star_9.svg', 'choices', '2026-11-25 21:05:43'),
(3647, 'Count Strawberry 3', 'assets/img/choices/count_strawberry_3.svg', 'choices', '2026-11-25 21:05:43'),
(3648, 'Count Turtle 1', 'assets/img/choices/count_turtle_1.svg', 'choices', '2026-11-25 21:05:43'),
(3649, 'Daun', 'assets/img/choices/daun.svg', 'choices', '2026-11-25 21:05:43'),
(3654, 'Garpu', 'assets/img/choices/garpu.svg', 'choices', '2026-11-25 21:05:43'),
(3656, 'Gelas', 'assets/img/choices/gelas.svg', 'choices', '2026-11-25 21:05:43'),
(3657, 'Gigi', 'assets/img/choices/gigi.svg', 'choices', '2026-11-25 21:05:43'),
(3661, 'Handuk', 'assets/img/choices/handuk.svg', 'choices', '2026-11-25 21:05:43'),
(3670, 'Kaki', 'assets/img/choices/kaki.svg', 'choices', '2026-11-25 21:05:43'),
(3673, 'Kasur', 'assets/img/choices/kasur.svg', 'choices', '2026-11-25 21:05:43'),
(3677, 'Kipas', 'assets/img/choices/kipas.svg', 'choices', '2026-11-25 21:05:43'),
(3686, 'Kursi', 'assets/img/choices/kursi.svg', 'choices', '2026-11-25 21:05:43'),
(3687, 'Labu', 'assets/img/choices/labu.svg', 'choices', '2026-11-25 21:05:43'),
(3693, 'Mata', 'assets/img/choices/mata.svg', 'choices', '2026-11-25 21:05:43'),
(3695, 'Meja', 'assets/img/choices/meja.svg', 'choices', '2026-11-25 21:05:43'),
(3701, 'Padi', 'assets/img/choices/padi.svg', 'choices', '2026-11-25 21:05:43'),
(3715, 'Piring', 'assets/img/choices/piring.svg', 'choices', '2026-11-25 21:05:43'),
(3721, 'Roti', 'assets/img/choices/roti.svg', 'choices', '2026-11-25 21:05:43'),
(3724, 'Sabun', 'assets/img/choices/sabun.svg', 'choices', '2026-11-25 21:05:43'),
(3726, 'Sapu', 'assets/img/choices/sapu.svg', 'choices', '2026-11-25 21:05:43'),
(3729, 'Sendok', 'assets/img/choices/sendok.svg', 'choices', '2026-11-25 21:05:43'),
(3736, 'Susu', 'assets/img/choices/susu.svg', 'choices', '2026-11-25 21:05:43'),
(3738, 'Tali', 'assets/img/choices/tali.svg', 'choices', '2026-11-25 21:05:43'),
(3742, 'Topi', 'assets/img/choices/topi.svg', 'choices', '2026-11-25 21:05:43'),
(13992, 'Add 3 2 Apel', 'assets/img/questions/add_3_2_apel.svg', 'questions', '2026-11-28 09:11:25'),
(13993, 'Add 4 4 Bintang', 'assets/img/questions/add_4_4_bintang.svg', 'questions', '2026-11-28 09:11:25'),
(13994, 'Add 5 5 Balon', 'assets/img/questions/add_5_5_balon.svg', 'questions', '2026-11-28 09:11:25'),
(15115, 'Kupu Kupu', 'assets/img/choices/kupu-kupu.svg', 'choices', '2026-11-28 10:21:30'),
(15117, 'Kura Kura', 'assets/img/choices/kura-kura.svg', 'choices', '2026-11-28 10:21:30'),
(21454, 'Kucing Tes Upload', 'uploads/choices/modal_20261128_051523_e9f9f1ce.svg', 'choices', '2026-11-28 11:15:23'),
(21455, 'Pesawat Uji Cepat', 'uploads/choices/modal_20261128_051557_d62c7151.svg', 'choices', '2026-11-28 11:15:57');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `level_number` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `total_questions` int(11) DEFAULT 20,
  `passing_score` int(11) DEFAULT 15,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `game_id`, `level_number`, `name`, `description`, `total_questions`, `passing_score`, `status`) VALUES
(1, 1, 1, 'Level 1: Huruf Vokal Ceria', 'Tebak huruf vokal yang hilang pada kata 3-4 huruf yang mudah', 20, 15, 'active'),
(2, 1, 2, 'Level 2: Benda di Sekitar Kita', 'Lengkapi kata tentang benda-benda rumah dan sekolah', 20, 15, 'active'),
(3, 1, 3, 'Level 3: Dunia Hewan & Buah', 'Lengkapi nama-nama hewan lucu dan buah manis', 20, 15, 'active'),
(4, 1, 4, 'Level 4: Aneka Sayur, Benda & Profesi', 'Lengkapi nama aneka sayuran segar, benda sehari-hari, dan profesi hebat bergambar', 20, 15, 'active'),
(5, 1, 5, 'Level 5: Master Kosakata', 'Tantangan kosakata lengkap untuk sang juara', 20, 15, 'active'),
(6, 2, 1, 'Level 1: Menghitung 1 sampai 5', 'Hitung benda-benda lucu berjumlah 1 sampai 5', 20, 15, 'active'),
(7, 2, 2, 'Level 2: Menghitung 6 sampai 10', 'Hitung buah dan bintang sampai angka 10', 20, 15, 'active'),
(8, 2, 3, 'Level 3: Penjumlahan Sederhana', 'Hitung gabungan dua kelompok benda lucu', 20, 15, 'active'),
(9, 2, 4, 'Level 4: Berhitung Cepat', 'Menghitung aneka kombinasi buah dan hewan', 20, 15, 'active'),
(10, 2, 5, 'Level 5: Master Berhitung', 'Tantangan matematika ceria untuk juara cilik', 20, 15, 'active'),
(11, 3, 1, 'Level 1: Mengenal Hewan Lucu', 'Pilih gambar hewan yang benar dari 4 pilihan', 20, 15, 'active'),
(12, 3, 2, 'Level 2: Aneka Buah Segar', 'Pilih buah yang manis dan sehat', 20, 15, 'active'),
(13, 3, 3, 'Level 3: Kendaraan & Transportasi', 'Tebak gambar mobil, pesawat, kapal, dan lainnya', 20, 15, 'active'),
(14, 3, 4, 'Level 4: Warna & Bentuk', 'Mengenal warna-warni dan bentuk geometris lucu', 20, 15, 'active'),
(15, 3, 5, 'Level 5: Master Tebak Gambar', 'Tantangan visual campuran paling seru', 20, 15, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `players`
--

CREATE TABLE `players` (
  `id` int(11) NOT NULL,
  `player_code` varchar(20) DEFAULT NULL,
  `device_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `avatar` varchar(100) DEFAULT 'star',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `player_achievements`
--

CREATE TABLE `player_achievements` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `achievement_id` int(11) NOT NULL,
  `earned_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `player_progress`
--

CREATE TABLE `player_progress` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `current_level` int(11) DEFAULT 1,
  `highest_unlocked_level` int(11) DEFAULT 1,
  `total_score` int(11) DEFAULT 0,
  `total_stars` int(11) DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `image_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL,
  `question_image` varchar(255) DEFAULT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `options` longtext DEFAULT NULL COMMENT 'JSON array of options or additional game metadata',
  `explanation` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `game_id`, `level_id`, `image_id`, `question_text`, `question_image`, `correct_answer`, `options`, `explanation`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Lengkapi kata untuk benda alam keras ini:', 'assets/img/questions/batu.svg', 'A', '{\"display_word\":\"B_TU\",\"full_word\":\"BATU\",\"choices\":[\"U\",\"O\",\"I\",\"A\"]}', 'Huruf yang benar adalah A menjadi BATU', 'active', '2026-11-25 18:38:32', '2026-11-26 20:41:57'),
(2, 1, 1, 2, 'Lengkapi kata untuk jendela ilmu belajar ini:', 'assets/img/questions/buku.svg', 'U', '{\"display_word\":\"B_KU\",\"full_word\":\"BUKU\",\"choices\":[\"U\",\"A\",\"O\",\"I\"]}', 'Huruf yang benar adalah U menjadi BUKU', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(3, 1, 1, 3, 'Lengkapi kata untuk mainan bundar ini:', 'assets/img/questions/bola.svg', 'O', '{\"display_word\":\"B_LA\",\"full_word\":\"BOLA\",\"choices\":[\"O\",\"U\",\"E\",\"A\"]}', 'Huruf yang benar adalah O menjadi BOLA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(4, 1, 1, 4, 'Lengkapi kata untuk buah merah manis ini:', 'assets/img/questions/apel.svg', 'E', '{\"display_word\":\"AP_L\",\"full_word\":\"APEL\",\"choices\":[\"E\",\"A\",\"I\",\"U\"]}', 'Huruf yang benar adalah E menjadi APEL', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(5, 1, 1, 5, 'Lengkapi kata untuk hewan air yang berenang ini:', 'assets/img/questions/ikan.svg', 'I', '{\"display_word\":\"_KAN\",\"full_word\":\"IKAN\",\"choices\":[\"I\",\"A\",\"U\",\"E\"]}', 'Huruf yang benar adalah I menjadi IKAN', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(6, 1, 1, 6, 'Lengkapi kata untuk hewan bertanduk indah ini:', 'assets/img/questions/rusa.svg', 'U', '{\"display_word\":\"R_SA\",\"full_word\":\"RUSA\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Huruf yang benar adalah U menjadi RUSA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(7, 1, 1, 7, 'Lengkapi kata untuk hewan yang berlari cepat ini:', 'assets/img/questions/kuda.svg', 'A', '{\"display_word\":\"KUD_\",\"full_word\":\"KUDA\",\"choices\":[\"A\",\"I\",\"O\",\"U\"]}', 'Huruf yang benar adalah A menjadi KUDA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(8, 1, 1, 8, 'Lengkapi kata untuk unggas berkokok pagi ini:', 'assets/img/questions/ayam.svg', 'A', '{\"display_word\":\"_YAM\",\"full_word\":\"AYAM\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Huruf yang benar adalah A menjadi AYAM', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(9, 1, 1, 9, 'Lengkapi kata untuk perabot tempat belajar ini:', 'assets/img/questions/meja.svg', 'E', '{\"display_word\":\"M_JA\",\"full_word\":\"MEJA\",\"choices\":[\"E\",\"A\",\"O\",\"U\"]}', 'Huruf yang benar adalah E menjadi MEJA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(10, 1, 1, 10, 'Lengkapi kata untuk pelindung kepala saat panas:', 'assets/img/questions/topi.svg', 'I', '{\"display_word\":\"TOP_\",\"full_word\":\"TOPI\",\"choices\":[\"I\",\"A\",\"U\",\"O\"]}', 'Huruf yang benar adalah I menjadi TOPI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(11, 1, 1, 11, 'Lengkapi kata untuk alat pembersih lantai ini:', 'assets/img/questions/sapu.svg', 'U', '{\"display_word\":\"SAP_\",\"full_word\":\"SAPU\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Huruf yang benar adalah U menjadi SAPU', 'active', '2026-11-25 18:38:32', '2026-11-26 20:43:29'),
(12, 1, 1, 12, 'Lengkapi kata untuk anggota tubuh untuk berjalan:', 'assets/img/questions/kaki.svg', 'I', '{\"display_word\":\"KAK_\",\"full_word\":\"KAKI\",\"choices\":[\"I\",\"E\",\"A\",\"U\"]}', 'Huruf yang benar adalah I menjadi KAKI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(13, 1, 1, 13, 'Lengkapi kata untuk indra penglihatan kita:', 'assets/img/questions/mata.svg', 'A', '{\"display_word\":\"MAT_\",\"full_word\":\"MATA\",\"choices\":[\"A\",\"I\",\"U\",\"O\"]}', 'Huruf yang benar adalah A menjadi MATA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(14, 1, 1, 14, 'Lengkapi kata untuk alat pengunyah makanan ini:', 'assets/img/questions/gigi.svg', 'I', '{\"display_word\":\"G_GI\",\"full_word\":\"GIGI\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Huruf yang benar adalah I menjadi GIGI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(15, 1, 1, 15, 'Lengkapi kata untuk minuman sehat bergizi ini:', 'assets/img/questions/susu.svg', 'U', '{\"display_word\":\"S_SU\",\"full_word\":\"SUSU\",\"choices\":[\"U\",\"O\",\"A\",\"E\"]}', 'Huruf yang benar adalah U menjadi SUSU', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(16, 1, 1, 16, 'Lengkapi kata untuk makanan sarapan lezat ini:', 'assets/img/questions/roti.svg', 'O', '{\"display_word\":\"R_TI\",\"full_word\":\"ROTI\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Huruf yang benar adalah O menjadi ROTI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(17, 1, 1, 17, 'Lengkapi kata untuk pengikat serbaguna ini:', 'assets/img/questions/tali.svg', 'A', '{\"display_word\":\"T_LI\",\"full_word\":\"TALI\",\"choices\":[\"A\",\"O\",\"E\",\"U\"]}', 'Huruf yang benar adalah A menjadi TALI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(18, 1, 1, 18, 'Lengkapi kata untuk sayur buah kuning besar ini:', 'assets/img/questions/labu.svg', 'U', '{\"display_word\":\"LAB_\",\"full_word\":\"LABU\",\"choices\":[\"U\",\"A\",\"I\",\"O\"]}', 'Huruf yang benar adalah U menjadi LABU', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(19, 1, 1, 19, 'Lengkapi kata untuk helai hijau pada ranting pohon:', 'assets/img/questions/daun.svg', 'U', '{\"display_word\":\"DA_N\",\"full_word\":\"DAUN\",\"choices\":[\"U\",\"O\",\"I\",\"A\"]}', 'Huruf yang benar adalah U menjadi DAUN', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(20, 1, 1, 20, 'Lengkapi kata untuk tanaman penghasil beras ini:', 'assets/img/questions/padi.svg', 'A', '{\"display_word\":\"P_DI\",\"full_word\":\"PADI\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Huruf yang benar adalah A menjadi PADI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(21, 1, 2, 1653, 'Lengkapi nama benda sekolah ini:', 'assets/img/questions/pensil.svg', 'P', '{\"display_word\":\"_ENSIL\",\"full_word\":\"PENSIL\",\"choices\":[\"P\",\"B\",\"D\",\"T\"]}', 'Huruf P menjadi PENSIL', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(22, 1, 2, 1654, 'Lengkapi kata untuk gambar ini:', 'assets/img/questions/kursi.svg', 'S', '{\"display_word\":\"KUR_I\",\"full_word\":\"KURSI\",\"choices\":[\"S\",\"C\",\"Z\",\"R\"]}', 'Huruf S menjadi KURSI', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(23, 1, 2, 1655, 'Lengkapi kata perlengkapan ini:', 'assets/img/questions/tas.svg', 'S', '{\"display_word\":\"TA_\",\"full_word\":\"TAS\",\"choices\":[\"S\",\"P\",\"K\",\"T\"]}', 'Huruf S menjadi TAS', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(24, 1, 3, 1656, 'Lengkapi nama hewan perkasa ini:', 'assets/img/questions/singa.svg', 'G', '{\"display_word\":\"SIN_A\",\"full_word\":\"SINGA\",\"choices\":[\"G\",\"J\",\"K\",\"M\"]}', 'Huruf G menjadi SINGA', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(25, 1, 4, 1657, 'Lengkapi nama buah lezat berdaging manis ini:', 'assets/img/questions/mangga.svg', 'A', '{\"display_word\":\"M_NGGA\",\"full_word\":\"MANGGA\",\"choices\":[\"A\",\"O\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar buah ini adalah MANGGA.', 'active', '2026-11-25 18:38:32', '2026-11-27 11:34:03'),
(26, 1, 5, 1658, 'Lengkapi kata peradaban ini:', 'assets/img/questions/bintang.svg', 'N', '{\"display_word\":\"BINTA_G\",\"full_word\":\"BINTANG\",\"choices\":[\"N\",\"M\",\"R\",\"L\"]}', 'Huruf N menjadi BINTANG', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(27, 2, 6, 21, 'Ada berapa jumlah buah apel merah di atas?', 'assets/img/questions/count_apple_1.svg', '1', '{\"object_type\":\"apel\",\"count\":1,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 1 buah apel merah', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(28, 2, 6, 22, 'Ada berapa jumlah bintang berkilau di atas?', 'assets/img/questions/count_star_2.svg', '2', '{\"object_type\":\"bintang\",\"count\":2,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 2 bintang berkilau', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(29, 2, 6, 23, 'Ada berapa jumlah jeruk segar di atas?', 'assets/img/questions/count_orange_3.svg', '3', '{\"object_type\":\"jeruk\",\"count\":3,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 3 buah jeruk segar', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(30, 2, 6, 24, 'Ada berapa jumlah bola warna-warni di atas?', 'assets/img/questions/count_ball_4.svg', '4', '{\"object_type\":\"bola\",\"count\":4,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Terdapat 4 bola bermain', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(31, 2, 6, 25, 'Ada berapa jumlah pisang kuning manis di atas?', 'assets/img/questions/count_banana_5.svg', '5', '{\"object_type\":\"pisang\",\"count\":5,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Terdapat 5 buah pisang manis', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(32, 2, 6, 26, 'Ada berapa jumlah ikan berenang di atas?', 'assets/img/questions/count_fish_2.svg', '2', '{\"object_type\":\"ikan\",\"count\":2,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 2 ekor ikan berenang', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(33, 2, 6, 27, 'Ada berapa jumlah permen manis di atas?', 'assets/img/questions/count_candy_3.svg', '3', '{\"object_type\":\"permen\",\"count\":3,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 3 permen manis', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(34, 2, 6, 28, 'Ada berapa jumlah balon terbang di atas?', 'assets/img/questions/count_balloon_4.svg', '4', '{\"object_type\":\"balon\",\"count\":4,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 4 balon warna-warni', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(35, 2, 6, 29, 'Ada berapa jumlah bunga cantik di taman?', 'assets/img/questions/count_flower_5.svg', '5', '{\"object_type\":\"bunga\",\"count\":5,\"choices\":[\"4\",\"5\",\"6\",\"7\"]}', 'Terdapat 5 kuntum bunga indah', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(36, 2, 6, 30, 'Ada berapa jumlah mobil mainan di atas?', 'assets/img/questions/count_car_1.svg', '1', '{\"object_type\":\"mobil\",\"count\":1,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 1 mobil mainan', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(37, 2, 6, 31, 'Ada berapa jumlah buah stroberi merah?', 'assets/img/questions/count_strawberry_3.svg', '3', '{\"object_type\":\"stroberi\",\"count\":3,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 3 buah stroberi segar', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(38, 2, 6, 32, 'Ada berapa jumlah topi ceria di atas?', 'assets/img/questions/count_hat_4.svg', '4', '{\"object_type\":\"topi\",\"count\":4,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Terdapat 4 topi warna-warni', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(39, 2, 6, 33, 'Ada berapa jumlah buku belajar di atas?', 'assets/img/questions/count_book_2.svg', '2', '{\"object_type\":\"buku\",\"count\":2,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 2 buah buku belajar', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(40, 2, 6, 34, 'Ada berapa jumlah burung berkicau di atas?', 'assets/img/questions/count_bird_5.svg', '5', '{\"object_type\":\"burung\",\"count\":5,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Terdapat 5 ekor burung ceria', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(41, 2, 6, 35, 'Ada berapa jumlah kupu-kupu terbang?', 'assets/img/questions/count_butterfly_3.svg', '3', '{\"object_type\":\"kupu-kupu\",\"count\":3,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 3 kupu-kupu cantik', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(42, 2, 6, 36, 'Ada berapa jumlah wortel sehat untuk kelinci?', 'assets/img/questions/count_carrot_4.svg', '4', '{\"object_type\":\"wortel\",\"count\":4,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 4 batang wortel renyah', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(43, 2, 6, 37, 'Ada berapa jumlah kura-kura lucu?', 'assets/img/questions/count_turtle_1.svg', '1', '{\"object_type\":\"kura-kura\",\"count\":1,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 1 ekor kura-kura', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(44, 2, 6, 38, 'Ada berapa jumlah donat cokelat lezat?', 'assets/img/questions/count_donut_5.svg', '5', '{\"object_type\":\"donat\",\"count\":5,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Terdapat 5 donat lezat', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(45, 2, 6, 39, 'Ada berapa jumlah anak ayam kuning?', 'assets/img/questions/count_chick_2.svg', '2', '{\"object_type\":\"anak ayam\",\"count\":2,\"choices\":[\"1\",\"2\",\"3\",\"4\"]}', 'Terdapat 2 anak ayam lucu', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(46, 2, 6, 40, 'Ada berapa jumlah pensil warna di atas?', 'assets/img/questions/count_pencil_4.svg', '4', '{\"object_type\":\"pensil\",\"count\":4,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Terdapat 4 pensil warna', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(47, 2, 7, 41, 'Ada berapa jumlah permen manis di atas?', 'assets/img/questions/count_candy_6.svg', '6', '{\"object_type\":\"permen\",\"count\":6,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Terdapat 6 butir permen', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(48, 2, 7, 42, 'Ada berapa jumlah bintang malam di atas?', 'assets/img/questions/count_star_7.svg', '7', '{\"object_type\":\"bintang\",\"count\":7,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Terdapat 7 bintang malam', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(49, 2, 7, 43, 'Ada berapa jumlah jeruk segar di keranjang?', 'assets/img/questions/count_orange_8.svg', '8', '{\"object_type\":\"jeruk\",\"count\":8,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Terdapat 8 buah jeruk', 'active', '2026-11-25 18:38:32', '2026-11-26 19:39:16'),
(50, 2, 8, 13992, 'Hitung total: 3 apel merah ditambah 2 apel hijau = ?', 'assets/img/questions/add_3_2_apel.svg', '5', '{\"object_type\":\"apel\",\"count\":5,\"choices\":[\"4\",\"5\",\"6\",\"7\"]}', '3 + 2 = 5 apel', 'active', '2026-11-25 18:38:32', '2026-11-28 09:11:25'),
(51, 2, 9, 13993, 'Hitung total: 4 bintang kuning ditambah 4 bintang biru = ?', 'assets/img/questions/add_4_4_bintang.svg', '8', '{\"object_type\":\"bintang\",\"count\":8,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', '4 + 4 = 8 bintang', 'active', '2026-11-25 18:38:32', '2026-11-28 09:11:25'),
(52, 2, 10, 13994, 'Hitung total: 5 balon ungu ditambah 5 balon merah = ?', 'assets/img/questions/add_5_5_balon.svg', '10', '{\"object_type\":\"balon\",\"count\":10,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', '5 + 5 = 10 balon', 'active', '2026-11-25 18:38:32', '2026-11-28 09:11:25'),
(53, 3, 11, NULL, 'Manakah gambar KUCING yang mengeong lucu?', NULL, 'Kucing', '{\"choices\":[{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"},{\"label\":\"Anjing\",\"image\":\"assets/img/choices/anjing.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"},{\"label\":\"Ayam\",\"image\":\"assets/img/choices/ayam.svg\"}]}', 'Kucing adalah hewan yang bersuara meong', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(54, 3, 11, NULL, 'Manakah gambar KELINCI yang suka makan wortel?', NULL, 'Kelinci', '{\"choices\":[{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"},{\"label\":\"Bebek\",\"image\":\"assets/img/choices/bebek.svg\"},{\"label\":\"Sapi\",\"image\":\"assets/img/choices/sapi.svg\"}]}', 'Kelinci bertelinga panjang dan melompat lincah', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(55, 3, 11, NULL, 'Manakah gambar GAJAH yang berbelalai panjang?', NULL, 'Gajah', '{\"choices\":[{\"label\":\"Jerapah\",\"image\":\"assets/img/choices/jerapah.svg\"},{\"label\":\"Singa\",\"image\":\"assets/img/choices/singa.svg\"},{\"label\":\"Gajah\",\"image\":\"assets/img/choices/gajah.svg\"},{\"label\":\"Monyet\",\"image\":\"assets/img/choices/monyet.svg\"}]}', 'Gajah memiliki tubuh besar dan belalai panjang', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(56, 3, 11, NULL, 'Manakah gambar JERAPAH berleher sangat tinggi?', NULL, 'Jerapah', '{\"choices\":[{\"label\":\"Jerapah\",\"image\":\"assets/img/choices/jerapah.svg\"},{\"label\":\"Zebra\",\"image\":\"assets/img/choices/zebra.svg\"},{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Rusa\",\"image\":\"assets/img/choices/rusa.svg\"}]}', 'Jerapah lehernya tinggi untuk makan dedaunan pohon', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(57, 3, 11, NULL, 'Manakah gambar SINGA si raja hutan?', NULL, 'Singa', '{\"choices\":[{\"label\":\"Kucing\",\"image\":\"assets\\/img\\/choices\\/kucing.svg\"},{\"label\":\"Singa\",\"image\":\"assets\\/img\\/choices\\/singa.svg\"},{\"label\":\"Anjing\",\"image\":\"assets\\/img\\/choices\\/anjing.svg\"},{\"label\":\"Beruang\",\"image\":\"assets\\/img\\/choices\\/beruang.svg\"}]}', 'Singa memiliki surai rambut yang gagah di kepalanya', 'active', '2026-11-25 18:38:32', '2026-11-28 10:05:41'),
(58, 3, 11, NULL, 'Manakah gambar MONYET yang suka makan pisang?', NULL, 'Monyet', '{\"choices\":[{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"},{\"label\":\"Ayam\",\"image\":\"assets/img/choices/ayam.svg\"},{\"label\":\"Monyet\",\"image\":\"assets/img/choices/monyet.svg\"},{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"}]}', 'Monyet suka bergelantungan di pohon', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(59, 3, 11, NULL, 'Manakah gambar IKAN yang berenang di air?', NULL, 'Ikan', '{\"choices\":[{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Ikan\",\"image\":\"assets/img/choices/ikan.svg\"},{\"label\":\"Kupu-kupu\",\"image\":\"assets/img/choices/kupu.svg\"},{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"}]}', 'Ikan berenang menggunakan sirip dan ekornya', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(60, 3, 11, NULL, 'Manakah gambar SAPI yang menghasilkan susu lezat?', NULL, 'Sapi', '{\"choices\":[{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Kambing\",\"image\":\"assets/img/choices/kambing.svg\"},{\"label\":\"Sapi\",\"image\":\"assets/img/choices/sapi.svg\"},{\"label\":\"Bebek\",\"image\":\"assets/img/choices/bebek.svg\"}]}', 'Sapi menghasilkan susu segar yang kita minum tiap hari', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(61, 3, 11, NULL, 'Manakah gambar AYAM yang berkokok di pagi hari?', NULL, 'Ayam', '{\"choices\":[{\"label\":\"Ayam\",\"image\":\"assets/img/choices/ayam.svg\"},{\"label\":\"Bebek\",\"image\":\"assets/img/choices/bebek.svg\"},{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"}]}', 'Ayam jantan berkokok kuk-ku-ru-yuk!', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(62, 3, 11, NULL, 'Manakah gambar BEBEK yang bersuara kwek-kwek?', NULL, 'Bebek', '{\"choices\":[{\"label\":\"Ayam\",\"image\":\"assets\\/img\\/choices\\/ayam.svg\"},{\"label\":\"Bebek\",\"image\":\"assets\\/img\\/choices\\/bebek.svg\"},{\"label\":\"Burung\",\"image\":\"assets\\/img\\/choices\\/burung.svg\"},{\"label\":\"Ikan\",\"image\":\"assets\\/img\\/choices\\/ikan.svg\"}]}', 'Bebek bersuara kwek-kwek dan pandai berenang', 'active', '2026-11-25 18:38:32', '2026-11-28 10:05:41'),
(63, 3, 11, NULL, 'Manakah gambar BERUANG berbulu tebal?', NULL, 'Beruang', '{\"choices\":[{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"},{\"label\":\"Beruang\",\"image\":\"assets/img/choices/beruang.svg\"},{\"label\":\"Anjing\",\"image\":\"assets/img/choices/anjing.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"}]}', 'Beruang bertubuh kuat dan suka makan madu', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(64, 3, 11, NULL, 'Manakah gambar KUDA yang bisa berlari sangat kencang?', NULL, 'Kuda', '{\"choices\":[{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Sapi\",\"image\":\"assets/img/choices/sapi.svg\"},{\"label\":\"Kambing\",\"image\":\"assets/img/choices/kambing.svg\"},{\"label\":\"Zebra\",\"image\":\"assets/img/choices/zebra.svg\"}]}', 'Kuda berlari cepat dan gagah', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(65, 3, 11, NULL, 'Manakah gambar ZEBRA dengan garis loreng hitam putih?', NULL, 'Zebra', '{\"choices\":[{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Zebra\",\"image\":\"assets/img/choices/zebra.svg\"},{\"label\":\"Jerapah\",\"image\":\"assets/img/choices/jerapah.svg\"},{\"label\":\"Sapi\",\"image\":\"assets/img/choices/sapi.svg\"}]}', 'Zebra memiliki belang hitam putih di seluruh badannya', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(66, 3, 11, NULL, 'Manakah gambar BURUNG yang bisa terbang di langit?', NULL, 'Burung', '{\"choices\":[{\"label\":\"Ikan\",\"image\":\"assets/img/choices/ikan.svg\"},{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"},{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"}]}', 'Burung memiliki sayap indah untuk terbang tinggi', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(67, 3, 11, NULL, 'Manakah gambar KUPU-KUPU bersayap warna-warni?', NULL, 'Kupu-kupu', '{\"choices\":[{\"label\":\"Kupu-kupu\",\"image\":\"assets/img/choices/kupu.svg\"},{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Lebah\",\"image\":\"assets/img/choices/lebah.svg\"},{\"label\":\"Ikan\",\"image\":\"assets/img/choices/ikan.svg\"}]}', 'Kupu-kupu suka hinggap di bunga-bunga harum', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(68, 3, 11, NULL, 'Manakah gambar ANJING yang setia menjaga rumah?', NULL, 'Anjing', '{\"choices\":[{\"label\":\"Kucing\",\"image\":\"assets/img/choices/kucing.svg\"},{\"label\":\"Anjing\",\"image\":\"assets/img/choices/anjing.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"},{\"label\":\"Beruang\",\"image\":\"assets/img/choices/beruang.svg\"}]}', 'Anjing hewan pintar bersuara guk-guk', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(69, 3, 11, NULL, 'Manakah gambar LEBAH penghasil madu manis?', NULL, 'Lebah', '{\"choices\":[{\"label\":\"Kupu-kupu\",\"image\":\"assets/img/choices/kupu.svg\"},{\"label\":\"Lebah\",\"image\":\"assets/img/choices/lebah.svg\"},{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Ikan\",\"image\":\"assets/img/choices/ikan.svg\"}]}', 'Lebah terbang bekerja mengumpulkan nektar bunga', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(70, 3, 11, NULL, 'Manakah gambar KAMBING yang suka makan rumput segar?', NULL, 'Kambing', '{\"choices\":[{\"label\":\"Kambing\",\"image\":\"assets/img/choices/kambing.svg\"},{\"label\":\"Kuda\",\"image\":\"assets/img/choices/kuda.svg\"},{\"label\":\"Singa\",\"image\":\"assets/img/choices/singa.svg\"},{\"label\":\"Gajah\",\"image\":\"assets/img/choices/gajah.svg\"}]}', 'Kambing bersuara mbeek dan suka rumput hijau', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(71, 3, 11, NULL, 'Manakah gambar KURA-KURA yang memiliki tempurung kuat?', NULL, 'Kura-kura', '{\"choices\":[{\"label\":\"Kura-kura\",\"image\":\"assets/img/choices/kurakura.svg\"},{\"label\":\"Kelinci\",\"image\":\"assets/img/choices/kelinci.svg\"},{\"label\":\"Ikan\",\"image\":\"assets/img/choices/ikan.svg\"},{\"label\":\"Bebek\",\"image\":\"assets/img/choices/bebek.svg\"}]}', 'Kura-kura membawa rumah tempurungnya kemana-mana', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(72, 3, 11, NULL, 'Manakah gambar PINGUIN yang lucu di tempat dingin?', NULL, 'Pinguin', '{\"choices\":[{\"label\":\"Burung\",\"image\":\"assets/img/choices/burung.svg\"},{\"label\":\"Bebek\",\"image\":\"assets/img/choices/bebek.svg\"},{\"label\":\"Pinguin\",\"image\":\"assets/img/choices/pinguin.svg\"},{\"label\":\"Ayam\",\"image\":\"assets/img/choices/ayam.svg\"}]}', 'Pinguin burung lucu yang jago berenang di kutub', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(73, 3, 12, NULL, 'Manakah gambar BUAH APEL merah yang manis?', NULL, 'Apel', '{\"choices\":[{\"label\":\"Apel\",\"image\":\"assets/img/choices/apel.svg\"},{\"label\":\"Pisang\",\"image\":\"assets/img/choices/pisang.svg\"},{\"label\":\"Jeruk\",\"image\":\"assets/img/choices/jeruk.svg\"},{\"label\":\"Anggur\",\"image\":\"assets/img/choices/anggur.svg\"}]}', 'Buah apel kaya akan vitamin dan sehat', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(74, 3, 12, NULL, 'Manakah gambar BUAH PISANG kuning kesukaan monyet?', NULL, 'Pisang', '{\"choices\":[{\"label\":\"Jeruk\",\"image\":\"assets/img/choices/jeruk.svg\"},{\"label\":\"Pisang\",\"image\":\"assets/img/choices/pisang.svg\"},{\"label\":\"Apel\",\"image\":\"assets/img/choices/apel.svg\"},{\"label\":\"Semangka\",\"image\":\"assets/img/choices/semangka.svg\"}]}', 'Pisang kulitnya kuning dan manis rasanya', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(75, 3, 13, NULL, 'Manakah gambar MOBIL roda empat?', NULL, 'Mobil', '{\"choices\":[{\"label\":\"Mobil\",\"image\":\"assets/img/choices/mobil.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets/img/choices/pesawat.svg\"},{\"label\":\"Kapal\",\"image\":\"assets/img/choices/kapal.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets/img/choices/sepeda.svg\"}]}', 'Mobil berjalan di jalan raya dengan empat roda', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(76, 3, 14, NULL, 'Manakah bentuk LINGKARAN yang bulat seperti roda?', NULL, 'Lingkaran', '{\"choices\":[{\"label\":\"Lingkaran\",\"image\":\"assets/img/choices/lingkaran.svg\"},{\"label\":\"Segitiga\",\"image\":\"assets/img/choices/segitiga.svg\"},{\"label\":\"Kotak\",\"image\":\"assets/img/choices/kotak.svg\"},{\"label\":\"Bintang\",\"image\":\"assets/img/choices/bintang.svg\"}]}', 'Lingkaran bentuknya bulat sempurna', 'active', '2026-11-25 18:38:32', '2026-11-25 18:38:32'),
(77, 3, 15, NULL, 'Manakah gambar BUKU untuk menulis?', 'assets/img/choices/buku.svg', 'Buku', '{\"choices\":[{\"label\":\"Pensil\",\"image\":\"assets\\/img\\/choices\\/pensil.svg\",\"image_id\":null},{\"label\":\"Buku\",\"image\":\"assets\\/img\\/choices\\/buku.svg\",\"image_id\":null},{\"label\":\"Penggaris\",\"image\":\"assets\\/img\\/choices\\/penggaris.svg\",\"image_id\":null},{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\",\"image_id\":null}]}', 'Membaca buku membuat kita semakin pintar', 'active', '2026-11-25 18:38:32', '2026-11-28 22:10:38'),
(79, 1, 2, 1959, 'Lengkapi nama penunjuk waktu ini:', 'assets/img/questions/jam.svg', 'A', '{\"display_word\":\"J_M\",\"full_word\":\"JAM\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah JAM', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(80, 1, 2, 1960, 'Lengkapi kata bagian rumah ini:', 'assets/img/questions/pintu.svg', 'I', '{\"display_word\":\"P_NTU\",\"full_word\":\"PINTU\",\"choices\":[\"I\",\"A\",\"U\",\"O\"]}', 'Kata yang tepat adalah PINTU', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(81, 1, 2, 1961, 'Lengkapi nama alas kaki ini:', 'assets/img/questions/sepatu.svg', 'A', '{\"display_word\":\"SEP_TU\",\"full_word\":\"SEPATU\",\"choices\":[\"A\",\"O\",\"I\",\"U\"]}', 'Kata yang tepat adalah SEPATU', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(82, 1, 2, 1962, 'Lengkapi alat makan ini:', 'assets/img/questions/sendok.svg', 'O', '{\"display_word\":\"SEND_K\",\"full_word\":\"SENDOK\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Kata yang tepat adalah SENDOK', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(83, 1, 2, 1963, 'Lengkapi pasangan sendok ini:', 'assets/img/questions/garpu.svg', 'A', '{\"display_word\":\"G_RPU\",\"full_word\":\"GARPU\",\"choices\":[\"A\",\"E\",\"I\",\"O\"]}', 'Kata yang tepat adalah GARPU', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(84, 1, 2, 1964, 'Lengkapi wadah makanan ini:', 'assets/img/questions/piring.svg', 'I', '{\"display_word\":\"P_RING\",\"full_word\":\"PIRING\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat adalah PIRING', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(85, 1, 2, 1965, 'Lengkapi tempat minum ini:', 'assets/img/questions/gelas.svg', 'E', '{\"display_word\":\"G_LAS\",\"full_word\":\"GELAS\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat adalah GELAS', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(86, 1, 2, 1966, 'Lengkapi sumber cahaya ini:', 'assets/img/questions/lampu.svg', 'A', '{\"display_word\":\"L_MPU\",\"full_word\":\"LAMPU\",\"choices\":[\"A\",\"I\",\"U\",\"O\"]}', 'Kata yang tepat adalah LAMPU', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(87, 1, 2, 1967, 'Lengkapi tempat tinggal keluarga ini:', 'assets/img/questions/rumah.svg', 'U', '{\"display_word\":\"R_MAH\",\"full_word\":\"RUMAH\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat adalah RUMAH', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(88, 1, 2, 1968, 'Lengkapi alas tidur empuk ini:', 'assets/img/questions/kasur.svg', 'A', '{\"display_word\":\"K_SUR\",\"full_word\":\"KASUR\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah KASUR', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(89, 1, 2, 1969, 'Lengkapi pembersih badan saat mandi:', 'assets/img/questions/sabun.svg', 'A', '{\"display_word\":\"S_BUN\",\"full_word\":\"SABUN\",\"choices\":[\"A\",\"I\",\"U\",\"O\"]}', 'Kata yang tepat adalah SABUN', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(90, 1, 2, 1970, 'Lengkapi kain pengering badan ini:', 'assets/img/questions/handuk.svg', 'A', '{\"display_word\":\"H_NDUK\",\"full_word\":\"HANDUK\",\"choices\":[\"A\",\"E\",\"I\",\"U\"]}', 'Kata yang tepat adalah HANDUK', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(91, 1, 2, 1971, 'Lengkapi pendingin ruangan ini:', 'assets/img/questions/kipas.svg', 'I', '{\"display_word\":\"K_PAS\",\"full_word\":\"KIPAS\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat adalah KIPAS', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(92, 1, 2, 1972, 'Lengkapi perapih rambut ini:', 'assets/img/questions/sisir.svg', 'I', '{\"display_word\":\"S_SIR\",\"full_word\":\"SISIR\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat adalah SISIR', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(93, 1, 2, 1973, 'Lengkapi wadah air ini:', 'assets/img/questions/ember.svg', 'E', '{\"display_word\":\"_MBER\",\"full_word\":\"EMBER\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat adalah EMBER', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(94, 1, 2, 1974, 'Lengkapi pelindung saat hujan ini:', 'assets/img/questions/payung.svg', 'A', '{\"display_word\":\"P_YUNG\",\"full_word\":\"PAYUNG\",\"choices\":[\"A\",\"E\",\"I\",\"U\"]}', 'Kata yang tepat adalah PAYUNG', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(95, 1, 2, 1975, 'Lengkapi wadah air minum ini:', 'assets/img/questions/botol.svg', 'O', '{\"display_word\":\"B_TOL\",\"full_word\":\"BOTOL\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Kata yang tepat adalah BOTOL', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(96, 1, 3, 57, 'Lengkapi nama hewan berbelalai ini:', 'assets/img/choices/gajah.svg', 'A', '{\"display_word\":\"G_JAH\",\"full_word\":\"GAJAH\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah GAJAH', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(97, 1, 3, 49, 'Lengkapi nama hewan bertelinga panjang:', 'assets/img/choices/kelinci.svg', 'I', '{\"display_word\":\"KEL_NCI\",\"full_word\":\"KELINCI\",\"choices\":[\"I\",\"A\",\"U\",\"E\"]}', 'Kata yang tepat adalah KELINCI', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(98, 1, 3, 47, 'Lengkapi nama hewan peliharaan manis ini:', 'assets/img/choices/kucing.svg', 'U', '{\"display_word\":\"K_CING\",\"full_word\":\"KUCING\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat adalah KUCING', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(99, 1, 3, 55, 'Lengkapi nama hewan berleher tinggi ini:', 'assets/img/choices/jerapah.svg', 'A', '{\"display_word\":\"JER_PAH\",\"full_word\":\"JERAPAH\",\"choices\":[\"A\",\"I\",\"U\",\"O\"]}', 'Kata yang tepat adalah JERAPAH', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(100, 1, 3, 58, 'Lengkapi nama hewan pemakan pisang ini:', 'assets/img/choices/monyet.svg', 'O', '{\"display_word\":\"M_NYET\",\"full_word\":\"MONYET\",\"choices\":[\"O\",\"U\",\"A\",\"E\"]}', 'Kata yang tepat adalah MONYET', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(101, 1, 3, 60, 'Lengkapi nama hewan loreng ini:', 'assets/img/choices/zebra.svg', 'E', '{\"display_word\":\"Z_BRA\",\"full_word\":\"ZEBRA\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat adalah ZEBRA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(102, 1, 3, 53, 'Lengkapi nama unggas bersuara kwek-kwek:', 'assets/img/choices/bebek.svg', 'E', '{\"display_word\":\"B_BEK\",\"full_word\":\"BEBEK\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat adalah BEBEK', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(103, 1, 3, 1983, 'Lengkapi nama buah kuning manis ini:', 'assets/img/questions/pisang.svg', 'I', '{\"display_word\":\"P_SANG\",\"full_word\":\"PISANG\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat adalah PISANG', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(104, 1, 3, 1984, 'Lengkapi nama buah kaya vitamin C ini:', 'assets/img/questions/jeruk.svg', 'E', '{\"display_word\":\"J_RUK\",\"full_word\":\"JERUK\",\"choices\":[\"E\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat adalah JERUK', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(105, 1, 3, 1985, 'Lengkapi nama buah ungu bergelantungan:', 'assets/img/questions/anggur.svg', 'A', '{\"display_word\":\"_NGGUR\",\"full_word\":\"ANGGUR\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah ANGGUR', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(106, 1, 3, 1986, 'Lengkapi nama buah bersisik manis ini:', 'assets/img/questions/nanas.svg', 'A', '{\"display_word\":\"N_NAS\",\"full_word\":\"NANAS\",\"choices\":[\"A\",\"E\",\"I\",\"O\"]}', 'Kata yang tepat adalah NANAS', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(107, 1, 3, 1987, 'Lengkapi nama buah manis berkulit hijau ini:', 'assets/img/questions/melon.svg', 'E', '{\"display_word\":\"M_LON\",\"full_word\":\"MELON\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat adalah MELON', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(108, 1, 3, 1988, 'Lengkapi nama buah oranye menyehatkan ini:', 'assets/img/questions/pepaya.svg', 'A', '{\"display_word\":\"PEP_YA\",\"full_word\":\"PEPAYA\",\"choices\":[\"A\",\"I\",\"O\",\"U\"]}', 'Kata yang tepat adalah PEPAYA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(109, 1, 3, 1989, 'Lengkapi nama buah berair manis segar ini:', 'assets/img/questions/semangka.svg', 'A', '{\"display_word\":\"SEM_NGKA\",\"full_word\":\"SEMANGKA\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah SEMANGKA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(110, 1, 3, 1990, 'Lengkapi nama buah merah berbintik ini:', 'assets/img/questions/stroberi.svg', 'O', '{\"display_word\":\"STR_BERI\",\"full_word\":\"STROBERI\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Kata yang tepat adalah STROBERI', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(111, 1, 3, 71, 'Lengkapi nama hewan bersayap indah ini:', 'assets/img/choices/burung.svg', 'U', '{\"display_word\":\"B_RUNG\",\"full_word\":\"BURUNG\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat adalah BURUNG', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(112, 1, 3, 125, 'Lengkapi nama burung kutub lucu ini:', 'assets/img/choices/pinguin.svg', 'I', '{\"display_word\":\"P_NGUIN\",\"full_word\":\"PINGUIN\",\"choices\":[\"I\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat adalah PINGUIN', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(113, 1, 3, 105, 'Lengkapi nama serangga penghasil madu:', 'assets/img/choices/lebah.svg', 'E', '{\"display_word\":\"L_BAH\",\"full_word\":\"LEBAH\",\"choices\":[\"E\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat adalah LEBAH', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(114, 1, 3, 76, 'Lengkapi nama hewan herbivora ini:', 'assets/img/choices/kambing.svg', 'A', '{\"display_word\":\"K_MBING\",\"full_word\":\"KAMBING\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Kata yang tepat adalah KAMBING', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(115, 1, 4, 2649, 'Lengkapi nama sayuran oranye kesukaan kelinci ini:', 'assets/img/questions/wortel.svg', 'O', '{\"display_word\":\"W_RTEL\",\"full_word\":\"WORTEL\",\"choices\":[\"O\",\"A\",\"E\",\"U\"]}', 'Kata yang tepat untuk gambar sayuran ini adalah WORTEL.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(116, 1, 4, 2645, 'Lengkapi nama buah sayur merah bulat segar ini:', 'assets/img/questions/tomat.svg', 'O', '{\"display_word\":\"T_MAT\",\"full_word\":\"TOMAT\",\"choices\":[\"O\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar buah merah ini adalah TOMAT.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(117, 1, 4, 2606, 'Lengkapi nama tanaman biji kuning manis ini:', 'assets/img/questions/jagung.svg', 'A', '{\"display_word\":\"J_GUNG\",\"full_word\":\"JAGUNG\",\"choices\":[\"A\",\"O\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar tanaman ini adalah JAGUNG.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(118, 1, 4, 2598, 'Lengkapi nama raja buah berkulit duri harum ini:', 'assets/img/questions/durian.svg', 'U', '{\"display_word\":\"D_RIAN\",\"full_word\":\"DURIAN\",\"choices\":[\"U\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar buah ini adalah DURIAN.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(119, 1, 4, 2541, 'Lengkapi nama buah hijau berlemak sehat ini:', 'assets/img/questions/alpukat.svg', 'A', '{\"display_word\":\"_LPUKAT\",\"full_word\":\"ALPUKAT\",\"choices\":[\"A\",\"O\",\"E\",\"I\"]}', 'Kata yang tepat untuk gambar buah ini adalah ALPUKAT.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(120, 1, 4, 2610, 'Lengkapi nama buah pohon pantai berair segar ini:', 'assets/img/questions/kelapa.svg', 'E', '{\"display_word\":\"K_LAPA\",\"full_word\":\"KELAPA\",\"choices\":[\"E\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar buah ini adalah KELAPA.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(121, 1, 4, 2554, 'Lengkapi nama bumbu dapur merah pedas ini:', 'assets/img/questions/cabai.svg', 'A', '{\"display_word\":\"C_BAI\",\"full_word\":\"CABAI\",\"choices\":[\"A\",\"O\",\"I\",\"E\"]}', 'Kata yang tepat untuk gambar bumbu ini adalah CABAI.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(122, 1, 4, 2616, 'Lengkapi nama buah kuning lonjong asam segar ini:', 'assets/img/questions/lemon.svg', 'E', '{\"display_word\":\"L_MON\",\"full_word\":\"LEMON\",\"choices\":[\"E\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar buah kuning ini adalah LEMON.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(123, 1, 4, 2555, 'Lengkapi nama buah merah bulat kecil manis ini:', 'assets/img/questions/ceri.svg', 'E', '{\"display_word\":\"C_RI\",\"full_word\":\"CERI\",\"choices\":[\"E\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar buah kecil ini adalah CERI.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(124, 1, 4, 3507, 'Lengkapi nama hewan ternak penghasil susu ini:', 'assets/img/questions/sapi.svg', 'A', '{\"display_word\":\"S_PI\",\"full_word\":\"SAPI\",\"choices\":[\"A\",\"O\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar hewan ini adalah SAPI.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(125, 1, 4, 3380, 'Lengkapi nama hewan berbulu tebal penyuka madu ini:', 'assets/img/questions/beruang.svg', 'E', '{\"display_word\":\"B_RUANG\",\"full_word\":\"BERUANG\",\"choices\":[\"E\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar hewan ini adalah BERUANG.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(126, 1, 4, 3466, 'Lengkapi nama serangga cantik bersayap indah ini:', 'assets/img/questions/kupu.svg', 'U', '{\"display_word\":\"K_PU\",\"full_word\":\"KUPU\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat untuk gambar serangga ini adalah KUPU.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(127, 1, 4, 1975, 'Lengkapi nama wadah tempat air minum ini:', 'assets/img/questions/botol.svg', 'O', '{\"display_word\":\"B_TOL\",\"full_word\":\"BOTOL\",\"choices\":[\"O\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar wadah ini adalah BOTOL.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(128, 1, 4, 2613, 'Lengkapi nama alat pembuka gembok dan pintu ini:', 'assets/img/questions/kunci.svg', 'U', '{\"display_word\":\"K_NCI\",\"full_word\":\"KUNCI\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat untuk gambar alat ini adalah KUNCI.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(129, 1, 4, 2601, 'Lengkapi nama alat pemotong kertas tajam ini:', 'assets/img/questions/gunting.svg', 'U', '{\"display_word\":\"G_NTING\",\"full_word\":\"GUNTING\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat untuk gambar alat ini adalah GUNTING.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(130, 1, 4, 2608, 'Lengkapi nama alat bantu penglihatan mata ini:', 'assets/img/questions/kacamata.svg', 'A', '{\"display_word\":\"K_CAMATA\",\"full_word\":\"KACAMATA\",\"choices\":[\"A\",\"O\",\"E\",\"I\"]}', 'Kata yang tepat untuk gambar alat ini adalah KACAMATA.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(131, 1, 4, 3488, 'Lengkapi nama alat pengukur garis lurus belajar ini:', 'assets/img/questions/penggaris.svg', 'E', '{\"display_word\":\"P_NGGARIS\",\"full_word\":\"PENGGARIS\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Kata yang tepat untuk gambar alat belajar ini adalah PENGGARIS.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(132, 1, 4, 2597, 'Lengkapi nama profesi penyembuh orang sakit ini:', 'assets/img/questions/dokter.svg', 'O', '{\"display_word\":\"D_KTER\",\"full_word\":\"DOKTER\",\"choices\":[\"O\",\"A\",\"E\",\"I\"]}', 'Kata yang tepat untuk gambar profesi ini adalah DOKTER.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(133, 1, 4, 2632, 'Lengkapi nama petugas penjaga keamanan warga ini:', 'assets/img/questions/polisi.svg', 'O', '{\"display_word\":\"P_LISI\",\"full_word\":\"POLISI\",\"choices\":[\"O\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar petugas ini adalah POLISI.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(134, 1, 5, 1995, 'Lengkapi nama fenomena warna langit ini:', 'assets/img/questions/pelangi.svg', 'E', '{\"display_word\":\"P_LANGI\",\"full_word\":\"PELANGI\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah PELANGI', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(135, 1, 5, 2000, 'Lengkapi nama benda langit penerang siang:', 'assets/img/questions/matahari.svg', 'A', '{\"display_word\":\"M_TAHARI\",\"full_word\":\"MATAHARI\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Master kosakata yang tepat adalah MATAHARI', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(136, 1, 5, 2001, 'Lengkapi nama lain dari bulan malam:', 'assets/img/questions/bulan.svg', 'E', '{\"display_word\":\"R_MBULAN\",\"full_word\":\"REMBULAN\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah REMBULAN', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(137, 1, 5, 2604, 'Lengkapi nama pesawat berbaling-baling atas ini:', 'assets/img/questions/helikopter.svg', 'E', '{\"display_word\":\"H_LIKOPTER\",\"full_word\":\"HELIKOPTER\",\"choices\":[\"E\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar pesawat ini adalah HELIKOPTER.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(138, 1, 5, 2648, 'Lengkapi nama kendaraan besar pengangkut barang ini:', 'assets/img/questions/truk.svg', 'U', '{\"display_word\":\"TR_K\",\"full_word\":\"TRUK\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat untuk gambar kendaraan ini adalah TRUK.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(139, 1, 5, 2004, 'Lengkapi bentang alam dataran tinggi ini:', 'assets/img/questions/gunung.svg', 'U', '{\"display_word\":\"G_NUNG\",\"full_word\":\"GUNUNG\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Master kosakata yang tepat adalah GUNUNG', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(140, 1, 5, 2005, 'Lengkapi nama tanaman tinggi rindang berdaun hijau ini:', 'assets/img/questions/pohon.svg', 'O', '{\"display_word\":\"P_HON\",\"full_word\":\"POHON\",\"choices\":[\"O\",\"A\",\"I\",\"U\"]}', 'Kata yang tepat untuk gambar tanaman ini adalah POHON.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(141, 1, 5, 2006, 'Lengkapi nama kendaraan kayu pengarung sungai ini:', 'assets/img/questions/perahu.svg', 'E', '{\"display_word\":\"P_RAHU\",\"full_word\":\"PERAHU\",\"choices\":[\"E\",\"A\",\"O\",\"I\"]}', 'Kata yang tepat untuk gambar kendaraan air ini adalah PERAHU.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(142, 1, 5, 2553, 'Lengkapi nama kendaraan umum berpenumpang banyak ini:', 'assets/img/questions/bus.svg', 'U', '{\"display_word\":\"B_S\",\"full_word\":\"BUS\",\"choices\":[\"U\",\"O\",\"A\",\"I\"]}', 'Kata yang tepat untuk gambar kendaraan ini adalah BUS.', 'active', '2026-11-25 21:01:04', '2026-11-27 11:34:03'),
(143, 1, 5, 2007, 'Lengkapi simbol kebangsaan merah putih:', 'assets/img/questions/bendera.svg', 'E', '{\"display_word\":\"B_NDERA\",\"full_word\":\"BENDERA\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah BENDERA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(144, 1, 5, 2008, 'Lengkapi lambang negara Indonesia:', 'assets/img/questions/garuda.svg', 'A', '{\"display_word\":\"G_RUDA\",\"full_word\":\"GARUDA\",\"choices\":[\"A\",\"I\",\"U\",\"E\"]}', 'Master kosakata yang tepat adalah GARUDA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(145, 1, 5, 1999, 'Lengkapi nama perangkat elektronik pintar:', 'assets/img/questions/komputer.svg', 'O', '{\"display_word\":\"K_MPUTER\",\"full_word\":\"KOMPUTER\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Master kosakata yang tepat adalah KOMPUTER', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(146, 1, 5, 2009, 'Lengkapi mesin otomatis canggih ini:', 'assets/img/questions/robot.svg', 'O', '{\"display_word\":\"R_BOT\",\"full_word\":\"ROBOT\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Master kosakata yang tepat adalah ROBOT', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(147, 1, 5, 2010, 'Lengkapi kendaraan darat di atas rel:', 'assets/img/questions/kereta.svg', 'E', '{\"display_word\":\"K_RETA\",\"full_word\":\"KERETA\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah KERETA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(148, 1, 5, 2011, 'Lengkapi kendaraan terbang di langit:', 'assets/img/questions/pesawat.svg', 'E', '{\"display_word\":\"P_SAWAT\",\"full_word\":\"PESAWAT\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah PESAWAT', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(149, 1, 5, 2002, 'Lengkapi wahana luar angkasa ini:', 'assets/img/questions/roket.svg', 'O', '{\"display_word\":\"R_KET\",\"full_word\":\"ROKET\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Master kosakata yang tepat adalah ROKET', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(150, 1, 5, 2003, 'Lengkapi kendaraan air pengarung laut:', 'assets/img/questions/kapal.svg', 'A', '{\"display_word\":\"K_PAL\",\"full_word\":\"KAPAL\",\"choices\":[\"A\",\"I\",\"U\",\"O\"]}', 'Master kosakata yang tepat adalah KAPAL', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(151, 1, 5, 2012, 'Lengkapi kendaraan roda dua berkayuh:', 'assets/img/questions/sepeda.svg', 'E', '{\"display_word\":\"S_PEDA\",\"full_word\":\"SEPEDA\",\"choices\":[\"E\",\"A\",\"I\",\"O\"]}', 'Master kosakata yang tepat adalah SEPEDA', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(152, 1, 5, 2013, 'Lengkapi kendaraan roda empat keluarga:', 'assets/img/questions/mobil.svg', 'O', '{\"display_word\":\"M_BIL\",\"full_word\":\"MOBIL\",\"choices\":[\"O\",\"U\",\"A\",\"I\"]}', 'Master kosakata yang tepat adalah MOBIL', 'active', '2026-11-25 21:01:04', '2026-11-26 19:39:16'),
(153, 2, 7, 2014, 'Ada berapa jumlah buah apel merah di atas?', 'assets/img/questions/count_apple_6.svg', '6', '{\"object_type\":\"apel\",\"count\":6,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Jumlah apel yang benar adalah 6', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(154, 2, 7, 2015, 'Ada berapa jumlah bola mainan di atas?', 'assets/img/questions/count_ball_6.svg', '6', '{\"object_type\":\"bola\",\"count\":6,\"choices\":[\"4\",\"5\",\"6\",\"7\"]}', 'Jumlah bola yang benar adalah 6', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(155, 2, 7, 41, 'Ada berapa permen manis di atas?', 'assets/img/questions/count_candy_6.svg', '6', '{\"object_type\":\"permen\",\"count\":6,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Jumlah permen yang benar adalah 6', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(156, 2, 7, 2016, 'Ada berapa tangkai bunga cantik di taman?', 'assets/img/questions/count_flower_7.svg', '7', '{\"object_type\":\"bunga\",\"count\":7,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Jumlah bunga yang benar adalah 7', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(157, 2, 7, 2017, 'Ada berapa balon warna-warni terbang?', 'assets/img/questions/count_balloon_7.svg', '7', '{\"object_type\":\"balon\",\"count\":7,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Jumlah balon yang benar adalah 7', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16');
INSERT INTO `questions` (`id`, `game_id`, `level_id`, `image_id`, `question_text`, `question_image`, `correct_answer`, `options`, `explanation`, `status`, `created_at`, `updated_at`) VALUES
(158, 2, 7, 42, 'Ada berapa bintang bersinar terang di malam hari?', 'assets/img/questions/count_star_7.svg', '7', '{\"object_type\":\"bintang\",\"count\":7,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Jumlah bintang yang benar adalah 7', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(159, 2, 7, 43, 'Ada berapa buah jeruk manis segar?', 'assets/img/questions/count_orange_8.svg', '8', '{\"object_type\":\"jeruk\",\"count\":8,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Jumlah jeruk yang benar adalah 8', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(160, 2, 7, 2018, 'Ada berapa permen lolipop warna-warni?', 'assets/img/questions/count_candy_8.svg', '8', '{\"object_type\":\"permen\",\"count\":8,\"choices\":[\"7\",\"8\",\"9\",\"10\"]}', 'Jumlah permen yang benar adalah 8', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(161, 2, 7, 2019, 'Ada berapa buah apel renyah di atas?', 'assets/img/questions/count_apple_8.svg', '8', '{\"object_type\":\"apel\",\"count\":8,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Jumlah apel yang benar adalah 8', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(162, 2, 7, 2020, 'Ada berapa jumlah bintang bertaburan di atas?', 'assets/img/questions/count_star_9.svg', '9', '{\"object_type\":\"bintang\",\"count\":9,\"choices\":[\"7\",\"8\",\"9\",\"10\"]}', 'Jumlah bintang yang benar adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(163, 2, 7, 2021, 'Ada berapa jumlah buah apel di atas?', 'assets/img/questions/count_apple_9.svg', '9', '{\"object_type\":\"apel\",\"count\":9,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Jumlah apel yang benar adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(164, 2, 7, 2022, 'Ada berapa jumlah buah jeruk di keranjang?', 'assets/img/questions/count_orange_9.svg', '9', '{\"object_type\":\"jeruk\",\"count\":9,\"choices\":[\"7\",\"8\",\"9\",\"10\"]}', 'Jumlah jeruk yang benar adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(165, 2, 7, 2023, 'Ada berapa permen manis beraneka rasa?', 'assets/img/questions/count_candy_9.svg', '9', '{\"object_type\":\"permen\",\"count\":9,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Jumlah permen yang benar adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(166, 2, 7, 46, 'Ada berapa jumlah balon pesta yang terbang?', 'assets/img/questions/count_balloon_10.svg', '10', '{\"object_type\":\"balon\",\"count\":10,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Jumlah balon yang benar adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(167, 2, 7, 2024, 'Ada berapa jumlah bintang emas di atas?', 'assets/img/questions/count_star_10.svg', '10', '{\"object_type\":\"bintang\",\"count\":10,\"choices\":[\"9\",\"10\",\"11\",\"12\"]}', 'Jumlah bintang yang benar adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(168, 2, 7, 2025, 'Ada berapa kuntum bunga mekar yang indah?', 'assets/img/questions/count_flower_10.svg', '10', '{\"object_type\":\"bunga\",\"count\":10,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Jumlah bunga yang benar adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(169, 2, 7, 2026, 'Ada berapa buah apel merah ranum di atas?', 'assets/img/questions/count_apple_10.svg', '10', '{\"object_type\":\"apel\",\"count\":10,\"choices\":[\"9\",\"10\",\"11\",\"12\"]}', 'Jumlah apel yang benar adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(170, 2, 8, 2027, 'Hitung total: 2 apel ditambah 1 apel = ?', 'assets/img/questions/add_2_1_apel.svg', '3', '{\"object_type\":\"apel\",\"count\":3,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Hasil penjumlahan 2 + 1 adalah 3', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(171, 2, 8, 2028, 'Hitung total: 2 bintang ditambah 2 bintang = ?', 'assets/img/questions/add_2_2_bintang.svg', '4', '{\"object_type\":\"bintang\",\"count\":4,\"choices\":[\"3\",\"4\",\"5\",\"6\"]}', 'Hasil penjumlahan 2 + 2 adalah 4', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(172, 2, 8, 2029, 'Hitung total: 3 jeruk ditambah 1 jeruk = ?', 'assets/img/questions/add_3_1_jeruk.svg', '4', '{\"object_type\":\"jeruk\",\"count\":4,\"choices\":[\"2\",\"3\",\"4\",\"5\"]}', 'Hasil penjumlahan 3 + 1 adalah 4', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(173, 2, 8, 2030, 'Hitung total: 3 bunga ditambah 3 bunga = ?', 'assets/img/questions/add_3_3_bunga.svg', '6', '{\"object_type\":\"bunga\",\"count\":6,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Hasil penjumlahan 3 + 3 adalah 6', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(174, 2, 8, 2031, 'Hitung total: 4 balon ditambah 2 balon = ?', 'assets/img/questions/add_4_2_balon.svg', '6', '{\"object_type\":\"balon\",\"count\":6,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Hasil penjumlahan 4 + 2 adalah 6', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(175, 2, 8, 2032, 'Hitung total: 4 permen ditambah 3 permen = ?', 'assets/img/questions/add_4_3_permen.svg', '7', '{\"object_type\":\"permen\",\"count\":7,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Hasil penjumlahan 4 + 3 adalah 7', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(176, 2, 8, 2033, 'Hitung total: 5 bintang ditambah 2 bintang = ?', 'assets/img/questions/add_5_2_bintang.svg', '7', '{\"object_type\":\"bintang\",\"count\":7,\"choices\":[\"5\",\"6\",\"7\",\"8\"]}', 'Hasil penjumlahan 5 + 2 adalah 7', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(177, 2, 8, 2034, 'Hitung total: 4 apel ditambah 4 apel = ?', 'assets/img/questions/add_4_4_apel.svg', '8', '{\"object_type\":\"apel\",\"count\":8,\"choices\":[\"6\",\"7\",\"8\",\"9\"]}', 'Hasil penjumlahan 4 + 4 adalah 8', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(178, 2, 8, 2035, 'Hitung total: 5 jeruk ditambah 3 jeruk = ?', 'assets/img/questions/add_5_3_jeruk.svg', '8', '{\"object_type\":\"jeruk\",\"count\":8,\"choices\":[\"7\",\"8\",\"9\",\"10\"]}', 'Hasil penjumlahan 5 + 3 adalah 8', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(179, 2, 8, 2036, 'Hitung total: 5 balon ditambah 4 balon = ?', 'assets/img/questions/add_5_4_balon.svg', '9', '{\"object_type\":\"balon\",\"count\":9,\"choices\":[\"7\",\"8\",\"9\",\"10\"]}', 'Hasil penjumlahan 5 + 4 adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(180, 2, 8, 2037, 'Hitung total: 6 bunga ditambah 3 bunga = ?', 'assets/img/questions/add_6_3_bunga.svg', '9', '{\"object_type\":\"bunga\",\"count\":9,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Hasil penjumlahan 6 + 3 adalah 9', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(181, 2, 8, 2038, 'Hitung total: 5 permen ditambah 5 permen = ?', 'assets/img/questions/add_5_5_permen.svg', '10', '{\"object_type\":\"permen\",\"count\":10,\"choices\":[\"8\",\"9\",\"10\",\"11\"]}', 'Hasil penjumlahan 5 + 5 adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(182, 2, 8, 2039, 'Hitung total: 6 bintang ditambah 4 bintang = ?', 'assets/img/questions/add_6_4_bintang.svg', '10', '{\"object_type\":\"bintang\",\"count\":10,\"choices\":[\"9\",\"10\",\"11\",\"12\"]}', 'Hasil penjumlahan 6 + 4 adalah 10', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(183, 2, 8, 2040, 'Hitung total: 7 apel ditambah 4 apel = ?', 'assets/img/questions/add_7_4_apel.svg', '11', '{\"object_type\":\"apel\",\"count\":11,\"choices\":[\"9\",\"10\",\"11\",\"12\"]}', 'Hasil penjumlahan 7 + 4 adalah 11', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(184, 2, 8, 2041, 'Hitung total: 6 jeruk ditambah 6 jeruk = ?', 'assets/img/questions/add_6_6_jeruk.svg', '12', '{\"object_type\":\"jeruk\",\"count\":12,\"choices\":[\"10\",\"11\",\"12\",\"13\"]}', 'Hasil penjumlahan 6 + 6 adalah 12', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(185, 2, 8, 2042, 'Hitung total: 8 bunga ditambah 4 bunga = ?', 'assets/img/questions/add_8_4_bunga.svg', '12', '{\"object_type\":\"bunga\",\"count\":12,\"choices\":[\"11\",\"12\",\"13\",\"14\"]}', 'Hasil penjumlahan 8 + 4 adalah 12', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(186, 2, 8, 2043, 'Hitung total: 7 balon ditambah 6 balon = ?', 'assets/img/questions/add_7_6_balon.svg', '13', '{\"object_type\":\"balon\",\"count\":13,\"choices\":[\"11\",\"12\",\"13\",\"14\"]}', 'Hasil penjumlahan 7 + 6 adalah 13', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(187, 2, 8, 2044, 'Hitung total: 8 permen ditambah 6 permen = ?', 'assets/img/questions/add_8_6_permen.svg', '14', '{\"object_type\":\"permen\",\"count\":14,\"choices\":[\"12\",\"13\",\"14\",\"15\"]}', 'Hasil penjumlahan 8 + 6 adalah 14', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(188, 2, 8, 2045, 'Hitung total: 9 bintang ditambah 6 bintang = ?', 'assets/img/questions/add_9_6_bintang.svg', '15', '{\"object_type\":\"bintang\",\"count\":15,\"choices\":[\"13\",\"14\",\"15\",\"16\"]}', 'Hasil penjumlahan 9 + 6 adalah 15', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(189, 2, 9, 2046, 'Hitung cepat: 7 apel ditambah 5 apel = ?', 'assets/img/questions/add_7_5_apel.svg', '12', '{\"object_type\":\"apel\",\"count\":12,\"choices\":[\"10\",\"11\",\"12\",\"13\"]}', 'Hasil hitung cepat 7 + 5 adalah 12', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(190, 2, 9, 2047, 'Hitung cepat: 8 jeruk ditambah 5 jeruk = ?', 'assets/img/questions/add_8_5_jeruk.svg', '13', '{\"object_type\":\"jeruk\",\"count\":13,\"choices\":[\"11\",\"12\",\"13\",\"14\"]}', 'Hasil hitung cepat 8 + 5 adalah 13', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(191, 2, 9, 2048, 'Hitung cepat: 9 bintang ditambah 4 bintang = ?', 'assets/img/questions/add_9_4_bintang.svg', '13', '{\"object_type\":\"bintang\",\"count\":13,\"choices\":[\"12\",\"13\",\"14\",\"15\"]}', 'Hasil hitung cepat 9 + 4 adalah 13', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(192, 2, 9, 2049, 'Hitung cepat: 8 bunga ditambah 6 bunga = ?', 'assets/img/questions/add_8_6_bunga.svg', '14', '{\"object_type\":\"bunga\",\"count\":14,\"choices\":[\"12\",\"13\",\"14\",\"15\"]}', 'Hasil hitung cepat 8 + 6 adalah 14', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(193, 2, 9, 2050, 'Hitung cepat: 10 balon ditambah 4 balon = ?', 'assets/img/questions/add_10_4_balon.svg', '14', '{\"object_type\":\"balon\",\"count\":14,\"choices\":[\"13\",\"14\",\"15\",\"16\"]}', 'Hasil hitung cepat 10 + 4 adalah 14', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(194, 2, 9, 2051, 'Hitung cepat: 9 permen ditambah 6 permen = ?', 'assets/img/questions/add_9_6_permen.svg', '15', '{\"object_type\":\"permen\",\"count\":15,\"choices\":[\"13\",\"14\",\"15\",\"16\"]}', 'Hasil hitung cepat 9 + 6 adalah 15', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(195, 2, 9, 2052, 'Hitung cepat: 10 apel ditambah 5 apel = ?', 'assets/img/questions/add_10_5_apel.svg', '15', '{\"object_type\":\"apel\",\"count\":15,\"choices\":[\"14\",\"15\",\"16\",\"17\"]}', 'Hasil hitung cepat 10 + 5 adalah 15', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(196, 2, 9, 2053, 'Hitung cepat: 8 jeruk ditambah 8 jeruk = ?', 'assets/img/questions/add_8_8_jeruk.svg', '16', '{\"object_type\":\"jeruk\",\"count\":16,\"choices\":[\"14\",\"15\",\"16\",\"17\"]}', 'Hasil hitung cepat 8 + 8 adalah 16', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(197, 2, 9, 2054, 'Hitung cepat: 9 bintang ditambah 7 bintang = ?', 'assets/img/questions/add_9_7_bintang.svg', '16', '{\"object_type\":\"bintang\",\"count\":16,\"choices\":[\"15\",\"16\",\"17\",\"18\"]}', 'Hasil hitung cepat 9 + 7 adalah 16', 'active', '2026-11-25 21:02:39', '2026-11-26 19:39:16'),
(198, 2, 9, 2055, 'Hitung cepat: 10 bunga ditambah 6 bunga = ?', 'assets/img/questions/add_10_6_bunga.svg', '16', '{\"object_type\":\"bunga\",\"count\":16,\"choices\":[\"14\",\"15\",\"16\",\"17\"]}', 'Hasil hitung cepat 10 + 6 adalah 16', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(199, 2, 9, 2056, 'Hitung cepat: 9 balon ditambah 8 balon = ?', 'assets/img/questions/add_9_8_balon.svg', '17', '{\"object_type\":\"balon\",\"count\":17,\"choices\":[\"15\",\"16\",\"17\",\"18\"]}', 'Hasil hitung cepat 9 + 8 adalah 17', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(200, 2, 9, 2057, 'Hitung cepat: 10 permen ditambah 7 permen = ?', 'assets/img/questions/add_10_7_permen.svg', '17', '{\"object_type\":\"permen\",\"count\":17,\"choices\":[\"16\",\"17\",\"18\",\"19\"]}', 'Hasil hitung cepat 10 + 7 adalah 17', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(201, 2, 9, 2058, 'Hitung cepat: 9 apel ditambah 9 apel = ?', 'assets/img/questions/add_9_9_apel.svg', '18', '{\"object_type\":\"apel\",\"count\":18,\"choices\":[\"16\",\"17\",\"18\",\"19\"]}', 'Hasil hitung cepat 9 + 9 adalah 18', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(202, 2, 9, 2059, 'Hitung cepat: 10 jeruk ditambah 8 jeruk = ?', 'assets/img/questions/add_10_8_jeruk.svg', '18', '{\"object_type\":\"jeruk\",\"count\":18,\"choices\":[\"17\",\"18\",\"19\",\"20\"]}', 'Hasil hitung cepat 10 + 8 adalah 18', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(203, 2, 9, 2060, 'Hitung cepat: 11 bintang ditambah 7 bintang = ?', 'assets/img/questions/add_11_7_bintang.svg', '18', '{\"object_type\":\"bintang\",\"count\":18,\"choices\":[\"16\",\"17\",\"18\",\"19\"]}', 'Hasil hitung cepat 11 + 7 adalah 18', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(204, 2, 9, 2061, 'Hitung cepat: 10 bunga ditambah 9 bunga = ?', 'assets/img/questions/add_10_9_bunga.svg', '19', '{\"object_type\":\"bunga\",\"count\":19,\"choices\":[\"17\",\"18\",\"19\",\"20\"]}', 'Hasil hitung cepat 10 + 9 adalah 19', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(205, 2, 9, 2062, 'Hitung cepat: 12 balon ditambah 7 balon = ?', 'assets/img/questions/add_12_7_balon.svg', '19', '{\"object_type\":\"balon\",\"count\":19,\"choices\":[\"18\",\"19\",\"20\",\"21\"]}', 'Hasil hitung cepat 12 + 7 adalah 19', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(206, 2, 9, 2063, 'Hitung cepat: 10 permen ditambah 10 permen = ?', 'assets/img/questions/add_10_10_permen.svg', '20', '{\"object_type\":\"permen\",\"count\":20,\"choices\":[\"18\",\"19\",\"20\",\"21\"]}', 'Hasil hitung cepat 10 + 10 adalah 20', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(207, 2, 9, 2064, 'Hitung cepat: 12 apel ditambah 8 apel = ?', 'assets/img/questions/add_12_8_apel.svg', '20', '{\"object_type\":\"apel\",\"count\":20,\"choices\":[\"18\",\"19\",\"20\",\"21\"]}', 'Hasil hitung cepat 12 + 8 adalah 20', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(208, 2, 10, 2065, 'Master berhitung: 11 bintang ditambah 10 bintang = ?', 'assets/img/questions/add_11_10_bintang.svg', '21', '{\"object_type\":\"bintang\",\"count\":21,\"choices\":[\"19\",\"20\",\"21\",\"22\"]}', 'Master hitung 11 + 10 adalah 21', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(209, 2, 10, 2066, 'Master berhitung: 12 apel ditambah 10 apel = ?', 'assets/img/questions/add_12_10_apel.svg', '22', '{\"object_type\":\"apel\",\"count\":22,\"choices\":[\"20\",\"21\",\"22\",\"23\"]}', 'Master hitung 12 + 10 adalah 22', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(210, 2, 10, 2067, 'Master berhitung: 15 jeruk ditambah 7 jeruk = ?', 'assets/img/questions/add_15_7_jeruk.svg', '22', '{\"object_type\":\"jeruk\",\"count\":22,\"choices\":[\"20\",\"21\",\"22\",\"23\"]}', 'Master hitung 15 + 7 adalah 22', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(211, 2, 10, 2068, 'Master berhitung: 14 bunga ditambah 9 bunga = ?', 'assets/img/questions/add_14_9_bunga.svg', '23', '{\"object_type\":\"bunga\",\"count\":23,\"choices\":[\"21\",\"22\",\"23\",\"24\"]}', 'Master hitung 14 + 9 adalah 23', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(212, 2, 10, 2069, 'Master berhitung: 15 balon ditambah 8 balon = ?', 'assets/img/questions/add_15_8_balon.svg', '23', '{\"object_type\":\"balon\",\"count\":23,\"choices\":[\"22\",\"23\",\"24\",\"25\"]}', 'Master hitung 15 + 8 adalah 23', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(213, 2, 10, 2070, 'Master berhitung: 16 permen ditambah 8 permen = ?', 'assets/img/questions/add_16_8_permen.svg', '24', '{\"object_type\":\"permen\",\"count\":24,\"choices\":[\"22\",\"23\",\"24\",\"25\"]}', 'Master hitung 16 + 8 adalah 24', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(214, 2, 10, 2071, 'Master berhitung: 12 apel ditambah 12 apel = ?', 'assets/img/questions/add_12_12_apel.svg', '24', '{\"object_type\":\"apel\",\"count\":24,\"choices\":[\"23\",\"24\",\"25\",\"26\"]}', 'Master hitung 12 + 12 adalah 24', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(215, 2, 10, 2072, 'Master berhitung: 15 jeruk ditambah 10 jeruk = ?', 'assets/img/questions/add_15_10_jeruk.svg', '25', '{\"object_type\":\"jeruk\",\"count\":25,\"choices\":[\"23\",\"24\",\"25\",\"26\"]}', 'Master hitung 15 + 10 adalah 25', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(216, 2, 10, 2073, 'Master berhitung: 20 bintang ditambah 5 bintang = ?', 'assets/img/questions/add_20_5_bintang.svg', '25', '{\"object_type\":\"bintang\",\"count\":25,\"choices\":[\"24\",\"25\",\"26\",\"27\"]}', 'Master hitung 20 + 5 adalah 25', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(217, 2, 10, 2074, 'Master berhitung: 16 bunga ditambah 10 bunga = ?', 'assets/img/questions/add_16_10_bunga.svg', '26', '{\"object_type\":\"bunga\",\"count\":26,\"choices\":[\"24\",\"25\",\"26\",\"27\"]}', 'Master hitung 16 + 10 adalah 26', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(218, 2, 10, 2075, 'Master berhitung: 18 balon ditambah 8 balon = ?', 'assets/img/questions/add_18_8_balon.svg', '26', '{\"object_type\":\"balon\",\"count\":26,\"choices\":[\"25\",\"26\",\"27\",\"28\"]}', 'Master hitung 18 + 8 adalah 26', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(219, 2, 10, 2076, 'Master berhitung: 17 permen ditambah 10 permen = ?', 'assets/img/questions/add_17_10_permen.svg', '27', '{\"object_type\":\"permen\",\"count\":27,\"choices\":[\"25\",\"26\",\"27\",\"28\"]}', 'Master hitung 17 + 10 adalah 27', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(220, 2, 10, 2077, 'Master berhitung: 20 apel ditambah 7 apel = ?', 'assets/img/questions/add_20_7_apel.svg', '27', '{\"object_type\":\"apel\",\"count\":27,\"choices\":[\"26\",\"27\",\"28\",\"29\"]}', 'Master hitung 20 + 7 adalah 27', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(221, 2, 10, 2078, 'Master berhitung: 18 jeruk ditambah 10 jeruk = ?', 'assets/img/questions/add_18_10_jeruk.svg', '28', '{\"object_type\":\"jeruk\",\"count\":28,\"choices\":[\"26\",\"27\",\"28\",\"29\"]}', 'Master hitung 18 + 10 adalah 28', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(222, 2, 10, 2079, 'Master berhitung: 20 bintang ditambah 8 bintang = ?', 'assets/img/questions/add_20_8_bintang.svg', '28', '{\"object_type\":\"bintang\",\"count\":28,\"choices\":[\"27\",\"28\",\"29\",\"30\"]}', 'Master hitung 20 + 8 adalah 28', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(223, 2, 10, 2080, 'Master berhitung: 19 bunga ditambah 10 bunga = ?', 'assets/img/questions/add_19_10_bunga.svg', '29', '{\"object_type\":\"bunga\",\"count\":29,\"choices\":[\"27\",\"28\",\"29\",\"30\"]}', 'Master hitung 19 + 10 adalah 29', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(224, 2, 10, 2081, 'Master berhitung: 20 balon ditambah 9 balon = ?', 'assets/img/questions/add_20_9_balon.svg', '29', '{\"object_type\":\"balon\",\"count\":29,\"choices\":[\"28\",\"29\",\"30\",\"31\"]}', 'Master hitung 20 + 9 adalah 29', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(225, 2, 10, 2082, 'Master berhitung: 15 permen ditambah 15 permen = ?', 'assets/img/questions/add_15_15_permen.svg', '30', '{\"object_type\":\"permen\",\"count\":30,\"choices\":[\"28\",\"29\",\"30\",\"31\"]}', 'Master hitung 15 + 15 adalah 30', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(226, 2, 10, 2083, 'Master berhitung: 20 apel ditambah 10 apel = ?', 'assets/img/questions/add_20_10_apel.svg', '30', '{\"object_type\":\"apel\",\"count\":30,\"choices\":[\"28\",\"29\",\"30\",\"31\"]}', 'Master hitung 20 + 10 adalah 30', 'active', '2026-11-25 21:02:40', '2026-11-26 19:39:16'),
(227, 3, 12, NULL, 'Manakah gambar buah JERUK kaya vitamin C?', NULL, 'Jeruk', '{\"choices\":[{\"label\":\"Jeruk\",\"image\":\"assets\\/img\\/choices\\/jeruk.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Anggur\",\"image\":\"assets\\/img\\/choices\\/anggur.svg\"}]}', 'Pilihan yang benar adalah Jeruk', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(228, 3, 12, NULL, 'Manakah gambar buah ANGGUR bergelantungan ungu?', NULL, 'Anggur', '{\"choices\":[{\"label\":\"Anggur\",\"image\":\"assets\\/img\\/choices\\/anggur.svg\"},{\"label\":\"Semangka\",\"image\":\"assets\\/img\\/choices\\/semangka.svg\"},{\"label\":\"Jeruk\",\"image\":\"assets\\/img\\/choices\\/jeruk.svg\"},{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"}]}', 'Pilihan yang benar adalah Anggur', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(229, 3, 12, NULL, 'Manakah gambar buah SEMANGKA manis dan berair?', NULL, 'Semangka', '{\"choices\":[{\"label\":\"Semangka\",\"image\":\"assets\\/img\\/choices\\/semangka.svg\"},{\"label\":\"Melon\",\"image\":\"assets\\/img\\/choices\\/melon.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"}]}', 'Pilihan yang benar adalah Semangka', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(230, 3, 12, NULL, 'Manakah gambar buah STROBERI merah berbintik?', NULL, 'Stroberi', '{\"choices\":[{\"label\":\"Stroberi\",\"image\":\"assets\\/img\\/choices\\/stroberi.svg\"},{\"label\":\"Ceri\",\"image\":\"assets\\/img\\/choices\\/ceri.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"},{\"label\":\"Anggur\",\"image\":\"assets\\/img\\/choices\\/anggur.svg\"}]}', 'Pilihan yang benar adalah Stroberi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(231, 3, 12, NULL, 'Manakah gambar buah NANAS berkulit mahkota?', NULL, 'Nanas', '{\"choices\":[{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"},{\"label\":\"Durian\",\"image\":\"assets\\/img\\/choices\\/durian.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Pepaya\",\"image\":\"assets\\/img\\/choices\\/pepaya.svg\"}]}', 'Pilihan yang benar adalah Nanas', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(232, 3, 12, NULL, 'Manakah gambar buah MELON manis bulat?', NULL, 'Melon', '{\"choices\":[{\"label\":\"Melon\",\"image\":\"assets\\/img\\/choices\\/melon.svg\"},{\"label\":\"Semangka\",\"image\":\"assets\\/img\\/choices\\/semangka.svg\"},{\"label\":\"Jeruk\",\"image\":\"assets\\/img\\/choices\\/jeruk.svg\"},{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"}]}', 'Pilihan yang benar adalah Melon', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(233, 3, 12, NULL, 'Manakah gambar buah PEPAYA oranye berkhasiat?', NULL, 'Pepaya', '{\"choices\":[{\"label\":\"Pepaya\",\"image\":\"assets\\/img\\/choices\\/pepaya.svg\"},{\"label\":\"Mangga\",\"image\":\"assets\\/img\\/choices\\/mangga.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Jeruk\",\"image\":\"assets\\/img\\/choices\\/jeruk.svg\"}]}', 'Pilihan yang benar adalah Pepaya', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(234, 3, 12, NULL, 'Manakah gambar buah MANGGA manis harum?', NULL, 'Mangga', '{\"choices\":[{\"label\":\"Mangga\",\"image\":\"assets\\/img\\/choices\\/mangga.svg\"},{\"label\":\"Pepaya\",\"image\":\"assets\\/img\\/choices\\/pepaya.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"},{\"label\":\"Alpukat\",\"image\":\"assets\\/img\\/choices\\/alpukat.svg\"}]}', 'Pilihan yang benar adalah Mangga', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(235, 3, 12, NULL, 'Manakah gambar sayur LABU kuning berukuran besar?', NULL, 'Labu', '{\"choices\":[{\"label\":\"Labu\",\"image\":\"assets\\/img\\/questions\\/labu.svg\"},{\"label\":\"Wortel\",\"image\":\"assets\\/img\\/choices\\/wortel.svg\"},{\"label\":\"Tomat\",\"image\":\"assets\\/img\\/choices\\/tomat.svg\"},{\"label\":\"Jagung\",\"image\":\"assets\\/img\\/choices\\/jagung.svg\"}]}', 'Pilihan yang benar adalah Labu', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(236, 3, 12, NULL, 'Manakah gambar sayur WORTEL oranye kesukaan kelinci?', NULL, 'Wortel', '{\"choices\":[{\"label\":\"Wortel\",\"image\":\"assets\\/img\\/choices\\/wortel.svg\"},{\"label\":\"Jagung\",\"image\":\"assets\\/img\\/choices\\/jagung.svg\"},{\"label\":\"Cabai\",\"image\":\"assets\\/img\\/choices\\/cabai.svg\"},{\"label\":\"Tomat\",\"image\":\"assets\\/img\\/choices\\/tomat.svg\"}]}', 'Pilihan yang benar adalah Wortel', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(237, 3, 12, NULL, 'Manakah gambar TOMAT merah bulat berair segar?', NULL, 'Tomat', '{\"choices\":[{\"label\":\"Tomat\",\"image\":\"assets\\/img\\/choices\\/tomat.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"},{\"label\":\"Ceri\",\"image\":\"assets\\/img\\/choices\\/ceri.svg\"},{\"label\":\"Stroberi\",\"image\":\"assets\\/img\\/choices\\/stroberi.svg\"}]}', 'Pilihan yang benar adalah Tomat', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(238, 3, 12, NULL, 'Manakah gambar JAGUNG manis bertabur biji kuning?', NULL, 'Jagung', '{\"choices\":[{\"label\":\"Jagung\",\"image\":\"assets\\/img\\/choices\\/jagung.svg\"},{\"label\":\"Wortel\",\"image\":\"assets\\/img\\/choices\\/wortel.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"}]}', 'Pilihan yang benar adalah Jagung', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(239, 3, 12, NULL, 'Manakah gambar CABAI merah berasa pedas?', NULL, 'Cabai', '{\"choices\":[{\"label\":\"Cabai\",\"image\":\"assets\\/img\\/choices\\/cabai.svg\"},{\"label\":\"Tomat\",\"image\":\"assets\\/img\\/choices\\/tomat.svg\"},{\"label\":\"Wortel\",\"image\":\"assets\\/img\\/choices\\/wortel.svg\"},{\"label\":\"Stroberi\",\"image\":\"assets\\/img\\/choices\\/stroberi.svg\"}]}', 'Pilihan yang benar adalah Cabai', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(240, 3, 12, NULL, 'Manakah gambar buah ALPUKAT berbiji bulat?', NULL, 'Alpukat', '{\"choices\":[{\"label\":\"Alpukat\",\"image\":\"assets\\/img\\/choices\\/alpukat.svg\"},{\"label\":\"Melon\",\"image\":\"assets\\/img\\/choices\\/melon.svg\"},{\"label\":\"Mangga\",\"image\":\"assets\\/img\\/choices\\/mangga.svg\"},{\"label\":\"Pepaya\",\"image\":\"assets\\/img\\/choices\\/pepaya.svg\"}]}', 'Pilihan yang benar adalah Alpukat', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(241, 3, 12, NULL, 'Manakah gambar buah CERI merah sepasang manis?', NULL, 'Ceri', '{\"choices\":[{\"label\":\"Ceri\",\"image\":\"assets\\/img\\/choices\\/ceri.svg\"},{\"label\":\"Anggur\",\"image\":\"assets\\/img\\/choices\\/anggur.svg\"},{\"label\":\"Stroberi\",\"image\":\"assets\\/img\\/choices\\/stroberi.svg\"},{\"label\":\"Apel\",\"image\":\"assets\\/img\\/choices\\/apel.svg\"}]}', 'Pilihan yang benar adalah Ceri', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(242, 3, 12, NULL, 'Manakah gambar buah DURIAN berduri tajam raja buah?', NULL, 'Durian', '{\"choices\":[{\"label\":\"Durian\",\"image\":\"assets\\/img\\/choices\\/durian.svg\"},{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"},{\"label\":\"Kelapa\",\"image\":\"assets\\/img\\/choices\\/kelapa.svg\"},{\"label\":\"Melon\",\"image\":\"assets\\/img\\/choices\\/melon.svg\"}]}', 'Pilihan yang benar adalah Durian', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(243, 3, 12, NULL, 'Manakah gambar KELAPA berserabut pohon pantai?', NULL, 'Kelapa', '{\"choices\":[{\"label\":\"Kelapa\",\"image\":\"assets\\/img\\/choices\\/kelapa.svg\"},{\"label\":\"Durian\",\"image\":\"assets\\/img\\/choices\\/durian.svg\"},{\"label\":\"Melon\",\"image\":\"assets\\/img\\/choices\\/melon.svg\"},{\"label\":\"Semangka\",\"image\":\"assets\\/img\\/choices\\/semangka.svg\"}]}', 'Pilihan yang benar adalah Kelapa', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(244, 3, 12, NULL, 'Manakah gambar buah LEMON kuning asam segar?', NULL, 'Lemon', '{\"choices\":[{\"label\":\"Lemon\",\"image\":\"assets\\/img\\/choices\\/lemon.svg\"},{\"label\":\"Jeruk\",\"image\":\"assets\\/img\\/choices\\/jeruk.svg\"},{\"label\":\"Pisang\",\"image\":\"assets\\/img\\/choices\\/pisang.svg\"},{\"label\":\"Nanas\",\"image\":\"assets\\/img\\/choices\\/nanas.svg\"}]}', 'Pilihan yang benar adalah Lemon', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(245, 3, 13, NULL, 'Manakah gambar PESAWAT yang terbang tinggi di angkasa?', NULL, 'Pesawat', '{\"choices\":[{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"},{\"label\":\"Helikopter\",\"image\":\"assets\\/img\\/choices\\/helikopter.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Kapal\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Pesawat', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(246, 3, 13, NULL, 'Manakah gambar KAPAL yang berlayar di atas lautan luas?', NULL, 'Kapal', '{\"choices\":[{\"label\":\"Kapal\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"},{\"label\":\"Perahu\",\"image\":\"assets\\/img\\/choices\\/perahu.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Kapal', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(247, 3, 13, NULL, 'Manakah gambar SEPEDA roda dua dikayuh tenaga kaki?', NULL, 'Sepeda', '{\"choices\":[{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Motor\",\"image\":\"assets\\/img\\/choices\\/motor.svg\"},{\"label\":\"Skuter\",\"image\":\"assets\\/img\\/choices\\/skuter.svg\"},{\"label\":\"Becak\",\"image\":\"assets\\/img\\/choices\\/becak.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Sepeda', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(248, 3, 13, NULL, 'Manakah gambar KERETA api yang berjalan di atas rel panjang?', NULL, 'Kereta', '{\"choices\":[{\"label\":\"Kereta\",\"image\":\"assets\\/img\\/choices\\/kereta.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Truk\",\"image\":\"assets\\/img\\/choices\\/truk.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Kereta', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(249, 3, 13, NULL, 'Manakah gambar BUS besar untuk mengantar banyak penumpang?', NULL, 'Bus', '{\"choices\":[{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"},{\"label\":\"Truk\",\"image\":\"assets\\/img\\/choices\\/truk.svg\"},{\"label\":\"Taksi\",\"image\":\"assets\\/img\\/choices\\/taksi.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Bus', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(250, 3, 13, NULL, 'Manakah gambar TRUK pengangkut barang-barang berat?', NULL, 'Truk', '{\"choices\":[{\"label\":\"Truk\",\"image\":\"assets\\/img\\/choices\\/truk.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"},{\"label\":\"Traktor\",\"image\":\"assets\\/img\\/choices\\/traktor.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Truk', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(251, 3, 13, NULL, 'Manakah gambar SEPEDA MOTOR bermesin roda dua?', NULL, 'Motor', '{\"choices\":[{\"label\":\"Motor\",\"image\":\"assets\\/img\\/choices\\/motor.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Skuter\",\"image\":\"assets\\/img\\/choices\\/skuter.svg\"},{\"label\":\"Becak\",\"image\":\"assets\\/img\\/choices\\/becak.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Motor', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(252, 3, 13, NULL, 'Manakah gambar HELIKOPTER berbaling-baling di atas?', NULL, 'Helikopter', '{\"choices\":[{\"label\":\"Helikopter\",\"image\":\"assets\\/img\\/choices\\/helikopter.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"},{\"label\":\"Roket\",\"image\":\"assets\\/img\\/choices\\/roket.svg\"},{\"label\":\"Kapal\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Helikopter', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(253, 3, 13, NULL, 'Manakah gambar ROKET penjelajah ruang angkasa?', NULL, 'Roket', '{\"choices\":[{\"label\":\"Roket\",\"image\":\"assets\\/img\\/choices\\/roket.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"},{\"label\":\"Helikopter\",\"image\":\"assets\\/img\\/choices\\/helikopter.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Roket', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(254, 3, 13, NULL, 'Manakah gambar PERAHU kayu yang didayung di danau?', NULL, 'Perahu', '{\"choices\":[{\"label\":\"Perahu\",\"image\":\"assets\\/img\\/choices\\/perahu.svg\"},{\"label\":\"Kapal\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Perahu', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(255, 3, 13, NULL, 'Manakah gambar BECAK tradisional beroda tiga?', NULL, 'Becak', '{\"choices\":[{\"label\":\"Becak\",\"image\":\"assets\\/img\\/choices\\/becak.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Bajaj\",\"image\":\"assets\\/img\\/choices\\/bajaj.svg\"},{\"label\":\"Motor\",\"image\":\"assets\\/img\\/choices\\/motor.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Becak', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(256, 3, 13, NULL, 'Manakah gambar TAKSI kuning pengantar keliling kota?', NULL, 'Taksi', '{\"choices\":[{\"label\":\"Taksi\",\"image\":\"assets\\/img\\/choices\\/taksi.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Truk\",\"image\":\"assets\\/img\\/choices\\/truk.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Taksi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(257, 3, 13, NULL, 'Manakah gambar AMBULANS penolong orang sakit bertanda palang?', NULL, 'Ambulans', '{\"choices\":[{\"label\":\"Ambulans\",\"image\":\"assets\\/img\\/choices\\/ambulans.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Taksi\",\"image\":\"assets\\/img\\/choices\\/taksi.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Ambulans', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(258, 3, 13, NULL, 'Manakah gambar SKUTER santai yang menyenangkan?', NULL, 'Skuter', '{\"choices\":[{\"label\":\"Skuter\",\"image\":\"assets\\/img\\/choices\\/skuter.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Motor\",\"image\":\"assets\\/img\\/choices\\/motor.svg\"},{\"label\":\"Becak\",\"image\":\"assets\\/img\\/choices\\/becak.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Skuter', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(259, 3, 13, NULL, 'Manakah gambar BAJAJ oranye beroda tiga yang khas?', NULL, 'Bajaj', '{\"choices\":[{\"label\":\"Bajaj\",\"image\":\"assets\\/img\\/choices\\/bajaj.svg\"},{\"label\":\"Becak\",\"image\":\"assets\\/img\\/choices\\/becak.svg\"},{\"label\":\"Taksi\",\"image\":\"assets\\/img\\/choices\\/taksi.svg\"},{\"label\":\"Motor\",\"image\":\"assets\\/img\\/choices\\/motor.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Bajaj', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(260, 3, 13, NULL, 'Manakah gambar TRAKTOR pembajak sawah petani?', NULL, 'Traktor', '{\"choices\":[{\"label\":\"Traktor\",\"image\":\"assets\\/img\\/choices\\/traktor.svg\"},{\"label\":\"Truk\",\"image\":\"assets\\/img\\/choices\\/truk.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Traktor', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(261, 3, 13, NULL, 'Manakah gambar PERAHU berlayar angin?', NULL, 'Perahu Layar', '{\"choices\":[{\"label\":\"Perahu Layar\",\"image\":\"assets\\/img\\/choices\\/perahu.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Sepeda\",\"image\":\"assets\\/img\\/choices\\/sepeda.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Perahu Layar', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(262, 3, 13, NULL, 'Manakah gambar KERETA ramah lingkungan di atas rel?', NULL, 'Kereta Listrik', '{\"choices\":[{\"label\":\"Kereta Listrik\",\"image\":\"assets\\/img\\/choices\\/kereta.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"},{\"label\":\"Kapal\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Kereta Listrik', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(263, 3, 13, NULL, 'Manakah gambar KAPAL feri besar penyeberang pulau?', NULL, 'Kapal Laut', '{\"choices\":[{\"label\":\"Kapal Laut\",\"image\":\"assets\\/img\\/choices\\/kapal.svg\"},{\"label\":\"Perahu\",\"image\":\"assets\\/img\\/choices\\/perahu.svg\"},{\"label\":\"Helikopter\",\"image\":\"assets\\/img\\/choices\\/helikopter.svg\"},{\"label\":\"Bus\",\"image\":\"assets\\/img\\/choices\\/bus.svg\"}]}', 'Jawaban kendaraan yang tepat adalah Kapal Laut', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(264, 3, 14, NULL, 'Manakah bentuk SEGITIGA dengan tiga sudut runcing?', NULL, 'Segitiga', '{\"choices\":[{\"label\":\"Segitiga\",\"image\":\"assets\\/img\\/choices\\/segitiga.svg\"},{\"label\":\"Kotak\",\"image\":\"assets\\/img\\/choices\\/kotak.svg\"},{\"label\":\"Lingkaran\",\"image\":\"assets\\/img\\/choices\\/lingkaran.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"}]}', 'Bentuk dan benda yang tepat adalah Segitiga', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(265, 3, 14, NULL, 'Manakah bentuk KOTAK persegi empat sisi sama panjang?', NULL, 'Kotak', '{\"choices\":[{\"label\":\"Kotak\",\"image\":\"assets\\/img\\/choices\\/kotak.svg\"},{\"label\":\"Segitiga\",\"image\":\"assets\\/img\\/choices\\/segitiga.svg\"},{\"label\":\"Lingkaran\",\"image\":\"assets\\/img\\/choices\\/lingkaran.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"}]}', 'Bentuk dan benda yang tepat adalah Kotak', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(266, 3, 14, NULL, 'Manakah bentuk BINTANG bercahaya lima sudut?', NULL, 'Bintang', '{\"choices\":[{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"},{\"label\":\"Hati\",\"image\":\"assets\\/img\\/choices\\/hati.svg\"},{\"label\":\"Lingkaran\",\"image\":\"assets\\/img\\/choices\\/lingkaran.svg\"},{\"label\":\"Segitiga\",\"image\":\"assets\\/img\\/choices\\/segitiga.svg\"}]}', 'Bentuk dan benda yang tepat adalah Bintang', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(267, 3, 14, NULL, 'Manakah bentuk HATI lambang cinta dan kasih sayang?', NULL, 'Hati', '{\"choices\":[{\"label\":\"Hati\",\"image\":\"assets\\/img\\/choices\\/hati.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"},{\"label\":\"Lingkaran\",\"image\":\"assets\\/img\\/choices\\/lingkaran.svg\"},{\"label\":\"Kotak\",\"image\":\"assets\\/img\\/choices\\/kotak.svg\"}]}', 'Bentuk dan benda yang tepat adalah Hati', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(268, 3, 14, NULL, 'Manakah gambar JAM dinding penunjuk angka waktu?', NULL, 'Jam', '{\"choices\":[{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"},{\"label\":\"Lampu\",\"image\":\"assets\\/img\\/choices\\/lampu.svg\"},{\"label\":\"Cermin\",\"image\":\"assets\\/img\\/choices\\/cermin.svg\"},{\"label\":\"Kacamata\",\"image\":\"assets\\/img\\/choices\\/kacamata.svg\"}]}', 'Bentuk dan benda yang tepat adalah Jam', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(269, 3, 14, NULL, 'Manakah gambar LAMPU bohlam penerang kamar?', NULL, 'Lampu', '{\"choices\":[{\"label\":\"Lampu\",\"image\":\"assets\\/img\\/choices\\/lampu.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"},{\"label\":\"Pintu\",\"image\":\"assets\\/img\\/choices\\/pintu.svg\"},{\"label\":\"Kunci\",\"image\":\"assets\\/img\\/choices\\/kunci.svg\"}]}', 'Bentuk dan benda yang tepat adalah Lampu', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(270, 3, 14, NULL, 'Manakah gambar PINTU kayu jalan masuk rumah?', NULL, 'Pintu', '{\"choices\":[{\"label\":\"Pintu\",\"image\":\"assets\\/img\\/choices\\/pintu.svg\"},{\"label\":\"Meja\",\"image\":\"assets\\/img\\/questions\\/meja.svg\"},{\"label\":\"Kursi\",\"image\":\"assets\\/img\\/questions\\/kursi.svg\"},{\"label\":\"Kasur\",\"image\":\"assets\\/img\\/questions\\/kasur.svg\"}]}', 'Bentuk dan benda yang tepat adalah Pintu', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(271, 3, 14, NULL, 'Manakah gambar MEJA tempat menaruh buku belajar?', NULL, 'Meja', '{\"choices\":[{\"label\":\"Meja\",\"image\":\"assets\\/img\\/questions\\/meja.svg\"},{\"label\":\"Kursi\",\"image\":\"assets\\/img\\/questions\\/kursi.svg\"},{\"label\":\"Pintu\",\"image\":\"assets\\/img\\/choices\\/pintu.svg\"},{\"label\":\"Kasur\",\"image\":\"assets\\/img\\/questions\\/kasur.svg\"}]}', 'Bentuk dan benda yang tepat adalah Meja', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(272, 3, 14, NULL, 'Manakah gambar KURSI kayu untuk duduk santai?', NULL, 'Kursi', '{\"choices\":[{\"label\":\"Kursi\",\"image\":\"assets\\/img\\/questions\\/kursi.svg\"},{\"label\":\"Meja\",\"image\":\"assets\\/img\\/questions\\/meja.svg\"},{\"label\":\"Kasur\",\"image\":\"assets\\/img\\/questions\\/kasur.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"}]}', 'Bentuk dan benda yang tepat adalah Kursi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(273, 3, 14, NULL, 'Manakah gambar TOPI pelindung kepala dari panas?', NULL, 'Topi', '{\"choices\":[{\"label\":\"Topi\",\"image\":\"assets\\/img\\/questions\\/topi.svg\"},{\"label\":\"Sepatu\",\"image\":\"assets\\/img\\/choices\\/sepatu.svg\"},{\"label\":\"Payung\",\"image\":\"assets\\/img\\/choices\\/payung.svg\"},{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\"}]}', 'Bentuk dan benda yang tepat adalah Topi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(274, 3, 14, NULL, 'Manakah gambar SEPATU alas kaki untuk berjalan?', NULL, 'Sepatu', '{\"choices\":[{\"label\":\"Sepatu\",\"image\":\"assets\\/img\\/choices\\/sepatu.svg\"},{\"label\":\"Topi\",\"image\":\"assets\\/img\\/questions\\/topi.svg\"},{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\"},{\"label\":\"Payung\",\"image\":\"assets\\/img\\/choices\\/payung.svg\"}]}', 'Bentuk dan benda yang tepat adalah Sepatu', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(275, 3, 14, NULL, 'Manakah gambar PAYUNG pelindung saat air hujan turun?', NULL, 'Payung', '{\"choices\":[{\"label\":\"Payung\",\"image\":\"assets\\/img\\/choices\\/payung.svg\"},{\"label\":\"Topi\",\"image\":\"assets\\/img\\/questions\\/topi.svg\"},{\"label\":\"Handuk\",\"image\":\"assets\\/img\\/questions\\/handuk.svg\"},{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\"}]}', 'Bentuk dan benda yang tepat adalah Payung', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(276, 3, 14, NULL, 'Manakah gambar TAS ransel sekolah untuk membawa buku?', NULL, 'Tas', '{\"choices\":[{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\"},{\"label\":\"Buku\",\"image\":\"assets\\/img\\/choices\\/buku.svg\"},{\"label\":\"Pensil\",\"image\":\"assets\\/img\\/choices\\/pensil.svg\"},{\"label\":\"Sepatu\",\"image\":\"assets\\/img\\/choices\\/sepatu.svg\"}]}', 'Bentuk dan benda yang tepat adalah Tas', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(277, 3, 14, NULL, 'Manakah gambar KACAMATA pelindung pandangan mata?', NULL, 'Kacamata', '{\"choices\":[{\"label\":\"Kacamata\",\"image\":\"assets\\/img\\/choices\\/kacamata.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"},{\"label\":\"Cermin\",\"image\":\"assets\\/img\\/choices\\/cermin.svg\"},{\"label\":\"Sisir\",\"image\":\"assets\\/img\\/choices\\/sisir.svg\"}]}', 'Bentuk dan benda yang tepat adalah Kacamata', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(278, 3, 14, NULL, 'Manakah gambar GUNTING alat pemotong kertas?', NULL, 'Gunting', '{\"choices\":[{\"label\":\"Gunting\",\"image\":\"assets\\/img\\/choices\\/gunting.svg\"},{\"label\":\"Pensil\",\"image\":\"assets\\/img\\/choices\\/pensil.svg\"},{\"label\":\"Penggaris\",\"image\":\"assets\\/img\\/choices\\/penggaris.svg\"},{\"label\":\"Sisir\",\"image\":\"assets\\/img\\/choices\\/sisir.svg\"}]}', 'Bentuk dan benda yang tepat adalah Gunting', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(279, 3, 14, NULL, 'Manakah gambar KUNCI untuk membuka gembok dan pintu?', NULL, 'Kunci', '{\"choices\":[{\"label\":\"Kunci\",\"image\":\"assets\\/img\\/choices\\/kunci.svg\"},{\"label\":\"Pintu\",\"image\":\"assets\\/img\\/choices\\/pintu.svg\"},{\"label\":\"Gunting\",\"image\":\"assets\\/img\\/choices\\/gunting.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"}]}', 'Bentuk dan benda yang tepat adalah Kunci', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(280, 3, 14, NULL, 'Manakah gambar CERMIN kaca untuk melihat diri?', NULL, 'Cermin', '{\"choices\":[{\"label\":\"Cermin\",\"image\":\"assets\\/img\\/choices\\/cermin.svg\"},{\"label\":\"Kacamata\",\"image\":\"assets\\/img\\/choices\\/kacamata.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"},{\"label\":\"Pintu\",\"image\":\"assets\\/img\\/choices\\/pintu.svg\"}]}', 'Bentuk dan benda yang tepat adalah Cermin', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(281, 3, 14, NULL, 'Manakah gambar EMBER wadah penampung air mandi?', NULL, 'Ember', '{\"choices\":[{\"label\":\"Ember\",\"image\":\"assets\\/img\\/choices\\/ember.svg\"},{\"label\":\"Gelas\",\"image\":\"assets\\/img\\/questions\\/gelas.svg\"},{\"label\":\"Botol\",\"image\":\"assets\\/img\\/questions\\/botol.svg\"},{\"label\":\"Piring\",\"image\":\"assets\\/img\\/questions\\/piring.svg\"}]}', 'Bentuk dan benda yang tepat adalah Ember', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(282, 3, 14, NULL, 'Manakah gambar SISIR perapih rambut setiap pagi?', NULL, 'Sisir', '{\"choices\":[{\"label\":\"Sisir\",\"image\":\"assets\\/img\\/choices\\/sisir.svg\"},{\"label\":\"Gunting\",\"image\":\"assets\\/img\\/choices\\/gunting.svg\"},{\"label\":\"Kacamata\",\"image\":\"assets\\/img\\/choices\\/kacamata.svg\"},{\"label\":\"Cermin\",\"image\":\"assets\\/img\\/choices\\/cermin.svg\"}]}', 'Bentuk dan benda yang tepat adalah Sisir', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(283, 3, 15, NULL, 'Manakah gambar PENSIL alat tulis untuk menggambar?', NULL, 'Pensil', '{\"choices\":[{\"label\":\"Pensil\",\"image\":\"assets\\/img\\/choices\\/pensil.svg\"},{\"label\":\"Buku\",\"image\":\"assets\\/img\\/choices\\/buku.svg\"},{\"label\":\"Penggaris\",\"image\":\"assets\\/img\\/choices\\/penggaris.svg\"},{\"label\":\"Tas\",\"image\":\"assets\\/img\\/choices\\/tas.svg\"}]}', 'Objek pengetahuan yang tepat adalah Pensil', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(284, 3, 15, NULL, 'Manakah gambar PENGGARIS lurus penentu ukuran?', NULL, 'Penggaris', '{\"choices\":[{\"label\":\"Penggaris\",\"image\":\"assets\\/img\\/choices\\/penggaris.svg\"},{\"label\":\"Pensil\",\"image\":\"assets\\/img\\/choices\\/pensil.svg\"},{\"label\":\"Buku\",\"image\":\"assets\\/img\\/choices\\/buku.svg\"},{\"label\":\"Gunting\",\"image\":\"assets\\/img\\/choices\\/gunting.svg\"}]}', 'Objek pengetahuan yang tepat adalah Penggaris', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(285, 3, 15, NULL, 'Manakah gambar GUNUNG tinggi yang megah di alam?', NULL, 'Gunung', '{\"choices\":[{\"label\":\"Gunung\",\"image\":\"assets\\/img\\/choices\\/gunung.svg\"},{\"label\":\"Pohon\",\"image\":\"assets\\/img\\/choices\\/pohon.svg\"},{\"label\":\"Rumah\",\"image\":\"assets\\/img\\/choices\\/rumah.svg\"},{\"label\":\"Pelangi\",\"image\":\"assets\\/img\\/choices\\/pelangi.svg\"}]}', 'Objek pengetahuan yang tepat adalah Gunung', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(286, 3, 15, NULL, 'Manakah gambar PELANGI tujuh warna indah di langit?', NULL, 'Pelangi', '{\"choices\":[{\"label\":\"Pelangi\",\"image\":\"assets\\/img\\/choices\\/pelangi.svg\"},{\"label\":\"Matahari\",\"image\":\"assets\\/img\\/choices\\/matahari.svg\"},{\"label\":\"Bulan\",\"image\":\"assets\\/img\\/choices\\/bulan.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"}]}', 'Objek pengetahuan yang tepat adalah Pelangi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40');
INSERT INTO `questions` (`id`, `game_id`, `level_id`, `image_id`, `question_text`, `question_image`, `correct_answer`, `options`, `explanation`, `status`, `created_at`, `updated_at`) VALUES
(287, 3, 15, NULL, 'Manakah gambar MATAHARI bola panas penerang siang?', NULL, 'Matahari', '{\"choices\":[{\"label\":\"Matahari\",\"image\":\"assets\\/img\\/choices\\/matahari.svg\"},{\"label\":\"Bulan\",\"image\":\"assets\\/img\\/choices\\/bulan.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"},{\"label\":\"Pelangi\",\"image\":\"assets\\/img\\/choices\\/pelangi.svg\"}]}', 'Objek pengetahuan yang tepat adalah Matahari', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(288, 3, 15, NULL, 'Manakah gambar BULAN sabit penghias langit malam?', NULL, 'Bulan', '{\"choices\":[{\"label\":\"Bulan\",\"image\":\"assets\\/img\\/choices\\/bulan.svg\"},{\"label\":\"Matahari\",\"image\":\"assets\\/img\\/choices\\/matahari.svg\"},{\"label\":\"Bintang\",\"image\":\"assets\\/img\\/choices\\/bintang.svg\"},{\"label\":\"Pelangi\",\"image\":\"assets\\/img\\/choices\\/pelangi.svg\"}]}', 'Objek pengetahuan yang tepat adalah Bulan', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(289, 3, 15, NULL, 'Manakah gambar BUNGA mekar harum di taman?', NULL, 'Bunga', '{\"choices\":[{\"label\":\"Bunga\",\"image\":\"assets\\/img\\/choices\\/bunga.svg\"},{\"label\":\"Pohon\",\"image\":\"assets\\/img\\/choices\\/pohon.svg\"},{\"label\":\"Gunung\",\"image\":\"assets\\/img\\/choices\\/gunung.svg\"},{\"label\":\"Rumah\",\"image\":\"assets\\/img\\/choices\\/rumah.svg\"}]}', 'Objek pengetahuan yang tepat adalah Bunga', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(290, 3, 15, NULL, 'Manakah gambar POHON rindang penghasil oksigen sejuk?', NULL, 'Pohon', '{\"choices\":[{\"label\":\"Pohon\",\"image\":\"assets\\/img\\/choices\\/pohon.svg\"},{\"label\":\"Bunga\",\"image\":\"assets\\/img\\/choices\\/bunga.svg\"},{\"label\":\"Gunung\",\"image\":\"assets\\/img\\/choices\\/gunung.svg\"},{\"label\":\"Rumah\",\"image\":\"assets\\/img\\/choices\\/rumah.svg\"}]}', 'Objek pengetahuan yang tepat adalah Pohon', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(291, 3, 15, NULL, 'Manakah gambar RUMAH tempat tinggal berkumpul bersama keluarga?', NULL, 'Rumah', '{\"choices\":[{\"label\":\"Rumah\",\"image\":\"assets\\/img\\/choices\\/rumah.svg\"},{\"label\":\"Pohon\",\"image\":\"assets\\/img\\/choices\\/pohon.svg\"},{\"label\":\"Gunung\",\"image\":\"assets\\/img\\/choices\\/gunung.svg\"},{\"label\":\"Komputer\",\"image\":\"assets\\/img\\/choices\\/komputer.svg\"}]}', 'Objek pengetahuan yang tepat adalah Rumah', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(292, 3, 15, NULL, 'Manakah gambar KOMPUTER perangkat digital belajar dan bekerja?', NULL, 'Komputer', '{\"choices\":[{\"label\":\"Komputer\",\"image\":\"assets\\/img\\/choices\\/komputer.svg\"},{\"label\":\"Robot\",\"image\":\"assets\\/img\\/choices\\/robot.svg\"},{\"label\":\"Jam\",\"image\":\"assets\\/img\\/choices\\/jam.svg\"},{\"label\":\"Buku\",\"image\":\"assets\\/img\\/choices\\/buku.svg\"}]}', 'Objek pengetahuan yang tepat adalah Komputer', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(293, 3, 15, NULL, 'Manakah gambar ROBOT mesin canggih masa depan?', NULL, 'Robot', '{\"choices\":[{\"label\":\"Robot\",\"image\":\"assets\\/img\\/choices\\/robot.svg\"},{\"label\":\"Komputer\",\"image\":\"assets\\/img\\/choices\\/komputer.svg\"},{\"label\":\"Mobil\",\"image\":\"assets\\/img\\/choices\\/mobil.svg\"},{\"label\":\"Pesawat\",\"image\":\"assets\\/img\\/choices\\/pesawat.svg\"}]}', 'Objek pengetahuan yang tepat adalah Robot', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(294, 3, 15, NULL, 'Manakah gambar BENDERA kebangsaan Merah Putih?', NULL, 'Bendera', '{\"choices\":[{\"label\":\"Bendera\",\"image\":\"assets\\/img\\/choices\\/bendera.svg\"},{\"label\":\"Garuda\",\"image\":\"assets\\/img\\/choices\\/garuda.svg\"},{\"label\":\"Rumah\",\"image\":\"assets\\/img\\/choices\\/rumah.svg\"},{\"label\":\"Pohon\",\"image\":\"assets\\/img\\/choices\\/pohon.svg\"}]}', 'Objek pengetahuan yang tepat adalah Bendera', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(295, 3, 15, NULL, 'Manakah profesi GURU pengajar ilmu di sekolah?', NULL, 'Guru', '{\"choices\":[{\"label\":\"Guru\",\"image\":\"assets\\/img\\/choices\\/guru.svg\"},{\"label\":\"Dokter\",\"image\":\"assets\\/img\\/choices\\/dokter.svg\"},{\"label\":\"Polisi\",\"image\":\"assets\\/img\\/choices\\/polisi.svg\"},{\"label\":\"Koki\",\"image\":\"assets\\/img\\/choices\\/koki.svg\"}]}', 'Objek pengetahuan yang tepat adalah Guru', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(296, 3, 15, NULL, 'Manakah profesi DOKTER yang penyembuhkan orang sakit?', 'assets/img/choices/dokter.svg', 'Dokter', '{\"choices\":[{\"label\":\"Dokter\",\"image\":\"assets\\/img\\/choices\\/dokter.svg\",\"image_id\":null},{\"label\":\"Guru\",\"image\":\"assets\\/img\\/choices\\/guru.svg\",\"image_id\":null},{\"label\":\"Polisi\",\"image\":\"assets\\/img\\/choices\\/polisi.svg\",\"image_id\":null},{\"label\":\"Pilot\",\"image\":\"assets\\/img\\/choices\\/pilot.svg\",\"image_id\":null}]}', 'Objek pengetahuan yang tepat adalah Dokter', 'active', '2026-11-25 21:02:40', '2026-11-28 20:59:43'),
(297, 3, 15, NULL, 'Manakah profesi POLISI penjaga keamanan masyarakat?', NULL, 'Polisi', '{\"choices\":[{\"label\":\"Polisi\",\"image\":\"assets\\/img\\/choices\\/polisi.svg\"},{\"label\":\"Tentara\",\"image\":\"assets\\/img\\/choices\\/tentara.svg\"},{\"label\":\"Guru\",\"image\":\"assets\\/img\\/choices\\/guru.svg\"},{\"label\":\"Pilot\",\"image\":\"assets\\/img\\/choices\\/pilot.svg\"}]}', 'Objek pengetahuan yang tepat adalah Polisi', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(298, 3, 15, NULL, 'Manakah profesi PILOT penerbang pesawat di angkasa?', NULL, 'Pilot', '{\"choices\":[{\"label\":\"Pilot\",\"image\":\"assets\\/img\\/choices\\/pilot.svg\"},{\"label\":\"Pelaut\",\"image\":\"assets\\/img\\/choices\\/pelaut.svg\"},{\"label\":\"Polisi\",\"image\":\"assets\\/img\\/choices\\/polisi.svg\"},{\"label\":\"Dokter\",\"image\":\"assets\\/img\\/choices\\/dokter.svg\"}]}', 'Objek pengetahuan yang tepat adalah Pilot', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(299, 3, 15, NULL, 'Manakah profesi PELAUT nahkoda kapal di samudra?', NULL, 'Pelaut', '{\"choices\":[{\"label\":\"Pelaut\",\"image\":\"assets\\/img\\/choices\\/pelaut.svg\"},{\"label\":\"Pilot\",\"image\":\"assets\\/img\\/choices\\/pilot.svg\"},{\"label\":\"Petani\",\"image\":\"assets\\/img\\/choices\\/petani.svg\"},{\"label\":\"Polisi\",\"image\":\"assets\\/img\\/choices\\/polisi.svg\"}]}', 'Objek pengetahuan yang tepat adalah Pelaut', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(300, 3, 15, NULL, 'Manakah profesi PETANI penanam padi di sawah?', NULL, 'Petani', '{\"choices\":[{\"label\":\"Petani\",\"image\":\"assets\\/img\\/choices\\/petani.svg\"},{\"label\":\"Koki\",\"image\":\"assets\\/img\\/choices\\/koki.svg\"},{\"label\":\"Pelaut\",\"image\":\"assets\\/img\\/choices\\/pelaut.svg\"},{\"label\":\"Guru\",\"image\":\"assets\\/img\\/choices\\/guru.svg\"}]}', 'Objek pengetahuan yang tepat adalah Petani', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40'),
(301, 3, 15, NULL, 'Manakah profesi KOKI juru masak masakan lezat?', NULL, 'Koki', '{\"choices\":[{\"label\":\"Koki\",\"image\":\"assets\\/img\\/choices\\/koki.svg\"},{\"label\":\"Petani\",\"image\":\"assets\\/img\\/choices\\/petani.svg\"},{\"label\":\"Dokter\",\"image\":\"assets\\/img\\/choices\\/dokter.svg\"},{\"label\":\"Guru\",\"image\":\"assets\\/img\\/choices\\/guru.svg\"}]}', 'Objek pengetahuan yang tepat adalah Koki', 'active', '2026-11-25 21:02:40', '2026-11-25 21:02:40');

-- --------------------------------------------------------

--
-- Table structure for table `session_answers`
--

CREATE TABLE `session_answers` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `player_answer` varchar(255) NOT NULL,
  `correct_answer` varchar(255) NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `answered_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'app_name', 'Ruang Peradaban'),
(3, 'points_per_correct', '10'),
(4, 'stars_tier_3', '18'),
(5, 'stars_tier_2', '15'),
(6, 'stars_tier_1', '10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `device_token_hash` (`device_token_hash`),
  ADD KEY `idx_device_token` (`device_token_hash`),
  ADD KEY `idx_player_id` (`player_id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `game_sessions`
--
ALTER TABLE `game_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_player_session` (`player_id`,`game_id`,`level_id`),
  ADD KEY `fk_sessions_game` (`game_id`),
  ADD KEY `fk_sessions_level` (`level_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_file_path` (`file_path`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_game_level` (`game_id`,`level_number`);

--
-- Indexes for table `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `player_achievements`
--
ALTER TABLE `player_achievements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_player_achievement` (`player_id`,`achievement_id`),
  ADD KEY `fk_pa_achievement` (`achievement_id`);

--
-- Indexes for table `player_progress`
--
ALTER TABLE `player_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_player_game` (`player_id`,`game_id`),
  ADD KEY `fk_progress_game` (`game_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_game_level` (`game_id`,`level_id`,`status`),
  ADD KEY `fk_questions_level` (`level_id`),
  ADD KEY `idx_question_image_id` (`image_id`);

--
-- Indexes for table `session_answers`
--
ALTER TABLE `session_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_answers_session` (`session_id`),
  ADD KEY `fk_answers_question` (`question_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `game_sessions`
--
ALTER TABLE `game_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46839;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `players`
--
ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `player_achievements`
--
ALTER TABLE `player_achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `player_progress`
--
ALTER TABLE `player_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=309;

--
-- AUTO_INCREMENT for table `session_answers`
--
ALTER TABLE `session_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=766;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `game_sessions`
--
ALTER TABLE `game_sessions`
  ADD CONSTRAINT `fk_sessions_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sessions_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sessions_player` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `levels`
--
ALTER TABLE `levels`
  ADD CONSTRAINT `fk_levels_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `player_achievements`
--
ALTER TABLE `player_achievements`
  ADD CONSTRAINT `fk_pa_achievement` FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pa_player` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `player_progress`
--
ALTER TABLE `player_progress`
  ADD CONSTRAINT `fk_progress_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_progress_player` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_questions_game` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_questions_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `session_answers`
--
ALTER TABLE `session_answers`
  ADD CONSTRAINT `fk_answers_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_answers_session` FOREIGN KEY (`session_id`) REFERENCES `game_sessions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
