-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2025 at 09:12 AM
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
-- Database: `db_inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `spesifikasi` varchar(35) NOT NULL,
  `lokasi_barang` varchar(40) NOT NULL,
  `kategori` varchar(25) NOT NULL,
  `jumlah_brg` int(11) NOT NULL,
  `kondisi` varchar(20) NOT NULL,
  `jenis_brg` varchar(20) NOT NULL,
  `keterangan` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_barang`
--

INSERT INTO `tbl_barang` (`kode_barang`, `nama_barang`, `spesifikasi`, `lokasi_barang`, `kategori`, `jumlah_brg`, `kondisi`, `jenis_brg`, `keterangan`) VALUES
('B001', 'LENOVO', 'RYZEN 3', 'MARTAPURA', 'Elektronics', 891, 'Barang', 'LAPTOP', 'q');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_karyawan`
--

CREATE TABLE `tbl_karyawan` (
  `kode_karyawan` varchar(5) NOT NULL,
  `nama_karyawan` varchar(35) NOT NULL,
  `alamat_karyawan` varchar(50) NOT NULL,
  `telp_karyawan` varchar(25) NOT NULL,
  `ruangan` varchar(255) NOT NULL,
  `divisi` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `tbl_karyawan`
--

INSERT INTO `tbl_karyawan` (`kode_karyawan`, `nama_karyawan`, `alamat_karyawan`, `telp_karyawan`, `ruangan`, `divisi`, `username`, `password`) VALUES
('KR001', 'Fahrul Adib', 'Banyuasin', '082282076702', 'Ruang A', 'IT', 'fahrul', '4QrcOUm6Wau+VuBX8g+IPg=='),
('KR002', 'Sugeng', 'asd', '0431321212321', '1', 'IT', 'sugeng', 'niiJR2C98RyyvvejLAIOOw=='),
('KR003', 'alfi', 'jl.mawar', '089819556789', 'ruangan tu', 'ti', 'alfi', 'uKq4XLW3CoZpcqaUont+1g=='),
('KR004', 'yani', 'jl. abab', '089819556789', 'RUANGAN TU', 'TI', 'yani', 'CAhAklp+IIdnMUXYORjGWA=='),
('KR005', 'bagas', 'jl. suldam', '089819556780', 'ruangan to', 'TI', 'bagas', '7ndqGCU3Ie/opi5KvSncRw==');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_keluarbarang`
--

