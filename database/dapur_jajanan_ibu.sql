-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 03:41 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dapur_jajanan_ibu`
--

-- --------------------------------------------------------

--
-- Table structure for table `jajanan`
--

CREATE TABLE `jajanan` (
  `id_jajanan` int(11) NOT NULL,
  `nama_jajanan` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','tidak tersedia') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jajanan`
--

INSERT INTO `jajanan` (`id_jajanan`, `nama_jajanan`, `deskripsi`, `harga`, `stok`, `gambar`, `status`) VALUES
(1, 'Gabin Tape', 'Gabin dengan isian tape yang manis', 2000.00, 100, 'jajanan_6b1a0ac0e819e4.36725971.png', 'tersedia'),
(2, 'Putri Ayu', 'perpaduan rasa manis dan gurih serta  tekstur lembut.', 1500.00, 100, 'jajanan_6b1a0be3e30934.46410062.jpg', 'tersedia'),
(3, 'Mochi Daifuku', 'kue bertekstur lembut, kenyal, dan manis', 5000.00, 30, 'jajanan_6b1a1a1c23b8f4.82625599.png', 'tersedia'),
(4, 'Bolu Kukus', 'Bolu kukus adalah jajanan tradisional Indonesia berjenis kue basah yang dimatangkan dengan cara dikukus, sehingga teksturnya lembut dan empuk', 2000.00, 50, 'jajanan_6b1a1b5f178367.02991644.jpg', 'tersedia'),
(5, 'Keripik Tempe', 'Keripik tempe adalah camilan tradisional Indonesia yang terbuat dari irisan tipis tempe yang digoreng hingga renyah, di olah sendiri oleh ibu ani.', 17000.00, 15, 'jajanan_6b1a1eb63e6843.83398599.jpeg', 'tersedia'),
(6, 'Lumpur Surga', 'Lumpur surga adalah kue tradisional khas Banjar (Banjarmasin, Kalimantan Selatan) berupa puding kukus dua lapis yang bertekstur sangat lembut dan lumer dengan perpaduan rasa manis serta gurih.', 2000.00, 15, 'jajanan_6b1a2fccaf9924.73691286.jpg', 'tersedia'),
(7, 'Kue lapis', 'Makanan ringan tradisional khas Indonesia yang terdiri dari beberapa lapis adonan dengan warna berbeda-beda, bertekstur kenyal dan lembut, serta memiliki rasa manis dan gurih.', 2000.00, 40, 'jajanan_6b232ac33bdd08.56120647.jpg', 'tersedia'),
(8, 'Risoles Bihun', 'Camilan khas Indonesia yang terdiri dari kulit dadar tepung tipis berisi tumisan bihun dan sayuran yang memiliki rasa gurih, asin, dan enak.', 1500.00, 45, 'jajanan_6b232b59a8dda4.16633384.jpg', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `profil_usaha`
--

CREATE TABLE `profil_usaha` (
  `id_profil` int(11) NOT NULL,
  `nama_usaha` varchar(150) NOT NULL,
  `nama_pemilik` varchar(100) DEFAULT NULL,
  `deskripsi_usaha` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_whatsapp` varchar(20) DEFAULT NULL,
  `foto_usaha` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_usaha`
--

INSERT INTO `profil_usaha` (`id_profil`, `nama_usaha`, `nama_pemilik`, `deskripsi_usaha`, `alamat`, `no_whatsapp`, `foto_usaha`) VALUES
(1, 'Dapur Jajanan Ibu', 'Ibu Ani', 'Dapur Jajanan Ibu adalah usaha rumahan milik Ibu Ani yang menyediakan berbagai macam jajanan dan camilan. Usaha ini berawal dari keinginan untuk mengembangkan usaha keluarga melalui makanan yang dibuat sendiri berdasarkan pesanan pelanggan.\r\nAda berbagai pilihan jajanan yang bisa dipesan, seperti mochi, putri ayu, bolu kukus, keripik tempe, gabin, dan aneka jajanan lainnya. Kami berusaha memberikan produk yang enak, berkualitas, dan tentunya dengan harga yang terjangkau.\r\nMelalui Dapur Jajanan Ibu, kami berharap bisa memperkenalkan jajanan rumahan kepada lebih banyak orang sekaligus mempermudah konsumen dalam melihat produk.', 'Desa Sarireja, RT 03/RW 02, Kecamatan Tanjung, Kabupaten Brebes, Jawa Tengah', '6283845834802', '1796892510_Profil.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_users` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','konsumen') NOT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_users`, `nama`, `user`, `pass`, `role`, `email`) VALUES
(1, 'Admin jajanan ibu', 'Ibu Ani', '688ad903b96c555a8ae82e34e55f2e4a', 'admin', NULL),
(2, 'kamilah Juniasih', 'lala', 'f6d40a771f6a66292c42a1b90fae30cb', 'konsumen', 'emaillala@gmail.com'),
(3, 'Tiara Lestari', 'yaya', '866c79485e52c27aec9556129b274a27', 'konsumen', 'emailyaya@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jajanan`
--
ALTER TABLE `jajanan`
  ADD PRIMARY KEY (`id_jajanan`);

--
-- Indexes for table `profil_usaha`
--
ALTER TABLE `profil_usaha`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jajanan`
--
ALTER TABLE `jajanan`
  MODIFY `id_jajanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `profil_usaha`
--
ALTER TABLE `profil_usaha`
  MODIFY `id_profil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
