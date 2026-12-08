CREATE DATABASE IF NOT EXISTS samsat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE samsat_db;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Des 2026 pada 15.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `samsat_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `denda`
--

CREATE TABLE `denda` (
  `id_denda` int(11) NOT NULL,
  `id_penetapan` int(11) NOT NULL,
  `bulan_terlambat` int(11) NOT NULL,
  `nominal_denda` decimal(15,2) NOT NULL,
  `tanggal_hitung` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `denda`
--

INSERT INTO `denda` (`id_denda`, `id_penetapan`, `bulan_terlambat`, `nominal_denda`, `tanggal_hitung`) VALUES
(1, 16, 2, 10000.00, '2026-12-01'),
(2, 17, 3, 20000.00, '2026-12-01'),
(3, 18, 1, 30000.00, '2026-12-01'),
(4, 19, 2, 40000.00, '2026-12-01'),
(5, 20, 3, 50000.00, '2026-12-01'),
(6, 21, 1, 60000.00, '2026-12-01'),
(7, 22, 2, 70000.00, '2026-12-01'),
(8, 23, 3, 80000.00, '2026-12-01'),
(9, 24, 1, 90000.00, '2026-12-01'),
(10, 25, 2, 100000.00, '2026-12-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penetapan`
--

CREATE TABLE `detail_penetapan` (
  `id_penetapan` int(11) NOT NULL,
  `id_jenis_pajak` int(11) NOT NULL,
  `id_tarif` int(11) NOT NULL,
  `nominal_pajak` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penetapan`
--

INSERT INTO `detail_penetapan` (`id_penetapan`, `id_jenis_pajak`, `id_tarif`, `nominal_pajak`) VALUES
(1, 1, 1, 150000.00),
(1, 2, 2, 35000.00),
(2, 1, 3, 300000.00),
(2, 2, 4, 143000.00),
(3, 1, 1, 150000.00),
(3, 2, 2, 35000.00),
(4, 1, 3, 300000.00),
(4, 2, 4, 143000.00),
(5, 1, 1, 150000.00),
(5, 2, 2, 35000.00),
(6, 1, 3, 300000.00),
(6, 2, 4, 143000.00),
(7, 1, 1, 150000.00),
(7, 2, 2, 35000.00),
(8, 1, 3, 300000.00),
(8, 2, 4, 143000.00),
(9, 1, 1, 150000.00),
(9, 2, 2, 35000.00),
(10, 1, 3, 300000.00),
(10, 2, 4, 143000.00),
(11, 1, 1, 150000.00),
(11, 2, 2, 35000.00),
(12, 1, 3, 300000.00),
(12, 2, 4, 143000.00),
(13, 1, 1, 150000.00),
(13, 2, 2, 35000.00),
(14, 1, 3, 300000.00),
(14, 2, 4, 143000.00),
(15, 1, 1, 150000.00),
(15, 2, 2, 35000.00),
(16, 1, 3, 300000.00),
(16, 2, 4, 143000.00),
(17, 1, 1, 150000.00),
(17, 2, 2, 35000.00),
(18, 1, 3, 300000.00),
(18, 2, 4, 143000.00),
(19, 1, 1, 150000.00),
(19, 2, 2, 35000.00),
(20, 1, 3, 300000.00),
(20, 2, 4, 143000.00),
(21, 1, 1, 150000.00),
(21, 2, 2, 35000.00),
(22, 1, 3, 300000.00),
(22, 2, 4, 143000.00),
(23, 1, 1, 150000.00),
(23, 2, 2, 35000.00),
(24, 1, 3, 300000.00),
(24, 2, 4, 143000.00),
(25, 1, 1, 150000.00),
(25, 2, 2, 35000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_kendaraan`
--

CREATE TABLE `jenis_kendaraan` (
  `id_jenis_kendaraan` int(11) NOT NULL,
  `nama_jenis` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_kendaraan`
--

INSERT INTO `jenis_kendaraan` (`id_jenis_kendaraan`, `nama_jenis`) VALUES
(1, 'R2'),
(2, 'R4');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_pajak`
--

CREATE TABLE `jenis_pajak` (
  `id_jenis_pajak` int(11) NOT NULL,
  `nama_pajak` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_pajak`
--

INSERT INTO `jenis_pajak` (`id_jenis_pajak`, `nama_pajak`) VALUES
(1, 'PKB'),
(2, 'SWDKLLJ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan_bermotor`
--

CREATE TABLE `kendaraan_bermotor` (
  `id_kendaraan` int(11) NOT NULL,
  `id_wp` int(11) NOT NULL,
  `id_jenis_kendaraan` int(11) NOT NULL,
  `nomor_polisi` varchar(15) NOT NULL,
  `nomor_rangka` varchar(50) NOT NULL,
  `nomor_mesin` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kendaraan_bermotor`
--

INSERT INTO `kendaraan_bermotor` (`id_kendaraan`, `id_wp`, `id_jenis_kendaraan`, `nomor_polisi`, `nomor_rangka`, `nomor_mesin`) VALUES
(1, 1, 1, 'L1001AA', 'RANGKA001', 'MESIN001'),
(2, 1, 2, 'L1002AB', 'RANGKA002', 'MESIN002'),
(3, 2, 1, 'W1003AC', 'RANGKA003', 'MESIN003'),
(4, 2, 2, 'L1004AD', 'RANGKA004', 'MESIN004'),
(5, 3, 1, 'N1005AE', 'RANGKA005', 'MESIN005'),
(6, 3, 2, 'L1006AF', 'RANGKA006', 'MESIN006'),
(7, 4, 1, 'W1007AG', 'RANGKA007', 'MESIN007'),
(8, 4, 2, 'L1008AH', 'RANGKA008', 'MESIN008'),
(9, 5, 1, 'N1009AI', 'RANGKA009', 'MESIN009'),
(10, 5, 2, 'L1010AJ', 'RANGKA010', 'MESIN010'),
(11, 6, 1, 'W1011AK', 'RANGKA011', 'MESIN011'),
(12, 7, 2, 'L1012AL', 'RANGKA012', 'MESIN012'),
(13, 8, 1, 'N1013AM', 'RANGKA013', 'MESIN013'),
(14, 9, 2, 'L1014AN', 'RANGKA014', 'MESIN014'),
(15, 10, 1, 'W1015AO', 'RANGKA015', 'MESIN015'),
(16, 11, 2, 'L1016AP', 'RANGKA016', 'MESIN016'),
(17, 12, 1, 'N1017AQ', 'RANGKA017', 'MESIN017'),
(18, 13, 2, 'W1018AR', 'RANGKA018', 'MESIN018'),
(19, 14, 1, 'L1019AS', 'RANGKA019', 'MESIN019'),
(20, 15, 2, 'N1020AT', 'RANGKA020', 'MESIN020'),
(21, 16, 1, 'L1021AU', 'RANGKA021', 'MESIN021'),
(22, 17, 2, 'W1022AV', 'RANGKA022', 'MESIN022'),
(23, 18, 1, 'N1023AW', 'RANGKA023', 'MESIN023'),
(24, 19, 2, 'L1024AX', 'RANGKA024', 'MESIN024'),
(25, 20, 1, 'W1025AY', 'RANGKA025', 'MESIN025'),
(26, 1, 1, 'L7788KL', 'RANGKA026', 'MESIN026');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_penetapan` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `metode_bayar` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_penetapan`, `id_petugas`, `tanggal_bayar`, `jumlah_bayar`, `metode_bayar`) VALUES
(1, 1, 1, '2026-01-15', 185000.00, 'Tunai'),
(2, 2, 2, '2026-02-15', 443000.00, 'Transfer'),
(3, 3, 3, '2026-03-15', 185000.00, 'Tunai'),
(4, 4, 4, '2026-04-15', 443000.00, 'Transfer'),
(5, 5, 5, '2026-05-15', 185000.00, 'Tunai'),
(6, 6, 1, '2026-06-15', 443000.00, 'Transfer'),
(7, 7, 2, '2026-07-15', 185000.00, 'Tunai'),
(8, 8, 3, '2026-08-15', 443000.00, 'Transfer'),
(9, 9, 4, '2026-09-15', 185000.00, 'Tunai'),
(10, 10, 5, '2026-10-15', 443000.00, 'Transfer'),
(11, 11, 1, '2026-11-15', 185000.00, 'Tunai'),
(12, 12, 2, '2026-12-15', 443000.00, 'Transfer'),
(13, 13, 3, '2026-01-15', 185000.00, 'Tunai'),
(14, 14, 4, '2026-02-15', 443000.00, 'Transfer'),
(15, 15, 5, '2026-03-15', 185000.00, 'Tunai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penetapan_pajak`
--

CREATE TABLE `penetapan_pajak` (
  `id_penetapan` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `tahun_pajak` year(4) NOT NULL,
  `tanggal_penetapan` date NOT NULL,
  `status` enum('Belum Lunas','Lunas') DEFAULT 'Belum Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penetapan_pajak`
--

INSERT INTO `penetapan_pajak` (`id_penetapan`, `id_kendaraan`, `tahun_pajak`, `tanggal_penetapan`, `status`) VALUES
(1, 1, '2026', '2026-01-10', 'Lunas'),
(2, 2, '2026', '2026-02-10', 'Lunas'),
(3, 3, '2026', '2026-03-10', 'Lunas'),
(4, 4, '2026', '2026-04-10', 'Lunas'),
(5, 5, '2026', '2026-05-10', 'Lunas'),
(6, 6, '2026', '2026-06-10', 'Lunas'),
(7, 7, '2026', '2026-07-10', 'Lunas'),
(8, 8, '2026', '2026-08-10', 'Lunas'),
(9, 9, '2026', '2026-09-10', 'Lunas'),
(10, 10, '2026', '2026-10-10', 'Lunas'),
(11, 11, '2026', '2026-11-10', 'Lunas'),
(12, 12, '2026', '2026-12-10', 'Lunas'),
(13, 13, '2026', '2026-01-10', 'Lunas'),
(14, 14, '2026', '2026-02-10', 'Lunas'),
(15, 15, '2026', '2026-03-10', 'Lunas'),
(16, 16, '2026', '2026-04-10', 'Belum Lunas'),
(17, 17, '2026', '2026-05-10', 'Belum Lunas'),
(18, 18, '2026', '2026-06-10', 'Belum Lunas'),
(19, 19, '2026', '2026-07-10', 'Belum Lunas'),
(20, 20, '2026', '2026-08-10', 'Belum Lunas'),
(21, 21, '2026', '2026-09-10', 'Belum Lunas'),
(22, 22, '2026', '2026-10-10', 'Belum Lunas'),
(23, 23, '2026', '2026-11-10', 'Belum Lunas'),
(24, 24, '2026', '2026-12-10', 'Belum Lunas'),
(25, 25, '2026', '2026-01-10', 'Belum Lunas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas_loket`
--

CREATE TABLE `petugas_loket` (
  `id_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `petugas_loket`
--

INSERT INTO `petugas_loket` (`id_petugas`, `nama_petugas`, `username`) VALUES
(1, 'Rina Amelia', 'rina01'),
(2, 'Agus Pratama', 'agus01'),
(3, 'Dewi Kartika', 'dewi01'),
(4, 'Fajar Nugroho', 'fajar01'),
(5, 'Nisa Rahmawati', 'nisa01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif_pajak`
--

CREATE TABLE `tarif_pajak` (
  `id_tarif` int(11) NOT NULL,
  `id_jenis_kendaraan` int(11) NOT NULL,
  `id_jenis_pajak` int(11) NOT NULL,
  `tahun_berlaku` year(4) NOT NULL,
  `nominal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tarif_pajak`
--

INSERT INTO `tarif_pajak` (`id_tarif`, `id_jenis_kendaraan`, `id_jenis_pajak`, `tahun_berlaku`, `nominal`) VALUES
(1, 1, 1, '2026', 150000.00),
(2, 1, 2, '2026', 35000.00),
(3, 2, 1, '2026', 300000.00),
(4, 2, 2, '2026', 143000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `wajib_pajak`
--

CREATE TABLE `wajib_pajak` (
  `id_wp` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `wajib_pajak`
--

INSERT INTO `wajib_pajak` (`id_wp`, `nik`, `nama`, `alamat`, `no_hp`) VALUES
(1, '0000000000000001', 'Vina Hidayatul Ulyah', 'Lamongan', '080000000001'),
(2, '0000000000000002', 'Budi Santoso', 'Sidoarjo', '080000000002'),
(3, '0000000000000003', 'Citra Lestari', 'Gresik', '080000000003'),
(4, '0000000000000004', 'Rani Putri Ronauli', 'Surabaya', '080000000004'),
(5, '0000000000000005', 'Eko Pratama', 'Mojokerto', '080000000005'),
(6, '0000000000000006', 'Fitri Handayani', 'Malang', '080000000006'),
(7, '0000000000000007', 'Chuzayn Ibadillah', 'Surabaya', '080000000007'),
(8, '0000000000000008', 'Hana Safitri', 'Sidoarjo', '080000000008'),
(9, '0000000000000009', 'Indra Wijaya', 'Gresik', '080000000009'),
(10, '0000000000000010', 'Joko Susilo', 'Surabaya', '080000000010'),
(11, '0000000000000011', 'Lailatul Fitria', 'Malang', '080000000011'),
(12, '0000000000000012', 'Lukman Hakim', 'Pasuruan', '080000000012'),
(13, '0000000000000013', 'Maya Anggraini', 'Surabaya', '080000000013'),
(14, '0000000000000014', 'Nanda Permana', 'Sidoarjo', '080000000014'),
(15, '0000000000000015', 'Oki Setiawan', 'Gresik', '080000000015'),
(16, '0000000000000016', 'Putri Amelia', 'Surabaya', '080000000016'),
(17, '0000000000000017', 'Rian Kurniawan', 'Malang', '080000000017'),
(18, '0000000000000018', 'Siti Nurhaliza', 'Mojokerto', '080000000018'),
(19, '0000000000000019', 'Taufik Hidayat', 'Pasuruan', '080000000019'),
(20, '0000000000000020', 'Vina Aprilia', 'Surabaya', '080000000020');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD PRIMARY KEY (`id_denda`),
  ADD UNIQUE KEY `id_penetapan` (`id_penetapan`,`bulan_terlambat`);

--
-- Indeks untuk tabel `detail_penetapan`
--
ALTER TABLE `detail_penetapan`
  ADD PRIMARY KEY (`id_penetapan`,`id_jenis_pajak`),
  ADD KEY `id_jenis_pajak` (`id_jenis_pajak`),
  ADD KEY `id_tarif` (`id_tarif`);

--
-- Indeks untuk tabel `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  ADD PRIMARY KEY (`id_jenis_kendaraan`);

--
-- Indeks untuk tabel `jenis_pajak`
--
ALTER TABLE `jenis_pajak`
  ADD PRIMARY KEY (`id_jenis_pajak`);

--
-- Indeks untuk tabel `kendaraan_bermotor`
--
ALTER TABLE `kendaraan_bermotor`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD UNIQUE KEY `nomor_polisi` (`nomor_polisi`),
  ADD UNIQUE KEY `nomor_rangka` (`nomor_rangka`),
  ADD UNIQUE KEY `nomor_mesin` (`nomor_mesin`),
  ADD KEY `id_wp` (`id_wp`),
  ADD KEY `id_jenis_kendaraan` (`id_jenis_kendaraan`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penetapan` (`id_penetapan`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indeks untuk tabel `penetapan_pajak`
--
ALTER TABLE `penetapan_pajak`
  ADD PRIMARY KEY (`id_penetapan`),
  ADD UNIQUE KEY `id_kendaraan` (`id_kendaraan`,`tahun_pajak`);

--
-- Indeks untuk tabel `petugas_loket`
--
ALTER TABLE `petugas_loket`
  ADD PRIMARY KEY (`id_petugas`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `tarif_pajak`
--
ALTER TABLE `tarif_pajak`
  ADD PRIMARY KEY (`id_tarif`),
  ADD UNIQUE KEY `id_jenis_kendaraan` (`id_jenis_kendaraan`,`id_jenis_pajak`,`tahun_berlaku`),
  ADD KEY `id_jenis_pajak` (`id_jenis_pajak`);

--
-- Indeks untuk tabel `wajib_pajak`
--
ALTER TABLE `wajib_pajak`
  ADD PRIMARY KEY (`id_wp`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `denda`
--
ALTER TABLE `denda`
  MODIFY `id_denda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  MODIFY `id_jenis_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jenis_pajak`
--
ALTER TABLE `jenis_pajak`
  MODIFY `id_jenis_pajak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kendaraan_bermotor`
--
ALTER TABLE `kendaraan_bermotor`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `penetapan_pajak`
--
ALTER TABLE `penetapan_pajak`
  MODIFY `id_penetapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `petugas_loket`
--
ALTER TABLE `petugas_loket`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tarif_pajak`
--
ALTER TABLE `tarif_pajak`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `wajib_pajak`
--
ALTER TABLE `wajib_pajak`
  MODIFY `id_wp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `denda`
--
ALTER TABLE `denda`
  ADD CONSTRAINT `denda_ibfk_1` FOREIGN KEY (`id_penetapan`) REFERENCES `penetapan_pajak` (`id_penetapan`);

--
-- Ketidakleluasaan untuk tabel `detail_penetapan`
--
ALTER TABLE `detail_penetapan`
  ADD CONSTRAINT `detail_penetapan_ibfk_1` FOREIGN KEY (`id_penetapan`) REFERENCES `penetapan_pajak` (`id_penetapan`),
  ADD CONSTRAINT `detail_penetapan_ibfk_2` FOREIGN KEY (`id_jenis_pajak`) REFERENCES `jenis_pajak` (`id_jenis_pajak`),
  ADD CONSTRAINT `detail_penetapan_ibfk_3` FOREIGN KEY (`id_tarif`) REFERENCES `tarif_pajak` (`id_tarif`);

--
-- Ketidakleluasaan untuk tabel `kendaraan_bermotor`
--
ALTER TABLE `kendaraan_bermotor`
  ADD CONSTRAINT `kendaraan_bermotor_ibfk_1` FOREIGN KEY (`id_wp`) REFERENCES `wajib_pajak` (`id_wp`),
  ADD CONSTRAINT `kendaraan_bermotor_ibfk_2` FOREIGN KEY (`id_jenis_kendaraan`) REFERENCES `jenis_kendaraan` (`id_jenis_kendaraan`);

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_penetapan`) REFERENCES `penetapan_pajak` (`id_penetapan`),
  ADD CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas_loket` (`id_petugas`);

--
-- Ketidakleluasaan untuk tabel `penetapan_pajak`
--
ALTER TABLE `penetapan_pajak`
  ADD CONSTRAINT `penetapan_pajak_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `kendaraan_bermotor` (`id_kendaraan`);

--
-- Ketidakleluasaan untuk tabel `tarif_pajak`
--
ALTER TABLE `tarif_pajak`
  ADD CONSTRAINT `tarif_pajak_ibfk_1` FOREIGN KEY (`id_jenis_kendaraan`) REFERENCES `jenis_kendaraan` (`id_jenis_kendaraan`),
  ADD CONSTRAINT `tarif_pajak_ibfk_2` FOREIGN KEY (`id_jenis_pajak`) REFERENCES `jenis_pajak` (`id_jenis_pajak`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- Akun aplikasi (ditambahkan agar login tiga role terintegrasi dengan database asli)
CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','petugas','masyarakat') NOT NULL,
  id_wp INT DEFAULT NULL,
  id_petugas INT DEFAULT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_wp FOREIGN KEY (id_wp) REFERENCES wajib_pajak(id_wp) ON DELETE SET NULL,
  CONSTRAINT fk_users_petugas FOREIGN KEY (id_petugas) REFERENCES petugas_loket(id_petugas) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
