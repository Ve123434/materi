-- ============================================
-- DATABASE ITKM - FRESH INSTALL
-- Jalankan di PHPMyAdmin Tab SQL
-- ============================================

-- Hapus database lama (kalau ada)
DROP DATABASE IF EXISTS `itkm`;

-- Buat database baru
CREATE DATABASE `itkm` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Gunakan database
USE `itkm`;

-- ============================================
-- BUAT TABEL KEGIATAN (LENGKAP dengan tipe_kegiatan)
-- ============================================
CREATE TABLE `kegiatan` (
  `id_kegiatan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` varchar(200) NOT NULL,
  `tipe_kegiatan` ENUM('Workshop', 'Seminar', 'Pelatihan', 'Rapat', 'Lainnya') NOT NULL DEFAULT 'Lainnya',
  `tanggal` date NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `penanggung_jawab` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kegiatan`),
  UNIQUE KEY `uk_nama_kegiatan` (`nama_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- BUAT TABEL PESERTA
-- ============================================
CREATE TABLE `peserta` (
  `id_peserta` int(11) NOT NULL AUTO_INCREMENT,
  `id_kegiatan` int(11) NOT NULL,
  `nama_peserta` varchar(100) NOT NULL,
  `email_peserta` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_peserta`),
  KEY `id_kegiatan` (`id_kegiatan`),
  CONSTRAINT `fk_peserta_kegiatan` FOREIGN KEY (`id_kegiatan`) REFERENCES `kegiatan` (`id_kegiatan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- INSERT DATA KEGIATAN (10 data)
-- ============================================
INSERT INTO `kegiatan` (`id_kegiatan`, `nama_kegiatan`, `tipe_kegiatan`, `tanggal`, `lokasi`, `penanggung_jawab`, `deskripsi`, `deleted_at`) VALUES
(1, 'Jendela Imaji', 'Pelatihan', '2025-05-18', 'Lapangan Merdeka', 'Vera Friska', 'Kegiatan yang mengajak adik-adik yang berada di sekitar lapangan merdeka untuk belajar dan bermain bersama.', NULL),
(2, 'Lentera ITK Mengajar', 'Pelatihan', '2025-06-12', 'Muara Jawa', 'Annas Ilham Mustaqim', 'Kegiatan mengajar di SDN yang ada di daerah Handil Baru. Kami mengajar di 2 sekolah yaitu SDN 001 dan SDN 021', NULL),
(3, 'Bakti Sosial Panti Asuhan', 'Lainnya', '2025-07-01', 'Panti Asuhan Al-Fatih', 'Budi Santoso', 'Penggalangan dana dan pemberian bantuan sembako serta alat tulis.', NULL),
(4, 'Webinar Nasional AI', 'Seminar', '2025-08-15', 'Online via Zoom', 'Citra Lestari', 'Webinar tentang perkembangan Artificial Intelligence terbaru dengan pembicara ahli.', NULL),
(5, 'ITK Mengajar Goes to School', 'Pelatihan', '2025-09-05', 'SMA Negeri 1 Balikpapan', 'Rahmat Hidayat', 'Sosialisasi dan pengenalan dunia perkuliahan dan ITK kepada siswa SMA.', NULL),
(6, 'Workshop UI/UX Design', 'Workshop', '2025-09-20', 'Laboratorium Komputer ITK', 'Diana Putri', 'Pelatihan dasar-dasar desain antarmuka pengguna (UI/UX) untuk mahasiswa.', NULL),
(7, 'Turnamen Futsal Antar Jurusan', 'Lainnya', '2025-10-10', 'Lapangan Futsal ITK', 'Rizky Febian', 'Ajang olahraga untuk mempererat silaturahmi antar jurusan di ITK.', NULL),
(8, 'Pengabdian Masyarakat: Desa Digital', 'Pelatihan', '2025-10-25', 'Desa Karang Joang', 'Prof. Abdullah', 'Program pembuatan sistem informasi desa dan pelatihan digital untuk aparat desa.', NULL),
(9, 'Studi Ekskursi ke Industri', 'Rapat', '2025-11-05', 'PT. Kilang Pertamina', 'Dosen Teknik Kimia', 'Kunjungan industri untuk mahasiswa Teknik Kimia semester 5.', NULL),
(10, 'Malam Apresiasi Seni ITK', 'Lainnya', '2025-12-15', 'Gedung Auditorium ITK', 'BEM ITK', 'Pentas seni dan pemberian penghargaan bagi mahasiswa berprestasi.', NULL);

-- ============================================
-- INSERT DATA PESERTA (5 data)
-- ============================================
INSERT INTO `peserta` (`id_peserta`, `id_kegiatan`, `nama_peserta`, `email_peserta`) VALUES
(1, 4, 'Andi Wijaya', 'andi@email.com'),
(2, 4, 'Siti Aminah', 'siti@email.com'),
(3, 4, 'Robby Darwis', 'robby@email.com'),
(4, 6, 'Kevin Sanjaya', 'kevin@email.com'),
(5, 6, 'Maria Selena', 'maria@email.com');

-- ============================================
-- SELESAI! Database siap digunakan
-- ============================================