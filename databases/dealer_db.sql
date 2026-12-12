-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 05:52 AM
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
-- Database: `dealer_db`
--
CREATE DATABASE IF NOT EXISTS `dealer_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `dealer_db`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `ID_ADMIN` int(11) NOT NULL,
  `NAMA` varchar(100) NOT NULL,
  `USERNAME` varchar(50) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ID_ADMIN`, `NAMA`, `USERNAME`, `PASSWORD`) VALUES
(1, 'Rezki Maulana', 'admin', '0192023a7bbd73250516f069df18b500'),
(2, 'Admin Dua', 'admin2', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `ID_KATEGORI` int(11) NOT NULL,
  `NAMA_KATEGORI` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`ID_KATEGORI`, `NAMA_KATEGORI`) VALUES
(1, 'Matic'),
(2, 'Bebek'),
(3, 'Sport'),
(4, 'Bobber');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `ID_SALES` int(11) NOT NULL,
  `NAMA` varchar(100) NOT NULL,
  `KONTAK` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`ID_SALES`, `NAMA`, `KONTAK`) VALUES
(1, 'Andi Saputri', '081234560007'),
(2, 'Budi Santosi', '081234560002'),
(3, 'Risa Manando', '081234560008'),
(5, 'Maharani Putri', '081234560000');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE `transaksi` (
  `ID_TRANSAKSI` int(11) NOT NULL,
  `ID_UNIT` int(11) NOT NULL,
  `ID_SALES` int(11) NOT NULL,
  `TGL_TRANSAKSI` date NOT NULL,
  `HARGA_BELI` decimal(15,2) NOT NULL,
  `JENIS_PEMBAYARAN` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`ID_TRANSAKSI`, `ID_UNIT`, `ID_SALES`, `TGL_TRANSAKSI`, `HARGA_BELI`, `JENIS_PEMBAYARAN`) VALUES
(1, 2, 2, '2026-01-10', 23500000.00, 'Tunai'),
(2, 3, 1, '2026-01-15', 37000000.00, 'Kredit'),
(3, 9, 3, '2026-12-11', 30000000.00, 'Tunai'),
(4, 5, 1, '2026-12-12', 120000000.00, 'Tunai'),
(5, 6, 1, '2026-12-12', 15000000.00, 'Tunai');

-- --------------------------------------------------------

--
-- Table structure for table `unit`
--