CREATE TABLE `tbl_keluarbarang` (
  `idkeluarbarang` int(11) NOT NULL,
  `kode_keluar` varchar(250) NOT NULL,
  `no_pinjam` varchar(8) NOT NULL,
  `no_permintaan` varchar(250) DEFAULT NULL,
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `tgl_keluar` date NOT NULL,
  `penerima` varchar(35) NOT NULL,
  `jumlah_keluar` int(11) NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_keluarbarang`
--

INSERT INTO `tbl_keluarbarang` (`idkeluarbarang`, `kode_keluar`, `no_pinjam`, `no_permintaan`, `kode_barang`, `nama_barang`, `tgl_keluar`, `penerima`, `jumlah_keluar`, `status`) VALUES
(65, 'BKLR001', '', NULL, 'B001', 'LENOVO', '2025-02-12', 'Fahrul Adib', 100, 'Disetujui'),
(66, '', 'PMJN001', NULL, 'B001', 'LENOVO', '2025-02-12', 'Fahrul Adib', 1, ''),
(67, '', 'PMJN001', NULL, 'B001', 'LENOVO', '2025-02-12', 'Fahrul Adib', 1, ''),
(68, '', 'PMJN002', NULL, 'B001', 'LENOVO', '2025-02-19', 'alfi', 1, ''),
(69, '', 'PMJN003', NULL, 'B001', 'LENOVO', '2025-02-26', 'Fahrul Adib', 1, ''),
(70, '', 'PMJN003', NULL, 'B001', 'LENOVO', '2025-02-11', 'yani', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_masukbarang`
--

CREATE TABLE `tbl_masukbarang` (
  `id_masukbarang` varchar(11) NOT NULL,
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `kode_supplier` varchar(5) NOT NULL,
  `sumber_dana` varchar(50) NOT NULL,
  `harga` varchar(250) DEFAULT NULL,
  `status` text NOT NULL,
  `jenis_brg` varchar(255) NOT NULL,
  `satuan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_masukbarang`
--

INSERT INTO `tbl_masukbarang` (`id_masukbarang`, `kode_barang`, `nama_barang`, `tgl_masuk`, `nama_supplier`, `jumlah_masuk`, `kode_supplier`, `sumber_dana`, `harga`, `status`, `jenis_brg`, `satuan`) VALUES
('BMSK001', 'B001', 'LENOVO', '2025-02-28', '', 1000, '', 'bank', '1', 'Belum Dikonfirmasi', 'LAPTOP', 'pcs');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_permintaan`
--

CREATE TABLE `tbl_permintaan` (
  `id_permintaan` int(11) NOT NULL,
  `kode_barang` varchar(250) NOT NULL,
  `nama_barang` varchar(250) NOT NULL,
  `nama_karyawan` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `jumlah_permintaan` varchar(250) NOT NULL,
  `status` text NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_permintaan`
--

INSERT INTO `tbl_permintaan` (`id_permintaan`, `kode_barang`, `nama_barang`, `nama_karyawan`, `tanggal`, `jumlah_permintaan`, `status`, `keterangan`) VALUES
(7, 'B001', 'LENOVO', 'bagas', '2025-02-11', '1', 'Belum Dikonfirmasi', ''),
(8, 'B001', 'LENOVO', 'Sugeng', '2025-02-12', '1', 'Belum Dikonfirmasi', ''),
(9, 'B001', 'LENOVO', 'Fahrul Adib', '2025-02-14', '1', 'Belum Dikonfirmasi', '1'),
(10, 'B001', 'LENOVO', 'Fahrul Adib', '2025-02-12', '1', 'Belum Dikonfirmasi', 'v');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pinjam`
--

CREATE TABLE `tbl_pinjam` (
  `nomor_pinjam` varchar(8) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `peminjam` varchar(35) NOT NULL,
  `tgl_kembali` date NOT NULL,
  `keterangan` varchar(30) NOT NULL,
  `status` text NOT NULL,
  `kondisi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_pinjam`
--

INSERT INTO `tbl_pinjam` (`nomor_pinjam`, `tgl_pinjam`, `kode_barang`, `nama_barang`, `jumlah_pinjam`, `peminjam`, `tgl_kembali`, `keterangan`, `status`, `kondisi`) VALUES
('PMJN001', '2025-02-12', 'B001', 'LENOVO', 1, 'Fahrul Adib', '2025-02-14', 'Sedang dipinjam', '', ''),
('PMJN002', '2025-02-19', 'B001', 'LENOVO', 1, 'alfi', '2025-02-26', 'Sedang dipinjam', '', ''),
('PMJN003', '2025-02-11', 'B001', 'LENOVO', 1, 'yani', '2025-02-13', 'Sedang dipinjam', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stok`
--

CREATE TABLE `tbl_stok` (
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `jml_barangmasuk` int(11) NOT NULL,
  `jml_barangkeluar` int(11) NOT NULL,
  `total_barang` int(10) UNSIGNED NOT NULL,
  `keterangan` varchar(25) NOT NULL,
  `tanggal` date NOT NULL DEFAULT current_timestamp(),
  `spesifikasi` varchar(255) NOT NULL,
  `jenis_brg` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_stok`
--

INSERT INTO `tbl_stok` (`kode_barang`, `nama_barang`, `jml_barangmasuk`, `jml_barangkeluar`, `total_barang`, `keterangan`, `tanggal`, `spesifikasi`, `jenis_brg`) VALUES
('B001', 'LENOVO', 1000, 109, 891, 'q', '2025-02-11', 'RYZEN 3', 'LAPTOP');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `kode_supplier` varchar(5) NOT NULL,
  `nama_supplier` varchar(35) NOT NULL,
  `alamat_supplier` varchar(50) NOT NULL,
  `telp_supplier` varchar(25) NOT NULL,
  `kota_supplier` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`kode_supplier`, `nama_supplier`, `alamat_supplier`, `telp_supplier`, `kota_supplier`) VALUES
('SP001', 'indomaret', 'jl.mawar rt.04 kab.singkawang\r\n', '085651257890', 'Bogor raya');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` varchar(8) NOT NULL,
  `username` varchar(35) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `username`, `password`, `level`) VALUES
('001', 'admin', '4QrcOUm6Wau+VuBX8g+IPg==', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indexes for table `tbl_karyawan`
--
ALTER TABLE `tbl_karyawan`
  ADD PRIMARY KEY (`kode_karyawan`);

--
-- Indexes for table `tbl_keluarbarang`
--
ALTER TABLE `tbl_keluarbarang`
  ADD PRIMARY KEY (`idkeluarbarang`);

--
-- Indexes for table `tbl_masukbarang`
--
ALTER TABLE `tbl_masukbarang`
  ADD PRIMARY KEY (`id_masukbarang`);

--
-- Indexes for table `tbl_permintaan`
--
ALTER TABLE `tbl_permintaan`
  ADD PRIMARY KEY (`id_permintaan`);

--
-- Indexes for table `tbl_pinjam`
--
ALTER TABLE `tbl_pinjam`
  ADD PRIMARY KEY (`nomor_pinjam`);

--
-- Indexes for table `tbl_stok`
--
ALTER TABLE `tbl_stok`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indexes for table `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`kode_supplier`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_keluarbarang`
--
ALTER TABLE `tbl_keluarbarang`
  MODIFY `idkeluarbarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `tbl_permintaan`
--
ALTER TABLE `tbl_permintaan`
  MODIFY `id_permintaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
