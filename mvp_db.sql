-- Database: mvp_kandidat_db
CREATE DATABASE IF NOT EXISTS `mvp_db`;
USE `mvp_db`;

CREATE TABLE IF NOT EXISTS `kandidat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `domisili` varchar(100) NOT NULL,
  `skorTes` int(11) NOT NULL DEFAULT 0,
  `pengalamanTahun` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `lowongan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kandidat` (`id`, `nama`, `posisi`, `domisili`, `skorTes`, `pengalamanTahun`) VALUES
(1, 'Raka Pratama', 'Backend Developer', 'Bandung', 92, 3),
(2, 'Sinta Maharani', 'UI/UX Designer', 'Jakarta', 88, 2),
(3, 'Dimas Nugroho', 'Data Analyst', 'Yogyakarta', 85, 1),
(4, 'Nadia Kusuma', 'Frontend Developer', 'Surabaya', 90, 2),
(5, 'Bagas Setiawan', 'QA Engineer', 'Bandung', 81, 1);

INSERT INTO `lowongan` (`judul`, `deskripsi`, `kategori`) VALUES
('Backend Developer', 'Mengembangkan dan memelihara layanan backend aplikasi.', 'Teknologi Informasi'),
('UI/UX Designer', 'Merancang antarmuka dan pengalaman pengguna untuk produk digital.', 'Desain'),
('Data Analyst', 'Mengolah data dan menyusun laporan untuk mendukung keputusan bisnis.', 'Data'),
('Frontend Developer', 'Membangun tampilan web yang responsif dan interaktif.', 'Teknologi Informasi'),
('Digital Marketing Specialist', 'Merencanakan dan menjalankan kampanye pemasaran digital.', 'Pemasaran');
