-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 04:28 AM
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
-- Database: `mahasiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `datamhs`
--

CREATE TABLE `datamhs` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_mhs` char(6) NOT NULL,
  `warna` varchar(100) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `hobi` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `datamhs`
--

INSERT INTO `datamhs` (`id`, `nama`, `no_mhs`, `warna`, `prodi`, `hobi`, `foto`) VALUES
(1, 'Vivian Wijaya', '010201', 'Pink', 'Informatika', 'Menyanyi', 'vi.jpg'),
(2, 'Theofany Blessing Gladysia Purwanta', '010202', 'Merah', 'Informatika', 'Berenang', 'gladys.jpg'),
(3, 'Stella J. Chandra', '010203', 'Pink', 'Informatika', 'Mendengarkan musik', 'stella.jpg'),
(4, 'Gerrard Rich Zainal', '010204', 'Biru', 'Informatika', 'Berenang', 'gerrard.jpg'),
(5, 'Vallerio Rayford Phoatmojo', '010205', 'Hitam', 'Informatika', 'Membaca', 'val.jpg\r\n'),
(6, 'Siti Amirah Nathania Fahreza', '010206', 'Pink', 'Informatika', 'Bermain game', 'thania.jpg'),
(7, 'Dhiva Kesuma Pertiwi', '010207', 'Hitam', 'Informatika', 'Pelihara kucing', 'dhiva.jpg'),
(8, 'Arsya Aulia Amira', '010208', 'Biru', 'Informatika', 'Desain', 'arsya.jpg'),
(9, 'Michelle Laurensia', '010209', 'Cokelat', 'Arsitektur', 'Bermain piano', 'mic.jpg'),
(10, 'Aurelia Emanuela', '010210', 'Ungu', 'Kedokteran', 'Dance', 'aurele.jpg'),
(11, 'Aurelia Graciela', '010211', 'Hitam', 'Arsitektur', 'Bermain gitar', 'aurelg.jpg'),
(12, 'Innocentia Handani', '010212', 'Putih', 'Informatika', 'Ngoding', 'inno.jpg'),
(13, 'Britney Glory Chen', '010213', 'Biru', 'Informatika', 'Mendengarkan musik', 'britney.jpg'),
(14, 'Christian Laury', '010214', 'Kuning', 'Informatika', 'Bermain game', 'laury.jpg'),
(15, 'Keihan Pradika Muzaki', '010215', 'Abu-abu', 'Informatika', 'Bermain game', 'keihan.jpg'),
(16, 'Cherryl Callista Liestan', '010216', 'Pink', 'Informatika', 'Pelihara hewan lucu', 'cherryl.jpg'),
(17, 'Michele Stevany Venda Dati', '010217', 'Putih', 'Informatika', 'Bermain piano', 'michele.jpg'),
(18, 'St. Mutmainnah', '010218', 'Merah', 'Informatika', 'Menari', 'mutma.jpg'),
(19, 'Patrick Shiawase Aruji', '010219', 'Abu-abu', 'Informatika', 'Bermain game', 'pat.jpg'),
(20, 'Wyatt Matthew Hargono', '010220', 'Hitam', 'Informatika', 'Bermain game', 'wyatt.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `datamhs`
--
ALTER TABLE `datamhs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `datamhs`
--
ALTER TABLE `datamhs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
