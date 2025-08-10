-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 10, 2025 at 10:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_supplier`
--

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat`, `no_telepon`, `email`) VALUES
(2, 'PT Sumber Rezeki', 'Jl. Melati No. 5', '081234567890', 'sumber.rezeki@mail.com'),
(3, 'PT Cahaya Abadi', 'Jl. Mawar No. 7', '081223344556', 'cahaya.abadi@mail.com'),
(4, 'CV Tirta Mandiri', 'Jl. Kenanga No. 12', '081212345678', 'tirta.mandiri@mail.com'),
(5, 'PT Mega Prima', 'Jl. Anggrek No. 8', '082112345678', 'mega.prima@mail.com'),
(6, 'CV Maju Jaya', 'Jl. Flamboyan No. 21', '083112345678', 'maju.jaya@mail.com'),
(7, 'PT Sentosa Abadi', 'Jl. Dahlia No. 15', '081345678912', 'sentosa.abadi@mail.com'),
(8, 'CV Bintang Terang', 'Jl. Kamboja No. 3', '081456789123', 'bintang.terang@mail.com'),
(9, 'PT Nusantara Makmur', 'Jl. Mawar Indah No. 9', '082145678912', 'nusantara.makmur@mail.com'),
(10, 'CV Sinar Harapan', 'Jl. Melur No. 17', '083145678912', 'sinar.harapan@mail.com'),
(11, 'PT Karya Mandiri', 'Jl. Cempaka No. 14', '081567891234', 'karya.mandiri@mail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
