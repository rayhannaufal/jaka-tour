-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 22, 2023 at 05:39 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jakatour`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`username`, `password`) VALUES
('admin', 'carisendiri');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int NOT NULL,
  `namaLengkap` varchar(255) DEFAULT NULL,
  `nomorIdentitas` varchar(255) DEFAULT NULL,
  `noHp` varchar(255) DEFAULT NULL,
  `tempatWisata` varchar(255) DEFAULT NULL,
  `tglKunjungan` date DEFAULT NULL,
  `pengunjungDewasa` int DEFAULT NULL,
  `anakAnak` int DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `hargaTotal` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `namaLengkap`, `nomorIdentitas`, `noHp`, `tempatWisata`, `tglKunjungan`, `pengunjungDewasa`, `anakAnak`, `harga`, `hargaTotal`) VALUES
(1, 'Rayhan Naufal', '3174', '085719119891', 'Taman Mini Indonesia Indah', '2023-01-22', 2, 1, 25000, 62500),
(2, 'Little Mermaid', '4321', '081234567890', 'Sea World', '2023-11-22', 1, 0, 110000, 110000),
(3, 'Anwar', '0', '087887140526', 'Kebun Binatang Ragunan', '2023-12-12', 2, 0, 45000, 90000),
(4, 'Naufal', '1234', '081209876543', 'Taman Mini Indonesia Indah', '2023-09-04', 2, 4, 25000, 100000),
(7, 'Oppenheimer', '0', '081234567810', 'Museum Nasional Indonesia', '2023-08-17', 14, 0, 7500, 105000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
