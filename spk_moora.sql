-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 11:35 AM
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
-- Database: `spk_maut_ci`
--

-- --------------------------------------------------------

--
-- Table structure for table `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `departemen` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `nama`, `departemen`) VALUES
(67, 'Karyawan 1', 'IT'),
(68, 'Karyawan 2', 'HC'),
(69, 'Karyawan 3', 'Satpam'),
(70, 'Karyawan 4', 'Accounting');

-- --------------------------------------------------------

--
-- Table structure for table `hasil`
--

CREATE TABLE `hasil` (
  `id_hasil` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `nilai` float(10,4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hasil`
--

INSERT INTO `hasil` (`id_hasil`, `id_alternatif`, `nilai`) VALUES
(1, 67, 0.0734),
(2, 68, 0.2755),
(3, 69, 0.1772),
(4, 70, -0.1473);

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `kode_kriteria` varchar(100) NOT NULL,
  `bobot` varchar(100) NOT NULL,
  `jenis` enum('benefit','cost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `keterangan`, `kode_kriteria`, `bobot`, `jenis`) VALUES
(29, 'Kedisiplinan', 'C1', '0.3', 'benefit'),
(30, 'Kinerja', 'C2', '0.3', 'benefit'),
(31, 'Jumlah Kesalahan', 'C3', '0.2', 'cost'),
(32, 'Lama Pengerjaan Tugas', 'C4', '0.2', 'cost');

-- --------------------------------------------------------

--
-- Table structure for table `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `id_alternatif`, `id_kriteria`, `nilai`) VALUES
(269, 52, 24, 173),
(270, 52, 25, 172),
(271, 52, 26, 171),
(272, 52, 27, 169),
(273, 52, 28, 170),
(319, 65, 24, 173),
(320, 65, 25, 167),
(321, 65, 26, 171),
(322, 65, 27, 169),
(323, 65, 28, 165),
(324, 66, 24, 178),
(325, 66, 25, 177),
(326, 66, 26, 176),
(327, 66, 27, 174),
(328, 66, 28, 175),
(329, 1, 24, 178),
(330, 1, 25, 177),
(331, 1, 26, 176),
(332, 1, 27, 174),
(333, 1, 28, 175),
(334, 2, 24, 178),
(335, 2, 25, 177),
(336, 2, 26, 171),
(337, 2, 27, 174),
(338, 2, 28, 165),
(339, 3, 24, 178),
(340, 3, 25, 177),
(341, 3, 26, 171),
(342, 3, 27, 174),
(343, 3, 28, 160),
(344, 4, 24, 178),
(345, 4, 25, 172),
(346, 4, 26, 176),
(347, 4, 27, 164),
(348, 4, 28, 175),
(349, 5, 24, 156),
(350, 5, 25, 162),
(351, 5, 26, 166),
(352, 5, 27, 164),
(353, 5, 28, 160),
(354, 67, 29, 182),
(355, 67, 30, 186),
(356, 67, 31, 190),
(357, 67, 32, 194),
(358, 68, 29, 182),
(359, 68, 30, 186),
(360, 68, 31, 187),
(361, 68, 32, 191),
(362, 69, 29, 182),
(363, 69, 30, 186),
(364, 69, 31, 189),
(365, 69, 32, 192),
(366, 70, 29, 179),
(367, 70, 30, 183),
(368, 70, 31, 190),
(369, 70, 32, 193);

-- --------------------------------------------------------

--
-- Table structure for table `sub_kriteria`
--

CREATE TABLE `sub_kriteria` (
  `id_sub_kriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `nilai` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sub_kriteria`
--

INSERT INTO `sub_kriteria` (`id_sub_kriteria`, `id_kriteria`, `deskripsi`, `nilai`) VALUES
(156, 24, 'Tidak Ramah', '1'),
(160, 28, 'Tidak Nikmat & Tidak Terjangkau ', '1'),
(162, 25, '40 Menit', '2'),
(163, 24, 'Kurang Ramah', '2'),
(164, 27, 'Kurang Strategis', '2'),
(165, 28, 'Kurang Nikmat & Kurang Terjangkau', '2'),
(166, 26, 'Kurang Teliti', '3'),
(167, 25, '30 Menit', '3'),
(168, 24, 'Ramah', '3'),
(169, 27, 'Strategis', '3'),
(170, 28, 'Nikmat & Kurang Terjangkau', '3'),
(171, 26, 'Teliti', '4'),
(172, 25, '20 Menit', '4'),
(173, 24, 'Cukup Ramah', '4'),
(174, 27, 'Sangat Strategis', '4'),
(175, 28, 'Nikmat & Terjangkau', '4'),
(176, 26, 'Sangat Teliti', '5'),
(177, 25, '10 Menit', '5'),
(178, 24, 'Sangat Ramah', '5'),
(179, 29, 'Tidak Disiplin', '1'),
(180, 29, 'Kurang Disiplin', '2'),
(181, 29, 'Disiplin', '3'),
(182, 29, 'Sangat Disiplin', '4'),
(183, 30, 'Berkinerja Kurang', '1'),
(184, 30, 'Berkinerja Cukup', '2'),
(185, 30, 'Berkinerja Baik', '3'),
(186, 30, 'Berkinerja Sangat Baik', '4'),
(187, 31, '< 10', '1'),
(188, 31, '< 15', '2'),
(189, 31, '< 20', '3'),
(190, 31, '< 25', '4'),
(191, 32, '5 Hari', '1'),
(192, 32, '7 Hari', '2'),
(193, 32, '10 Hari', '3'),
(194, 32, '> 15 Hari', '4');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `id_user_level` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `id_user_level`, `nama`, `username`, `password`) VALUES
(1, 1, 'Shiva', 'admin', '21232f297a57a5a743894a0e4a801fc3'),
(7, 2, 'User', 'user', 'ee11cbb19052e40b07aac0ca060c23ee');

-- --------------------------------------------------------

--
-- Table structure for table `user_level`
--

CREATE TABLE `user_level` (
  `id_user_level` int(11) NOT NULL,
  `user_level` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_level`
--

INSERT INTO `user_level` (`id_user_level`, `user_level`) VALUES
(1, 'Administrator'),
(2, 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indexes for table `hasil`
--
ALTER TABLE `hasil`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_alternatif` (`id_alternatif`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`),
  ADD KEY `id_alternatif` (`id_alternatif`),
  ADD KEY `id_kriteria` (`id_kriteria`),
  ADD KEY `nilai` (`nilai`);

--
-- Indexes for table `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD PRIMARY KEY (`id_sub_kriteria`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_user_level` (`id_user_level`);

--
-- Indexes for table `user_level`
--
ALTER TABLE `user_level`
  ADD PRIMARY KEY (`id_user_level`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `hasil`
--
ALTER TABLE `hasil`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=370;

--
-- AUTO_INCREMENT for table `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  MODIFY `id_sub_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_level`
--
ALTER TABLE `user_level`
  MODIFY `id_user_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