DROP TABLE IF EXISTS `unit`;
CREATE TABLE `unit` (
  `ID_UNIT` int(11) NOT NULL,
  `ID_ADMIN` int(11) NOT NULL,
  `ID_KATEGORI` int(11) NOT NULL,
  `NAMA_UNIT` varchar(100) NOT NULL,
  `KONDISI` varchar(50) NOT NULL,
  `SPESIFIKASI` text DEFAULT NULL,
  `HARGA` decimal(15,2) DEFAULT NULL,
  `STATUS` varchar(20) NOT NULL,
  `GAMBAR` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit`
--

INSERT INTO `unit` (`ID_UNIT`, `ID_ADMIN`, `ID_KATEGORI`, `NAMA_UNIT`, `KONDISI`, `SPESIFIKASI`, `HARGA`, `STATUS`, `GAMBAR`) VALUES
(2, 1, 1, 'Yamaha NMAX 2022', 'Second', 'Mesin 155 cc, tahun 2022, pajak hidup, kilometer rendah', 23999999.00, 'Terjual', 'unit_6b1c9955e57c29.60620319.jpg'),
(3, 1, 3, 'Yamaha R15 2024', 'Baru', 'Mesin 155 cc, tahun 2023, warna biru, garansi dealer', 37999999.00, 'Tersedia', 'unit_6b1c998d845160.04135670.jpg'),
(4, 1, 1, 'Yamaha Vario 150 2015', 'Baru', 'Mesin 155cc, tahun 2020, warna putih, garansi dealer', 15500000.00, 'Terjual', 'unit_6b1c99c1311062.63059129.jpg'),
(5, 1, 3, 'Kawasaki ZX 25 RR 2026', 'Baru', '250 cc, Bore up, warna biru tosca, surat lengkap, garansi dealer', 120000000.00, 'Terjual', 'unit_6b1c99f84c1976.58055549.jpg'),
(6, 1, 3, 'Kawasaki Ninja 250', 'Baru', '249 cc, 2 silinder segaris, pendingin cairan, DOHC, transmisi 6 percepatan', 70200000.00, 'Terjual', 'unit_6b1cba8e37d921.56802255.jpg'),
(7, 1, 3, 'Kawasaki Ninja ZX-25R', 'Second', '249.8 cc, 4 silinder segaris, pendingin cairan, DOHC 16 katup, transmisi 6 percepatan', 98000000.00, 'Tersedia', 'unit_6b1cbaad4ccec4.01863986.jpg'),
(8, 1, 3, 'Kawasaki W175 ABS', 'Baru', '177 cc, 1 silinder, pendingin udara, transmisi manual 5 percepatan, rem ABS', 38500000.00, 'Tersedia', 'unit_6b1cbafe7302e5.88067934.jpg'),
(9, 1, 3, 'Kawasaki KLX 150', 'Second', '144 cc, 1 silinder, pendingin udara, transmisi manual 5 percepatan, suspensi trail', 31500000.00, 'Terjual', 'unit_6b1cba6728c135.01803176.jpg'),
(10, 1, 3, 'Kawasaki Versys-X 250', 'Second', '249 cc, 2 silinder segaris, pendingin cairan, transmisi 6 percepatan, gaya adventure touring', 56000000.00, 'Tersedia', 'unit_6b1cbae0a96db1.03977316.jpg'),
(11, 1, 3, 'Yamaha R15 Connected', 'Baru', '155.09 cc, SOHC 4 katup dengan VVA, pendingin cairan, transmisi 6 percepatan', 42975000.00, 'Tersedia', 'unit_6b1cbb7ef17b93.27719892.jpg'),
(12, 1, 3, 'Yamaha XSR 155', 'Second', '155 cc, SOHC 4 katup dengan VVA, pendingin cairan, transmisi 6 percepatan, gaya neo-retro', 34000000.00, 'Tersedia', 'unit_6b1cbbd30c01a6.03828836.jpg'),
(13, 1, 3, 'Yamaha MT-15', 'Baru', '155 cc, SOHC 4 katup dengan VVA, pendingin cairan, transmisi 6 percepatan, gaya naked', 39660000.00, 'Tersedia', 'unit_6b1cbb22830332.28153850.jpg'),
(14, 1, 3, 'Yamaha WR155R', 'Second', '155 cc, SOHC 4 katup dengan VVA, pendingin cairan, transmisi manual 6 percepatan, gaya dual-purpose', 31000000.00, 'Tersedia', 'unit_6b1cbba63f8c23.98114691.jpg'),
(15, 1, 3, 'Yamaha YZF-R25', 'Baru', '249 cc, 2 silinder segaris, DOHC, pendingin cairan, transmisi 6 percepatan', 76250000.00, 'Tersedia', 'unit_6b1cbc086e8d56.07796413.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_harga`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daftar_harga`;
CREATE TABLE `v_daftar_harga` (
`id_unit` int(11)
,`nama_unit` varchar(100)
,`harga` decimal(15,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_kategori`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daftar_kategori`;
CREATE TABLE `v_daftar_kategori` (
`id_kategori` int(11)
,`nama_kategori` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_sales`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daftar_sales`;
CREATE TABLE `v_daftar_sales` (
`id_sales` int(11)
,`nama` varchar(100)
,`kontak` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_transaksi`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daftar_transaksi`;
CREATE TABLE `v_daftar_transaksi` (
`id_transaksi` int(11)
,`id_unit` int(11)
,`nama_unit` varchar(100)
,`id_sales` int(11)
,`nama` varchar(100)
,`tgl_transaksi` date
,`harga_beli` decimal(15,2)
,`jenis_pembayaran` char(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daftar_unit`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_daftar_unit`;
CREATE TABLE `v_daftar_unit` (
`id_kategori` int(11)
,`id_unit` int(11)
,`nama_kategori` varchar(100)
,`nama_unit` varchar(100)
,`kondisi` varchar(50)
,`spesifikasi` text
,`harga` decimal(15,2)
,`status` varchar(20)
,`gambar` varchar(255)
);

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_harga`
--
DROP TABLE IF EXISTS `v_daftar_harga`;

DROP VIEW IF EXISTS `v_daftar_harga`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_harga`  AS SELECT `unit`.`ID_UNIT` AS `id_unit`, `unit`.`NAMA_UNIT` AS `nama_unit`, `unit`.`HARGA` AS `harga` FROM `unit` ;

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_kategori`
--
DROP TABLE IF EXISTS `v_daftar_kategori`;

DROP VIEW IF EXISTS `v_daftar_kategori`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_kategori`  AS SELECT `kategori`.`ID_KATEGORI` AS `id_kategori`, `kategori`.`NAMA_KATEGORI` AS `nama_kategori` FROM `kategori` ORDER BY `kategori`.`ID_KATEGORI` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_sales`
--
DROP TABLE IF EXISTS `v_daftar_sales`;

DROP VIEW IF EXISTS `v_daftar_sales`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_sales`  AS SELECT `sales`.`ID_SALES` AS `id_sales`, `sales`.`NAMA` AS `nama`, `sales`.`KONTAK` AS `kontak` FROM `sales` ORDER BY `sales`.`ID_SALES` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_transaksi`
--
DROP TABLE IF EXISTS `v_daftar_transaksi`;

DROP VIEW IF EXISTS `v_daftar_transaksi`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_transaksi`  AS SELECT `t`.`ID_TRANSAKSI` AS `id_transaksi`, `u`.`ID_UNIT` AS `id_unit`, `u`.`NAMA_UNIT` AS `nama_unit`, `s`.`ID_SALES` AS `id_sales`, `s`.`NAMA` AS `nama`, `t`.`TGL_TRANSAKSI` AS `tgl_transaksi`, `t`.`HARGA_BELI` AS `harga_beli`, `t`.`JENIS_PEMBAYARAN` AS `jenis_pembayaran` FROM ((`transaksi` `t` left join `unit` `u` on(`t`.`ID_UNIT` = `u`.`ID_UNIT`)) left join `sales` `s` on(`t`.`ID_SALES` = `s`.`ID_SALES`)) ORDER BY `t`.`TGL_TRANSAKSI` DESC ;

-- --------------------------------------------------------

--
-- Structure for view `v_daftar_unit`
--
DROP TABLE IF EXISTS `v_daftar_unit`;

DROP VIEW IF EXISTS `v_daftar_unit`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daftar_unit`  AS SELECT `k`.`ID_KATEGORI` AS `id_kategori`, `u`.`ID_UNIT` AS `id_unit`, `k`.`NAMA_KATEGORI` AS `nama_kategori`, `u`.`NAMA_UNIT` AS `nama_unit`, `u`.`KONDISI` AS `kondisi`, `u`.`SPESIFIKASI` AS `spesifikasi`, `u`.`HARGA` AS `harga`, `u`.`STATUS` AS `status`, `u`.`GAMBAR` AS `gambar` FROM (`unit` `u` left join `kategori` `k` on(`k`.`ID_KATEGORI` = `u`.`ID_KATEGORI`)) ORDER BY `u`.`NAMA_UNIT` ASC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ID_ADMIN`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`ID_KATEGORI`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`ID_SALES`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`ID_TRANSAKSI`),
  ADD KEY `FK_MELAYANI` (`ID_SALES`),
  ADD KEY `FK_MENCATAT` (`ID_UNIT`);

--
-- Indexes for table `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`ID_UNIT`),
  ADD KEY `FK_MENGELOLA` (`ID_ADMIN`),
  ADD KEY `FK_MENGKATEGORIKAN` (`ID_KATEGORI`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ID_ADMIN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `ID_KATEGORI` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `ID_SALES` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `ID_TRANSAKSI` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `unit`
--
ALTER TABLE `unit`
  MODIFY `ID_UNIT` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `FK_MELAYANI` FOREIGN KEY (`ID_SALES`) REFERENCES `sales` (`ID_SALES`),
  ADD CONSTRAINT `FK_MENCATAT` FOREIGN KEY (`ID_UNIT`) REFERENCES `unit` (`ID_UNIT`);

--
-- Constraints for table `unit`
--
ALTER TABLE `unit`
  ADD CONSTRAINT `FK_MENGELOLA` FOREIGN KEY (`ID_ADMIN`) REFERENCES `admin` (`ID_ADMIN`),
  ADD CONSTRAINT `FK_MENGKATEGORIKAN` FOREIGN KEY (`ID_KATEGORI`) REFERENCES `kategori` (`ID_KATEGORI`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
