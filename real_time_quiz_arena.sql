-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table real_time_quiz_arena.game_results
CREATE TABLE IF NOT EXISTS `game_results` (
  `result_id` int NOT NULL AUTO_INCREMENT,
  `player_id` int NOT NULL,
  `score` int NOT NULL,
  `total_correct` int NOT NULL,
  `total_questions` int NOT NULL,
  `average_response_time` float NOT NULL,
  `played_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`result_id`),
  KEY `player_id` (`player_id`),
  CONSTRAINT `game_results_ibfk_1` FOREIGN KEY (`player_id`) REFERENCES `players` (`player_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table real_time_quiz_arena.game_results: ~0 rows (approximately)

-- Dumping structure for table real_time_quiz_arena.players
CREATE TABLE IF NOT EXISTS `players` (
  `player_id` int NOT NULL AUTO_INCREMENT,
  `player_name` varchar(100) NOT NULL,
  `join_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`player_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table real_time_quiz_arena.players: ~0 rows (approximately)

-- Dumping structure for table real_time_quiz_arena.questions
CREATE TABLE IF NOT EXISTS `questions` (
  `question_id` int NOT NULL AUTO_INCREMENT,
  `question_text` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_answer` char(1) NOT NULL,
  PRIMARY KEY (`question_id`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table real_time_quiz_arena.questions: ~50 rows (approximately)
INSERT INTO `questions` (`question_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`) VALUES
	(1, 'Fungsi utama RAM pada komputer adalah?', 'Menyimpan data sementara saat program berjalan', 'Menyimpan data secara permanen', 'Menghubungkan komputer ke internet', 'Menampilkan gambar', 'A'),
	(2, 'Komponen yang menjalankan instruksi komputer adalah?', 'CPU', 'SSD', 'Monitor', 'RAM', 'A'),
	(3, 'Perangkat yang digunakan untuk memasukkan teks adalah?', 'Monitor', 'Projector', 'Keyboard', 'Speaker', 'C'),
	(4, 'Sistem operasi berfungsi untuk?', 'Menyimpan file ke printer', 'Mengelola perangkat keras dan aplikasi', 'Membuat koneksi listrik', 'Mengganti kapasitas RAM', 'B'),
	(5, 'SSD digunakan untuk?', 'Menyimpan data', 'Menampilkan suara', 'Mengatur jaringan', 'Memproses gambar', 'A'),
	(6, 'Ekstensi file dokumen Microsoft Word adalah?', '.jpg', '.docx', '.exe', '.mp3', 'B'),
	(7, 'Fungsi utama browser adalah?', 'Menyusun database', 'Memindai virus', 'Mengakses halaman web', 'Mengedit video', 'C'),
	(8, 'Perangkat yang menampilkan hasil proses komputer adalah?', 'Scanner', 'Keyboard', 'Mouse', 'Monitor', 'D'),
	(9, 'Istilah untuk perangkat keras komputer adalah?', 'Hardware', 'Software', 'Firmware', 'Shareware', 'A'),
	(10, 'Aplikasi yang berjalan di komputer disebut?', 'Hardware', 'Network', 'Storage', 'Software', 'D'),
	(11, 'Fungsi DNS adalah?', 'Mengatur tampilan website', 'Menghapus cache browser', 'Mengubah nama domain menjadi alamat IP', 'Mengenkripsi file lokal', 'C'),
	(12, 'Protokol yang umum digunakan untuk membuka halaman web adalah?', 'SSH', 'HTTP', 'SMTP', 'FTP', 'B'),
	(13, 'Alamat unik perangkat dalam jaringan disebut?', 'Domain', 'Alamat IP', 'Hostname', 'Password', 'B'),
	(14, 'Router digunakan untuk?', 'Mengedit dokumen', 'Menyimpan database', 'Menampilkan gambar', 'Menghubungkan jaringan', 'D'),
	(15, 'Wi-Fi memungkinkan perangkat terhubung melalui?', 'Port USB', 'Bluetooth saja', 'Jaringan nirkabel', 'Kabel HDMI', 'C'),
	(16, 'Bandwidth berkaitan dengan?', 'Daya baterai', 'Kapasitas transfer data', 'Ukuran layar', 'Jumlah folder', 'B'),
	(17, 'Download berarti?', 'Mengambil data dari internet', 'Mengirim data ke internet', 'Menghapus data', 'Mengunci akun', 'A'),
	(18, 'Upload berarti?', 'Mengambil data dari server', 'Mencetak data', 'Memindahkan RAM', 'Mengirim data ke server', 'D'),
	(19, 'Jaringan lokal dalam satu area disebut?', 'VPN', 'DNS', 'LAN', 'WAN', 'C'),
	(20, 'Perangkat yang memberi akses internet ke jaringan lokal biasanya adalah?', 'Keyboard', 'Router', 'Scanner', 'Printer', 'B'),
	(21, 'Cloud computing memungkinkan pengguna mengakses sumber daya melalui?', 'Internet', 'Kabel printer', 'Flashdisk saja', 'Bluetooth saja', 'A'),
	(22, 'Layanan cloud untuk menyimpan file disebut?', 'Compiler', 'Firewall', 'Browser cache', 'Cloud storage', 'D'),
	(23, 'Contoh penggunaan cloud computing adalah?', 'Menghubungkan mouse', 'Mencetak dokumen', 'Menyimpan file di Google Drive', 'Mengetik di Notepad offline', 'C'),
	(24, 'Keuntungan utama cloud computing adalah?', 'Tidak memerlukan keamanan', 'Sumber daya dapat diakses fleksibel', 'Tidak membutuhkan jaringan', 'Selalu gratis', 'B'),
	(25, 'Model cloud yang menyediakan perangkat lunak siap pakai adalah?', 'SaaS', 'IaaS', 'PaaS', 'LAN', 'A'),
	(26, 'Model cloud yang menyediakan infrastruktur virtual adalah?', 'SaaS', 'DNS', 'HTML', 'IaaS', 'D'),
	(27, 'Model cloud yang menyediakan platform pengembangan adalah?', 'CPU', 'VPN', 'PaaS', 'FTP', 'C'),
	(28, 'Server cloud dapat digunakan untuk?', 'Mencetak file', 'Menjalankan aplikasi melalui internet', 'Mengganti monitor', 'Mengisi baterai', 'B'),
	(29, 'Skalabilitas pada cloud berarti?', 'Sumber daya dapat ditambah atau dikurangi', 'File selalu dikompresi', 'Aplikasi hanya berjalan offline', 'Password tidak diperlukan', 'A'),
	(30, 'Database cloud menyimpan data pada?', 'Keyboard pengguna', 'Monitor komputer', 'Kabel jaringan', 'Server yang dapat diakses melalui jaringan', 'D'),
	(31, 'HTML digunakan untuk?', 'Menjalankan server', 'Mengenkripsi jaringan', 'Membuat struktur halaman web', 'Mengelola database', 'C'),
	(32, 'CSS digunakan untuk?', 'Membuat tabel database', 'Mengatur tampilan halaman web', 'Menyimpan data', 'Mengatur server', 'B'),
	(33, 'JavaScript pada web digunakan untuk?', 'Membuat interaksi pada halaman', 'Mengganti sistem operasi', 'Mengatur hard disk', 'Membuat kabel jaringan', 'A'),
	(34, 'PHP umumnya digunakan pada sisi?', 'Monitor', 'Keyboard', 'Printer', 'Server', 'D'),
	(35, 'MySQL termasuk jenis?', 'Sistem operasi', 'Editor gambar', 'Database management system', 'Web browser', 'C'),
	(36, 'SQL digunakan untuk?', 'Membuat jaringan Wi-Fi', 'Mengelola data dalam database', 'Mengatur warna halaman', 'Memutar audio', 'B'),
	(37, 'JSON biasanya digunakan sebagai?', 'Format pertukaran data', 'Format gambar', 'Format video', 'Format cetak', 'A'),
	(38, 'WebSocket digunakan untuk?', 'Menyimpan file lokal', 'Mengedit gambar', 'Mencetak dokumen', 'Komunikasi dua arah secara real-time', 'D'),
	(39, 'Database menyimpan data dalam bentuk yang?', 'Hanya berupa gambar', 'Hanya berupa audio', 'Terstruktur', 'Acak tanpa aturan', 'C'),
	(40, 'Primary key digunakan untuk?', 'Menghapus database', 'Membedakan setiap baris data', 'Mengatur warna tabel', 'Menyimpan password browser', 'B'),
	(41, 'Autentikasi digunakan untuk?', 'Memastikan identitas pengguna', 'Memperbesar ukuran file', 'Mengatur warna layar', 'Menyambungkan printer', 'A'),
	(42, 'Password yang kuat sebaiknya?', 'Menggunakan nama sendiri', 'Menggunakan 123456', 'Sama untuk semua akun', 'Menggabungkan huruf, angka, dan simbol', 'D'),
	(43, 'Phishing biasanya bertujuan untuk?', 'Memperbaiki komputer', 'Menghemat penyimpanan', 'Mencuri data pengguna', 'Mempercepat internet', 'C'),
	(44, 'Firewall berfungsi untuk?', 'Mengatur ukuran layar', 'Menyaring lalu lintas jaringan', 'Mengedit video', 'Menyimpan dokumen', 'B'),
	(45, 'HTTPS lebih aman daripada HTTP karena?', 'Menggunakan enkripsi', 'Tidak memakai server', 'Tidak membutuhkan internet', 'Menghapus semua cookie', 'A'),
	(46, 'Two-factor authentication menambah keamanan dengan?', 'Menghapus password', 'Membuka semua akses', 'Menyimpan data tanpa izin', 'Verifikasi tambahan', 'D'),
	(47, 'Backup data dilakukan untuk?', 'Mengganti alamat IP', 'Mempercepat keyboard', 'Mengurangi risiko kehilangan data', 'Memperbesar monitor', 'C'),
	(48, 'Malware adalah?', 'Layanan cloud', 'Perangkat lunak berbahaya', 'Aplikasi perkantoran', 'Jenis database', 'B'),
	(49, 'Data pribadi sebaiknya dibagikan kepada?', 'Pihak yang dipercaya dan berkepentingan', 'Semua orang di internet', 'Akun anonim', 'Situs tanpa keamanan', 'A'),
	(50, 'Logout penting dilakukan ketika?', 'Membuka file sendiri', 'Mengisi baterai', 'Mematikan monitor', 'Menggunakan perangkat bersama', 'D');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
