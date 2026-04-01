-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 15, 2026 at 02:13 AM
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
-- Database: `mountrack`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan_gunung`
--

CREATE TABLE `aturan_gunung` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `aturan` text NOT NULL,
  `persyaratan` text NOT NULL,
  `biaya` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aturan_gunung`
--

INSERT INTO `aturan_gunung` (`id`, `gunung_id`, `aturan`, `persyaratan`, `biaya`, `created_at`, `updated_at`) VALUES
(2, 1, 'Berikut adalah poin-poin umum yang menjadi aturan di kawasan Gunung Merapi:\r\n\r\nZona Bahaya\r\n\r\nPengunjung dilarang memasuki zona bahaya yang ditetapkan oleh Badan Penanggulangan Bencana Daerah (BPBD) atau Pusat Vulkanologi dan Mitigasi Bencana Geologi (PVMBG). Zona ini biasanya diperbarui sesuai dengan aktivitas vulkanik terkini.\r\nInformasi Aktivitas Gunung\r\n\r\nSebelum mendaki atau berkunjung, wajib memantau status aktivitas Gunung Merapi melalui sumber resmi seperti PVMBG atau BPBD. Status terdiri dari Normal, Waspada, Siaga, dan Awas.\r\nPerizinan dan Registrasi\r\n\r\nPendaki wajib melakukan registrasi di pos pendakian resmi dan membawa identitas diri. Perizinan ini bertujuan untuk memantau jumlah pendaki dan menjaga keselamatan.\r\nLarangan Mendaki Saat Status Siaga atau Awas\r\n\r\nPendakian dilarang jika Gunung Merapi berada dalam status Siaga atau Awas karena risiko erupsi yang tinggi.\r\nWaktu Pendakian\r\n\r\nPendakian hanya diperbolehkan pada waktu yang telah ditentukan, biasanya pagi hingga sore hari. Pendakian malam hari hanya diperbolehkan dengan izin khusus.\r\nKelompok Pendakian\r\n\r\nPendakian harus dilakukan dalam kelompok, bukan secara individu, untuk meminimalkan risiko kecelakaan.\r\nBarang Bawaan\r\n\r\nPendaki diwajibkan membawa peralatan standar seperti jaket, sepatu gunung, senter, dan logistik yang cukup. Dilarang membawa barang yang dapat mencemari lingkungan, seperti plastik sekali pakai.\r\nKebersihan Lingkungan\r\n\r\nPengunjung dan pendaki harus menjaga kebersihan dengan tidak membuang sampah sembarangan. Sampah harus dibawa kembali ke bawah.\r\nLarangan Membawa atau Membuat Api\r\n\r\nDilarang membuat api unggun atau membawa bahan yang mudah terbakar untuk mencegah kebakaran hutan.\r\nEvakuasi Darurat\r\n\r\nJika terjadi aktivitas vulkanik mendadak, pengunjung harus segera mengikuti arahan petugas di lapangan dan menuju titik evakuasi yang telah ditentukan.\r\nPenghormatan pada Tradisi Lokal\r\n\r\nPengunjung diharapkan menghormati adat dan tradisi masyarakat setempat, termasuk larangan tertentu yang berkaitan dengan kepercayaan lokal.\r\nPendampingan oleh Pemandu\r\n\r\nPendakian disarankan dilakukan dengan pendampingan pemandu lokal yang lebih memahami medan dan kondisi Gunung Merapi.\r\nLarangan Kegiatan Komersial Tanpa Izin\r\n\r\nKegiatan seperti syuting, pendirian tenda komersial, atau acara besar harus mendapatkan izin resmi dari pengelola kawasan.\r\nPatuh pada Petugas\r\n\r\nPengunjung wajib mematuhi semua arahan dari petugas atau relawan yang bertugas di kawasan Gunung Merapi.', 'Pendaftaran dan Perizinan\r\n\r\nPendaki wajib melakukan pendaftaran melalui sistem online atau langsung di basecamp pendakian.\r\nMembawa identitas diri seperti KTP atau kartu pelajar untuk verifikasi.\r\nMembayar biaya retribusi sesuai ketentuan yang berlaku.\r\nKondisi Fisik dan Kesehatan\r\n\r\nPendaki harus dalam kondisi fisik yang sehat dan prima.\r\nDisarankan untuk melakukan pemeriksaan kesehatan sebelum pendakian.\r\nPeralatan Pendakian\r\n\r\nMembawa perlengkapan standar seperti jaket, sepatu gunung, matras, sleeping bag, dan tenda.\r\nMembawa alat navigasi seperti peta, kompas, atau GPS.\r\nMembawa perlengkapan keamanan seperti senter, masker, dan jas hujan.\r\nLogistik dan Bekal\r\n\r\nMembawa makanan dan minuman yang cukup selama perjalanan.\r\nMenghindari membawa barang yang berlebihan untuk mempermudah perjalanan.\r\nAturan dan Etika Pendakian\r\n\r\nMengikuti arahan dari petugas atau pemandu pendakian.\r\nTidak membuang sampah sembarangan, menjaga kebersihan lingkungan.\r\nTidak melakukan aktivitas yang merusak alam atau melanggar aturan konservasi.\r\nInformasi Cuaca dan Kondisi Gunung\r\n\r\nMemastikan kondisi cuaca dan status aktivitas Gunung Merapi aman untuk pendakian.\r\nTidak melakukan pendakian jika gunung dalam status siaga atau berbahaya.\r\nKelompok Pendakian\r\n\r\nDisarankan untuk mendaki dalam kelompok, terutama bagi pendaki pemula.\r\nMenunjuk ketua kelompok untuk koordinasi selama pendakian.', 20000, '2025-09-22 06:56:55', '2025-10-07 02:59:33'),
(4, 2, 'makan', 'm', 30000, '2025-10-13 19:54:33', '2025-11-11 03:52:18'),
(5, 14, 'berdoa selalu kepada allah', 'Berikut ini SOP pendakian Gunung Kerinci via Kersik Tuo.\r\n\r\n1. Pendaki dilarang melakukan pendakian solo hiking dan disarankan menggunakan jasa TO, guide atau porter lokal;\r\n\r\n2. Pendaki harus berbadan sehat, tidak memiliki riwayat penyakit pernapasan, jantung, dan penyakit fatal lainnya yang mungkin diakibatkan oleh aktivitas pendakian Gunung Kerinci nantinya;\r\n\r\n3. Melakukan medical check-up dan membuat surat keterangan sehat dari dokter di klinik kesehatan atau layanan kesehatan sebagai persyaratan dokumen;\r\n\r\n4. Pendaki wajib membawa dan menggunakan perlengkapan pendakian gunung sesuai standar;\r\n\r\n5. Menyiapkan logistik sesuai jumlah anggota dan hari yang direncanakan;\r\n\r\n6. Barang yang tidak boleh dibawa saat mendaki Gunung Kerinci di antaranya: senjata tajam sejenis parang dengan bilah melebihi 15 cm (kecuali guide/porter lokal), senjata api, senapan angin, speaker portable, alat musik, tisu basah, minuman beralkohol, dan narkotika;\r\n\r\n7. Menyiapkan dokumen yaitu KTP/Paspor, materai, dan surat keterangan sehat dari dokter;\r\n\r\n8. Mendatangi Pos Registrasi R10 antara pukul 7:00 WIB sampai 14:00 WIB;\r\n\r\n9. Melakukan registrasi yang diawali dengan penyerahan dokumen; pengisian formulir pendaftaran; pengecekan peralatan; pengecekan logistik; pencatatan potensi sampah; pembelian tiket; dan briefing singkat dari pihak Pos R10;\r\n\r\n10. Batas pendakian hanya sampai pukul 10:00 WIB untuk durasi pendakian 2 hari 1 malam, dan pukul 14:00 WIB untuk durasi pendakian 3 hari 2 malam;\r\n\r\n11. Dilarang melakukan pendakian pada malam hari dan pendakian tektok (tanpa guide);\r\n\r\n12. Menjaga sopan santun dan etika selama melakukan pendakian, dengan tidak mengambil apapun selain gambar, membunuh apapun selain waktu, dan membuang apapun selain jejak;\r\n\r\n13. Dilarang mendirikan tenda antara pos 1 sampai dengan pos 3;\r\n\r\n14. Dilarang membuat api unggun di kawasan Taman Nasional Kerinci Seblat;\r\n\r\n15. Dilarang mengotori sumber mata air dan tidak meninggalkan sampah apapun selama berada di kawasan Taman Nasional Kerinci Seblat, sampah yang dikumpulkan agar dapat diserahkan pada pihak pengurus Pos R10;\r\n\r\n16. Batas aman pendakian hanya sampai shelter 2 (radius 3 km dari puncak). Apabila memaksakan melakukan summit attack sebaiknya dari shelter 2 atau shelter 3 yaitu pada pukul 03:00 WIB sampai 06:00 WIB;\r\n\r\n17. Jika berada dalam keadaan darurat agar dapat ditangani mandiri oleh tim terlebih dahulu, apabila sudah batas kesanggupan dapat menelepon pihak Pos R10, (dengan konsekuensi dan risiko dibebankan oleh pihak korban);\r\n\r\n18. Jika terjadi erupsi atau bencana lainnya untuk segera melakukan evakuasi mandiri dengan menjauhi titik erupsi atau titik bencana dengan turun melalui jalur utama secara tertib;\r\n\r\n19. Pada saat turun dari pendakian diharapkan sampai ke pintu rimba tidak lebih dari pukul 18:00 WIB, (beberapa Guide, Porter, & TO akan mengenakan biaya tambahan sesuai kesepakatan);\r\n\r\n20. Batas lapor pulang dan pengambilan KTP/Paspor di Pos R10 disarankan jangan sampai melebihi pukul 21:00 WIB.', 35000, '2026-01-21 03:42:19', '2026-01-21 03:42:19'),
(6, 3, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(7, 4, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(8, 5, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(9, 6, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(10, 7, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(11, 11, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(12, 16, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(13, 17, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(14, 19, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(15, 20, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(16, 23, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(17, 24, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(18, 25, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(19, 26, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(20, 27, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(21, 28, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(22, 29, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(23, 30, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(24, 31, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(25, 32, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(26, 33, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(27, 34, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(28, 35, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(29, 36, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(30, 37, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(31, 38, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(32, 39, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(33, 40, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(34, 41, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(35, 42, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(36, 43, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(37, 44, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(38, 45, '1. Wajib Booking Online\n2. Dilarang membawa tissue basah\n3. Dilarang membawa minuman keras\n4. Wajib membawa sampah turun\n5. Dilarang memetik bunga Edelweiss', 'Surat Keterangan Sehat, Fotokopi Identitas, Perlengkapan standar pendakian', 25000, '2026-01-31 22:05:22', '2026-01-31 22:05:22');

-- --------------------------------------------------------

--
-- Table structure for table `checkpoints`
--

CREATE TABLE `checkpoints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jalur_id` bigint(20) NOT NULL,
  `nama_checkpoint` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `altitude` int(11) DEFAULT NULL,
  `type` enum('pos','water_source','shelter','gate','peak','other') NOT NULL DEFAULT 'pos',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checkpoints`
--

INSERT INTO `checkpoints` (`id`, `jalur_id`, `nama_checkpoint`, `latitude`, `longitude`, `altitude`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 14, 'Tugu Macan', -1.77580000, 101.28310000, 1519, 'gate', 'Titik penting pendakian', '2026-02-11 03:30:46', '2026-02-11 03:30:46'),
(2, 14, 'Pintu Rimba', -1.74830000, 101.25920000, 1800, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(3, 14, 'Pos 1', -1.74060000, 101.26000000, 1915, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(4, 14, 'Pos 2', -1.73470000, 101.26030000, 2020, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(5, 14, 'Pos 3 (Sumber Air)', -1.72890000, 101.26220000, 2211, 'water_source', 'Titik penting di jalur pendakian Kerinci', '2026-02-10 04:02:26', '2026-02-10 04:02:26'),
(6, 14, 'Shelter 1', -1.72030000, 101.26360000, 2520, 'shelter', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(7, 14, 'Shelter 2 (Sumber Air Musiman)', -1.70940000, 101.26780000, 3045, 'water_source', 'Titik penting di jalur pendakian Kerinci', '2026-02-10 04:02:26', '2026-02-10 04:02:26'),
(8, 14, 'Shelter 3', -1.70560000, 101.26690000, 3306, 'shelter', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(9, 14, 'Tugu Yudha', -1.70110000, 101.26550000, 3690, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(10, 14, 'Puncak Indrapura', -1.69670000, 101.26420000, 3805, 'peak', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(11, 14, 'Pos 3 (Air)', -1.72890000, 101.26220000, 2211, 'water_source', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(12, 14, 'Shelter 2', -1.70940000, 101.26780000, 3045, 'water_source', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(13, 2, 'Gate Sembalun', -8.35820000, 116.52980000, 1156, 'gate', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(14, 2, 'Pos 1 Pemantauan', -8.36540000, 116.51230000, 1300, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(15, 2, 'Pos 2 Tengengean', -8.37420000, 116.49550000, 1500, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(16, 2, 'Pos 3 Pada Balong (Air)', -8.38910000, 116.47890000, 1800, 'water_source', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(17, 2, 'Plawangan Sembalun', -8.39120000, 116.45670000, 2639, 'shelter', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(18, 2, 'Puncak Rinjani', -8.41110000, 116.45890000, 3726, 'peak', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(19, 13, 'Ranu Pani', -8.01350000, 112.94610000, 2100, 'gate', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(20, 13, 'Ranu Kumbolo (Air)', -8.05670000, 112.92440000, 2400, 'water_source', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(21, 13, 'Kalimati', -8.07890000, 112.93440000, 2700, 'shelter', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(22, 13, 'Puncak Mahameru', -8.10780000, 112.92330000, 3676, 'peak', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(23, 50, 'Basecamp Selo', -7.50210000, 110.41320000, 1600, 'gate', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(24, 50, 'Pos 1 (Simpang Macan)', -7.48910000, 110.42440000, 1900, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(25, 50, 'Sabana 1', -7.47670000, 110.43550000, 2800, 'pos', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47'),
(26, 50, 'Puncak Kenteng Songo', -7.45890000, 110.44350000, 3142, 'peak', 'Titik penting pendakian', '2026-02-11 03:30:47', '2026-02-11 03:30:47');

-- --------------------------------------------------------

--
-- Table structure for table `climbing_history`
--

CREATE TABLE `climbing_history` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `jalur_id` bigint(20) DEFAULT NULL,
  `tanggal_pendakian` date NOT NULL,
  `status` enum('success','failed','canceled') DEFAULT 'success',
  `catatan` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `climbing_history`
--

INSERT INTO `climbing_history` (`id`, `user_id`, `gunung_id`, `jalur_id`, `tanggal_pendakian`, `status`, `catatan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 24, 17, NULL, '2026-01-16', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-16 16:31:13', '2026-01-16 16:31:13'),
(2, 24, 2, NULL, '2026-01-16', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-16 16:34:35', '2026-01-16 16:34:35'),
(3, 24, 11, NULL, '2026-01-17', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-16 20:07:47', '2026-01-16 20:07:47'),
(4, 25, 17, NULL, '2026-01-17', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-17 01:27:41', '2026-01-17 01:27:41'),
(5, 22, 11, NULL, '2026-01-22', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-21 17:44:08', '2026-01-21 17:44:08'),
(6, 22, 14, NULL, '2026-01-24', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-23 20:40:49', '2026-01-23 20:40:49'),
(7, 22, 23, NULL, '2026-01-24', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-23 20:41:42', '2026-01-23 20:41:42'),
(8, 22, 17, NULL, '2026-01-24', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-23 20:42:03', '2026-01-23 20:42:03'),
(9, 22, 1, NULL, '2026-01-24', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-23 20:42:39', '2026-01-23 20:42:39'),
(10, 22, 5, NULL, '2026-01-24', 'success', 'Ditandai selesai dari favorit', NULL, '2026-01-23 20:42:56', '2026-01-23 20:42:56'),
(11, 118, 11, NULL, '2026-02-06', 'success', 'Ditandai selesai dari favorit', NULL, '2026-02-06 01:15:09', '2026-02-06 01:15:09'),
(12, 118, 14, NULL, '2026-02-06', 'success', 'Ditandai selesai dari favorit', NULL, '2026-02-06 01:15:20', '2026-02-06 01:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `edukasis`
--

CREATE TABLE `edukasis` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `kategori` enum('ibadah','adab','kebersihan','survival','mitos') NOT NULL,
  `sumber` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `edukasis`
--

INSERT INTO `edukasis` (`id`, `gunung_id`, `judul`, `deskripsi`, `kategori`, `sumber`, `foto`, `link_video`, `created_at`, `updated_at`) VALUES
(1, 42, 'Gejala & Penanganan Hipotermia', 'Hipotermia adalah kondisi darurat medis ketika tubuh kehilangan panas lebih cepat daripada panas yang dihasilkan. Pahami gejala seperti menggigil hebat, bicara melantur, dan koordinasi tubuh menurun. Penanganan: Ganti pakaian basah, beri minuman hangat, dan thermal blanket.', 'survival', 'SAR Indonesia & Palang Merah', 'images/education/hypothermia.jpg', 'https://www.youtube.com/watch?v=0k3y6F8YvGg', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(2, 37, 'Manajemen Air & Logistik Pendakian', 'Kalkulasi kebutuhan air harian (minimum 2-3 liter per orang). Jangan mengandalkan sumber air di peta tanpa verifikasi kondisi musim. Bawa filter air atau tablet pemurni jika harus mengambil air dari alam.', 'survival', 'Outdoor Education Centers', 'images/education/water_management.jpg', 'https://www.youtube.com/watch?v=1T4L4pTOnOQ', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(3, 11, 'Cara Menggunakan Navigasi Darat', 'Teknologi GPS bisa gagal (baterai habis/sinyal buruk). Pelajari cara menentukan titik koordinat, orientasi peta, dan cara menggunakan kompas bidik untuk navigasi cadangan.', 'survival', 'Wanadri Hiking Manual', 'images/education/navigation.jpg', 'https://www.youtube.com/watch?v=R0uI1xMh-N0', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(4, 44, 'Memilih Sepatu Hiking yang Tepat', 'Sepatu adalah investasi terpenting. Pilih yang memiliki grip tinggi, waterproof (Gore-Tex), dan menutupi pergelangan kaki (mid/high cut) untuk mencegah cedera engkel di jalur berbatu.', 'survival', 'Gear Expert Review', 'images/education/shoes.jpg', 'https://www.youtube.com/watch?v=uD9XF_p3g2Q', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(5, 32, 'Prinsip Leave No Trace (LNT)', '7 Prinsip LNT: Rencanakan pendakian, daki & kemping di tempat yang benar, kelola sampah dengan benar, jangan ambil apapun, minimalkan bekas api unggun, hormati satwa liar, dan hargai pendaki lain.', 'kebersihan', 'LNT.org', 'images/education/lnt.jpg', 'https://www.youtube.com/watch?v=fXvUfI_FfWc', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(6, 23, 'Bahaya Tissue Basah di Gunung', 'Tissue basah mengandung plastik (non-biodegradable) yang sulit terurai dalam waktu puluhan tahun. Selalu bawa kembali tissue basah Anda ke bawah atau gunakan air/tissue kering.', 'kebersihan', 'Environmental Guide', 'images/education/waste.jpg', 'https://www.youtube.com/watch?v=kYI6j-id_h8', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(7, 43, 'Etika Bertemu Pendaki Lain', 'Pendaki yang naik memiliki prioritas jalan daripada yang turun. Saling sapa adalah budaya pendaki Indonesia. Jangan memutar musik keras-keras (speaker portable) karena mengganggu ketenangan alam.', 'adab', 'Hiking Manners 101', 'images/education/etiquette.jpg', 'https://www.youtube.com/watch?v=5UfG3G6nF2M', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(8, 45, 'Menghormati Kearifan Lokal (Local Wisdom)', 'Setiap gunung memiliki aturan adat yang berbeda. Izin di basecamp bukan sekadar administrasi, tapi juga bentuk penghormatan pada masyarakat sekitar lereng gunung.', 'adab', 'Cultural Heritage', 'images/education/culture.jpg', 'https://www.youtube.com/watch?v=x0w8I6tO89E', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(9, 24, 'Tata Cara Sholat di Gunung (Tayammum)', 'Keterbatasan air bukan halangan. Pelajari tata cara tayammum menggunakan debu atau permukaan batu yang bersih. Sholat bisa dilakukan dengan cara Jama\' dan Qoshor saat melakukan perjalanan jauh (musafir).', 'ibadah', 'Panduan Ibadah Musafir', 'images/education/prayer.jpg', 'https://www.youtube.com/watch?v=KzY_K6d-d1U', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(10, 17, 'Menjaga Lisan di Alam Bebas', 'Dalam keyakinan masyarakat Indonesia, menjaga ucapan (tidak sombong/takabur) di gunung adalah bagian dari adab dan keselamatan batin selama melakukan pendakian.', 'ibadah', 'Spiritual Hiking', 'images/education/spiritual.jpg', 'https://www.youtube.com/watch?v=UqN6vJCcKts', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(11, 31, 'Mitos Pasar Setan di Gunung Lawu', 'Legenda tentang suara riuh pasar di malam hari di area puncak Lawu. Pendaki disarankan untuk \"membeli\" secara simbolis dengan melempar koin jika mendengar suara tersebut untuk menghindari gangguan.', 'mitos', 'Urban Legend Indonesia', 'images/education/myth_lawu.jpg', 'https://www.youtube.com/watch?v=mD_1G0R68y8', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(12, 23, 'Misteri Jalur Pendakian Gunung Salak', 'Dikenal karena jalurnya yang mistis dan sering membuat pendaki tersesat. Masyarakat percaya adanya \"kerajaan gaib\" di area puncak manik. Tetap waspada dan jangan melanggar pantangan lokal.', 'mitos', 'Folklore Jawa Barat', 'images/education/myth_salak.jpg', 'https://www.youtube.com/watch?v=Bv0V_dI9_2U', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(13, 7, 'Legenda Dewi Anjani di Rinjani', 'Sosok ratu jin yang dipercaya menghuni Gunung Rinjani dan Danau Segara Anak. Masyarakat Sasak rutin melakukan upacara ritual sebagai bentuk penghormatan kepada sang dewi.', 'mitos', 'Mythology Lombok', 'images/education/myth_rinjani.jpg', 'https://www.youtube.com/watch?v=H7uXIdQd_nI', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(14, 40, 'Teknik Packing Carrier Efisien', 'Barang ringan di bawah, barang berat di tengah dekat punggung. Pastikan distribusi beban merata agar tidak cepat lelah dan menjaga keseimbangan tubuh di jalur curam.', 'survival', 'Backpacking Pro', 'images/education/packing.jpg', 'https://www.youtube.com/watch?v=d_kX97p6Lms', '2026-02-05 19:18:38', '2026-02-05 19:18:38'),
(15, 32, 'Pertolongan Pertama RICE (Sprain)', 'Metode RICE: Rest, Ice, Compression, Elevation. Segera lakukan jika terjadi cedera engkel sebelum melakukan evakuasi ke basecamp terdekat.', 'survival', 'Medical Outdoor', 'images/education/rice.jpg', 'https://www.youtube.com/watch?v=OBA0XvO1e2k', '2026-02-05 19:18:38', '2026-02-05 19:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_guides`
--

CREATE TABLE `emergency_guides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `audio_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `emergency_guides`
--

INSERT INTO `emergency_guides` (`id`, `judul`, `deskripsi`, `kategori`, `foto`, `audio_url`, `created_at`, `updated_at`) VALUES
(1, 'hipotermia', 'Hipotermia adalah kondisi gawat darurat ketika suhu tubuh turun drastis hingga di bawah 35°C. Situasi ini dapat membuat jantung dan organ vital lainnya tidak berfungsi dengan baik. Jika tidak segera ditangani, hipotermia dapat menyebabkan henti jantung, gangguan pernapasan, bahkan kematian.\r\n\r\nSuhu tubuh normal manusia berkisar antara 36,5–37,3°C. Penurunan suhu tubuh umumnya terjadi saat seseorang terpapar suhu dingin ekstrem, baik dari udara maupun air, apalagi tanpa perlindungan pakaian yang memadai.\r\n\r\nHipotermia\r\n\r\nDalam kondisi tersebut, suhu tubuh dapat turun drastis dan badan tiba-tiba menggigil sebagai respons alami tubuh terhadap dingin. Ketika tubuh kehilangan panas lebih cepat daripada menghasilkan panas, risiko hipotermia pun meningkat.\r\n\r\nPenyebab Hipotermia\r\nHipotermia terjadi ketika panas yang dihasilkan tubuh tidak sebanyak panas yang hilang. Sejumlah kondisi yang berpotensi membuat panas tubuh banyak hilang dan menyebabkan hipotermia yaitu:\r\n\r\nBerada di tempat dingin dalam waktu yang lama\r\nMengenakan pakaian yang kurang tebal saat cuaca dingin\r\nTerlalu lama mengenakan pakaian basah\r\nBerada di dalam air terlalu lama, misalnya akibat kecelakaan kapal\r\nHipotermia dapat dialami oleh siapa saja. Namun, ada beberapa faktor yang dapat meningkatkan risiko seseorang mengalami hipotermia, yaitu:\r\n\r\nKelompok usia bayi, balita, dan lansia\r\nKelelahan\r\nGangguan mental, misalnya demensia\r\nKonsumsi minuman beralkohol\r\nPenyalahgunaan NAPZA\r\nKonsumsi obat-obatan, misalnya golongan opioid, obat bius, obat penenang, atau clonidine\r\nHipotiroidisme, radang sendi, stroke, diabetes, atau penyakit Parkinson\r\nGejala Hipotermia\r\nGejala hipotermia bervariasi, mulai dari ringan hingga berat. Berikut ini merupakan gejala hipotermia berdasarkan derajatnya:\r\n\r\n1. Gejala hipotermia ringan (suhu 32–35oC):\r\n\r\nPucat\r\nKulit terasa dingin ketika disentuh\r\nMati rasa\r\nMenggigil\r\nRespons menurun\r\nMengantuk\r\nTakikardia\r\nNapas cepat\r\n2. Gejala hipotermia sedang (suhu 28–32oC):\r\n\r\nInkontinensia urine\r\nBerhenti menggigil\r\nNapas melambat\r\nDenyut jantung melambat (bradikardia)\r\nTekanan darah menurun\r\nPenurunan kesadaran\r\n3. Gejala hipotermia berat (suhu 28oC atau lebih rendah):\r\n\r\nKaku otot\r\nTidak memberi respons\r\nBradikardia makin parah\r\nPernapasan dan denyut nadi sangat lemah\r\nPingsan\r\nHenti jantung\r\nPada bayi, hipotermia dapat ditandai dengan kulit yang terasa dingin dan terlihat kemerahan. Bayi juga terlihat diam, lemas, dan tidak mau menyusu atau makan.\r\n\r\nKapan harus ke dokter\r\nHipotermia adalah kondisi gawat darurat yang harus cepat ditangani. Segera cari pertolongan medis ke dokter di rumah sakit terdekat bila Anda mengalami atau melihat seseorang dengan gejala hipotermia seperti yang telah disebutkan di atas.\r\n\r\nPengobatan Hipotermia\r\nJika Anda melihat orang yang memiliki gejala hipotermia, maka tindakan awal yang perlu dilakukan adalah memeriksa denyut nadi dan pernapasan. Jika denyut nadi dan pernapasannya sudah berhenti, maka lakukanlah tindakan resusitasi jantung paru (CPR) dan cari bantuan medis.\r\n\r\nBila orang tersebut masih bernapas dan denyut nadinya masih ada, lakukanlah tindakan berikut ini untuk membuat suhu tubuhnya kembali normal:\r\n\r\nPindahkan penderita ke tempat yang lebih kering dan hangat secara hati-hati, karena gerakan yang berlebihan dapat memicu denyut jantungnya berhenti.\r\nGanti dengan pakaian yang kering jika pakaian yang dikenakannya basah.\r\nTutupi tubuh penderita dengan selimut atau mantel yang tebal agar hangat.\r\nBerikan penderita minuman hangat dan manis jika ia sadar dan mampu menelan.\r\nBerikan kompres hangat dan kering untuk membantu menghangatkan tubuhnya. Letakkan kompres di leher, dada, dan selangkangan. Hindari meletakkan kompres di lengan atau tungkai karena dapat menyebabkan darah yang dingin mengalir kembali ke jantung, paru-paru, dan otak.\r\nHindari penggunaan air panas, bantal pemanas, atau lampu pemanas untuk menghangatkan penderita. Panas yang berlebihan dapat merusak kulit dan menyebabkan detak jantung menjadi tidak teratur.\r\nTemani dan pantau terus kondisi penderita hingga bantuan medis tiba.\r\nSetelah tiba di rumah sakit, penderita hipotermia akan menerima serangkaian tindakan medis, berupa:\r\n\r\nMemberikan oksigen yang telah dilembapkan melalui masker atau selang hidung, untuk menghangatkan saluran pernapasan dan meningkatkan suhu tubuhnya\r\nMemberikan cairan infus yang telah dihangatkan\r\nMenghangatkan darah pasien dengan menggunakan mesin cuci darah bila hipotermia yang dialaminya berderajat berat\r\nKomplikasi Hipotermia\r\nHipotermia yang tidak segera ditangani dapat menyebabkan komplikasi, antara lain:\r\n\r\nFrostbite, yaitu cedera pada kulit dan jaringan di bawahnya karena membeku\r\nChilblains, yaitu peradangan pembuluh darah kecil dan saraf pada kulit\r\nTrench foot, yaitu rusaknya pembuluh darah dan saraf pada kaki akibat terlalu lama terendam air\r\nGangrene, yaitu kematian jaringan tubuh\r\nKematian\r\nPencegahan Hipotermia\r\nAda beberapa langkah sederhana yang dapat dilakukan untuk mencegah terjadinya hipotermia, yaitu:\r\n\r\nJaga tubuh agar tetap kering.\r\nHindari mengenakan pakaian basah dalam jangka waktu lama.\r\nGunakan pakaian sesuai dengan kondisi cuaca dan aktivitas yang akan dilakukan, terutama saat mendaki gunung atau berkemah di tempat yang dingin.\r\nGunakan topi, syal, sarung tangan, kaus kaki, dan sepatu bot ketika akan beraktivitas di luar rumah pada suhu yang sangat dingin.\r\nHindari melakukan aktivitas fisik yang berat ketika suhu sangat dingin, karena keringat dapat membasahi pakaian dan membuat suhu tubuh makin turun.\r\nHindari mengonsumsi minuman yang mengandung alkohol atau kafein.\r\nKonsumsilah minuman dan makanan yang hangat.\r\nJangan berenang ketika cuaca dingin.\r\nSedangkan untuk mencegah hipotermia pada bayi dan anak-anak, cara yang dapat dilakukan adalah:\r\n\r\nJaga suhu kamar agar selalu hangat.\r\nAtur suhu pendingin udara (AC) dengan baik bila anak tidur di kamar yang ber-AC.\r\nPakaikan anak jaket atau pakaian yang tebal ketika hendak beraktivitas di luar rumah saat suhu udara dingin.\r\nSegera bawa anak ke ruangan yang hangat jika mereka mulai menggigil.\r\nTerakhir diperbarui: 23 Desember 2025\r\nDitinjau oleh: dr. Robby Firmansyah Murzen', 'Pertolongan Pertama', NULL, NULL, '2026-01-16 17:05:05', '2026-01-16 17:05:05');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id_favorite` bigint(20) NOT NULL,
  `id_user` int(11) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `status` enum('planning','completed') DEFAULT 'planning',
  `climb_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id_favorite`, `id_user`, `gunung_id`, `status`, `climb_date`, `notes`, `created_at`, `updated_at`) VALUES
(2, 21, 5, 'planning', NULL, NULL, '2026-01-05 10:44:00', '2026-01-05 10:50:03'),
(3, 21, 4, 'planning', NULL, NULL, '2026-01-05 10:44:06', '2026-01-05 10:50:03'),
(6, 21, 6, 'planning', NULL, NULL, '2026-01-05 10:50:50', '2026-01-05 10:50:50'),
(7, 21, 16, 'planning', NULL, NULL, '2026-01-05 10:51:51', '2026-01-05 10:51:51'),
(8, 21, 17, 'planning', NULL, NULL, '2026-01-05 03:55:15', '2026-01-05 03:55:15'),
(23, 24, 17, 'completed', '2026-01-16', NULL, '2026-01-16 16:31:10', '2026-01-16 16:31:39'),
(24, 24, 2, 'completed', '2026-01-16', NULL, '2026-01-16 16:34:32', '2026-01-16 16:34:36'),
(25, 24, 11, 'completed', '2026-01-17', NULL, '2026-01-16 20:04:34', '2026-01-16 20:07:47'),
(26, 25, 17, 'completed', '2026-01-17', NULL, '2026-01-17 01:27:39', '2026-01-17 01:27:41'),
(34, 22, 11, 'completed', '2026-01-24', NULL, '2026-01-23 21:17:36', '2026-01-23 21:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `gears`
--

CREATE TABLE `gears` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_gear` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gears`
--

INSERT INTO `gears` (`id`, `nama_gear`, `kategori`, `deskripsi`, `icon_url`, `created_at`, `updated_at`) VALUES
(1, 'Jaket Thermal / Down Jacket', 'Wajib', 'Melindungi dari suhu ekstrim dan angin kencang di area puncak.rekomendasi brand: the north face', 'fas fa-tshirt', '2026-01-16 17:11:42', '2026-01-16 17:32:39'),
(2, 'Tenda Double Layer', 'Wajib', 'Tenda dengan perlindungan ekstra dari hujan dan angin gunung.', 'fas fa-campground', '2026-01-16 17:11:42', '2026-01-16 17:11:42'),
(3, 'Air Mineral', 'Wajib', 'Kebutuhan hidrasi dasar.', 'fas fa-tint', '2026-01-16 17:22:40', '2026-01-16 17:22:40'),
(4, 'Logistik Makanan', 'Wajib', 'Kebutuhan energi selama pendakian.', 'fas fa-utensils', '2026-01-16 17:22:40', '2026-01-16 17:22:40'),
(5, 'Jaket Gunung', 'Pakaian', 'Jaket windbreaker atau waterproof untuk menahan dingin.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(6, 'Sepatu Gunung', 'Pakaian', 'Sepatu dengan grip yang baik untuk medan tanah/pasir.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(7, 'Tenda', 'Perlengkapan Camp', 'Tenda kapasitas sesuai jumlah personil.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(8, 'Matras', 'Perlengkapan Camp', 'Alas tidur untuk isolasi panas bumi.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(9, 'Kompor & Gas', 'Logistik', 'Alat masak portable.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(10, 'Air Minum', 'Logistik', 'Air untuk minum dan memasak.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(11, 'Raincoat / Jas Hujan', 'Pakaian', 'Wajib dibawa untuk antisipasi hujan.', NULL, '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(12, 'Carrier / Tas Gunung', 'Perlengkapan Dasar', 'Minimal 60L untuk pendakian > 2 hari', NULL, '2026-01-30 17:21:20', '2026-01-30 17:21:20'),
(13, 'Tenda Dome', 'Shelter', 'Double layer, tahan badai', NULL, '2026-01-30 17:21:20', '2026-01-30 17:21:20'),
(14, 'Sleeping Bag', 'Tidur', 'Rating comfort 10 derajat Celcius', NULL, '2026-01-30 17:21:20', '2026-01-30 17:21:20'),
(15, 'Jaket Waterproof', 'Pakaian', 'Wajib anti angin dan hujan', NULL, '2026-01-30 17:21:20', '2026-01-30 17:21:20'),
(16, 'Sepatu Trekking', 'Alas Kaki', 'Sol vibram, menutupi mata kaki', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(17, 'Headlamp', 'Penerangan', 'Wajib bawa baterai cadangan', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(18, 'Logistik / Makanan', 'Konsumsi', 'Cukup untuk durasi pendakian + cadangan', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(19, 'P3K Pribadi', 'Medis', 'Obat-obatan pribadi wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(20, 'Trash Bag', 'Kebersihan', 'Bawa turun sampahmu!', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(21, 'Carrier 60L', 'Tas', 'Tas punggung kapasitas besar untuk pendakian multiday.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(22, 'Tenda Dome 4P', 'Tempat Tinggal', 'Tenda kapasitas 4 orang, double layer.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(23, 'Matras Alumunium', 'Tidur', 'Alas tidur penahan dingin dari tanah.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(24, 'Kompor Camping', 'Memasak', 'Kompor portable gas hi-cook.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(25, 'Nesting Set', 'Memasak', 'Peralatan masak susun aluminium.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(26, 'Jas Hujan Ponco', 'Pelindung', 'Pelindung hujan darurat.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(27, 'Trekking Pole', 'Alat Bantu', 'Tongkat bantu pendakian.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(28, 'First Aid Kit', 'Keamanan', 'Kotak P3K standar pendakian.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14'),
(29, 'Powerbank 20k mAh', 'Elektronik', 'Cadangan daya untuk HP/Headlamp.', NULL, '2026-01-31 22:02:14', '2026-01-31 22:02:14');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `nama_guide` varchar(255) NOT NULL,
  `kontak` varchar(20) NOT NULL,
  `bahasa_dikuasai` varchar(250) NOT NULL,
  `pengalaman` text DEFAULT NULL,
  `rating` float NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`id`, `gunung_id`, `nama_guide`, `kontak`, `bahasa_dikuasai`, `pengalaman`, `rating`, `created_at`, `updated_at`) VALUES
(6, 1, 'Budi Santoso', '081234567890', 'Indonesia, Inggris', '5 tahun pengalaman mendaki Gunung Merbabu', 4.7, '2025-09-02 10:59:38', '2025-09-02 10:59:38'),
(7, 1, 'Andi Wijaya', '081298765432', 'Indonesia,', '3 tahun mendampingi wisatawan di Gunung Merapi', 4.5, '2025-09-02 10:59:38', '2025-09-12 03:35:39'),
(9, 1, 'iwan', '081298765432', 'ingris', 'gdg', 0.1, '2025-09-16 03:36:27', '2025-09-16 03:36:27'),
(10, 3, 'deni', '081298765432', 'Indonesia, Inggris', 'dah bosan nanjak sago', 5, '2025-09-23 04:10:13', '2025-09-23 04:10:13'),
(11, 3, 'dafa', '081298765432', 'ingris,spanyol', 'udah bosan ke sago', 4, '2025-10-29 03:45:11', '2025-10-29 03:45:11'),
(12, 4, 'muzaffar', '081298765432', 'inggris,spanyol', 'sudah 2x hampir masuk jurang di gunung tapi alhamdulillah selamat dan sekarang sudah biasa mendaki gunung singgalang', 3, '2025-11-05 03:42:12', '2025-11-05 03:42:12'),
(13, 2, 'Slamet Gunung Rinjani', '08754060093', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(14, 2, 'Wawan Gunung Rinjani', '08633206828', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(15, 5, 'Wawan Gunung Tandikat', '08901601017', 'Indonesia, Local', '15 Tahun', 5, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(16, 5, 'Slamet Gunung Tandikat', '08435901351', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(17, 6, 'Slamet Gunung Talamau', '08250033302', 'Indonesia, Local', '13 Tahun', 4, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(18, 6, 'Agus Gunung Talamau', '08929575910', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(19, 7, 'Agus gunung talang', '08641547824', 'Indonesia, Local', '6 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(20, 7, 'Budi gunung talang', '08538545340', 'Indonesia, Local', '12 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(21, 11, 'Agus Gunung Dempo', '08984389830', 'Indonesia, Local', '3 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(22, 11, 'Andi Gunung Dempo', '08261664510', 'Indonesia, Local', '6 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(23, 14, 'Budi Gunung Kerinci', '08806436541', 'Indonesia, Local', '15 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(24, 14, 'Andi Gunung Kerinci', '08357886640', 'Indonesia, Local', '13 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(25, 16, 'Andi Gunung Masurai', '08321539361', 'Indonesia, Local', '10 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(26, 16, 'Budi Gunung Masurai', '08191601568', 'Indonesia, Local', '11 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(27, 17, 'Wawan Gunung Bromo', '08419006778', 'Indonesia, Local', '14 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(28, 17, 'Wawan Gunung Bromo', '08768479592', 'Indonesia, Local', '12 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(29, 19, 'Budi Gunung Slamet', '08305044932', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(30, 19, 'Agus Gunung Slamet', '08646977955', 'Indonesia, Local', '5 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(31, 20, 'Andi Gunung Semeru', '08230493489', 'Indonesia, Local', '10 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(32, 20, 'Slamet Gunung Semeru', '08206766240', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(33, 23, 'Andi Puncak Jaya (Carstensz Pyramid)', '08269196417', 'Indonesia, Local', '3 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(34, 23, 'Andi Puncak Jaya (Carstensz Pyramid)', '08656739898', 'Indonesia, Local', '10 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(35, 24, 'Slamet Gunung Leuser', '08373660366', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(36, 24, 'Budi Gunung Leuser', '08173429252', 'Indonesia, Local', '9 Tahun', 4, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(37, 25, 'Andi Gunung Sinabung', '08951028176', 'Indonesia, Local', '6 Tahun', 5, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(38, 25, 'Slamet Gunung Sinabung', '08385862521', 'Indonesia, Local', '9 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(39, 26, 'Slamet Gunung Gede', '08120023067', 'Indonesia, Local', '12 Tahun', 5, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(40, 26, 'Budi Gunung Gede', '08738951251', 'Indonesia, Local', '14 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(41, 27, 'Budi Gunung Pangrango', '08212778786', 'Indonesia, Local', '4 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(42, 27, 'Slamet Gunung Pangrango', '08891582466', 'Indonesia, Local', '10 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(43, 28, 'Slamet Gunung Papandayan', '08268959634', 'Indonesia, Local', '5 Tahun', 5, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(44, 28, 'Budi Gunung Papandayan', '08358643126', 'Indonesia, Local', '14 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(45, 29, 'Andi Gunung Cikuray', '08463802565', 'Indonesia, Local', '4 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(46, 29, 'Slamet Gunung Cikuray', '08720794385', 'Indonesia, Local', '13 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(47, 30, 'Budi Gunung Ciremai', '08832850761', 'Indonesia, Local', '6 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(48, 30, 'Budi Gunung Ciremai', '08752951653', 'Indonesia, Local', '8 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(49, 31, 'Andi Gunung Salak', '08697253257', 'Indonesia, Local', '14 Tahun', 4, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(50, 31, 'Agus Gunung Salak', '08920506643', 'Indonesia, Local', '5 Tahun', 5, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(51, 32, 'Budi Gunung Sindoro', '08959491855', 'Indonesia, Local', '11 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(52, 32, 'Agus Gunung Sindoro', '08398959965', 'Indonesia, Local', '12 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(53, 33, 'Slamet Gunung Sumbing', '08682000260', 'Indonesia, Local', '13 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(54, 33, 'Slamet Gunung Sumbing', '08722268007', 'Indonesia, Local', '11 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(55, 34, 'Wawan Gunung Lawu', '08658223597', 'Indonesia, Local', '8 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(56, 34, 'Wawan Gunung Lawu', '08789828247', 'Indonesia, Local', '4 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(57, 35, 'Slamet Gunung Merbabu', '08248307898', 'Indonesia, Local', '12 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(58, 35, 'Agus Gunung Merbabu', '08462500354', 'Indonesia, Local', '6 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(59, 36, 'Andi Gunung Raung', '08557727532', 'Indonesia, Local', '12 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(60, 36, 'Wawan Gunung Raung', '08431201681', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(61, 37, 'Agus Gunung Ijen', '08872719375', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(62, 37, 'Wawan Gunung Ijen', '08219047287', 'Indonesia, Local', '7 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(63, 38, 'Agus Gunung Arjuno', '08546107183', 'Indonesia, Local', '9 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(64, 38, 'Slamet Gunung Arjuno', '08912348297', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(65, 39, 'Agus Gunung Welirang', '08764448499', 'Indonesia, Local', '4 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(66, 39, 'Agus Gunung Welirang', '08759692329', 'Indonesia, Local', '10 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(67, 40, 'Andi Gunung Agung', '08187385589', 'Indonesia, Local', '12 Tahun', 4, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(68, 40, 'Budi Gunung Agung', '08562222053', 'Indonesia, Local', '13 Tahun', 5, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(69, 41, 'Agus Gunung Batur', '08137786953', 'Indonesia, Local', '11 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(70, 41, 'Wawan Gunung Batur', '08481577335', 'Indonesia, Local', '15 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(71, 42, 'Agus Gunung Tambora', '08747033829', 'Indonesia, Local', '5 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(72, 42, 'Agus Gunung Tambora', '08334513559', 'Indonesia, Local', '6 Tahun', 5, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(73, 43, 'Wawan Gunung Latimojong (Rante Mario)', '08568643495', 'Indonesia, Local', '4 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(74, 43, 'Budi Gunung Latimojong (Rante Mario)', '08495470243', 'Indonesia, Local', '7 Tahun', 5, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(75, 44, 'Agus Gunung Binaiya', '08176385772', 'Indonesia, Local', '10 Tahun', 5, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(76, 44, 'Wawan Gunung Binaiya', '08792731286', 'Indonesia, Local', '3 Tahun', 5, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(77, 45, 'Budi Gunung Bukit Raya', '08746809728', 'Indonesia, Local', '13 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(78, 45, 'Agus Gunung Bukit Raya', '08423644651', 'Indonesia, Local', '11 Tahun', 4, '2026-01-31 22:05:22', '2026-01-31 22:05:22');

-- --------------------------------------------------------

--
-- Table structure for table `gunungs`
--

CREATE TABLE `gunungs` (
  `id` bigint(20) NOT NULL,
  `nama_gunung` varchar(100) NOT NULL,
  `tinggi_mdpl` int(11) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('buka','tutup') DEFAULT 'buka',
  `foto` varchar(255) DEFAULT NULL,
  `rating_avg` decimal(3,2) DEFAULT 0.00,
  `total_reviews` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gunungs`
--

INSERT INTO `gunungs` (`id`, `nama_gunung`, `tinggi_mdpl`, `lokasi`, `latitude`, `longitude`, `deskripsi`, `status`, `foto`, `rating_avg`, `total_reviews`, `created_at`, `updated_at`) VALUES
(1, 'Gunung Merapi', 2920, 'Jawa Tengah', -7.54071800, 110.44572400, 'Gunung Merapi adalah salah satu gunung berapi paling aktif di Indonesia yang terletak di perbatasan Provinsi Jawa Tengah dan Daerah Istimewa Yogyakarta. Dengan ketinggian sekitar 2.968 meter di atas permukaan laut, Gunung Merapi menjadi salah satu destinasi favorit bagi para pendaki dan peneliti vulkanologi. Gunung ini memiliki lanskap yang menakjubkan, terdiri dari lereng curam, kawah yang aktif, serta pemandangan alam yang memukau. Namun, aktivitas vulkaniknya yang sering terjadi menjadikan Merapi sebagai gunung yang penuh tantangan dan risiko.\r\n\r\n**Alat Khusus yang Dibutuhkan untuk Pendakian Gunung Merapi:**\r\n1. **Perlengkapan Mendaki:** Sepatu gunung, pakaian hangat, jas hujan, dan tas carrier untuk membawa perlengkapan.\r\n2. **Masker dan Kacamata Pelindung:** Gunung Merapi sering mengeluarkan abu vulkanik, sehingga masker N95 dan kacamata pelindung sangat penting.\r\n3. **Headlamp atau Senter:** Karena pendakian sering dilakukan pada dini hari untuk menikmati matahari terbit, pencahayaan yang baik sangat diperlukan.\r\n4. **GPS dan Peta:** Untuk navigasi, terutama jika jalur pendakian tertutup akibat aktivitas vulkanik.\r\n5. **Tenda dan Sleeping Bag:** Jika berencana untuk bermalam, perlengkapan camping yang tahan terhadap cuaca dingin sangat diperlukan.\r\n6. **Peralatan Darurat:** Kotak P3K, obat-obatan pribadi, serta alat komunikasi seperti radio HT untuk berkoordinasi dengan tim pendakian atau petugas setempat.\r\n\r\n**Informasi Terkini tentang Gunung Merapi:**\r\nGunung Merapi berada di bawah pengawasan Balai Penyelidikan dan Pengembangan Teknologi Kebencanaan Geologi (BPPTKG) yang secara rutin memberikan laporan aktivitas vulkaniknya. Saat ini, status Gunung Merapi dapat berubah sewaktu-waktu, mulai dari \"Normal\" hingga \"Waspada\" atau \"Siaga\" tergantung pada intensitas aktivitas magma dan letusan. Pada tahun 2023, Gunung Merapi masih menunjukkan aktivitas berupa guguran lava pijar dan awan panas, sehingga beberapa area di sekitar lereng gunung telah ditetapkan sebagai zona bahaya.\r\n\r\nPendaki dan masyarakat di sekitar Gunung Merapi diimbau untuk selalu memantau informasi terbaru dari BPPTKG atau Badan Nasional Penanggulangan Bencana (BNPB) sebelum melakukan aktivitas di kawasan tersebut. Selain itu, pendakian ke puncak sering kali ditutup jika aktivitas vulkanik meningkat, sehingga penting untuk mengikuti arahan dari pihak berwenang demi keselamatan.', 'buka', 'foto_gunung/lDv6e5qYq3VzN9xrqiJAU2gGxvq8U9eE1Gol3Tez.jpg', 4.38, 8, '2025-08-27 03:38:45', '2026-02-06 03:46:21'),
(2, 'Gunung Rinjani', 3768, 'Lombok, Nusa Tenggara Barat', NULL, NULL, 'Gunung Rinjani adalah gunung berapi aktif yang terletak di Pulau Lombok, Nusa Tenggara Barat, Indonesia. Dengan ketinggian mencapai 3.726 meter di atas permukaan laut, Rinjani merupakan gunung tertinggi kedua di Indonesia setelah Gunung Kerinci di Sumatra. Gunung ini menjadi salah satu destinasi favorit bagi para pendaki dan pecinta alam, baik dari dalam negeri maupun mancanegara, karena keindahan alamnya yang luar biasa.\r\n\r\nGunung Rinjani berada dalam kawasan Taman Nasional Gunung Rinjani yang memiliki luas sekitar 41.330 hektare. Salah satu daya tarik utama gunung ini adalah Danau Segara Anak, sebuah danau kawah yang terletak di ketinggian sekitar 2.000 meter di atas permukaan laut. Danau ini memiliki air berwarna biru kehijauan yang menambah keindahan pemandangan di sekitarnya. Di tengah danau terdapat Gunung Barujari, sebuah gunung kecil yang masih aktif dan sering mengeluarkan aktivitas vulkanik.\r\n\r\nSelain itu, Gunung Rinjani juga memiliki berbagai sumber air panas yang dipercaya memiliki khasiat untuk kesehatan. Pendaki yang melakukan perjalanan ke puncak sering memanfaatkan waktu untuk berendam di sumber air panas ini sebagai pelepas lelah. Sepanjang jalur pendakian, para pendaki akan disuguhi pemandangan hutan tropis, padang rumput, dan tebing-tebing yang menakjubkan.\r\n\r\nPendakian Gunung Rinjani biasanya dimulai dari dua jalur utama, yaitu jalur Senaru di sisi utara dan jalur Sembalun di sisi timur. Jalur Sembalun lebih populer karena menawarkan medan yang lebih landai di awal perjalanan, meskipun tantangan semakin berat saat mendekati puncak. Sebaliknya, jalur Senaru lebih menantang karena medan yang lebih curam, tetapi menawarkan pemandangan hutan yang lebih lebat.\r\n\r\nGunung Rinjani juga memiliki nilai spiritual bagi masyarakat lokal, terutama suku Sasak dan Hindu Bali. Mereka menganggap gunung ini sebagai tempat suci dan sering mengadakan upacara adat di sekitar Danau Segara Anak.\r\n\r\nMeski menawarkan keindahan yang memukau, pendakian Gunung Rinjani memerlukan persiapan yang matang, baik dari segi fisik maupun logistik. Cuaca yang berubah-ubah dan medan yang menantang menjadikan pendakian ini tidak mudah, tetapi keindahan yang ditawarkan di puncaknya membuat segala usaha terasa sepadan. Gunung Rinjani adalah simbol keindahan alam Indonesia yang tidak hanya memikat mata, tetapi juga hati para pengunjungnya.', 'buka', 'foto_gunung/NK50h6FDhnATgHgBiESNQRcdEcbZH97ZoGXCA6Ue.jpg', 4.60, 10, '2025-09-16 03:45:09', '2026-02-06 03:46:21'),
(3, 'gunung Sago', 2271, 'lima puluh kota,sumbar', NULL, NULL, 'Gunung Sago adalah sebuah gunung stratovolcano yang terletak di provinsi Sumatera Barat, Indonesia, di perbatasan antara kecamatan Lareh Sago Halaban, Luhak, Situjuh Lima Nagari, kabupaten Lima Puluh Kota dan Lintau Buo Utara, kabupaten Tanah Datar. Gunung Sago memiliki ketinggian sekitar 2.271 meter di atas permukaan laut (mdpl).\r\n\r\nGunung ini adalah gunung berapi yang sudah tidak aktif, dengan kaldera besar bernama Kaldera Tingga yang merupakan kaldera mati dan terbuka ke arah Lintau. Dari kaldera tersebut berhulu Sungai Batang Tampo yang mengalir di Lintau.\r\n\r\nGunung Sago memiliki sejarah budaya dan legenda yang kuat di masyarakat setempat yang melihatnya sebagai tempat sakral dan dihuni makhluk halus. Ada kisah legenda seorang pemuda bernama Sago yang menaklukkan gunung ini dan mendirikan sebuah kerajaan di puncaknya, melambangkan semangat pantang menyerah dan keberanian.\r\n\r\nGunung ini menjadi destinasi wisata dan pendakian populer dengan jalur pendakian yang cukup menantang namun bisa diakses melalui beberapa jalur, salah satunya jalur Sikabu Kabu. Pendakian normal memakan waktu sekitar 5,5 jam melewati beberapa shelter, seperti Panorama Kayu Kolek, Gelanggang Hantu, Ndak Tolok Le, dan Puncak Robuang sebelum sampai ke puncak.\r\n\r\nDari puncak Gunung Sago, pengunjung dapat menikmati pemandangan panorama pegunungan dan hutan yang indah. Di sekitar gunung juga terdapat spot-spot menarik seperti hutan hujan tropis, air terjun, padang rumput, dan desa tradisional yang masih memelihara budaya lokal.\r\n\r\nUntuk mendaki Gunung Sago, tiket masuk sangat terjangkau dan fasilitas parkir tersedia. Cuaca di gunung biasanya sejuk dengan suhu sekitar 17-23°C.', 'buka', 'foto_gunung/9um7MVlinSN8dhUYObLvao87EHglJ9dgHg4e1k74.jpg', 4.60, 10, '2025-09-23 03:06:42', '2026-02-06 03:46:21'),
(4, 'gunung Singgalang', 2877, 'Agam,Sumbar', -1.77580000, 101.28310000, 'Gunung Singgalang adalah gunung berapi tidak aktif yang terletak di Provinsi Sumatera Barat, Indonesia, dengan ketinggian sekitar 2.877 meter di atas permukaan laut. Gunung ini merupakan gunung berapi kembar dengan Gunung Tandikat yang lebih rendah (2.438 m) dan aktif secara vulkanik. Keunikan Gunung Singgalang terletak pada telaga di puncaknya yang dinamai Telaga Dewi, bekas kaldera gunung yang kini menjadi danau vulkanik. Gunung ini memiliki hutan yang lembap dan sumber air yang melimpah sepanjang jalur pendakiannya, menjadikannya menarik sekaligus menantang bagi pendaki.', 'buka', 'foto_gunung/WCyrqcCoXChpxiHBnt8xQjNMS0ahmRFnQuJpU2Jc.jpg', 4.43, 7, '2025-09-23 07:31:30', '2026-02-06 03:46:21'),
(5, 'Gunung Tandikat', 2438, 'Kabupaten Padang Pariaman dan Kabupaten Agam, Provinsi Sumatera Barat', NULL, NULL, 'Gunung Tandikat adalah gunung berapi aktif bertipe stratovolcano yang terletak di Dataran Tinggi Minangkabau, Sumatera Barat, Indonesia. Ketinggiannya mencapai 2.438 meter di atas permukaan laut (mdpl). Gunung ini berada sekitar 7,5 km dari Kota Padang Panjang, berbatasan dengan Danau Maninjau di barat dan Gunung Singgalang di utara. Tandikat memiliki tiga kawah utama (Kawah A, B, dan K), dengan puncaknya yang tumbuh lebat oleh pohon dan semak, memberikan suasana hutan yang alami dan jarang dijamah manusia. Gunung ini juga dikenal sebagai habitat Harimau Sumatera, burung rangkong, simpai, dan siamang, serta memiliki hutan lindung yang terjaga dengan banyak sumber air, termasuk sungai kecil dan mata air jernih yang sering terlewati pendaki sepanjang jalur.', 'buka', 'foto_gunung/R1iKP7x2wmEFXZ6lluxRJ52Ss80m8yqWGob7qQpq.jpg', 4.40, 10, '2025-09-24 03:30:52', '2026-02-06 03:46:21'),
(6, 'Gunung Talamau', 2982, 'pasaman barat', NULL, NULL, 'Gunung Talamau adalah gunung tertinggi di Sumatera Barat dengan ketinggian sekitar 2.913–2.982 meter di atas permukaan laut (mdpl). Gunung ini merupakan gunung api tidak aktif yang terletak di Kabupaten Pasaman Barat. Gunung Talamau memiliki tiga puncak utama yaitu Puncak Trimarta (tertinggi), Puncak Rajawali, dan Puncak Rajo Dewa. Salah satu keunikan utama Gunung Talamau adalah kehadiran 13 telaga di ketinggian sekitar 2.750 mdpl, yang masing-masing memiliki nama-nama legenda dan cerita mistis yang dipercaya oleh penduduk sekitar. Selain itu, terdapat juga air terjun tinggi bernama Air Terjun Puti Lenggo Geni yang menjadi daya tarik tersendiri.', 'buka', 'foto_gunung/NdLwO1JDJFhfr0FCoGGTt9drFDhcG5QjJQrito3s.jpg', 4.83, 6, '2025-09-24 03:40:30', '2026-02-06 03:46:21'),
(7, 'gunung talang', 2597, 'kabupaten solok', NULL, NULL, 'Gunung Talang adalah gunung berapi stratovolcano aktif yang terletak di Kabupaten Solok, Provinsi Sumatera Barat, Indonesia, dengan ketinggian sekitar 2.597 meter di atas permukaan laut (mdpl). Gunung ini juga dikenal dengan nama lain Salasi atau Sulasi. Gunung Talang berada sekitar 9 km dari Kota Arosuka (ibu kota Kabupaten Solok) dan sekitar 40 km sebelah timur Kota Padang. Gunung ini memiliki sejarah letusan sejak tahun 1833 dengan letusan terakhir tercatat tahun 2007, yang menimbulkan dampak seperti hujan debu vulkanik dan adanya kawah baru yang mengeluarkan asap belerang.', 'buka', 'foto_gunung/ZdASZqiPfrGFYJIfGtlpLrjqKs0CnvBs0qhZE01E.jpg', 4.50, 10, '2025-09-24 03:48:08', '2026-02-06 03:46:22'),
(11, 'Gunung Dempo', 3178, 'Kota Pagaralam, Sumatera Selatan', NULL, NULL, 'Gunung Dempo adalah gunung berapi stratovolkano yang terletak di Kota Pagaralam, Sumatera Selatan, dengan ketinggian sekitar 3.173 sampai 3.178 meter di atas permukaan laut, menjadikannya gunung tertinggi di wilayah Sumatera Selatan. Gunung ini merupakan gunung api aktif dengan catatan letusan sejak tahun 1600 dan aktivitas terakhir tercatat pada tahun 2009. Kawahnya memiliki warna yang berubah-ubah, termasuk warna abu-abu, biru toska, hijau, dan biru langit, yang menjadi daya tarik tersendiri bagi pendaki.\r\n\r\nGunung Dempo memiliki dua puncak utama, yaitu Puncak Dempo (sekitar 3.068 mdpl) dan Puncak Merapi (puncak utama 3.178 mdpl) yang biasanya menjadi tujuan pendakian tertinggi. Di antara kedua puncak terdapat dataran masif yang biasa digunakan sebagai tempat camp pendakian, lengkap dengan sumber air dengan rasa sedikit asam akibat rembesan belerang. Mushola tertinggi di Indonesia dan Asia Tenggara juga terdapat di pelataran antara kedua puncak ini.\r\n\r\nJalur pendakian yang populer biasanya melalui kawasan wisata air terjun Puncak Lawang dengan rute yang relatif mudah ditempuh dalam waktu sekitar 5-7 jam, melewati hutan montana yang sepi dan penuh akar-akar pohon, serta kebun teh di lereng gunung. Sepanjang perjalanan, pendaki dapat menikmati pemandangan alam yang spektakuler, termasuk hutan tropis yang kaya flora dan fauna, lembah yang subur, dan panorama matahari terbit dan terbenam dari puncak gunung.\r\n\r\nSecara geologi, Gunung Dempo merupakan stratovolcano yang memiliki aktivitas vulkanik dengan potensi letusan kecil hingga sedang. Kawahnya yang aktif memiliki danau kecil berdiameter sekitar 400 meter. Aktivitas pengamatan visual dan instrumental rutin dilakukan untuk memantau status gunung ini.', 'buka', 'foto_gunung/f8iKPYor1TmL7ukvqKDmPko9YgYRBVPWm7jmFFX8.jpg', 4.63, 8, '2025-09-30 02:55:41', '2026-02-06 03:46:22'),
(14, 'Gunung Kerinci', 3805, 'Kerinci,Jambi', -1.77580000, 101.28310000, 'Gunung Kerinci adalah gunung tertinggi di Pulau Sumatera dan gunung berapi tertinggi di Indonesia serta Asia Tenggara dengan ketinggian 3.805 meter di atas permukaan laut (mdpl). Gunung ini merupakan stratovolcano (gunung berapi tipe kerucut besar) yang masih aktif hingga saat ini. Terletak di perbatasan Kabupaten Kerinci, Jambi dan Kabupaten Solok Selatan, Sumatera Barat, Gunung Kerinci berada dalam kawasan Taman Nasional Kerinci Seblat (TNKS), yang merupakan taman nasional terbesar di Indonesia dan juga situs warisan dunia UNESCO. Gunung ini dikelilingi hutan tropis lebat yang menjadi habitat hewan langka seperti harimau Sumatera dan badak Sumatera. Puncak gunung memiliki kawah berukuran sekitar 400 x 120 meter yang berisi air berwarna hijau.', 'buka', 'foto_gunung/MKHehZ2hPv6Q46lUjUUSdoA3oCjy6ONWlJJ5oHqy.jpg', 4.86, 7, '2025-10-07 07:32:13', '2026-02-06 17:02:29'),
(16, 'Gunung Masurai', 2938, 'bangko', NULL, NULL, 'Gunung Masurai adalah salah satu gunung yang terletak di Provinsi Jambi, Indonesia, tepatnya di kawasan Pegunungan Bukit Barisan. Gunung ini memiliki ketinggian sekitar 2.916 meter di atas permukaan laut, menjadikannya salah satu puncak tertinggi di Jambi. Gunung Masurai dikenal dengan keindahan alamnya yang masih alami, udara yang sejuk, serta ekosistem yang kaya akan flora dan fauna khas pegunungan tropis.\r\n\r\nGunung Masurai merupakan bagian dari Taman Nasional Kerinci Seblat, yang merupakan salah satu kawasan konservasi terbesar di Sumatra. Kawasan ini menjadi habitat bagi berbagai jenis satwa liar, termasuk harimau Sumatra, burung endemik, serta berbagai tumbuhan langka seperti bunga Rafflesia dan bunga bangkai (Amorphophallus titanum). Selain itu, gunung ini juga memiliki beberapa danau vulkanik yang indah, seperti Danau Kumbang dan Danau Mabok, yang menjadi daya tarik bagi para pendaki.\r\n\r\nPendakian Gunung Masurai menawarkan pengalaman yang menantang sekaligus memukau. Jalur pendakiannya cukup terjal dan memerlukan stamina serta persiapan yang matang. Namun, sepanjang perjalanan, pendaki akan disuguhi pemandangan hutan tropis yang lebat, aliran sungai, serta panorama pegunungan yang mengesankan. Puncak Gunung Masurai memberikan pemandangan luar biasa, dengan hamparan awan dan lanskap alam yang memukau.\r\n\r\nGunung Masurai juga memiliki nilai budaya dan sejarah bagi masyarakat sekitar. Gunung ini sering dikaitkan dengan cerita-cerita rakyat dan mitos yang diwariskan secara turun-temurun. Masyarakat sekitar, terutama yang tinggal di kaki gunung, memiliki hubungan erat dengan alam sekitar dan sering mengadakan ritual tertentu sebagai bentuk penghormatan terhadap alam.\r\n\r\nSecara keseluruhan, Gunung Masurai adalah destinasi yang sempurna bagi pecinta alam, pendaki gunung, dan siapa saja yang ingin menikmati keindahan alam Sumatra. Dengan keanekaragaman hayati, pemandangan yang luar biasa, serta nilai budaya yang kaya, Gunung Masurai menjadi salah satu permata tersembunyi di Jambi yang patut untuk dijelajahi.', 'buka', 'foto_gunung/Th45ffcNwFCoUrtHCwm1YmoyWSeuPLZohJQxJAn2.jpg', 4.44, 9, '2025-10-08 02:59:31', '2026-02-06 03:46:22'),
(17, 'Gunung Bromo', 2329, 'Malang,Jatim', NULL, NULL, 'Gunung Bromo adalah salah satu gunung berapi aktif yang terletak di Provinsi Jawa Timur, Indonesia. Gunung ini merupakan bagian dari kawasan Taman Nasional Bromo Tengger Semeru, yang terkenal sebagai salah satu destinasi wisata alam paling populer di Indonesia. Gunung Bromo memiliki ketinggian sekitar 2.329 meter di atas permukaan laut dan menawarkan pemandangan yang sangat memukau, terutama saat matahari terbit.\r\n\r\nGunung Bromo memiliki bentuk kawah yang unik dengan diameter sekitar 800 meter dan kedalaman sekitar 200 meter. Kawahnya sering mengeluarkan asap putih yang menambah kesan dramatis pada lanskap sekitarnya. Di sekitar Gunung Bromo terdapat lautan pasir yang luas, dikenal sebagai \"Pasir Berbisik\", yang memberikan suasana eksotis bagi para pengunjung. Lautan pasir ini terbentuk dari erupsi gunung berapi yang terjadi ribuan tahun lalu.\r\n\r\nSalah satu daya tarik utama Gunung Bromo adalah ritual adat masyarakat Tengger, yang disebut Yadnya Kasada. Ritual ini dilakukan setiap tahun oleh masyarakat suku Tengger untuk menghormati dewa-dewa dan leluhur mereka. Dalam upacara tersebut, masyarakat melemparkan sesajen ke dalam kawah Gunung Bromo sebagai bentuk persembahan.\r\n\r\nUntuk mencapai Gunung Bromo, pengunjung biasanya memulai perjalanan dari beberapa titik utama seperti Desa Cemoro Lawang, Tosari, atau Wonokitri. Dari sana, perjalanan dapat dilanjutkan dengan jeep, motor, atau berjalan kaki menuju kawasan gunung. Salah satu lokasi terbaik untuk menikmati pemandangan Gunung Bromo adalah dari Puncak Penanjakan, yang menjadi spot favorit untuk melihat matahari terbit dengan latar belakang Gunung Bromo, Gunung Batok, dan Gunung Semeru.\r\n\r\nGunung Bromo tidak hanya menawarkan keindahan alam, tetapi juga pengalaman budaya dan petualangan yang tak terlupakan. Dengan kombinasi panorama spektakuler, adat istiadat yang unik, serta akses yang cukup mudah, Gunung Bromo menjadi salah satu tempat wisata yang wajib dikunjungi bagi para pecinta alam dan fotografer.', 'buka', 'foto_gunung/6QFS3YyCfpiaGZJrYpyIcjuccmuFBe7jWH1hEv6O.jpg', 4.80, 5, '2025-10-08 03:19:28', '2026-02-06 03:46:22'),
(19, 'Gunung Slamet', 3428, 'Jawa Tengah', NULL, NULL, 'Gunung Slamet adalah gunung berapi aktif yang terletak di Jawa Tengah, Indonesia. Gunung ini merupakan gunung tertinggi di Jawa Tengah dan gunung tertinggi kedua di Pulau Jawa setelah Gunung Semeru, dengan ketinggian mencapai 3.428 meter di atas permukaan laut. Secara administratif, Gunung Slamet berada di wilayah lima kabupaten, yaitu Kabupaten Banyumas, Purbalingga, Pemalang, Tegal, dan Brebes.\r\n\r\nGunung Slamet memiliki bentuk stratovolcano dengan puncak yang berbentuk kawah besar. Kawah ini sering kali mengeluarkan aktivitas vulkanik berupa letusan kecil, asap, dan semburan material vulkanik. Karena statusnya sebagai gunung berapi aktif, Gunung Slamet sering dipantau oleh Pusat Vulkanologi dan Mitigasi Bencana Geologi (PVMBG) untuk mengantisipasi potensi bahaya letusan.\r\n\r\nGunung ini menjadi salah satu destinasi favorit bagi para pendaki karena menawarkan panorama alam yang memukau. Jalur pendakian Gunung Slamet cukup menantang, dengan medan yang bervariasi mulai dari hutan lebat, padang ilalang, hingga bebatuan vulkanik di dekat puncak. Beberapa jalur pendakian populer menuju puncak Gunung Slamet antara lain jalur Bambangan di Purbalingga, jalur Kaliwadas di Brebes, dan jalur Baturraden di Banyumas. Di sepanjang jalur pendakian, pendaki dapat menikmati keindahan alam berupa hutan tropis, udara sejuk, serta pemandangan matahari terbit dan terbenam yang memukau dari ketinggian.\r\n\r\nGunung Slamet juga memiliki nilai ekosistem yang tinggi. Kawasan sekitarnya merupakan habitat bagi berbagai flora dan fauna khas pegunungan tropis. Beberapa jenis tumbuhan seperti edelweiss Jawa (Anaphalis javanica) dan pohon-pohon besar mendominasi vegetasi di area ini. Selain itu, beberapa satwa liar seperti lutung Jawa, macan tutul, dan burung-burung endemik juga dapat ditemukan di kawasan hutan sekitar gunung.\r\n\r\nNamun, pendakian Gunung Slamet memerlukan persiapan yang matang karena medan yang cukup berat dan cuaca yang sering kali berubah-ubah. Pendaki juga harus mematuhi aturan yang berlaku, termasuk menjaga kebersihan dan kelestarian lingkungan selama berada di kawasan gunung.\r\n\r\nSecara budaya, Gunung Slamet memiliki makna penting bagi masyarakat sekitar. Gunung ini sering dianggap sebagai tempat yang sakral dan dihormati. Beberapa tradisi lokal, seperti upacara adat atau ritual tertentu, kadang dilakukan di kawasan gunung untuk memohon keselamatan atau keberkahan.\r\n\r\nDengan segala keindahan dan tantangannya, Gunung Slamet menjadi salah satu ikon alam Indonesia yang menawarkan pengalaman mendaki yang tak terlupakan sekaligus menjadi pengingat akan kekuatan alam yang harus dihormati dan dijaga.', 'buka', 'foto_gunung/17eThaUMvjFlRymvJBWgx9j7EzMcMNyTDkqOfKMC.jpg', 4.50, 6, '2025-10-08 03:45:36', '2026-02-06 03:46:22'),
(20, 'Gunung Semeru', 3676, 'Jawa Tengah', NULL, NULL, 'Gunung Semeru, yang dikenal juga sebagai Mahameru, adalah gunung berapi tertinggi di Pulau Jawa dan menjadi salah satu destinasi pendakian yang paling populer di Indonesia. Gunung ini berada di wilayah administratif Kabupaten Malang dan Kabupaten Lumajang, Provinsi Jawa Timur, dengan ketinggian mencapai 3.676 meter di atas permukaan laut. Gunung Semeru termasuk dalam kawasan Taman Nasional Bromo Tengger Semeru, yang juga mencakup beberapa destinasi alam lainnya seperti Gunung Bromo dan Ranu Kumbolo.\r\n\r\nGunung Semeru merupakan gunung berapi aktif tipe stratovolcano, yang berarti terbentuk dari lapisan material vulkanik seperti lava, abu, dan batuan. Puncaknya, Mahameru, sering kali mengeluarkan asap putih hingga abu vulkanik, yang menjadi pemandangan khas dari gunung ini. Letusan kecil yang bersifat strombolian kerap terjadi, sehingga pendaki diimbau untuk berhati-hati dan mematuhi aturan keselamatan yang berlaku.\r\n\r\nSalah satu daya tarik utama Gunung Semeru adalah jalur pendakiannya yang menantang sekaligus menawarkan pemandangan alam yang memukau. Pendakian biasanya dimulai dari Desa Ranu Pani, yang merupakan pintu masuk resmi menuju jalur pendakian. Dalam perjalanan menuju puncak, pendaki akan melewati beberapa titik menarik, seperti Ranu Kumbolo, sebuah danau indah yang sering digunakan sebagai tempat berkemah. Selain itu, ada juga Oro-Oro Ombo, padang savana luas yang dipenuhi bunga edelweis dan tanaman lainnya, serta Kalimati, pos terakhir sebelum pendakian menuju puncak.\r\n\r\nPuncak Mahameru sendiri menjadi tujuan utama para pendaki. Dari puncak ini, mereka dapat menyaksikan pemandangan spektakuler berupa lautan awan, matahari terbit, dan panorama pegunungan di sekitarnya. Namun, pendakian ke puncak memerlukan fisik yang prima dan persiapan matang, karena jalur terakhir berupa pasir vulkanik yang curam dan licin.\r\n\r\nGunung Semeru juga memiliki nilai spiritual dan mitologi bagi masyarakat setempat, khususnya suku Tengger. Gunung ini dianggap sebagai tempat suci dan dipercaya sebagai tempat bersemayamnya para dewa dalam kepercayaan Hindu-Buddha kuno. Oleh karena itu, pendaki diharapkan untuk menjaga sikap dan menghormati adat istiadat selama berada di kawasan ini.\r\n\r\nSebagai salah satu ikon wisata alam Indonesia, Gunung Semeru tidak hanya menawarkan keindahan alam dan tantangan pendakian, tetapi juga menjadi simbol kekuatan dan keagungan alam yang patut dijaga kelestariannya. Pemerintah dan pihak pengelola taman nasional terus mengupayakan pelestarian kawasan ini dengan menerapkan aturan ketat terkait jumlah pendaki, pengelolaan sampah, serta pelestarian flora dan fauna yang ada di sekitar gunung.', 'buka', 'foto_gunung/we5UGBdJu2y20hAw7ws5aCXarRS7AaSL8N6kACdN.jpg', 4.50, 8, '2025-11-05 07:38:28', '2026-02-06 03:46:22'),
(23, 'Puncak Jaya (Carstensz Pyramid)', 4884, 'Papua Tengah', -4.07888900, 137.15833300, 'Puncak Jaya atau Carstensz Pyramid adalah puncak tertinggi di Indonesia dan satu-satunya tempat di Indonesia yang tertutup salju abadi. Medannya sangat teknikal dan membutuhkan keahlian panjat tebing serta peralatan khusus.', 'buka', 'foto_gunung/RCspifgwUxLK8VBr9Boc1Tue9hb0XqyGdUXxf56g.jpg', 4.25, 8, '2026-01-23 18:21:46', '2026-02-06 03:46:22'),
(24, 'Gunung Leuser', 3404, 'Aceh', 3.74130000, 97.15510000, 'Salah satu paru-paru dunia dengan keanekaragaman hayati yang luar biasa di Taman Nasional Gunung Leuser.', 'buka', 'foto_gunung/ZtnAtUmvIDmCv8QjA5Pds7Mqlkif7drZY8n1I2Zp.jpg', 4.70, 10, '2026-01-30 17:11:49', '2026-02-10 03:04:29'),
(25, 'Gunung Sinabung', 2460, 'Karo, Sumatera Utara', 3.17000000, 98.39200000, 'Gunung api aktif yang terkenal dengan erupsi panjangnya, memiliki pemandangan dataran tinggi Karo yang indah.', 'tutup', 'https://images.unsplash.com/photo-1596395819057-e37f6cb00989?fm=jpg&q=80&w=1200&auto=format&fit=crop', 4.80, 10, '2026-01-30 17:11:49', '2026-02-06 03:46:22'),
(26, 'Gunung Gede', 2958, 'Cianjur - Sukabumi, Jawa Barat', -6.79000000, 106.96000000, 'Favorit pendaki Jakarta. Memiliki Alun-alun Suryakencana yang luas dan penuh bunga Edelweiss.', 'buka', 'foto_gunung/zbue52IGpcqhTNFZh9UU9bd9i0Ribra10n1QPB3J.jpg', 4.11, 9, '2026-01-30 17:11:49', '2026-02-10 03:14:14'),
(27, 'Gunung Pangrango', 3019, 'Cianjur - Sukabumi, Jawa Barat', -6.77700000, 106.96300000, 'Tetangga Gunung Gede, menawarkan jalur yang lebih liar dan alami melalui Lembah Mandalawangi.', 'buka', 'foto_gunung/QWQ8SjZBRISF8Kf0S3Dm3UjNAjP4hlrVuNaYutff.jpg', 4.33, 6, '2026-01-30 17:11:49', '2026-02-10 03:51:22'),
(28, 'Gunung Papandayan', 2665, 'Garut, Jawa Barat', -7.31600000, 107.73300000, 'Gunung yang ramah pemula dengan kawah belerang yang eksotis dan Hutan Mati yang ikonik.', 'buka', 'foto_gunung/Tso9VBIsFvQBxNqM1VBoeI0yKc7LW0cCsvd47KXM.jpg', 4.43, 7, '2026-01-30 17:11:49', '2026-02-11 03:33:13'),
(29, 'Gunung Cikuray', 2821, 'Garut, Jawa Barat', -7.32100000, 107.86000000, 'Gunung tertinggi di Garut, terkenal dengan lautan awan yang sangat memukau dari puncaknya.', 'buka', 'foto_gunung/Wx7zeI6FJMOWHFXR3EB5zzoMbwedvvfsDCUNCvKi.jpg', 4.50, 10, '2026-01-30 17:11:49', '2026-02-10 03:52:49'),
(30, 'Gunung Ciremai', 3078, 'Kuningan - Majalengka, Jawa Barat', -6.89200000, 108.40700000, 'Atap Jawa Barat. Jalur pendakiannya cukup terjal namun menawarkan pemandangan Laut Jawa dari puncak.', 'buka', 'foto_gunung/I7Vv5y8igOFDtODNsR4ePw627zromtRvu3tOBXU5.jpg', 4.40, 5, '2026-01-30 17:11:49', '2026-02-10 03:42:23'),
(31, 'Gunung Salak', 2211, 'Bogor - Sukabumi, Jawa Barat', -6.71700000, 106.73300000, 'Terkenal dengan jalur yang menantang dan mistis, serta keasrian hutannya yang masih sangat terjaga.', 'buka', 'foto_gunung/JFwaepaHtPNLWCwPiRaWLeoi37DTLt1nJbaCpIUo.jpg', 4.38, 8, '2026-01-30 17:11:49', '2026-02-11 03:34:41'),
(32, 'Gunung Sindoro', 3136, 'Temanggung - Wonosobo, Jawa Tengah', -7.30000000, 109.99700000, 'Gunung kembar Sumbing yang memiliki kawah aktif dan pemandangan sunrise yang spektakuler.', 'buka', 'foto_gunung/UHZMe7ah3Xntl1pT08UgFUXQ4WJNtWuniVbqCTyd.jpg', 4.20, 5, '2026-01-30 17:11:49', '2026-02-11 03:29:27'),
(33, 'Gunung Sumbing', 3371, 'Temanggung - Wonosobo - Magelang, Jawa Tengah', -7.38400000, 110.07500000, 'Gunung tertinggi kedua di Jawa Tengah, trek yang menantang namun sangat indah.', 'buka', 'foto_gunung/QJo3l7ODr69P8giUn4ZyaYTTf4iZhqxKuRjn5T7n.jpg', 4.44, 9, '2026-01-30 17:11:49', '2026-02-11 03:31:03'),
(34, 'Gunung Lawu', 3265, 'Karanganyar (Jateng) - Magetan (Jatim)', -7.62500000, 111.19000000, 'Gunung \"sejuta umat\" dengan warung tertinggi Mbok Yem. Kaya akan situs sejarah dan spiritual.', 'buka', 'foto_gunung/9LNtXmm4wQzTkQIJ2QUmNukxN6td8Bs8VUXRCmlx.jpg', 4.50, 6, '2026-01-30 17:11:49', '2026-02-10 03:16:37'),
(35, 'Gunung Merbabu', 3145, 'Magelang - Boyolali - Semarang, Jawa Tengah', -7.45500000, 110.44000000, 'Terkenal dengan pemandangan sabana yang sangat luas dan indah di jalur Selo.', 'buka', 'foto_gunung/hQakKUZBlhff8QmYV9Dpc4aeU8OMepEUUq9TtKHz.jpg', 4.60, 10, '2026-01-30 17:11:49', '2026-02-11 03:33:45'),
(36, 'Gunung Raung', 3332, 'Banyuwangi - Bondowoso - Jember, Jawa Timur', -8.12500000, 114.04200000, 'Memiliki kaldera kering terbesar di Jawa dan jalur \"Sirotol Mustaqim\" yang ekstrem.', 'buka', 'foto_gunung/HMuh7JbwyDrzkjXBsCUetYUnHbdHAYl4lKd0nftC.jpg', 4.60, 5, '2026-01-30 17:11:49', '2026-02-11 03:28:55'),
(37, 'Gunung Ijen', 2799, 'Banyuwangi - Bondowoso, Jawa Timur', -8.05800000, 114.24200000, 'Fenomena Blue Fire yang mendunia, hanya ada dua di dunia. Kawah asam terbesar di dunia.', 'buka', 'foto_gunung/KcMo9i3jl5mW8jYdzj395DmHrXMLl7qEsbxjwhsJ.jpg', 4.50, 8, '2026-01-30 17:11:49', '2026-02-11 03:38:42'),
(38, 'Gunung Arjuno', 3339, 'Malang - Pasuruan, Jawa Timur', -7.76600000, 112.58300000, 'Gunung dengan situs-situs bersejarah peninggalan kerajaan Majapahit di sepanjang jalurnya.', 'buka', 'foto_gunung/02WfXTDmaCx6E5RzDvYMO91zMqlX2F3m2PMoxAnK.jpg', 4.56, 9, '2026-01-30 17:11:49', '2026-02-11 03:51:07'),
(39, 'Gunung Welirang', 3156, 'Malang - Pasuruan, Jawa Timur', -7.72500000, 112.56700000, 'Tetangga Arjuno, gunung belerang aktif dengan kawah yang masih ditambang secara tradisional.', 'buka', 'https://images.unsplash.com/photo-1621532845239-2b0200845a96?auto=format&fit=crop&w=800&q=80', 4.33, 9, '2026-01-30 17:11:49', '2026-02-06 03:46:23'),
(40, 'Gunung Agung', 3031, 'Karangasem, Bali', -8.34300000, 115.50800000, 'Gunung tertinggi dan tersuci di Bali. Puncaknya menyajikan pemandangan pulau Bali dan Lombok.', 'buka', 'foto_gunung/Ca1s4SISKkUZjiXnvSxBzhMIjDg5TKUlEiEselWA.jpg', 4.63, 8, '2026-01-30 17:11:49', '2026-02-11 03:49:21'),
(41, 'Gunung Batur', 1717, 'Bangli, Bali', -8.24200000, 115.37500000, 'Gunung purba dengan kaldera yang luas dan danau Batur yang indah. Spot sunrise populer.', 'buka', 'foto_gunung/FOtTuRCfMZN0BGCYv7V4ebzZR1TNSfXE1ep7ryn7.jpg', 4.60, 5, '2026-01-30 17:11:49', '2026-02-11 03:49:01'),
(42, 'Gunung Tambora', 2850, 'Dompu - Bima, Nusa Tenggara Barat', -8.25000000, 118.00000000, 'Terkenal dengan letusan dahsyat tahun 1815 yang mengubah iklim dunia. Memiliki kaldera raksasa.', 'buka', 'foto_gunung/LIsGVoJUWW0kkmJaYRIbv3y2hvlo8ooqOO1j1i4j.jpg', 4.60, 5, '2026-01-30 17:11:49', '2026-02-07 04:04:27'),
(43, 'Gunung Latimojong (Rante Mario)', 3478, 'Enrekang, Sulawesi Selatan', -3.51300000, 120.02000000, 'Atap Sulawesi dengan puncak Rante Mario. Jalurnya melewati hutan lumut yang eksotis.', 'buka', 'foto_gunung/Pe6pI6lsaNoq3nWvlXfEPlilBdTxiLOv0jrxZhWW.jpg', 4.70, 10, '2026-01-30 17:11:49', '2026-02-07 03:41:30'),
(44, 'Gunung Binaiya', 3027, 'Pulau Seram, Maluku', -3.17500000, 129.45600000, 'Puncak tertinggi di Kepulauan Maluku, terkenal dengan medan yang bervariasi dari hutan hujan hingga batuan karst tajam.', 'buka', 'foto_gunung/o9KLph8N0txN9ajdJ7AHZf2F6l757Zd0Y9ETnC2I.jpg', 4.44, 9, '2026-01-30 17:11:49', '2026-02-11 03:36:54'),
(45, 'Gunung Bukit Raya', 2278, 'Kalimantan Barat - Kalimantan Tengah', -0.66200000, 112.72300000, 'Puncak tertinggi di Kalimantan (bagian Indonesia). Ekspedisi menembus hutan hujan tropis Borneo yang lebat.', 'buka', 'https://images.unsplash.com/photo-1644496481654-0e77a2a83e8e?fm=jpg&q=80&w=1200&auto=format&fit=crop', 4.57, 7, '2026-01-30 17:11:49', '2026-02-06 03:46:23');

-- --------------------------------------------------------

--
-- Table structure for table `gunung_gear`
--

CREATE TABLE `gunung_gear` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gunung_id` bigint(20) UNSIGNED NOT NULL,
  `gear_id` bigint(20) UNSIGNED NOT NULL,
  `trip_type` enum('tektok','camp','both') NOT NULL DEFAULT 'both',
  `min_quantity` int(11) NOT NULL DEFAULT 1,
  `unit` varchar(255) NOT NULL DEFAULT 'pcs',
  `is_per_day` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'Wajib',
  `catatan_khusus` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gunung_gear`
--

INSERT INTO `gunung_gear` (`id`, `gunung_id`, `gear_id`, `trip_type`, `min_quantity`, `unit`, `is_per_day`, `status`, `catatan_khusus`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 17:11:42', '2026-01-31 22:05:18'),
(2, 2, 2, 'both', 1, 'pcs', 0, 'Wajib', 'Wajib untuk camp di Pelawangan Sembalun atau Danau Segara Anak agar terhindar dari hipotermia saat hujan.', '2026-01-16 17:11:42', '2026-01-16 17:11:42'),
(3, 2, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 17:22:40', '2026-01-31 22:05:18'),
(4, 2, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 17:22:40', '2026-01-31 22:03:45'),
(7, 17, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(8, 17, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(9, 17, 7, 'camp', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(10, 17, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 20:16:30', '2026-01-31 22:05:19'),
(11, 17, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(12, 17, 10, 'both', 2, 'Liter', 1, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(13, 17, 4, 'both', 1, 'Paket', 1, 'Wajib', 'Pastikan dalam kondisi baik.', '2026-01-16 20:16:30', '2026-01-16 20:16:30'),
(14, 17, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 20:16:30', '2026-01-31 22:05:19'),
(17, 1, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-16 21:12:45', '2026-01-31 22:05:18'),
(22, 1, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-22 18:14:56', '2026-01-31 22:05:18'),
(23, 1, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-22 18:17:25', '2026-01-31 22:03:45'),
(24, 14, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-22 18:44:32', '2026-01-31 22:05:19'),
(25, 14, 2, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-22 18:44:44', '2026-01-22 18:44:44'),
(26, 14, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-22 18:45:07', '2026-01-31 22:05:19'),
(27, 14, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-22 18:46:06', '2026-01-31 22:05:19'),
(28, 14, 9, 'both', 1, 'paket', 0, 'Wajib', NULL, '2026-01-22 18:46:24', '2026-01-22 18:46:24'),
(29, 3, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(30, 3, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(31, 3, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(32, 3, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:18'),
(33, 3, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(34, 3, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(35, 3, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(36, 3, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(37, 3, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(38, 3, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(39, 3, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(40, 4, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(41, 4, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(42, 4, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(43, 4, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(44, 4, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(45, 4, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(46, 4, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(47, 4, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(48, 4, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(49, 4, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(50, 4, 20, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:18'),
(51, 5, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:18'),
(52, 5, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(53, 5, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(54, 5, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:18'),
(55, 5, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(56, 5, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(57, 5, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(58, 5, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(59, 5, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(60, 5, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(61, 5, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(62, 6, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(63, 6, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(64, 6, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(65, 6, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(66, 6, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(67, 6, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(68, 6, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(69, 6, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(70, 6, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(71, 6, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(72, 6, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(73, 7, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(74, 7, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(75, 7, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(76, 7, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(77, 7, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(78, 7, 16, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(79, 7, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(80, 7, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(81, 7, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(82, 7, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(83, 7, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(84, 11, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(85, 11, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(86, 11, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(87, 11, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(88, 11, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(89, 11, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(90, 11, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(91, 11, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(92, 11, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(93, 11, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(94, 11, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(95, 16, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(96, 16, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(97, 16, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(98, 16, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(99, 16, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(100, 16, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(101, 16, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(102, 16, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(103, 16, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(104, 16, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(105, 16, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(106, 19, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(107, 19, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(108, 19, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(109, 19, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(110, 19, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(111, 19, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(112, 19, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(113, 19, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(114, 19, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(115, 19, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(116, 19, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(117, 20, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(118, 20, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(119, 20, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(120, 20, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(121, 20, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(122, 20, 16, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(123, 20, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(124, 20, 18, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(125, 20, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(126, 20, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(127, 20, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(128, 23, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(129, 23, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(130, 23, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(131, 23, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(132, 23, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(133, 23, 16, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(134, 23, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(135, 23, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(136, 23, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(137, 23, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(138, 23, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(139, 24, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:20'),
(140, 24, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(141, 24, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(142, 24, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:19'),
(143, 24, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(144, 24, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(145, 24, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(146, 24, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(147, 24, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(148, 24, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(149, 24, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(150, 25, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(151, 25, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(152, 25, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(153, 25, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:20'),
(154, 25, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(155, 25, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(156, 25, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(157, 25, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(158, 25, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(159, 25, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(160, 25, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(161, 26, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(162, 26, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(163, 26, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:20'),
(164, 26, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(165, 26, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(166, 26, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(167, 26, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:20'),
(168, 26, 18, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:21', '2026-01-31 22:05:20'),
(169, 26, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(170, 26, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(171, 26, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(172, 27, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(173, 27, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(174, 27, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(175, 27, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(176, 27, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(177, 27, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(178, 27, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(179, 27, 18, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(180, 27, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(181, 27, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(182, 27, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(183, 28, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(184, 28, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(185, 28, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(186, 28, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(187, 28, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(188, 28, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(189, 28, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(190, 28, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(191, 28, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(192, 28, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(193, 28, 20, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(194, 29, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(195, 29, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(196, 29, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(197, 29, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(198, 29, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(199, 29, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(200, 29, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(201, 29, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(202, 29, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(203, 29, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(204, 29, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(205, 30, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(206, 30, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(207, 30, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(208, 30, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(209, 30, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(210, 30, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(211, 30, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(212, 30, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(213, 30, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(214, 30, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(215, 30, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(216, 31, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(217, 31, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(218, 31, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(219, 31, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(220, 31, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(221, 31, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(222, 31, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(223, 31, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(224, 31, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:20'),
(225, 31, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(226, 31, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(227, 32, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(228, 32, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(229, 32, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(230, 32, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(231, 32, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(232, 32, 16, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(233, 32, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(234, 32, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(235, 32, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(236, 32, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(237, 32, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(238, 33, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(239, 33, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(240, 33, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(241, 33, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(242, 33, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(243, 33, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(244, 33, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(245, 33, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(246, 33, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(247, 33, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(248, 33, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(249, 34, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(250, 34, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(251, 34, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(252, 34, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(253, 34, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(254, 34, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(255, 34, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(256, 34, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(257, 34, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(258, 34, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(259, 34, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(260, 35, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(261, 35, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(262, 35, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(263, 35, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(264, 35, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(265, 35, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(266, 35, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(267, 35, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(268, 35, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(269, 35, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(270, 35, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(271, 36, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(272, 36, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(273, 36, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(274, 36, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(275, 36, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(276, 36, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(277, 36, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(278, 36, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(279, 36, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(280, 36, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(281, 36, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(282, 37, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(283, 37, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(284, 37, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(285, 37, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(286, 37, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(287, 37, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(288, 37, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(289, 37, 18, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(290, 37, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(291, 37, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(292, 37, 20, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(293, 38, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(294, 38, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(295, 38, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(296, 38, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(297, 38, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(298, 38, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(299, 38, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(300, 38, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(301, 38, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(302, 38, 19, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(303, 38, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(304, 39, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(305, 39, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(306, 39, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(307, 39, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(308, 39, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(309, 39, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(310, 39, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(311, 39, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(312, 39, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(313, 39, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(314, 39, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(315, 40, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:21'),
(316, 40, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(317, 40, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(318, 40, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(319, 40, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(320, 40, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(321, 40, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(322, 40, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(323, 40, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(324, 40, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(325, 40, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(326, 41, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(327, 41, 13, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(328, 41, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(329, 41, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(330, 41, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(331, 41, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(332, 41, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(333, 41, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(334, 41, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(335, 41, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(336, 41, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(337, 42, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(338, 42, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(339, 42, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(340, 42, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(341, 42, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(342, 42, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(343, 42, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(344, 42, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(345, 42, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(346, 42, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(347, 42, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(348, 43, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(349, 43, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(350, 43, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(351, 43, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(352, 43, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(353, 43, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(354, 43, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(355, 43, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(356, 43, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:22', '2026-01-31 22:05:22'),
(357, 43, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(358, 43, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(359, 44, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(360, 44, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(361, 44, 14, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(362, 44, 8, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:23', '2026-01-31 22:05:22'),
(363, 44, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:23', '2026-01-31 22:05:22'),
(364, 44, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(365, 44, 17, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:23', '2026-01-31 22:05:22'),
(366, 44, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(367, 44, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(368, 44, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(369, 44, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(370, 45, 12, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(371, 45, 13, 'both', 1, 'pcs', 0, 'Wajib', 'Kapasitas sesuaikan tim', '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(372, 45, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-30 17:21:23', '2026-01-31 22:05:22'),
(373, 45, 8, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(374, 45, 15, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(375, 45, 16, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(376, 45, 17, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(377, 45, 18, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(378, 45, 10, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(379, 45, 19, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(380, 45, 20, 'both', 1, 'pcs', 0, 'Wajib', NULL, '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(381, 1, 10, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(382, 1, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(383, 1, 20, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(384, 1, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(385, 1, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(386, 1, 26, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(387, 2, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(388, 2, 20, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(389, 2, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:05:18'),
(390, 2, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(391, 2, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(392, 1, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(393, 1, 12, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(394, 1, 16, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(395, 1, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(396, 2, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(397, 2, 15, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(398, 2, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(399, 2, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(400, 2, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(401, 3, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(402, 3, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(403, 3, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(404, 3, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(405, 3, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(406, 3, 26, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(407, 4, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(408, 4, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(409, 4, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(410, 4, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(411, 5, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(412, 5, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(413, 5, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(414, 5, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(415, 6, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(416, 6, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(417, 6, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(418, 6, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(419, 6, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(420, 7, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(421, 7, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(422, 7, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(423, 11, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(424, 11, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(425, 11, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(426, 11, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(427, 11, 26, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(428, 11, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(429, 14, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(430, 14, 14, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(431, 14, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(432, 14, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(433, 16, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(434, 16, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(435, 16, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(436, 16, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(437, 17, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(438, 17, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(439, 17, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(440, 19, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(441, 19, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(442, 19, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(443, 19, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(444, 20, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(445, 20, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(446, 20, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(447, 23, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(448, 23, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(449, 23, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(450, 23, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(451, 24, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(452, 24, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(453, 24, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(454, 24, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20');
INSERT INTO `gunung_gear` (`id`, `gunung_id`, `gear_id`, `trip_type`, `min_quantity`, `unit`, `is_per_day`, `status`, `catatan_khusus`, `created_at`, `updated_at`) VALUES
(455, 24, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(456, 25, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(457, 25, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(458, 25, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(459, 25, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(460, 25, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(461, 25, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(462, 26, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(463, 26, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(464, 26, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(465, 26, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(466, 27, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(467, 27, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(468, 27, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(469, 27, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(470, 27, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(471, 28, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(472, 28, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(473, 28, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(474, 29, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(475, 29, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(476, 29, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(477, 30, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(478, 30, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(479, 30, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(480, 30, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(481, 30, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(482, 30, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(483, 31, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(484, 31, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(485, 31, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(486, 32, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(487, 32, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(488, 32, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(489, 33, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(490, 33, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(491, 33, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(492, 33, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(493, 34, 24, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(494, 35, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(495, 35, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(496, 35, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(497, 36, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(498, 36, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(499, 36, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(500, 36, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(501, 36, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(502, 36, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(503, 37, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(504, 37, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(505, 38, 5, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(506, 38, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(507, 38, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(508, 38, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(509, 38, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(510, 38, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(511, 39, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(512, 39, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(513, 39, 21, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(514, 39, 29, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(515, 40, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(516, 40, 27, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(517, 41, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(518, 41, 7, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(519, 41, 22, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(520, 42, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(521, 42, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(522, 42, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(523, 42, 23, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(524, 42, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(525, 43, 1, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(526, 43, 4, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(527, 43, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(528, 43, 26, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(529, 43, 28, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(530, 44, 2, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(531, 44, 3, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(532, 44, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(533, 45, 6, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(534, 45, 9, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(535, 45, 11, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(536, 45, 25, 'both', 1, 'Pcs', 0, 'Wajib', 'Pastikan dalam kondisi baik sebelum berangkat', '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(537, 2, 12, 'both', 1, 'tas', 0, 'Wajib', 'carier yang min 65L misalnya:arei cartenz,tambora', '2026-02-10 04:30:53', '2026-02-10 04:30:53');

-- --------------------------------------------------------

--
-- Table structure for table `jalurs`
--

CREATE TABLE `jalurs` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `nama_jalur` varchar(100) NOT NULL,
  `estimasi_waktu` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto_peta` varchar(255) DEFAULT NULL,
  `path_json` longtext DEFAULT NULL,
  `tingkat_kesulitan` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jalurs`
--

INSERT INTO `jalurs` (`id`, `gunung_id`, `nama_jalur`, `estimasi_waktu`, `deskripsi`, `foto_peta`, `path_json`, `tingkat_kesulitan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Jalur Selo (Boyolali, Jawa Tengah)', '6–7 jam naik, 4–5 jam turun', 'Gunung Merapi adalah salah satu gunung berapi paling aktif di Indonesia yang terletak di perbatasan antara Provinsi Jawa Tengah dan Daerah Istimewa Yogyakarta. Gunung ini memiliki ketinggian sekitar 2.930 meter di atas permukaan laut (mdpl), meskipun ketinggiannya dapat berubah akibat aktivitas vulkanik. Gunung Merapi terkenal karena aktivitasnya yang sering menghasilkan letusan eksplosif, aliran lava, dan awan panas (wedhus gembel), yang menjadikannya salah satu gunung berapi paling berbahaya di dunia.\r\n\r\nSecara geologis, Gunung Merapi merupakan gunung stratovulkanik yang terbentuk dari lapisan lava dan material piroklastik. Aktivitas vulkaniknya sangat dipengaruhi oleh pertemuan lempeng tektonik Indo-Australia dan Eurasia, yang menyebabkan tekanan magma naik ke permukaan. Letusan besar Gunung Merapi tercatat terjadi secara berkala, dengan salah satu yang paling dahsyat terjadi pada tahun 2010. Letusan tersebut menyebabkan kerusakan besar, menelan banyak korban jiwa, dan memaksa ribuan penduduk di sekitar lereng gunung untuk mengungsi.\r\n\r\nGunung Merapi juga memiliki nilai budaya dan spiritual yang tinggi bagi masyarakat sekitar. Gunung ini dianggap sebagai tempat sakral oleh sebagian masyarakat Jawa, khususnya Yogyakarta, yang percaya bahwa Merapi adalah bagian dari keseimbangan alam bersama Laut Selatan dan Keraton Yogyakarta. Setiap tahun, masyarakat mengadakan ritual Labuhan Merapi untuk menghormati gunung tersebut dan memohon keselamatan.\r\n\r\nSelain aspek geologi dan budaya, Gunung Merapi juga menjadi destinasi wisata yang populer. Wisatawan dapat menikmati pemandangan alam yang indah, trekking ke puncak gunung, atau mengunjungi tempat-tempat seperti Kaliadem yang memberikan panorama langsung ke lereng gunung. Setelah letusan besar, kawasan di sekitar Gunung Merapi juga menjadi lokasi wisata edukasi, seperti Museum Sisa Hartaku, yang menampilkan sisa-sisa barang dari rumah warga yang terkena dampak letusan.\r\n\r\nNamun, karena potensi bahaya yang tinggi, aktivitas di sekitar Gunung Merapi selalu diawasi oleh Badan Geologi dan Pusat Vulkanologi dan Mitigasi Bencana Geologi (PVMBG). Mereka memantau aktivitas gunung ini secara intensif untuk memberikan peringatan dini kepada masyarakat jika terjadi peningkatan aktivitas vulkanik.\r\n\r\nGunung Merapi, dengan segala keindahan, bahaya, dan nilai budayanya, merupakan salah satu simbol alam Indonesia yang menggambarkan kekuatan dan keagungan alam, sekaligus mengingatkan manusia untuk selalu hidup selaras dengan lingkungan.', 'foto_peta/JiZxQC5OMWQJjpCVOgMV1WMFcCpEyshilTlyiAjU.jpg', NULL, 'Sedang', '2025-09-09 04:09:12', '2026-01-10 03:20:09'),
(2, 2, 'Jalur Sembalun', '7–10 jam(biasanya menginap dulu di post 3 -4)', 'Jalur ini merupakan rute yang paling populer karena menawarkan pemandangan savana yang luas dan jalur yang relatif landai di awal perjalanan. Pendakian dimulai dari Desa Sembalun, yang berada di ketinggian sekitar 1.150 mdpl. Jalur ini cocok bagi pendaki yang ingin mencapai puncak Rinjani dengan lebih cepat, meskipun tantangan utamanya adalah trek yang curam setelah pos terakhir menuju puncak. Selama perjalanan, pendaki akan melewati pos-pos pendakian, Pelawangan Sembalun, hingga akhirnya mencapai puncak.', 'foto_peta/7cCf7kfi7CDGQHYi46FvfN6Sl4QErGAOOGguo1cy.jpg', '{\"type\":\"Feature\",\"properties\":{\"name\":\"Jalur Sembalun\"},\"geometry\":{\"type\":\"LineString\",\"coordinates\":[[116.5298,-8.3582],[116.5123,-8.3654],[116.4955,-8.3742],[116.4789,-8.3891],[116.4567,-8.3912],[116.4589,-8.4111]]}}', 'sulit', '2025-09-19 02:44:57', '2026-02-11 10:30:47'),
(3, 3, 'jalur Sikabu-kabu', '5,5 sampai 6,5 jam', 'Pos Kayu Kolek: Titik awal pendakian yang dapat dicapai dengan kendaraan bermotor dari Nagari Sikabu Kabu sekitar 20 menit. Pos ini memiliki sumber air yang biasa digunakan pendaki untuk mengisi persediaan air sebelum melanjutkan perjalanan.\r\n\r\nShelter Gelanggang Antu: Terletak sekitar 2 jam perjalanan dari Pos Kayu Kolek. Tempat ini cukup luas untuk mendirikan tenda sebagai titik istirahat, tetapi tidak ada sumber air di shelter ini, sehingga pendaki harus membawa cukup air atau mengisi sebelum tiba di sini.\r\n\r\nShelter berikutnya (sekitar 1,5 jam dari Gelanggang Antu): Memiliki sumber air alami yang bisa dimanfaatkan pendaki. Lokasi ini cukup curam dan licin, sehingga pendaki harus berhati-hati saat mengambil air.\r\n\r\nPuncak Robuang: Puncak utama dengan tanah luas yang juga cocok untuk mendirikan tenda dan beristirahat, meskipun tidak terdapat sumber air di puncak ini. Pendaki bisa menikmati sunrise, sunset, dan pemandangan alam yang indah dari sini.', NULL, NULL, 'sedang', '2025-09-23 03:11:02', '2025-09-23 03:11:02'),
(4, 3, 'Jalur Situjuah Gadang', '8-10 jam', 'Pendakian dimulai dari Nagari Situjuah Gadang, Kabupaten 50 Kota. Jalur ini memakan waktu lebih lama dan relatif panjang. Puncak jalur ini dikenal dengan \"Puncak Batu\" karena terdapat batu besar di puncaknya yang biasanya menjadi lokasi mendirikan tenda. Lingkungan sekitar jalur ini masih sangat asri, tetapi sumber air di jalur ini agak sulit ditemukan.', NULL, NULL, 'sulit', '2025-09-23 03:13:03', '2025-09-23 03:13:03'),
(5, 3, 'Jalur Sibaladuang', '6-8 jam', 'Jalur ini memiliki rute yang lebih singkat daripada jalur Situjuah Gadang tetapi lebih panjang dibanding Sikabu Kabu. Jalurnya cukup menantang dengan medan yang didominasi jalan yang cukup sulit. Keunggulannya adalah kemudahan akses sumber air yang dilewati sepanjang jalur.', NULL, NULL, 'Mudah', '2025-09-23 03:14:37', '2026-01-10 03:20:18'),
(7, 4, 'Jalur Pandai Sikek (Koto Baru)', 'sekitar 6-7 jam', 'Jalur paling umum dan tua, dimulai dari desa Tanjung, Koto Baru, Kabupaten Agam. Jalur ini memiliki sumber air melimpah sepanjang perjalanan. Pendakian dimulai dari pos yang bisa ditempuh dengan kendaraan dari Pasar Koto Baru sekitar 2 Km. Perjalanan dilanjutkan sekitar 6-7 jam berjalan dari pos ke puncak.', NULL, NULL, 'Mudah', '2025-09-23 07:33:11', '2026-01-10 03:20:01'),
(8, 4, 'Jalur Balingka', '5-6 jam', 'Berasal dari Jorong Pahambatan, Nagari Balingka. Jalur ini diperkirakan memakan waktu 5-6 jam untuk sampai ke puncak. Titik awal dapat diakses dengan sepeda motor dan belum ada pos pendaftaran resmi.', NULL, NULL, 'Mudah', '2025-09-23 07:35:15', '2026-01-10 03:19:54'),
(9, 4, 'Jalur Toboh', '6 hingga 7 jam', 'Pendakian melalui jalur Toboh dimulai dari titik awal di Toboh, yang memiliki akses jalan kecil, menanjak, dan berkelok. Sebelum pendakian, pendaki harus melapor dan membayar tiket masuk di pos lapor pendakian Gunung Singgalang. Medan jalur Toboh mengikuti hutan tropis dengan vegetasi yang cukup lebat dan alami, menawarkan pengalaman pendakian yang masih cukup alami dan relatif tenang dibanding jalur Pandai Sikek. Jalur ini tidak sepopuler jalur Pandai Sikek sehingga suasana pendakian lebih sepi.', NULL, NULL, 'Sedang', '2025-09-23 07:39:58', '2026-01-10 03:20:27'),
(11, 19, 'Rute Baturraden (SELATAN)', '10-12 jam', 'Dua rute (lama dan baru) dari selatan mengarah dari resor pegunungan Baturraden (hanya 680 m di atas permukaan laut) dekat Purwokerto. Baturraden mungkin merupakan titik awal pendakian yang paling mudah dijangkau transportasi umum karena lokasinya yang dekat dengan kota kecil Purwokerto. Sayangnya, mengingat titik awal yang rendah, pendakian ke Baturraden sangat sulit (10-12 jam). Mungkin lebih baik menuruni jalur ini dan mendaki melalui jalur lain dengan titik awal yang lebih tinggi. Jalur yang lebih tua telah ditutup berkali-kali di masa lalu karena terlalu banyak pendaki yang tersesat dan saat ini kurang populer, terlalu lebat, dan tidak resmi.\r\n\r\nJalur lama, sedikit lebih ke barat: Titik-titik kunci di jalur ini adalah Pos 1 (1.050 m), Bayangan 1 (1.230 m), Bayangan 2 (1.465 m), Pos 2 (1.508 m), Bayangan 3 (1.693 m), Pos 3 (1.915 m), Bayangan 4 (2.046 m), Kamp Tentara (2.261 m), Pos 4 (2.527 m), dan Pos 5 (2.885 m). Di sana, jalur ini bertemu dengan jalur Kaliwadas dan berlanjut melalui puncak kecil (2.915 m) hingga Plataran (2.908 m) dan Plawangan (2.973 m), area perkemahan yang bagus di sisi barat gunung berapi. Pada tahun 2021, bagian yang lebih tinggi antara Pos 5 dan Plawangan sangat lebat, dan tidak ada laporan pendakian di sepanjang rute ini sejak tahun 2018! Jika digabungkan dengan, misalnya, rute Sawangan, waspadalah terhadap banyak jurang yang tidak dapat dilintasi dengan mudah di garis pepohonan kecuali di tengah jalan menuju puncak, sekitar 3.100 m! Pada tahun 2021, sebuah tiang plastik putih (3.116 m) menandai titik di mana jalur tersebut dapat dilintasi – lebih rendah lagi, mungkin mustahil. Terdapat juga pilar semen (3.036 m) di lereng berbatu yang merupakan penanda penting untuk diingat.\r\n\r\nJalur baru resmi dibuka pada tahun 2019 oleh Radenpala (basecamp dan klub pendakian setempat), sedikit lebih ke timur dan tampaknya sedikit lebih mudah: Jalur ini melewati Gapura Pendakian (900 m), Pos 1 Gowokan (1.238 m), Pos 2 Jengklik (1.845 m), Pos 3 Cemara (2.290 m), Pos 4 Sanghyang Rangkah (2.682 m), Pos 5 Sanghyang Jampang (2.950 m), dan Pelawangan. Raden Pala adalah basecamp dan tempat untuk menemukan pemandu lokal, tetapi perlu diingat bahwa harga tiket untuk wisatawan asing cukup tinggi. Namun, tiket tersebut sudah termasuk tiket masuk ke kebun raya.', 'foto_peta/wpKH22qHXlXrxcT2QHKDxJp0WbiHrSymIOfKYf4C.jpg', NULL, 'Sulit', '2025-10-08 03:48:49', '2026-01-10 03:20:34'),
(12, 16, 'Desa Sungai Lalang', '11 jam', 'Tahapan jalur pendakian\r\n1. Basecamp Sungai Lalang menuju Pintu Rimba\r\nTrek: Berjalan santai selama sekitar 1-2 jam.\r\nPemandangan: Sepanjang jalan, Anda akan melewati hutan yang asri dan terkadang perkebunan penduduk. \r\n2. Pintu Rimba menuju Pos 1\r\nTrek: Jalur mulai menanjak dan terasa lebih menantang dibandingkan jalan di awal.\r\nFlora dan fauna: Anda akan memasuki kawasan Taman Nasional Kerinci Seblat (TNKS) yang masih sangat alami, tempat berbagai flora endemik seperti anggrek hutan dan kantong semar tumbuh. \r\n3. Pos 1 menuju Pos 2\r\nTrek: Medan semakin sulit dengan tanjakan-tanjakan curam dan trek yang makin lembap. \r\n4. Pos 2 menuju Tanjakan Setan\r\nTanjakan Setan: Ini adalah bagian paling ekstrem dari pendakian Gunung Masurai. Tanjakan ini memiliki kemiringan hampir 90 derajat yang sangat menguras tenaga. Beberapa pendaki menggambarkannya sebagai \"panjat tebing\" karena saking sulitnya. \r\n5. Tanjakan Setan menuju Danau Kumbang\r\nTrek: Setelah melewati Tanjakan Setan, jalur akan sedikit menurun menuju Danau Kumbang, yang terletak di puncak gunung.\r\nArea berkemah: Danau Kumbang adalah lokasi yang biasa digunakan para pendaki untuk mendirikan tenda dan beristirahat. Pemandangan danau di ketinggian ini sangat eksotis dan sebanding dengan perjuangan yang dilalui. \r\n6. Danau Kumbang menuju Puncak Rajawali (Top 2)\r\nTrek: Pendakian dari Danau Kumbang ke puncak biasanya memakan waktu sekitar 2-3 jam.\r\nKeindahan puncak: Di puncak, Anda dapat menyaksikan keindahan panorama alam dari ketinggian, termasuk pemandangan Danau Kumbang dari atas. \r\nHal-hal penting yang perlu diperhatikan\r\nPemandu: Karena tingkat kesulitan jalur yang tinggi, pendaki yang tidak berpengalaman sangat disarankan untuk didampingi pemandu dari Pokdarwis (Kelompok Sadar Wisata) setempat.\r\nPerlengkapan: Kondisi jalur yang lembap dan licin membuat pendaki wajib menyiapkan perlengkapan yang memadai, termasuk alas kaki yang tahan air dan memiliki cengkeraman yang kuat.\r\nWaktu terbaik: Untuk menghindari hujan yang sering terjadi di kawasan hutan hujan ini, disarankan untuk mendaki pada musim kemarau.\r\nKondisi fisik: Pendakian ini sangat menguras fisik dan mental. Persiapkan diri Anda dengan baik.', 'foto_peta/EWf1cdHsnD9j95ybzgIAvLdYtVvKL3P0dApSj4nI.png', NULL, 'sulit', '2025-10-29 03:37:01', '2025-11-12 03:58:00'),
(13, 20, 'Jalur Ranu Pani-Kalimat', '5-7 jam.', 'gunung mantap', 'foto_peta/pC0hP977lTHqNz7IoxEVsUXCuJGzVkWbuWS7b226.jpg', '{\"type\":\"Feature\",\"properties\":{\"name\":\"Jalur Ranu Pani\"},\"geometry\":{\"type\":\"LineString\",\"coordinates\":[[112.9461,-8.0135],[112.9244,-8.0567],[112.9344,-8.0789],[112.9233,-8.1078]]}}', 'sedang', '2025-11-05 07:41:45', '2026-02-11 10:30:47'),
(14, 14, 'jalur kersik tuo', '11 jam', 'Jalur Kersik Tuo adalah salah satu jalur pendakian utama untuk mencapai puncak Gunung Kerinci, gunung berapi tertinggi di Indonesia dengan ketinggian 3.805 meter di atas permukaan laut. Jalur ini terletak di Kabupaten Kerinci, Jambi, dan menjadi pilihan favorit para pendaki karena aksesnya yang relatif mudah serta fasilitas yang lebih memadai dibandingkan jalur lainnya.\r\n\r\nPendakian dimulai dari Desa Kersik Tuo, yang merupakan pintu masuk utama menuju Taman Nasional Kerinci Seblat. Dari desa ini, pendaki akan melewati pos pendaftaran dan melanjutkan perjalanan menuju pintu rimba, titik awal jalur pendakian. Sepanjang jalur, pendaki akan disuguhi pemandangan hutan tropis yang lebat, udara sejuk, serta beragam flora dan fauna khas Sumatra.\r\n\r\nJalur ini memiliki beberapa pos pendakian yang digunakan sebagai tempat istirahat, seperti Pos 1, Pos 2, dan Shelter 3. Shelter 3 biasanya menjadi lokasi favorit untuk mendirikan tenda sebelum melakukan summit attack keesokan harinya. Perjalanan menuju puncak dari Shelter 3 membutuhkan stamina ekstra karena medan yang semakin curam, berbatu, dan berpasir. Namun, semua perjuangan akan terbayar lunas saat tiba di puncak Gunung Kerinci, di mana pendaki dapat menikmati panorama luar biasa berupa kawah aktif, hamparan awan, serta pemandangan alam Sumatra yang memukau.\r\n\r\nPendakian melalui jalur Kersik Tuo umumnya memakan waktu 2-3 hari, tergantung pada kondisi fisik pendaki dan cuaca. Jalur ini cocok untuk pendaki dengan tingkat pengalaman menengah hingga lanjutan, mengingat medan yang cukup menantang di beberapa titik. Sebelum memulai pendakian, penting untuk mempersiapkan peralatan yang memadai, membawa logistik yang cukup, serta menjaga kebersihan dan kelestarian lingkungan sepanjang perjalanan.', NULL, '{\"type\":\"Feature\",\"properties\":{\"name\":\"Jalur Kersik Tuo\"},\"geometry\":{\"type\":\"LineString\",\"coordinates\":[[101.2831,-1.7758],[101.2592,-1.7483],[101.26,-1.7406],[101.2603,-1.7347],[101.2622,-1.7289],[101.2636,-1.7203],[101.2678,-1.7094],[101.2669,-1.7056],[101.2655,-1.7011],[101.2642,-1.6967]]}}', 'Sulit', '2026-01-21 03:34:25', '2026-02-11 10:30:46'),
(15, 23, 'Jalur Sugapa (Intan Jaya)', '5-6 Hari', 'Jalur pendakian yang sangat panjang melewati hutan hujan tropis lebat, sungai deras, dan tebing curam. Membutuhkan fisik yang sangat prima dan guide profesional.', NULL, NULL, 'Ekstrem', '2026-01-23 18:21:46', '2026-01-23 18:21:46'),
(16, 23, 'Jalur Tembagapura', '1-2 Hari', 'Akses melalui area tambang Freeport. Sangat dibatasi dan memerlukan izin khusus yang sangat sulit didapatkan.', NULL, NULL, 'Ekstrem', '2026-01-23 18:21:46', '2026-01-23 18:21:46'),
(17, 5, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(18, 5, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(19, 6, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(20, 6, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(21, 7, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(22, 7, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(23, 11, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(24, 11, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(25, 17, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(26, 17, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(27, 24, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(28, 24, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(29, 25, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(30, 25, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(31, 26, 'Jalur Cibodas', '7-10 Jam', 'Jalur paling populer dengan pemandangan air terjun Cibeureum dan air panas.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(32, 26, 'Jalur Gunung Putri', '6-8 Jam', 'Jalur lebih pendek namun terjal, langsung tembus Alun-alun Suryakencana.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(33, 26, 'Jalur Selabintana', '9-12 Jam', 'Jalur terpanjang dan paling liar, banyak pacet.', 'https://example.com/map_placeholder.jpg', NULL, 'Sangat Sulit', '2026-01-30 17:21:21', '2026-01-30 17:21:21'),
(34, 27, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(35, 27, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(36, 28, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(37, 28, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(38, 29, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(39, 29, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(40, 30, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(41, 30, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(42, 31, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(43, 31, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(44, 32, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(45, 32, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(46, 33, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(47, 33, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(48, 34, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(49, 34, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(50, 35, 'Jalur Selo', '6-8 Jam', 'Pemandangan sabana indah, favorit pendaki.', 'https://example.com/map_placeholder.jpg', '{\"type\":\"Feature\",\"properties\":{\"name\":\"Jalur Selo\"},\"geometry\":{\"type\":\"LineString\",\"coordinates\":[[110.4132,-7.5021],[110.4244,-7.4891],[110.4355,-7.4767],[110.4435,-7.4589]]}}', 'Sedang', '2026-01-30 17:21:22', '2026-02-11 10:30:47'),
(51, 35, 'Jalur Suwanting', '8-10 Jam', 'Trek panjang dan minim air, tapi view juara.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(52, 36, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(53, 36, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(54, 37, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(55, 37, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(56, 38, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(57, 38, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(58, 39, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(59, 39, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(60, 40, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(61, 40, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(62, 41, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(63, 41, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(64, 42, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(65, 42, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(66, 43, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(67, 43, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(68, 44, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:22', '2026-01-30 17:21:22'),
(69, 44, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(70, 45, 'Jalur Utama', '6-8 Jam', 'Jalur pendakian umum yang sering dilalui pendaki.', 'https://example.com/map_placeholder.jpg', NULL, 'Sedang', '2026-01-30 17:21:23', '2026-01-30 17:21:23'),
(71, 45, 'Jalur Lintas', '7-9 Jam', 'Jalur alternatif dengan medan yang lebih bervariasi.', 'https://example.com/map_placeholder.jpg', NULL, 'Sulit', '2026-01-30 17:21:23', '2026-01-30 17:21:23');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kondisi_gunung`
--

CREATE TABLE `kondisi_gunung` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `jalur_id` bigint(20) DEFAULT NULL,
  `kondisi` text NOT NULL,
  `sumber` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kondisi_gunung`
--

INSERT INTO `kondisi_gunung` (`id`, `gunung_id`, `jalur_id`, `kondisi`, `sumber`, `created_at`, `updated_at`) VALUES
(1, 3, 3, 'Kondisi Gunung Sago saat ini termasuk gunung yang aktif setelah lama dinyatakan mati. Sejak tahun 2008, terdapat peningkatan aktivitas vulkanik yang terpantau oleh pusat geologi, dan pada tahun 2025 aktivitas Gunung Sago masih terus bergejolak dengan munculnya asap pekat di puncak gunung dan gempa kecil yang dirasakan oleh masyarakat sekitar. Kondisi ini membuat kewaspadaan di sekitar gunung meningkat, mengingat potensi bahaya erupsi walaupun belum terkonfirmasi adanya letusan besar baru-baru ini. Aktivitas terbaru ini menjadikan Gunung Sago sebagai gunung aktif yang harus dipantau terus-menerus oleh pihak terkait.', 'Sumber air utama berada di Pos Kayu Kolek dan beberapa sumber air alami di sekitar Shelter Gelanggang Antu', '2025-09-23 03:50:15', '2025-10-07 03:36:32'),
(2, 1, 1, 'gunung meletus', 'bmkag', '2026-01-10 20:37:44', '2026-01-10 20:37:44'),
(3, 1, 1, 'cuaca buruk', 'bmkg', '2026-01-11 01:28:57', '2026-01-11 01:28:57'),
(4, 1, 1, 'hujan deras', 'bmkg', '2026-01-11 01:37:10', '2026-01-11 01:37:10');

-- --------------------------------------------------------

--
-- Table structure for table `kontak_darurat`
--

CREATE TABLE `kontak_darurat` (
  `id` bigint(20) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `nama_pos` varchar(255) NOT NULL,
  `no_telp` varchar(50) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak_darurat`
--

INSERT INTO `kontak_darurat` (`id`, `gunung_id`, `nama_pos`, `no_telp`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 1, 'bascamp selo', '085263508108', NULL, NULL, '2026-01-10 19:13:20', '2026-01-10 19:13:20'),
(2, 2, 'Basecamp Pusat Gunung Rinjani', '08518046843', 0.0100000, 0.0100000, '2026-01-31 22:03:45', '2026-01-31 22:03:45'),
(3, 3, 'Basecamp Pusat gunung Sago', '08591294447', 0.0100000, 0.0100000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(4, 4, 'Basecamp Pusat gunung Singgalang', '08952832112', -1.7658000, 101.2931000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(5, 5, 'Basecamp Pusat Gunung Tandikat', '08657104687', 0.0100000, 0.0100000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(6, 6, 'Basecamp Pusat Gunung Talamau', '08509794215', 0.0100000, 0.0100000, '2026-01-31 22:05:18', '2026-01-31 22:05:18'),
(7, 7, 'Basecamp Pusat gunung talang', '08869381035', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(8, 11, 'Basecamp Pusat Gunung Dempo', '08192006912', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(9, 14, 'Basecamp Pusat Gunung Kerinci', '08925236032', -1.7658000, 101.2931000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(10, 16, 'Basecamp Pusat Gunung Masurai', '08300411085', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(11, 17, 'Basecamp Pusat Gunung Bromo', '08650022460', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(12, 19, 'Basecamp Pusat Gunung Slamet', '08594070381', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(13, 20, 'Basecamp Pusat Gunung Semeru', '08925669394', 0.0100000, 0.0100000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(14, 23, 'Basecamp Pusat Puncak Jaya (Carstensz Pyramid)', '08514925405', -4.0688890, 137.1683330, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(15, 24, 'Basecamp Pusat Gunung Leuser', '08232806200', 3.8042000, 97.2255000, '2026-01-31 22:05:19', '2026-01-31 22:05:19'),
(16, 25, 'Basecamp Pusat Gunung Sinabung', '08603468613', 3.1800000, 98.4020000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(17, 26, 'Basecamp Pusat Gunung Gede', '08872819394', -6.7800000, 106.9700000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(18, 27, 'Basecamp Pusat Gunung Pangrango', '08693042275', -6.7670000, 106.9730000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(19, 28, 'Basecamp Pusat Gunung Papandayan', '08926108448', -7.3060000, 107.7430000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(20, 29, 'Basecamp Pusat Gunung Cikuray', '08830414280', -7.3110000, 107.8700000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(21, 30, 'Basecamp Pusat Gunung Ciremai', '08646436510', -6.8820000, 108.4170000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(22, 31, 'Basecamp Pusat Gunung Salak', '08575398740', -6.7070000, 106.7430000, '2026-01-31 22:05:20', '2026-01-31 22:05:20'),
(23, 32, 'Basecamp Pusat Gunung Sindoro', '08931051567', -7.2900000, 110.0070000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(24, 33, 'Basecamp Pusat Gunung Sumbing', '08892275777', -7.3740000, 110.0850000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(25, 34, 'Basecamp Pusat Gunung Lawu', '08267871680', -7.6150000, 111.2000000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(26, 35, 'Basecamp Pusat Gunung Merbabu', '08177249079', -7.4450000, 110.4500000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(27, 36, 'Basecamp Pusat Gunung Raung', '08528926737', -8.1150000, 114.0520000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(28, 37, 'Basecamp Pusat Gunung Ijen', '08872782980', -8.0480000, 114.2520000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(29, 38, 'Basecamp Pusat Gunung Arjuno', '08712858284', -7.7560000, 112.5930000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(30, 39, 'Basecamp Pusat Gunung Welirang', '08384582401', -7.7150000, 112.5770000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(31, 40, 'Basecamp Pusat Gunung Agung', '08187312327', -8.3330000, 115.5180000, '2026-01-31 22:05:21', '2026-01-31 22:05:21'),
(32, 41, 'Basecamp Pusat Gunung Batur', '08603185012', -8.2320000, 115.3850000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(33, 42, 'Basecamp Pusat Gunung Tambora', '08194554729', -8.2400000, 118.0100000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(34, 43, 'Basecamp Pusat Gunung Latimojong (Rante Mario)', '08346227895', -3.5030000, 120.0300000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(35, 44, 'Basecamp Pusat Gunung Binaiya', '08415718887', -3.1650000, 129.4660000, '2026-01-31 22:05:22', '2026-01-31 22:05:22'),
(36, 45, 'Basecamp Pusat Gunung Bukit Raya', '08652789622', -0.6520000, 112.7330000, '2026-01-31 22:05:22', '2026-01-31 22:05:22');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_user`
--

CREATE TABLE `laporan_user` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `jalur_id` bigint(20) DEFAULT NULL,
  `laporan` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_user`
--

INSERT INTO `laporan_user` (`id`, `user_id`, `gunung_id`, `jalur_id`, `laporan`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 22, 14, 14, 'disiini', 'laporan_user/52lTlGqice0WubZjopImwGVbsRgx2bsuyPrfrb7p.jpg', 'pending', '2026-01-22 19:45:41', '2026-01-22 19:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_01_13_103612_add_type_and_gunung_id_to_notifikasi_table', 1),
(2, '2026_01_16_013527_update_user_roles_add_sar_and_officer', 2),
(3, '2026_01_16_144000_add_total_reviews_to_users_table', 3),
(4, '2026_01_16_094000_create_emergency_guides_table', 4),
(6, '2026_01_17_000000_fix_user_roles_enum', 5),
(7, '2026_01_17_000001_add_gunung_id_to_users_table', 6),
(8, '2014_10_12_000000_create_users_table', 7),
(9, '2014_10_12_100000_create_password_resets_table', 7),
(10, '2019_08_19_000000_create_failed_jobs_table', 7),
(11, '2019_12_14_000001_create_personal_access_tokens_table', 7),
(12, '2025_08_26_103514_create_guides_table', 7),
(13, '2026_01_14_102431_add_status_to_gunungs_table', 7),
(14, '2026_01_16_144500_sync_user_pk', 7),
(15, '2026_01_16_231226_create_signal_points_table', 8),
(16, '2026_01_16_231238_create_gears_table', 8),
(17, '2026_01_16_231245_create_gunung_gear_table', 8),
(18, '2026_01_17_002118_add_planner_fields_to_gunung_gear_table', 9),
(19, '2026_01_17_003140_create_water_sources_table', 10),
(21, '2026_01_17_003947_add_coordinates_to_gunungs_table', 11),
(22, '2026_01_19_035216_create_sos_alerts_table', 12),
(23, '2026_01_24_150000_add_user_id_to_photos_table', 13),
(24, '2026_01_24_083811_add_status_to_photos_table', 100),
(25, '2026_01_24_100237_add_fcm_token_to_users_table', 101),
(26, '2026_01_24_160000_create_photo_interactions_table', 102),
(27, '2026_01_25_014724_create_jobs_table', 102),
(28, '2026_01_30_012715_add_profile_fields_to_users_table', 101),
(29, '2026_01_31_075852_add_tracking_columns_to_signal_points_table', 103),
(30, '2026_02_10_103548_add_path_json_to_jalurs_table', 104),
(31, '2026_02_10_103608_create_checkpoints_table', 105);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `dibaca` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `gunung_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `judul`, `isi`, `dibaca`, `created_at`, `updated_at`, `type`, `gunung_id`) VALUES
(1, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"gunung talang\" berhasil ditambahkan.', 0, '2025-09-24 03:50:28', '2025-09-24 03:50:28', 'info', NULL),
(2, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Dempo\" berhasil ditambahkan.', 0, '2025-09-30 02:55:41', '2025-09-30 02:55:41', 'info', NULL),
(3, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Kerinci\" berhasil ditambahkan.', 0, '2025-10-07 07:32:13', '2025-10-07 07:32:13', 'info', NULL),
(4, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Masurai\" berhasil ditambahkan.', 0, '2025-10-08 02:59:31', '2025-10-08 02:59:31', 'info', NULL),
(5, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Bromo\" berhasil ditambahkan.', 0, '2025-10-08 03:19:28', '2025-10-08 03:19:28', 'info', NULL),
(6, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Slamet\" berhasil ditambahkan.', 0, '2025-10-08 03:45:36', '2025-10-08 03:45:36', 'info', NULL),
(7, 2, 'JalurBaru Ditambahkan', 'Data Jalur \"Desa Sungai Lalang\" berhasil ditambahkan.', 0, '2025-10-29 03:37:01', '2025-10-29 03:37:01', 'info', NULL),
(8, 2, 'JalurBaru Ditambahkan', 'Data Jalur \"dafa\" berhasil ditambahkan.', 0, '2025-10-29 03:45:11', '2025-10-29 03:45:11', 'info', NULL),
(9, 2, 'Guide Baru Ditambahkan', 'Data Guide \"muzaffar\" berhasil ditambahkan.', 0, '2025-11-05 03:42:12', '2025-11-05 03:42:12', 'info', NULL),
(10, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"Gunung Semeru\" berhasil ditambahkan.', 0, '2025-11-05 07:39:15', '2025-11-05 07:39:15', 'info', NULL),
(11, 2, 'JalurBaru Ditambahkan', 'Data Jalur \"Jalur Ranu Pani-Kalimat\" berhasil ditambahkan.', 0, '2025-11-05 07:41:45', '2025-11-05 07:41:45', 'info', NULL),
(12, 2, 'Gunung Baru Ditambahkan', 'Data gunung \"q\" berhasil ditambahkan.', 0, '2025-11-11 03:45:13', '2025-11-11 03:45:13', 'info', NULL),
(14, NULL, 'Edukais Baru Ditambahkan', 'Data edukasi \"cara berteman\" berhasil ditambahkan.', 0, '2025-11-19 04:08:38', '2025-11-19 04:08:38', 'info', NULL),
(17, NULL, '⚠️ Update Kondisi: Gunung Merapi', 'Jalur Jalur Selo (Boyolali, Jawa Tengah): gunung meletus', 0, '2026-01-10 20:37:44', '2026-01-10 20:37:44', 'info', NULL),
(18, NULL, 'ℹ️ Gunung Singgalang', 'sekarang gunung singgalang lagi ditutup', 0, '2026-01-11 01:12:52', '2026-01-11 01:12:52', 'info', NULL),
(19, NULL, 'ℹ️ Gunung Singgalang', 'gunung ditutup', 0, '2026-01-11 01:15:59', '2026-01-11 01:15:59', 'info', NULL),
(21, NULL, 'ℹ️ gunung singgalang', 'gunung ditututp', 0, '2026-01-11 01:23:31', '2026-01-11 01:23:31', 'info', NULL),
(29, NULL, '🚨 gunung merapi', 'gempa tektonik yang menyebabkan gempa', 0, '2026-01-13 04:28:42', '2026-01-13 04:28:42', 'danger', NULL),
(30, 2, 'Panduan Darurat Baru', 'Panduan \"hipotermia\" telah ditambahkan.', 0, '2026-01-16 17:05:05', '2026-01-16 17:05:05', 'info', NULL),
(31, 2, 'Jalur Baru Ditambahkan', 'Data Jalur \"jalur kersik tuo\" berhasil ditambahkan.', 0, '2026-01-21 03:34:25', '2026-01-21 03:34:25', 'info', NULL),
(32, NULL, 'ℹ️ pasid', 'pasid', 0, '2026-01-31 18:55:07', '2026-01-31 18:55:07', 'info', NULL),
(36, NULL, 'ℹ️ e', 'tes', 0, '2026-02-01 03:45:39', '2026-02-01 03:45:39', 'info', NULL),
(37, NULL, 'ℹ️ w', 'q', 0, '2026-02-01 03:54:45', '2026-02-01 03:54:45', 'info', NULL),
(38, NULL, '🚨 meldak', 'oialah', 0, '2026-02-01 03:55:19', '2026-02-01 03:55:19', 'danger', NULL),
(39, NULL, 'ℹ️ cara sholat digunung', 'qq', 0, '2026-02-07 02:56:32', '2026-02-07 02:56:32', 'info', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 118, 'auth_token', '0dccf164dbc897e0f453aef21c81da7c10c219ba1d3e9c8f0c9de6561b42ff79', '[\"*\"]', '2026-01-31 19:56:54', NULL, '2026-01-31 19:55:48', '2026-01-31 19:56:54'),
(2, 'App\\Models\\User', 118, 'auth_token', '65057e8e75132a334216430c2eac91a148ea21f66d18cd67aeabab99b6e0d0e6', '[\"*\"]', '2026-02-01 03:38:29', NULL, '2026-01-31 20:25:03', '2026-02-01 03:38:29'),
(5, 'App\\Models\\User', 499, 'auth_token', '5b9a5820da2a256a4f0c14a4cf08ce1d6a9eae2f8529995dac404d436a42fcf6', '[\"*\"]', '2026-02-14 18:11:00', NULL, '2026-02-07 03:46:55', '2026-02-14 18:11:00');

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id_photo` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `jalur_id` bigint(20) DEFAULT NULL,
  `photo_path` varchar(255) NOT NULL,
  `caption` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (`id_photo`, `user_id`, `gunung_id`, `jalur_id`, `photo_path`, `caption`, `status`, `created_at`, `updated_at`) VALUES
(2, 450, 35, NULL, 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=1200&fit=crop', 'Tracknya lumayan menguras tenaga, tapi sebanding dengan viewnya. #Gunung Merbabu', 'approved', '2026-02-06 03:31:24', '2026-02-06 03:46:24'),
(3, 451, 30, NULL, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200&fit=crop', 'Kopi pagi ini terasa lebih nikmat di ketinggian. #Gunung Ciremai', 'approved', '2026-02-06 03:16:24', '2026-02-06 03:46:24'),
(4, 452, 44, NULL, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1200&fit=crop', 'Rindu suasana malam yang sunyi di gunung. #Gunung Binaiya', 'approved', '2026-02-06 03:01:24', '2026-02-06 03:46:24'),
(5, 453, 37, NULL, 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1200&fit=crop', 'Summit attack jam 2 pagi, rasanya luar biasa dingin! #Gunung Ijen', 'approved', '2026-02-06 02:46:24', '2026-02-06 03:46:24'),
(7, 455, 5, NULL, 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=1200&fit=crop', 'Gunung adalah rumah kedua saya. #Gunung Tandikat', 'approved', '2026-02-06 02:16:24', '2026-02-06 03:46:24'),
(9, 457, 24, NULL, 'https://images.unsplash.com/photo-1515408320194-59643816c5b2?w=1200&fit=crop', 'Melihat dunia dari perspektif yang berbeda. #mountainview #Gunung Leuser', 'approved', '2026-02-06 01:46:24', '2026-02-06 03:46:24'),
(10, 458, 23, NULL, 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=1200&fit=crop', 'Summit attack jam 2 pagi, rasanya luar biasa dingin! #Puncak Jaya (Carstensz Pyramid)', 'approved', '2026-02-06 01:31:24', '2026-02-06 03:46:24'),
(11, 459, 30, NULL, 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=1200&fit=crop', 'Istirahat sejenak sambil menikmati bekal di pos 4. #Gunung Ciremai', 'approved', '2026-02-06 01:16:24', '2026-02-06 03:46:24'),
(12, 460, 14, NULL, 'https://images.unsplash.com/photo-1516738901171-8eb4fc13bd20?w=1200&fit=crop', 'Menembus hutan hujan tropis yang lebat. #Gunung Kerinci', 'approved', '2026-02-06 01:01:24', '2026-02-06 03:46:24'),
(13, 461, 41, NULL, 'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?w=1200&fit=crop', 'Persiapan mendaki gunung minggu depan. Ada yang mau ikut? #Gunung Batur', 'approved', '2026-02-06 00:46:24', '2026-02-06 03:46:24'),
(14, 462, 42, NULL, 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=1200&fit=crop', 'Semoga bisa mampir ke sini lagi tahun depan. #Gunung Tambora', 'approved', '2026-02-06 00:31:24', '2026-02-06 03:46:24'),
(15, 463, 23, NULL, 'https://images.unsplash.com/photo-1544198365-f5d60b6d8190?w=1200&fit=crop', 'Istirahat sejenak sambil menikmati bekal di pos 4. #Puncak Jaya (Carstensz Pyramid)', 'approved', '2026-02-06 00:16:24', '2026-02-06 03:46:24'),
(16, 464, 33, NULL, 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200&fit=crop', 'Semoga bisa mampir ke sini lagi tahun depan. #Gunung Sumbing', 'approved', '2026-02-06 00:01:24', '2026-02-06 03:46:24'),
(17, 465, 35, NULL, 'https://images.unsplash.com/photo-1414016642750-7fdd78dc33d9?w=1200&fit=crop', 'Melihat dunia dari perspektif yang berbeda. #mountainview #Gunung Merbabu', 'approved', '2026-02-05 23:46:24', '2026-02-06 03:46:24'),
(18, 466, 43, NULL, 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1200&fit=crop', 'Persiapan mendaki gunung minggu depan. Ada yang mau ikut? #Gunung Latimojong (Rante Mario)', 'approved', '2026-02-05 23:31:24', '2026-02-06 03:46:24'),
(19, 467, 20, NULL, 'https://images.unsplash.com/photo-1502657877623-f66bf489d236?w=1200&fit=crop', 'Menikmati matahari terbit di atas awan. #blessed #Gunung Semeru', 'approved', '2026-02-05 23:16:24', '2026-02-06 03:46:24'),
(20, 468, 37, NULL, 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?w=1200&fit=crop', 'Melihat dunia dari perspektif yang berbeda. #mountainview #Gunung Ijen', 'approved', '2026-02-05 23:01:24', '2026-02-06 03:46:24'),
(21, 469, 28, NULL, 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=1200&fit=crop', 'Melihat dunia dari perspektif yang berbeda. #mountainview #Gunung Papandayan', 'approved', '2026-02-05 22:46:24', '2026-02-06 03:46:24'),
(23, 471, 26, NULL, 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=1200&fit=crop', 'Menikmati matahari terbit di atas awan. #blessed #Gunung Gede', 'approved', '2026-02-05 22:16:24', '2026-02-06 03:46:24'),
(25, 473, 17, NULL, 'https://images.unsplash.com/photo-1447752875215-b2761acb3c5d?w=1200&fit=crop', 'Kopi pagi ini terasa lebih nikmat di ketinggian. #Gunung Bromo', 'approved', '2026-02-05 21:46:24', '2026-02-06 03:46:24'),
(26, 474, 17, NULL, 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=1200&fit=crop', 'Semoga bisa mampir ke sini lagi tahun depan. #Gunung Bromo', 'approved', '2026-02-05 21:31:24', '2026-02-06 03:46:24'),
(27, 475, 25, NULL, 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1200&fit=crop', 'Menembus hutan hujan tropis yang lebat. #Gunung Sinabung', 'approved', '2026-02-05 21:16:24', '2026-02-06 03:46:24'),
(28, 476, 25, NULL, 'https://images.unsplash.com/photo-1475924156734-496f6cac6ec1?w=1200&fit=crop', 'Menikmati matahari terbit di atas awan. #blessed #Gunung Sinabung', 'approved', '2026-02-05 21:01:24', '2026-02-06 03:46:24'),
(31, 479, 30, NULL, 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?w=1200&fit=crop', 'Gunung adalah rumah kedua saya. #Gunung Ciremai', 'approved', '2026-02-05 20:16:24', '2026-02-06 03:46:24'),
(35, 483, 27, NULL, 'https://images.unsplash.com/photo-1526772662000-3f88f10405ff?w=1200&fit=crop', 'Istirahat sejenak sambil menikmati bekal di pos 4. #Gunung Pangrango', 'approved', '2026-02-05 19:16:24', '2026-02-06 03:46:24'),
(41, 489, 44, NULL, 'https://images.unsplash.com/photo-1505144808419-1957a94ca61e?w=1200&fit=crop', 'Persiapan mendaki gunung minggu depan. Ada yang mau ikut? #Gunung Binaiya', 'approved', '2026-02-05 17:46:24', '2026-02-06 03:46:24'),
(42, 490, 35, NULL, 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1200&fit=crop', 'Keindahan alam Indonesia yang tak ada habisnya. #Gunung Merbabu', 'approved', '2026-02-05 17:31:24', '2026-02-06 03:46:24'),
(43, 491, 25, NULL, 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200&fit=crop', 'Terima kasih alam untuk ketenangan ini. #Gunung Sinabung', 'approved', '2026-02-05 17:16:24', '2026-02-06 03:46:24'),
(46, 494, 30, NULL, 'https://images.unsplash.com/photo-1494500764479-0c8f2919a3d8?w=1200&fit=crop', 'Jangan ambil apapun kecuali foto, jangan tinggalkan apapun kecuali jejak. #Gunung Ciremai', 'approved', '2026-02-05 16:31:24', '2026-02-06 03:46:24'),
(47, 495, 31, NULL, 'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=1200&fit=crop', 'Semoga bisa mampir ke sini lagi tahun depan. #Gunung Salak', 'approved', '2026-02-05 16:16:24', '2026-02-06 03:46:24'),
(48, 496, 35, NULL, 'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?w=1200&fit=crop', 'Tenda kebanggaan di tengah sabana luas. #Gunung Merbabu', 'approved', '2026-02-05 16:01:24', '2026-02-06 03:46:24'),
(49, 497, 29, NULL, 'https://images.unsplash.com/photo-1534067783941-51c9c23ecefd?w=1200&fit=crop', 'Menembus hutan hujan tropis yang lebat. #Gunung Cikuray', 'approved', '2026-02-05 15:46:24', '2026-02-06 03:46:24');

-- --------------------------------------------------------

--
-- Table structure for table `photo_comments`
--

CREATE TABLE `photo_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo_id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `photo_comments`
--

INSERT INTO `photo_comments` (`id`, `photo_id`, `user_id`, `comment`, `created_at`, `updated_at`) VALUES
(2, 2, 118, 'oi mantap mah', '2026-02-07 00:17:02', '2026-02-07 00:17:02');

-- --------------------------------------------------------

--
-- Table structure for table `photo_likes`
--

CREATE TABLE `photo_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `photo_likes`
--

INSERT INTO `photo_likes` (`id`, `photo_id`, `user_id`, `created_at`, `updated_at`) VALUES
(2, 1, 118, '2026-02-06 17:14:15', '2026-02-06 17:14:15');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gunung_id` bigint(20) NOT NULL,
  `jalur_id` bigint(20) DEFAULT NULL,
  `rating` tinyint(1) NOT NULL CHECK (`rating` between 1 and 5),
  `judul` varchar(255) DEFAULT NULL,
  `review` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tanggal_pendakian` date DEFAULT NULL,
  `helpful_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `gunung_id`, `jalur_id`, `rating`, `judul`, `review`, `foto`, `tanggal_pendakian`, `helpful_count`, `created_at`, `updated_at`) VALUES
(4209, 462, 1, NULL, 4, 'Pengalaman di Gunung Merapi', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-08', 32, '2026-02-04 03:46:21', '2026-02-06 03:46:21'),
(4210, 451, 1, NULL, 5, 'Pengalaman di Gunung Merapi', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-08-21', 26, '2026-01-07 03:46:21', '2026-02-06 03:46:21'),
(4211, 486, 1, NULL, 4, 'Pengalaman di Gunung Merapi', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-08-17', 20, '2026-01-26 03:46:21', '2026-02-06 03:46:21'),
(4212, 468, 1, NULL, 4, 'Pengalaman di Gunung Merapi', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-09-06', 6, '2026-01-31 03:46:21', '2026-02-06 03:46:21'),
(4213, 470, 1, NULL, 5, 'Pengalaman di Gunung Merapi', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-08-25', 48, '2026-01-12 03:46:21', '2026-02-06 03:46:21'),
(4214, 462, 1, NULL, 4, 'Pengalaman di Gunung Merapi', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-30', 16, '2026-01-27 03:46:21', '2026-02-06 03:46:21'),
(4215, 464, 1, NULL, 4, 'Pengalaman di Gunung Merapi', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-17', 20, '2026-01-07 03:46:21', '2026-02-06 03:46:21'),
(4216, 483, 1, NULL, 5, 'Pengalaman di Gunung Merapi', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2026-01-11', 38, '2026-02-04 03:46:21', '2026-02-06 03:46:21'),
(4217, 474, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-25', 7, '2026-01-23 03:46:21', '2026-02-06 03:46:21'),
(4218, 477, 2, NULL, 4, 'Pengalaman di Gunung Rinjani', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-09', 3, '2026-01-25 03:46:21', '2026-02-06 03:46:21'),
(4219, 492, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-26', 50, '2026-01-13 03:46:21', '2026-02-06 03:46:21'),
(4220, 466, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-01', 31, '2026-01-17 03:46:21', '2026-02-06 03:46:21'),
(4221, 449, 2, NULL, 4, 'Pengalaman di Gunung Rinjani', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-09-11', 2, '2026-02-05 03:46:21', '2026-02-06 03:46:21'),
(4222, 476, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-30', 50, '2026-01-10 03:46:21', '2026-02-06 03:46:21'),
(4223, 457, 2, NULL, 4, 'Pengalaman di Gunung Rinjani', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-10-19', 8, '2026-01-31 03:46:21', '2026-02-06 03:46:21'),
(4224, 498, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-12-13', 0, '2026-01-31 03:46:21', '2026-02-06 03:46:21'),
(4225, 470, 2, NULL, 5, 'Pengalaman di Gunung Rinjani', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-19', 17, '2026-01-07 03:46:21', '2026-02-06 03:46:21'),
(4226, 450, 2, NULL, 4, 'Pengalaman di Gunung Rinjani', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-08-24', 27, '2026-01-09 03:46:21', '2026-02-06 03:46:21'),
(4227, 458, 3, NULL, 4, 'Pengalaman di gunung Sago', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-12', 47, '2026-01-13 03:46:21', '2026-02-06 03:46:21'),
(4228, 489, 3, NULL, 5, 'Pengalaman di gunung Sago', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-09-23', 9, '2026-02-04 03:46:21', '2026-02-06 03:46:21'),
(4229, 466, 3, NULL, 5, 'Pengalaman di gunung Sago', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-02-01', 41, '2026-02-05 03:46:21', '2026-02-06 03:46:21'),
(4230, 458, 3, NULL, 5, 'Pengalaman di gunung Sago', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-09-21', 44, '2026-01-20 03:46:21', '2026-02-06 03:46:21'),
(4231, 480, 3, NULL, 4, 'Pengalaman di gunung Sago', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-09-13', 48, '2026-01-08 03:46:21', '2026-02-06 03:46:21'),
(4232, 454, 3, NULL, 5, 'Pengalaman di gunung Sago', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-13', 37, '2026-01-25 03:46:21', '2026-02-06 03:46:21'),
(4233, 468, 3, NULL, 5, 'Pengalaman di gunung Sago', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-11', 8, '2026-01-25 03:46:21', '2026-02-06 03:46:21'),
(4234, 449, 3, NULL, 4, 'Pengalaman di gunung Sago', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-24', 28, '2026-01-22 03:46:21', '2026-02-06 03:46:21'),
(4235, 464, 3, NULL, 5, 'Pengalaman di gunung Sago', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-08-11', 28, '2026-01-18 03:46:21', '2026-02-06 03:46:21'),
(4236, 495, 3, NULL, 4, 'Pengalaman di gunung Sago', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-26', 9, '2026-01-31 03:46:21', '2026-02-06 03:46:21'),
(4237, 463, 4, NULL, 5, 'Pengalaman di gunung Singgalang', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-11', 0, '2026-02-02 03:46:21', '2026-02-06 03:46:21'),
(4238, 484, 4, NULL, 5, 'Pengalaman di gunung Singgalang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-12-26', 16, '2026-01-27 03:46:21', '2026-02-06 03:46:21'),
(4239, 471, 4, NULL, 4, 'Pengalaman di gunung Singgalang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-22', 16, '2026-01-07 03:46:21', '2026-02-06 03:46:21'),
(4240, 496, 4, NULL, 4, 'Pengalaman di gunung Singgalang', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-10', 40, '2026-01-23 03:46:21', '2026-02-06 03:46:21'),
(4241, 473, 4, NULL, 4, 'Pengalaman di gunung Singgalang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-02-04', 9, '2026-01-10 03:46:21', '2026-02-06 03:46:21'),
(4242, 476, 4, NULL, 5, 'Pengalaman di gunung Singgalang', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-08-13', 41, '2026-01-13 03:46:21', '2026-02-06 03:46:21'),
(4243, 494, 4, NULL, 4, 'Pengalaman di gunung Singgalang', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-10-31', 29, '2026-02-03 03:46:21', '2026-02-06 03:46:21'),
(4244, 492, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-01', 44, '2026-01-21 03:46:21', '2026-02-06 03:46:21'),
(4245, 456, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-29', 38, '2026-01-08 03:46:21', '2026-02-06 03:46:21'),
(4246, 493, 5, NULL, 5, 'Pengalaman di Gunung Tandikat', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-08-12', 7, '2026-01-22 03:46:21', '2026-02-06 03:46:21'),
(4247, 452, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-11-06', 10, '2026-01-12 03:46:21', '2026-02-06 03:46:21'),
(4248, 493, 5, NULL, 5, 'Pengalaman di Gunung Tandikat', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-08-11', 23, '2026-02-04 03:46:21', '2026-02-06 03:46:21'),
(4249, 485, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-28', 32, '2026-01-29 03:46:21', '2026-02-06 03:46:21'),
(4250, 465, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-01', 10, '2026-01-10 03:46:21', '2026-02-06 03:46:21'),
(4251, 498, 5, NULL, 4, 'Pengalaman di Gunung Tandikat', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-12-10', 1, '2026-01-30 03:46:21', '2026-02-06 03:46:21'),
(4252, 461, 5, NULL, 5, 'Pengalaman di Gunung Tandikat', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-29', 49, '2026-01-14 03:46:21', '2026-02-06 03:46:21'),
(4253, 471, 5, NULL, 5, 'Pengalaman di Gunung Tandikat', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-08-28', 3, '2026-01-13 03:46:21', '2026-02-06 03:46:21'),
(4254, 477, 6, NULL, 5, 'Pengalaman di Gunung Talamau', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-02', 45, '2026-02-01 03:46:21', '2026-02-06 03:46:21'),
(4255, 483, 6, NULL, 5, 'Pengalaman di Gunung Talamau', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-18', 3, '2026-01-17 03:46:21', '2026-02-06 03:46:21'),
(4256, 451, 6, NULL, 5, 'Pengalaman di Gunung Talamau', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-09-23', 36, '2026-01-23 03:46:21', '2026-02-06 03:46:21'),
(4257, 473, 6, NULL, 5, 'Pengalaman di Gunung Talamau', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-12-05', 11, '2026-01-18 03:46:21', '2026-02-06 03:46:21'),
(4258, 472, 6, NULL, 5, 'Pengalaman di Gunung Talamau', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-10-08', 45, '2026-01-27 03:46:21', '2026-02-06 03:46:21'),
(4259, 496, 6, NULL, 4, 'Pengalaman di Gunung Talamau', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-02-05', 35, '2026-01-08 03:46:21', '2026-02-06 03:46:21'),
(4260, 453, 7, NULL, 5, 'Pengalaman di gunung talang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-10-30', 13, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4261, 456, 7, NULL, 4, 'Pengalaman di gunung talang', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-09-19', 42, '2026-01-17 03:46:22', '2026-02-06 03:46:22'),
(4262, 492, 7, NULL, 4, 'Pengalaman di gunung talang', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-01-18', 33, '2026-01-07 03:46:22', '2026-02-06 03:46:22'),
(4263, 496, 7, NULL, 4, 'Pengalaman di gunung talang', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-08-17', 26, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4264, 480, 7, NULL, 5, 'Pengalaman di gunung talang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-10-23', 9, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4265, 462, 7, NULL, 4, 'Pengalaman di gunung talang', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-30', 14, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4266, 467, 7, NULL, 5, 'Pengalaman di gunung talang', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-27', 10, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4267, 495, 7, NULL, 5, 'Pengalaman di gunung talang', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-01', 0, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4268, 490, 7, NULL, 4, 'Pengalaman di gunung talang', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-09-27', 46, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4269, 485, 7, NULL, 5, 'Pengalaman di gunung talang', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-09', 44, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4270, 453, 11, NULL, 5, 'Pengalaman di Gunung Dempo', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-02-04', 7, '2026-01-07 03:46:22', '2026-02-06 03:46:22'),
(4271, 482, 11, NULL, 5, 'Pengalaman di Gunung Dempo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-13', 25, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4272, 458, 11, NULL, 4, 'Pengalaman di Gunung Dempo', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-08', 48, '2026-01-07 03:46:22', '2026-02-06 03:46:22'),
(4273, 496, 11, NULL, 4, 'Pengalaman di Gunung Dempo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-12-14', 25, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4274, 460, 11, NULL, 4, 'Pengalaman di Gunung Dempo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-08-10', 4, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4275, 497, 11, NULL, 5, 'Pengalaman di Gunung Dempo', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-12', 6, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4276, 471, 11, NULL, 5, 'Pengalaman di Gunung Dempo', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-08-26', 0, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4277, 492, 11, NULL, 5, 'Pengalaman di Gunung Dempo', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-21', 33, '2026-01-21 03:46:22', '2026-02-06 03:46:22'),
(4278, 494, 14, NULL, 4, 'Pengalaman di Gunung Kerinci', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-20', 11, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4279, 497, 14, NULL, 5, 'Pengalaman di Gunung Kerinci', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-12-30', 1, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4280, 453, 14, NULL, 5, 'Pengalaman di Gunung Kerinci', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-11-19', 11, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4281, 464, 14, NULL, 5, 'Pengalaman di Gunung Kerinci', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2026-01-23', 42, '2026-01-27 03:46:22', '2026-02-06 17:02:38'),
(4282, 453, 14, NULL, 5, 'Pengalaman di Gunung Kerinci', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-09-18', 42, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4283, 466, 14, NULL, 5, 'Pengalaman di Gunung Kerinci', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-08', 3, '2026-02-01 03:46:22', '2026-02-06 03:46:22'),
(4284, 469, 16, NULL, 4, 'Pengalaman di Gunung Masurai', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-30', 23, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4285, 480, 16, NULL, 5, 'Pengalaman di Gunung Masurai', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-23', 2, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4286, 494, 16, NULL, 5, 'Pengalaman di Gunung Masurai', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-08-18', 19, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4287, 449, 16, NULL, 4, 'Pengalaman di Gunung Masurai', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-28', 27, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4288, 488, 16, NULL, 4, 'Pengalaman di Gunung Masurai', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-11-30', 23, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4289, 480, 16, NULL, 5, 'Pengalaman di Gunung Masurai', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-11-14', 36, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4290, 456, 16, NULL, 4, 'Pengalaman di Gunung Masurai', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-25', 38, '2026-01-21 03:46:22', '2026-02-06 03:46:22'),
(4291, 487, 16, NULL, 4, 'Pengalaman di Gunung Masurai', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-08-24', 26, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4292, 485, 16, NULL, 5, 'Pengalaman di Gunung Masurai', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2026-01-24', 20, '2026-01-17 03:46:22', '2026-02-06 03:46:22'),
(4293, 465, 17, NULL, 4, 'Pengalaman di Gunung Bromo', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-22', 39, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4294, 489, 17, NULL, 5, 'Pengalaman di Gunung Bromo', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2026-01-28', 24, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4295, 467, 17, NULL, 5, 'Pengalaman di Gunung Bromo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-12', 44, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4296, 484, 17, NULL, 5, 'Pengalaman di Gunung Bromo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-02-03', 46, '2026-01-29 03:46:22', '2026-02-06 03:46:22'),
(4297, 492, 17, NULL, 5, 'Pengalaman di Gunung Bromo', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-28', 20, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4298, 450, 19, NULL, 4, 'Pengalaman di Gunung Slamet', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-23', 32, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4299, 459, 19, NULL, 5, 'Pengalaman di Gunung Slamet', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-21', 10, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4300, 492, 19, NULL, 4, 'Pengalaman di Gunung Slamet', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-22', 25, '2026-01-27 03:46:22', '2026-02-06 03:46:22'),
(4301, 469, 19, NULL, 5, 'Pengalaman di Gunung Slamet', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-12-13', 45, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4302, 470, 19, NULL, 4, 'Pengalaman di Gunung Slamet', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-12-02', 30, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4303, 451, 19, NULL, 5, 'Pengalaman di Gunung Slamet', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2026-01-24', 40, '2026-01-15 03:46:22', '2026-02-06 03:46:22'),
(4304, 477, 20, NULL, 4, 'Pengalaman di Gunung Semeru', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-10-16', 6, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4305, 459, 20, NULL, 5, 'Pengalaman di Gunung Semeru', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-12-28', 36, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4306, 477, 20, NULL, 4, 'Pengalaman di Gunung Semeru', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-08-26', 33, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4307, 476, 20, NULL, 5, 'Pengalaman di Gunung Semeru', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-12-17', 19, '2026-02-01 03:46:22', '2026-02-06 03:46:22'),
(4308, 456, 20, NULL, 5, 'Pengalaman di Gunung Semeru', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-08', 26, '2026-01-17 03:46:22', '2026-02-06 03:46:22'),
(4309, 455, 20, NULL, 5, 'Pengalaman di Gunung Semeru', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-07', 43, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4310, 459, 20, NULL, 4, 'Pengalaman di Gunung Semeru', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-30', 35, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4311, 485, 20, NULL, 4, 'Pengalaman di Gunung Semeru', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-09-19', 11, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4312, 470, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-12-24', 11, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4313, 491, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-21', 25, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4314, 493, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-11-02', 30, '2026-02-04 03:46:22', '2026-02-06 03:46:22'),
(4315, 482, 23, NULL, 5, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-12-02', 48, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4316, 484, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-12-11', 48, '2026-01-17 03:46:22', '2026-02-06 03:46:22'),
(4317, 498, 23, NULL, 5, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-09-08', 50, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4318, 476, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-02-02', 48, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4319, 492, 23, NULL, 4, 'Pengalaman di Puncak Jaya (Carstensz Pyramid)', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-08-21', 7, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4320, 459, 24, NULL, 4, 'Pengalaman di Gunung Leuser', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-02', 30, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4321, 452, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-06', 19, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4322, 476, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-22', 12, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4323, 468, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-12-08', 36, '2026-02-02 03:46:22', '2026-02-06 03:46:22'),
(4324, 463, 24, NULL, 4, 'Pengalaman di Gunung Leuser', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-11-08', 7, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4325, 453, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-11', 10, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4326, 456, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-11-06', 7, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4327, 466, 24, NULL, 4, 'Pengalaman di Gunung Leuser', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-09-10', 11, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4328, 467, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-27', 9, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4329, 492, 24, NULL, 5, 'Pengalaman di Gunung Leuser', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-03', 3, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4330, 464, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-21', 41, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4331, 466, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-08-21', 27, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4332, 476, 25, NULL, 4, 'Pengalaman di Gunung Sinabung', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-09-14', 22, '2026-01-19 03:46:22', '2026-02-06 03:46:22'),
(4333, 460, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-01-06', 34, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4334, 471, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-15', 3, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4335, 487, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-17', 18, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4336, 470, 25, NULL, 4, 'Pengalaman di Gunung Sinabung', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2026-01-11', 4, '2026-01-15 03:46:22', '2026-02-06 03:46:22'),
(4337, 463, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-08-17', 7, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4338, 471, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-18', 21, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4339, 485, 25, NULL, 5, 'Pengalaman di Gunung Sinabung', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-11-01', 12, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4340, 490, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-05', 34, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4341, 498, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-01-10', 17, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4342, 450, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-10-16', 24, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4343, 462, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-26', 49, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4344, 475, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2026-01-27', 38, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4345, 475, 26, NULL, 5, 'Pengalaman di Gunung Gede', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-25', 41, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4346, 462, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-18', 24, '2026-01-15 03:46:22', '2026-02-06 03:46:22'),
(4347, 486, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-11-04', 31, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4348, 455, 26, NULL, 4, 'Pengalaman di Gunung Gede', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-07', 25, '2026-01-27 03:46:22', '2026-02-06 03:46:22'),
(4349, 480, 27, NULL, 5, 'Pengalaman di Gunung Pangrango', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-08-24', 14, '2026-01-21 03:46:22', '2026-02-06 03:46:22'),
(4350, 490, 27, NULL, 4, 'Pengalaman di Gunung Pangrango', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-10-16', 34, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4351, 465, 27, NULL, 5, 'Pengalaman di Gunung Pangrango', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-09', 8, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4352, 473, 27, NULL, 4, 'Pengalaman di Gunung Pangrango', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-07', 38, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4353, 469, 27, NULL, 4, 'Pengalaman di Gunung Pangrango', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-15', 10, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4354, 489, 27, NULL, 4, 'Pengalaman di Gunung Pangrango', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-12-03', 6, '2026-01-13 03:46:22', '2026-02-06 03:46:22'),
(4355, 479, 28, NULL, 4, 'Pengalaman di Gunung Papandayan', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-01-08', 7, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4356, 470, 28, NULL, 4, 'Pengalaman di Gunung Papandayan', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-11', 42, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4357, 482, 28, NULL, 5, 'Pengalaman di Gunung Papandayan', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2026-01-14', 0, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4358, 487, 28, NULL, 4, 'Pengalaman di Gunung Papandayan', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-12', 40, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4359, 468, 28, NULL, 5, 'Pengalaman di Gunung Papandayan', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2026-01-19', 2, '2026-01-25 03:46:22', '2026-02-06 03:46:22'),
(4360, 479, 28, NULL, 4, 'Pengalaman di Gunung Papandayan', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-19', 12, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4361, 481, 28, NULL, 5, 'Pengalaman di Gunung Papandayan', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-11', 6, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4362, 485, 29, NULL, 5, 'Pengalaman di Gunung Cikuray', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-25', 20, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4363, 477, 29, NULL, 4, 'Pengalaman di Gunung Cikuray', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-31', 7, '2026-02-02 03:46:22', '2026-02-06 03:46:22'),
(4364, 485, 29, NULL, 5, 'Pengalaman di Gunung Cikuray', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-09-28', 39, '2026-01-13 03:46:22', '2026-02-06 03:46:22'),
(4365, 454, 29, NULL, 4, 'Pengalaman di Gunung Cikuray', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-09-06', 41, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4366, 481, 29, NULL, 5, 'Pengalaman di Gunung Cikuray', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-08-14', 21, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4367, 462, 29, NULL, 4, 'Pengalaman di Gunung Cikuray', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-05', 32, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4368, 458, 29, NULL, 4, 'Pengalaman di Gunung Cikuray', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-09-01', 2, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4369, 476, 29, NULL, 4, 'Pengalaman di Gunung Cikuray', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-26', 40, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4370, 475, 29, NULL, 5, 'Pengalaman di Gunung Cikuray', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-29', 11, '2026-01-07 03:46:22', '2026-02-06 03:46:22'),
(4371, 474, 29, NULL, 5, 'Pengalaman di Gunung Cikuray', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-04', 32, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4372, 471, 30, NULL, 5, 'Pengalaman di Gunung Ciremai', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-02', 14, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4373, 473, 30, NULL, 4, 'Pengalaman di Gunung Ciremai', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-28', 45, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4374, 461, 30, NULL, 4, 'Pengalaman di Gunung Ciremai', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2026-01-05', 24, '2026-01-17 03:46:22', '2026-02-06 03:46:22'),
(4375, 492, 30, NULL, 5, 'Pengalaman di Gunung Ciremai', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-23', 8, '2026-01-07 03:46:22', '2026-02-06 03:46:22'),
(4376, 486, 30, NULL, 4, 'Pengalaman di Gunung Ciremai', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-29', 20, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4377, 494, 31, NULL, 4, 'Pengalaman di Gunung Salak', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-08-16', 6, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4378, 483, 31, NULL, 4, 'Pengalaman di Gunung Salak', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-17', 10, '2026-01-21 03:46:22', '2026-02-06 03:46:22'),
(4379, 475, 31, NULL, 4, 'Pengalaman di Gunung Salak', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2026-01-04', 49, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4380, 469, 31, NULL, 4, 'Pengalaman di Gunung Salak', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2026-01-06', 14, '2026-02-04 03:46:22', '2026-02-06 03:46:22'),
(4381, 450, 31, NULL, 5, 'Pengalaman di Gunung Salak', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-11-07', 18, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4382, 489, 31, NULL, 4, 'Pengalaman di Gunung Salak', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-25', 35, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4383, 497, 31, NULL, 5, 'Pengalaman di Gunung Salak', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-04', 6, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4384, 494, 31, NULL, 5, 'Pengalaman di Gunung Salak', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-13', 1, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4385, 472, 32, NULL, 4, 'Pengalaman di Gunung Sindoro', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-11-13', 3, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4386, 475, 32, NULL, 5, 'Pengalaman di Gunung Sindoro', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-27', 20, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4387, 467, 32, NULL, 4, 'Pengalaman di Gunung Sindoro', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-22', 26, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4388, 478, 32, NULL, 4, 'Pengalaman di Gunung Sindoro', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-24', 14, '2026-02-04 03:46:22', '2026-02-06 03:46:22'),
(4389, 481, 32, NULL, 4, 'Pengalaman di Gunung Sindoro', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-09-20', 19, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4390, 496, 33, NULL, 4, 'Pengalaman di Gunung Sumbing', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-04', 23, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4391, 487, 33, NULL, 4, 'Pengalaman di Gunung Sumbing', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-10', 30, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4392, 477, 33, NULL, 5, 'Pengalaman di Gunung Sumbing', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-01-03', 18, '2026-01-30 03:46:22', '2026-02-06 03:46:22'),
(4393, 478, 33, NULL, 5, 'Pengalaman di Gunung Sumbing', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-18', 14, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4394, 477, 33, NULL, 5, 'Pengalaman di Gunung Sumbing', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-08-18', 43, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4395, 495, 33, NULL, 5, 'Pengalaman di Gunung Sumbing', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-12-02', 41, '2026-01-13 03:46:22', '2026-02-06 03:46:22'),
(4396, 488, 33, NULL, 4, 'Pengalaman di Gunung Sumbing', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-04', 7, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4397, 455, 33, NULL, 4, 'Pengalaman di Gunung Sumbing', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-30', 12, '2026-01-21 03:46:22', '2026-02-06 03:46:22'),
(4398, 490, 33, NULL, 4, 'Pengalaman di Gunung Sumbing', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-14', 49, '2026-01-31 03:46:22', '2026-02-06 03:46:22'),
(4399, 480, 34, NULL, 5, 'Pengalaman di Gunung Lawu', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-07', 40, '2026-01-15 03:46:22', '2026-02-06 03:46:22'),
(4400, 453, 34, NULL, 4, 'Pengalaman di Gunung Lawu', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-11-10', 18, '2026-01-18 03:46:22', '2026-02-06 03:46:22'),
(4401, 454, 34, NULL, 4, 'Pengalaman di Gunung Lawu', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-16', 45, '2026-01-16 03:46:22', '2026-02-06 03:46:22'),
(4402, 493, 34, NULL, 5, 'Pengalaman di Gunung Lawu', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-21', 7, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4403, 498, 34, NULL, 4, 'Pengalaman di Gunung Lawu', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-12-05', 3, '2026-01-27 03:46:22', '2026-02-06 03:46:22'),
(4404, 453, 34, NULL, 5, 'Pengalaman di Gunung Lawu', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2026-01-15', 50, '2026-01-29 03:46:22', '2026-02-06 03:46:22'),
(4405, 492, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-09-10', 20, '2026-01-08 03:46:22', '2026-02-06 03:46:22'),
(4406, 473, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-12-21', 20, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4407, 473, 35, NULL, 4, 'Pengalaman di Gunung Merbabu', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-12-26', 25, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4408, 477, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-11-24', 49, '2026-01-13 03:46:22', '2026-02-06 03:46:22'),
(4409, 473, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-26', 0, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4410, 468, 35, NULL, 4, 'Pengalaman di Gunung Merbabu', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-04', 50, '2026-02-03 03:46:22', '2026-02-06 03:46:22'),
(4411, 492, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-09-18', 29, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4412, 453, 35, NULL, 5, 'Pengalaman di Gunung Merbabu', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-11-27', 32, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4413, 469, 35, NULL, 4, 'Pengalaman di Gunung Merbabu', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-09', 48, '2026-01-15 03:46:22', '2026-02-06 03:46:22'),
(4414, 478, 35, NULL, 4, 'Pengalaman di Gunung Merbabu', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-09-23', 22, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4415, 451, 36, NULL, 5, 'Pengalaman di Gunung Raung', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-24', 13, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4416, 455, 36, NULL, 5, 'Pengalaman di Gunung Raung', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-12-15', 9, '2026-01-10 03:46:22', '2026-02-06 03:46:22'),
(4417, 450, 36, NULL, 4, 'Pengalaman di Gunung Raung', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-12-25', 15, '2026-01-23 03:46:22', '2026-02-06 03:46:22'),
(4418, 464, 36, NULL, 4, 'Pengalaman di Gunung Raung', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-09', 36, '2026-01-24 03:46:22', '2026-02-06 03:46:22'),
(4419, 475, 36, NULL, 5, 'Pengalaman di Gunung Raung', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-31', 35, '2026-02-02 03:46:22', '2026-02-06 03:46:22'),
(4420, 465, 37, NULL, 5, 'Pengalaman di Gunung Ijen', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-08-12', 36, '2026-01-14 03:46:22', '2026-02-06 03:46:22'),
(4421, 466, 37, NULL, 5, 'Pengalaman di Gunung Ijen', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-10-31', 13, '2026-01-19 03:46:22', '2026-02-06 03:46:22'),
(4422, 450, 37, NULL, 4, 'Pengalaman di Gunung Ijen', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-31', 49, '2026-01-29 03:46:22', '2026-02-06 03:46:22'),
(4423, 469, 37, NULL, 4, 'Pengalaman di Gunung Ijen', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-09-22', 4, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4424, 487, 37, NULL, 4, 'Pengalaman di Gunung Ijen', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-22', 10, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4425, 473, 37, NULL, 5, 'Pengalaman di Gunung Ijen', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-10-08', 39, '2026-01-12 03:46:22', '2026-02-06 03:46:22'),
(4426, 496, 37, NULL, 5, 'Pengalaman di Gunung Ijen', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-01-31', 8, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4427, 476, 37, NULL, 4, 'Pengalaman di Gunung Ijen', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2026-01-30', 30, '2026-01-13 03:46:22', '2026-02-06 03:46:22'),
(4428, 475, 38, NULL, 4, 'Pengalaman di Gunung Arjuno', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-10-15', 24, '2026-01-26 03:46:22', '2026-02-06 03:46:22'),
(4429, 466, 38, NULL, 4, 'Pengalaman di Gunung Arjuno', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-06', 17, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4430, 470, 38, NULL, 5, 'Pengalaman di Gunung Arjuno', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-11-28', 47, '2026-02-05 03:46:22', '2026-02-06 03:46:22'),
(4431, 469, 38, NULL, 5, 'Pengalaman di Gunung Arjuno', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-11-28', 42, '2026-01-20 03:46:22', '2026-02-06 03:46:22'),
(4432, 450, 38, NULL, 4, 'Pengalaman di Gunung Arjuno', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2026-01-26', 26, '2026-01-09 03:46:22', '2026-02-06 03:46:22'),
(4433, 485, 38, NULL, 5, 'Pengalaman di Gunung Arjuno', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-10-05', 17, '2026-01-22 03:46:22', '2026-02-06 03:46:22'),
(4434, 459, 38, NULL, 5, 'Pengalaman di Gunung Arjuno', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-11-24', 33, '2026-01-28 03:46:22', '2026-02-06 03:46:22'),
(4435, 450, 38, NULL, 5, 'Pengalaman di Gunung Arjuno', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-09-21', 41, '2026-01-11 03:46:22', '2026-02-06 03:46:22'),
(4436, 478, 38, NULL, 4, 'Pengalaman di Gunung Arjuno', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-06', 18, '2026-01-20 03:46:23', '2026-02-06 03:46:23'),
(4437, 479, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-09-06', 47, '2026-02-03 03:46:23', '2026-02-06 03:46:23'),
(4438, 466, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-08-10', 5, '2026-01-31 03:46:23', '2026-02-06 03:46:23'),
(4439, 460, 39, NULL, 5, 'Pengalaman di Gunung Welirang', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-12-20', 3, '2026-02-01 03:46:23', '2026-02-06 03:46:23'),
(4440, 459, 39, NULL, 5, 'Pengalaman di Gunung Welirang', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2025-10-22', 49, '2026-01-20 03:46:23', '2026-02-06 03:46:23'),
(4441, 451, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'Puas banget, manajemen pendakiannya profesional.', NULL, '2026-01-09', 46, '2026-01-31 03:46:23', '2026-02-06 03:46:23'),
(4442, 486, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2026-01-28', 4, '2026-01-17 03:46:23', '2026-02-06 03:46:23'),
(4443, 495, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-26', 2, '2026-01-20 03:46:23', '2026-02-06 03:46:23'),
(4444, 462, 39, NULL, 5, 'Pengalaman di Gunung Welirang', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-05', 46, '2026-01-27 03:46:23', '2026-02-06 03:46:23'),
(4445, 495, 39, NULL, 4, 'Pengalaman di Gunung Welirang', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-09-22', 30, '2026-02-02 03:46:23', '2026-02-06 03:46:23'),
(4446, 462, 40, NULL, 4, 'Pengalaman di Gunung Agung', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-09-18', 4, '2026-01-27 03:46:23', '2026-02-06 03:46:23'),
(4447, 453, 40, NULL, 5, 'Pengalaman di Gunung Agung', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-11-28', 19, '2026-01-13 03:46:23', '2026-02-06 03:46:23'),
(4448, 464, 40, NULL, 4, 'Pengalaman di Gunung Agung', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-10-07', 16, '2026-01-21 03:46:23', '2026-02-06 03:46:23'),
(4449, 488, 40, NULL, 5, 'Pengalaman di Gunung Agung', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2026-01-19', 17, '2026-01-16 03:46:23', '2026-02-06 03:46:23'),
(4450, 473, 40, NULL, 5, 'Pengalaman di Gunung Agung', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-08-20', 23, '2026-01-12 03:46:23', '2026-02-06 03:46:23'),
(4451, 465, 40, NULL, 5, 'Pengalaman di Gunung Agung', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-11-03', 27, '2026-01-30 03:46:23', '2026-02-06 03:46:23'),
(4452, 485, 40, NULL, 4, 'Pengalaman di Gunung Agung', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2026-01-08', 6, '2026-01-13 03:46:23', '2026-02-06 03:46:23'),
(4453, 460, 40, NULL, 5, 'Pengalaman di Gunung Agung', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-08-31', 45, '2026-01-19 03:46:23', '2026-02-06 03:46:23'),
(4454, 484, 41, NULL, 5, 'Pengalaman di Gunung Batur', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-14', 45, '2026-01-10 03:46:23', '2026-02-06 03:46:23'),
(4455, 473, 41, NULL, 5, 'Pengalaman di Gunung Batur', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-11-12', 49, '2026-02-03 03:46:23', '2026-02-06 03:46:23'),
(4456, 461, 41, NULL, 5, 'Pengalaman di Gunung Batur', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2026-01-07', 23, '2026-01-15 03:46:23', '2026-02-06 03:46:23'),
(4457, 487, 41, NULL, 4, 'Pengalaman di Gunung Batur', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-19', 12, '2026-01-21 03:46:23', '2026-02-06 03:46:23'),
(4458, 496, 41, NULL, 4, 'Pengalaman di Gunung Batur', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2026-02-01', 17, '2026-01-24 03:46:23', '2026-02-06 03:46:23'),
(4459, 470, 42, NULL, 4, 'Pengalaman di Gunung Tambora', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-29', 15, '2026-01-18 03:46:23', '2026-02-06 03:46:23'),
(4460, 456, 42, NULL, 5, 'Pengalaman di Gunung Tambora', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-10', 16, '2026-01-23 03:46:23', '2026-02-06 03:46:23'),
(4461, 457, 42, NULL, 5, 'Pengalaman di Gunung Tambora', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-31', 18, '2026-01-10 03:46:23', '2026-02-06 03:46:23'),
(4462, 468, 42, NULL, 5, 'Pengalaman di Gunung Tambora', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-10-18', 18, '2026-01-09 03:46:23', '2026-02-06 03:46:23'),
(4463, 479, 42, NULL, 4, 'Pengalaman di Gunung Tambora', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-24', 10, '2026-01-30 03:46:23', '2026-02-06 03:46:23'),
(4464, 454, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-17', 44, '2026-01-18 03:46:23', '2026-02-06 03:46:23'),
(4465, 497, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-12-15', 18, '2026-01-11 03:46:23', '2026-02-06 03:46:23'),
(4466, 484, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2026-02-01', 30, '2026-01-07 03:46:23', '2026-02-06 03:46:23'),
(4467, 486, 43, NULL, 4, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-11-24', 7, '2026-01-27 03:46:23', '2026-02-06 03:46:23'),
(4468, 482, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-15', 14, '2026-01-31 03:46:23', '2026-02-06 03:46:23'),
(4469, 487, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-09-03', 26, '2026-01-13 03:46:23', '2026-02-06 03:46:23'),
(4470, 449, 43, NULL, 4, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-09-30', 17, '2026-01-27 03:46:23', '2026-02-06 03:46:23'),
(4471, 470, 43, NULL, 4, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Fasilitas air bersih di pos-pos tertentu sangat membantu.', NULL, '2025-12-28', 5, '2026-01-10 03:46:23', '2026-02-06 03:46:23'),
(4472, 455, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-08', 6, '2026-01-25 03:46:23', '2026-02-06 03:46:23'),
(4473, 463, 43, NULL, 5, 'Pengalaman di Gunung Latimojong (Rante Mario)', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-09-10', 16, '2026-02-01 03:46:23', '2026-02-06 03:46:23'),
(4474, 481, 44, NULL, 5, 'Pengalaman di Gunung Binaiya', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-11-27', 13, '2026-01-17 03:46:23', '2026-02-06 03:46:23'),
(4475, 454, 44, NULL, 4, 'Pengalaman di Gunung Binaiya', 'Basecamp ramah, jalur pendakian terpelihara dengan baik.', NULL, '2025-11-14', 32, '2026-01-30 03:46:23', '2026-02-06 03:46:23');
INSERT INTO `reviews` (`id`, `user_id`, `gunung_id`, `jalur_id`, `rating`, `judul`, `review`, `foto`, `tanggal_pendakian`, `helpful_count`, `created_at`, `updated_at`) VALUES
(4476, 485, 44, NULL, 5, 'Pengalaman di Gunung Binaiya', 'Gunung favorit saya di Indonesia. Wajib dikunjungi setidaknya sekali.', NULL, '2025-12-07', 48, '2026-01-14 03:46:23', '2026-02-06 03:46:23'),
(4477, 450, 44, NULL, 4, 'Pengalaman di Gunung Binaiya', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-10-01', 39, '2026-01-15 03:46:23', '2026-02-06 03:46:23'),
(4478, 491, 44, NULL, 4, 'Pengalaman di Gunung Binaiya', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2025-12-02', 47, '2026-01-20 03:46:23', '2026-02-06 03:46:23'),
(4479, 482, 44, NULL, 4, 'Pengalaman di Gunung Binaiya', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-10-27', 24, '2026-01-08 03:46:23', '2026-02-06 03:46:23'),
(4480, 475, 44, NULL, 5, 'Pengalaman di Gunung Binaiya', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-08', 34, '2026-02-04 03:46:23', '2026-02-06 03:46:23'),
(4481, 456, 44, NULL, 4, 'Pengalaman di Gunung Binaiya', 'Jalur cukup licin kalau hujan, harap hati-hati gaes.', NULL, '2025-08-11', 36, '2026-01-23 03:46:23', '2026-02-06 03:46:23'),
(4482, 488, 44, NULL, 5, 'Pengalaman di Gunung Binaiya', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-12-30', 48, '2026-01-25 03:46:23', '2026-02-06 03:46:23'),
(4483, 494, 45, NULL, 4, 'Pengalaman di Gunung Bukit Raya', 'Pemandangannya luar biasa, tracknya menantang tapi seru!', NULL, '2025-11-02', 21, '2026-01-31 03:46:23', '2026-02-06 03:46:23'),
(4484, 453, 45, NULL, 5, 'Pengalaman di Gunung Bukit Raya', 'Capek banget tapi terbayar pas sampai puncak. Sunset-nya gila!', NULL, '2026-01-12', 47, '2026-02-05 03:46:23', '2026-02-06 03:46:23'),
(4485, 472, 45, NULL, 5, 'Pengalaman di Gunung Bukit Raya', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-10-10', 39, '2026-01-31 03:46:23', '2026-02-06 03:46:23'),
(4486, 482, 45, NULL, 5, 'Pengalaman di Gunung Bukit Raya', 'Sinyal agak susah di pos 3, tapi overall pengalaman hebat.', NULL, '2025-10-10', 38, '2026-01-24 03:46:23', '2026-02-06 03:46:23'),
(4487, 491, 45, NULL, 4, 'Pengalaman di Gunung Bukit Raya', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2026-01-23', 50, '2026-01-21 03:46:23', '2026-02-06 03:46:23'),
(4488, 459, 45, NULL, 5, 'Pengalaman di Gunung Bukit Raya', 'Pendakian pertama saya dan sangat berkesan. Terima kasih tim!', NULL, '2025-12-01', 42, '2026-01-21 03:46:23', '2026-02-06 03:46:23'),
(4489, 479, 45, NULL, 4, 'Pengalaman di Gunung Bukit Raya', 'View sabananya juara! Ga sabar mau balik lagi.', NULL, '2025-12-12', 5, '2026-01-17 03:46:23', '2026-02-06 03:46:23'),
(4490, 118, 14, 14, 5, 'ok', 'sangat mantap', NULL, NULL, 0, '2026-02-06 17:02:29', '2026-02-06 17:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `review_helpful`
--

CREATE TABLE `review_helpful` (
  `id` bigint(20) NOT NULL,
  `review_id` bigint(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review_helpful`
--

INSERT INTO `review_helpful` (`id`, `review_id`, `user_id`, `created_at`) VALUES
(7, 4281, 118, '2026-02-07 00:02:38');

-- --------------------------------------------------------

--
-- Table structure for table `signal_points`
--

CREATE TABLE `signal_points` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `gunung_id` bigint(20) UNSIGNED NOT NULL,
  `jalur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `altitude` int(11) DEFAULT NULL,
  `accuracy` int(11) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `battery_level` int(11) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `signal_strength` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signal_points`
--

INSERT INTO `signal_points` (`id`, `user_id`, `gunung_id`, `jalur_id`, `latitude`, `longitude`, `altitude`, `accuracy`, `status`, `battery_level`, `provider`, `signal_strength`, `created_at`, `updated_at`) VALUES
(101, 2, 1, NULL, -7.54071800, 110.44572400, 1500, NULL, 'active', 95, NULL, 0, '2026-02-06 06:57:22', '2026-02-06 06:57:22'),
(105, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-07 04:01:00', '2026-02-07 04:01:00'),
(106, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-07 04:01:49', '2026-02-07 04:01:49'),
(107, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:02:06', '2026-02-07 04:02:06'),
(108, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-07 04:02:06', '2026-02-07 04:02:06'),
(109, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-07 04:02:06', '2026-02-07 04:02:06'),
(110, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-07 04:06:02', '2026-02-07 04:06:02'),
(111, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:07:55', '2026-02-07 04:07:55'),
(112, 499, 14, NULL, -1.77580000, 101.28310000, 1500, NULL, 'active', 100, NULL, 4, '2026-02-07 04:07:55', '2026-02-07 04:07:55'),
(113, 499, 14, NULL, -1.74830000, 101.25920000, 1510, NULL, 'active', 100, NULL, 4, '2026-02-07 04:08:00', '2026-02-07 04:08:00'),
(114, 499, 14, NULL, -1.74060000, 101.26000000, 1520, NULL, 'active', 100, NULL, 4, '2026-02-07 04:08:07', '2026-02-07 04:08:07'),
(115, 499, 14, NULL, -1.73470000, 101.26030000, 1530, NULL, 'active', 100, NULL, 4, '2026-02-07 04:08:11', '2026-02-07 04:08:11'),
(116, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:09:34', '2026-02-07 04:09:34'),
(117, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:09:40', '2026-02-07 04:09:40'),
(118, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:09:45', '2026-02-07 04:09:45'),
(119, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:09:49', '2026-02-07 04:09:49'),
(120, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:09:54', '2026-02-07 04:09:54'),
(121, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-07 04:10:00', '2026-02-07 04:10:00'),
(122, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 03:36:19', '2026-02-10 03:36:19'),
(123, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 03:36:19', '2026-02-10 03:36:19'),
(124, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:19', '2026-02-10 03:36:19'),
(125, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:25', '2026-02-10 03:36:25'),
(126, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:30', '2026-02-10 03:36:30'),
(127, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:35', '2026-02-10 03:36:35'),
(128, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:41', '2026-02-10 03:36:41'),
(129, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:46', '2026-02-10 03:36:46'),
(130, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:51', '2026-02-10 03:36:51'),
(131, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:36:56', '2026-02-10 03:36:56'),
(132, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:02', '2026-02-10 03:37:02'),
(133, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:07', '2026-02-10 03:37:07'),
(134, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:12', '2026-02-10 03:37:12'),
(135, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:17', '2026-02-10 03:37:17'),
(136, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:22', '2026-02-10 03:37:22'),
(137, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:27', '2026-02-10 03:37:27'),
(138, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:33', '2026-02-10 03:37:33'),
(139, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:37', '2026-02-10 03:37:37'),
(140, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 03:37:42', '2026-02-10 03:37:42'),
(141, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:21:36', '2026-02-10 04:21:36'),
(142, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:21:42', '2026-02-10 04:21:42'),
(143, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:21:47', '2026-02-10 04:21:47'),
(144, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:21:52', '2026-02-10 04:21:52'),
(145, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:21:57', '2026-02-10 04:21:57'),
(146, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:02', '2026-02-10 04:22:02'),
(147, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:07', '2026-02-10 04:22:07'),
(148, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:12', '2026-02-10 04:22:12'),
(149, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:17', '2026-02-10 04:22:17'),
(150, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:22', '2026-02-10 04:22:22'),
(151, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:27', '2026-02-10 04:22:27'),
(152, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:32', '2026-02-10 04:22:32'),
(153, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:37', '2026-02-10 04:22:37'),
(154, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:42', '2026-02-10 04:22:42'),
(155, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:47', '2026-02-10 04:22:47'),
(156, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:52', '2026-02-10 04:22:52'),
(157, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:22:57', '2026-02-10 04:22:57'),
(158, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:02', '2026-02-10 04:23:02'),
(159, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:07', '2026-02-10 04:23:07'),
(160, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:12', '2026-02-10 04:23:12'),
(161, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:17', '2026-02-10 04:23:17'),
(162, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:22', '2026-02-10 04:23:22'),
(163, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:27', '2026-02-10 04:23:27'),
(164, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:33', '2026-02-10 04:23:33'),
(165, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:37', '2026-02-10 04:23:37'),
(166, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:42', '2026-02-10 04:23:42'),
(167, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:48', '2026-02-10 04:23:48'),
(168, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:52', '2026-02-10 04:23:52'),
(169, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:23:58', '2026-02-10 04:23:58'),
(170, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:03', '2026-02-10 04:24:03'),
(171, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:07', '2026-02-10 04:24:07'),
(172, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:12', '2026-02-10 04:24:12'),
(173, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:18', '2026-02-10 04:24:18'),
(174, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:22', '2026-02-10 04:24:22'),
(175, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:27', '2026-02-10 04:24:27'),
(176, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:33', '2026-02-10 04:24:33'),
(177, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:38', '2026-02-10 04:24:38'),
(178, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:42', '2026-02-10 04:24:42'),
(179, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:47', '2026-02-10 04:24:47'),
(180, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:52', '2026-02-10 04:24:52'),
(181, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:24:57', '2026-02-10 04:24:57'),
(182, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:04', '2026-02-10 04:25:04'),
(183, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:08', '2026-02-10 04:25:08'),
(184, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:13', '2026-02-10 04:25:13'),
(185, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:19', '2026-02-10 04:25:19'),
(186, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:23', '2026-02-10 04:25:23'),
(187, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:28', '2026-02-10 04:25:28'),
(188, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:34', '2026-02-10 04:25:34'),
(189, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:39', '2026-02-10 04:25:39'),
(190, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:43', '2026-02-10 04:25:43'),
(191, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:49', '2026-02-10 04:25:49'),
(192, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:53', '2026-02-10 04:25:53'),
(193, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:25:58', '2026-02-10 04:25:58'),
(194, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:04', '2026-02-10 04:26:04'),
(195, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:08', '2026-02-10 04:26:08'),
(196, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:13', '2026-02-10 04:26:13'),
(197, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:18', '2026-02-10 04:26:18'),
(198, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:23', '2026-02-10 04:26:23'),
(199, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:29', '2026-02-10 04:26:29'),
(200, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:33', '2026-02-10 04:26:33'),
(201, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:39', '2026-02-10 04:26:39'),
(202, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:45', '2026-02-10 04:26:45'),
(203, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:50', '2026-02-10 04:26:50'),
(204, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:26:56', '2026-02-10 04:26:56'),
(205, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:00', '2026-02-10 04:27:00'),
(206, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:05', '2026-02-10 04:27:05'),
(207, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:10', '2026-02-10 04:27:10'),
(208, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:15', '2026-02-10 04:27:15'),
(209, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:20', '2026-02-10 04:27:20'),
(210, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:25', '2026-02-10 04:27:25'),
(211, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:30', '2026-02-10 04:27:30'),
(212, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:37', '2026-02-10 04:27:37'),
(213, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:41', '2026-02-10 04:27:41'),
(214, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:45', '2026-02-10 04:27:45'),
(215, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:50', '2026-02-10 04:27:50'),
(216, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:27:55', '2026-02-10 04:27:55'),
(217, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:01', '2026-02-10 04:28:01'),
(218, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:06', '2026-02-10 04:28:06'),
(219, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:11', '2026-02-10 04:28:11'),
(220, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:15', '2026-02-10 04:28:15'),
(221, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:20', '2026-02-10 04:28:20'),
(222, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:25', '2026-02-10 04:28:25'),
(223, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:30', '2026-02-10 04:28:30'),
(224, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:35', '2026-02-10 04:28:35'),
(225, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:40', '2026-02-10 04:28:40'),
(226, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:46', '2026-02-10 04:28:46'),
(227, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:50', '2026-02-10 04:28:50'),
(228, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:28:56', '2026-02-10 04:28:56'),
(229, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:02', '2026-02-10 04:29:02'),
(230, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:07', '2026-02-10 04:29:07'),
(231, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:12', '2026-02-10 04:29:12'),
(232, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:17', '2026-02-10 04:29:17'),
(233, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:23', '2026-02-10 04:29:23'),
(234, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:28', '2026-02-10 04:29:28'),
(235, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:34', '2026-02-10 04:29:34'),
(236, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:39', '2026-02-10 04:29:39'),
(237, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:45', '2026-02-10 04:29:45'),
(238, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:50', '2026-02-10 04:29:50'),
(239, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:29:56', '2026-02-10 04:29:56'),
(240, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:01', '2026-02-10 04:30:01'),
(241, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:07', '2026-02-10 04:30:07'),
(242, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:11', '2026-02-10 04:30:11'),
(243, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:16', '2026-02-10 04:30:16'),
(244, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:21', '2026-02-10 04:30:21'),
(245, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:26', '2026-02-10 04:30:26'),
(246, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:31', '2026-02-10 04:30:31'),
(247, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:36', '2026-02-10 04:30:36'),
(248, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:41', '2026-02-10 04:30:41'),
(249, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:46', '2026-02-10 04:30:46'),
(250, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:51', '2026-02-10 04:30:51'),
(251, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:30:57', '2026-02-10 04:30:57'),
(252, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:03', '2026-02-10 04:31:03'),
(253, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:07', '2026-02-10 04:31:07'),
(254, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:12', '2026-02-10 04:31:12'),
(255, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:17', '2026-02-10 04:31:17'),
(256, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:22', '2026-02-10 04:31:22'),
(257, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:27', '2026-02-10 04:31:27'),
(258, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:32', '2026-02-10 04:31:32'),
(259, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:37', '2026-02-10 04:31:37'),
(260, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:42', '2026-02-10 04:31:42'),
(261, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:48', '2026-02-10 04:31:48'),
(262, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:53', '2026-02-10 04:31:53'),
(263, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:31:58', '2026-02-10 04:31:58'),
(264, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:32:03', '2026-02-10 04:32:03'),
(265, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:32:08', '2026-02-10 04:32:08'),
(266, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:32:14', '2026-02-10 04:32:14'),
(267, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:32:19', '2026-02-10 04:32:19'),
(268, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:32:23', '2026-02-10 04:32:23'),
(269, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:02', '2026-02-10 04:33:02'),
(270, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:07', '2026-02-10 04:33:07'),
(271, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:12', '2026-02-10 04:33:12'),
(272, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:17', '2026-02-10 04:33:17'),
(273, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:22', '2026-02-10 04:33:22'),
(274, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:29', '2026-02-10 04:33:29'),
(275, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:34', '2026-02-10 04:33:34'),
(276, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:40', '2026-02-10 04:33:40'),
(277, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:44', '2026-02-10 04:33:44'),
(278, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:33:49', '2026-02-10 04:33:49'),
(279, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 04:33:51', '2026-02-10 04:33:51'),
(280, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 04:35:33', '2026-02-10 04:35:33'),
(281, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:35:33', '2026-02-10 04:35:33'),
(282, 499, 14, 14, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 04:35:34', '2026-02-10 04:35:34'),
(283, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:35:39', '2026-02-10 04:35:39'),
(284, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:35:43', '2026-02-10 04:35:43'),
(285, 499, 11, 23, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-10 04:36:02', '2026-02-10 04:36:02'),
(286, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:36:03', '2026-02-10 04:36:03'),
(287, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:37:14', '2026-02-10 04:37:14'),
(288, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:37:18', '2026-02-10 04:37:18'),
(289, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:37:23', '2026-02-10 04:37:23'),
(290, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-10 04:37:28', '2026-02-10 04:37:28'),
(291, 499, 11, 23, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-11 03:55:07', '2026-02-11 03:55:07'),
(292, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:14', '2026-02-11 03:58:14'),
(293, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:20', '2026-02-11 03:58:20'),
(294, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:25', '2026-02-11 03:58:25'),
(295, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:30', '2026-02-11 03:58:30'),
(296, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:35', '2026-02-11 03:58:35'),
(297, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:40', '2026-02-11 03:58:40'),
(298, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:45', '2026-02-11 03:58:45'),
(299, 499, 14, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:58:50', '2026-02-11 03:58:50'),
(300, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:59:52', '2026-02-11 03:59:52'),
(301, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 03:59:57', '2026-02-11 03:59:57'),
(302, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:02', '2026-02-11 04:00:02'),
(303, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:07', '2026-02-11 04:00:07'),
(304, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:12', '2026-02-11 04:00:12'),
(305, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:17', '2026-02-11 04:00:17'),
(306, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:22', '2026-02-11 04:00:22'),
(307, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:27', '2026-02-11 04:00:27'),
(308, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:32', '2026-02-11 04:00:32'),
(309, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:37', '2026-02-11 04:00:37'),
(310, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:42', '2026-02-11 04:00:42'),
(311, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:47', '2026-02-11 04:00:47'),
(312, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:52', '2026-02-11 04:00:52'),
(313, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:00:57', '2026-02-11 04:00:57'),
(314, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:02', '2026-02-11 04:01:02'),
(315, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:07', '2026-02-11 04:01:07'),
(316, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:12', '2026-02-11 04:01:12'),
(317, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:17', '2026-02-11 04:01:17'),
(318, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:22', '2026-02-11 04:01:22'),
(319, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:27', '2026-02-11 04:01:27'),
(320, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:32', '2026-02-11 04:01:32'),
(321, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:37', '2026-02-11 04:01:37'),
(322, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:42', '2026-02-11 04:01:42'),
(323, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:47', '2026-02-11 04:01:47'),
(324, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:52', '2026-02-11 04:01:52'),
(325, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:01:57', '2026-02-11 04:01:57'),
(326, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:02', '2026-02-11 04:02:02'),
(327, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:07', '2026-02-11 04:02:07'),
(328, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:12', '2026-02-11 04:02:12'),
(329, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:17', '2026-02-11 04:02:17'),
(330, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:22', '2026-02-11 04:02:22'),
(331, 499, 2, NULL, -1.70110000, 101.26550000, NULL, NULL, 'SOS', 100, NULL, 4, '2026-02-11 04:02:24', '2026-02-11 04:02:24'),
(332, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:27', '2026-02-11 04:02:27'),
(333, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:32', '2026-02-11 04:02:32'),
(334, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:37', '2026-02-11 04:02:37'),
(335, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:42', '2026-02-11 04:02:42'),
(336, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:47', '2026-02-11 04:02:47'),
(337, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:52', '2026-02-11 04:02:52'),
(338, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:02:57', '2026-02-11 04:02:57'),
(339, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:03', '2026-02-11 04:03:03'),
(340, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:08', '2026-02-11 04:03:08'),
(341, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:13', '2026-02-11 04:03:13'),
(342, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:18', '2026-02-11 04:03:18'),
(343, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:23', '2026-02-11 04:03:23'),
(344, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:28', '2026-02-11 04:03:28'),
(345, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:33', '2026-02-11 04:03:33'),
(346, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:38', '2026-02-11 04:03:38'),
(347, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:43', '2026-02-11 04:03:43'),
(348, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:49', '2026-02-11 04:03:49'),
(349, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:03:54', '2026-02-11 04:03:54'),
(350, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:00', '2026-02-11 04:04:00'),
(351, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:05', '2026-02-11 04:04:05'),
(352, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:09', '2026-02-11 04:04:09'),
(353, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:14', '2026-02-11 04:04:14'),
(354, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:19', '2026-02-11 04:04:19'),
(355, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:24', '2026-02-11 04:04:24'),
(356, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:29', '2026-02-11 04:04:29'),
(357, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:34', '2026-02-11 04:04:34'),
(358, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:39', '2026-02-11 04:04:39'),
(359, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:44', '2026-02-11 04:04:44'),
(360, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:49', '2026-02-11 04:04:49'),
(361, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:54', '2026-02-11 04:04:54'),
(362, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:04:59', '2026-02-11 04:04:59'),
(363, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:04', '2026-02-11 04:05:04'),
(364, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:09', '2026-02-11 04:05:09'),
(365, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:14', '2026-02-11 04:05:14'),
(366, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:19', '2026-02-11 04:05:19'),
(367, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:24', '2026-02-11 04:05:24'),
(368, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:29', '2026-02-11 04:05:29'),
(369, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:34', '2026-02-11 04:05:34'),
(370, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:39', '2026-02-11 04:05:39'),
(371, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:44', '2026-02-11 04:05:44'),
(372, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:49', '2026-02-11 04:05:49'),
(373, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:54', '2026-02-11 04:05:54'),
(374, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:05:59', '2026-02-11 04:05:59'),
(375, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:04', '2026-02-11 04:06:04'),
(376, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:09', '2026-02-11 04:06:09'),
(377, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:14', '2026-02-11 04:06:14'),
(378, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:19', '2026-02-11 04:06:19'),
(379, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:24', '2026-02-11 04:06:24'),
(380, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:29', '2026-02-11 04:06:29'),
(381, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:34', '2026-02-11 04:06:34'),
(382, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:39', '2026-02-11 04:06:39'),
(383, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:44', '2026-02-11 04:06:44'),
(384, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:49', '2026-02-11 04:06:49'),
(385, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:54', '2026-02-11 04:06:54'),
(386, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:06:59', '2026-02-11 04:06:59'),
(387, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:04', '2026-02-11 04:07:04'),
(388, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:09', '2026-02-11 04:07:09'),
(389, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:14', '2026-02-11 04:07:14'),
(390, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:19', '2026-02-11 04:07:19'),
(391, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:24', '2026-02-11 04:07:24'),
(392, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:29', '2026-02-11 04:07:29'),
(393, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:34', '2026-02-11 04:07:34'),
(394, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:39', '2026-02-11 04:07:39'),
(395, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:44', '2026-02-11 04:07:44'),
(396, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:49', '2026-02-11 04:07:49'),
(397, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:54', '2026-02-11 04:07:54'),
(398, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:07:59', '2026-02-11 04:07:59'),
(399, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:04', '2026-02-11 04:08:04'),
(400, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:09', '2026-02-11 04:08:09'),
(401, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:14', '2026-02-11 04:08:14'),
(402, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:19', '2026-02-11 04:08:19'),
(403, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:24', '2026-02-11 04:08:24'),
(404, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:29', '2026-02-11 04:08:29'),
(405, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:35', '2026-02-11 04:08:35'),
(406, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:39', '2026-02-11 04:08:39'),
(407, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:45', '2026-02-11 04:08:45'),
(408, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:49', '2026-02-11 04:08:49'),
(409, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:54', '2026-02-11 04:08:54'),
(410, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:08:59', '2026-02-11 04:08:59'),
(411, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:09:05', '2026-02-11 04:09:05'),
(412, 499, 11, 23, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-11 04:27:37', '2026-02-11 04:27:37'),
(413, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:28:12', '2026-02-11 04:28:12'),
(414, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:28:16', '2026-02-11 04:28:16'),
(415, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:28:21', '2026-02-11 04:28:21'),
(416, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:28:26', '2026-02-11 04:28:26'),
(417, 499, 2, NULL, -1.70110000, 101.26550000, 3690, NULL, 'active', 100, NULL, 4, '2026-02-11 04:28:31', '2026-02-11 04:28:31'),
(418, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:10', '2026-02-13 16:39:10'),
(419, 499, 2, 2, -8.41129500, 116.45734800, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-13 16:39:11', '2026-02-13 16:39:11'),
(420, 499, 2, 2, -8.41129500, 116.45734800, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-13 16:39:11', '2026-02-13 16:39:11'),
(421, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:15', '2026-02-13 16:39:15'),
(422, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:20', '2026-02-13 16:39:20'),
(423, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:25', '2026-02-13 16:39:25'),
(424, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:30', '2026-02-13 16:39:30'),
(425, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:35', '2026-02-13 16:39:35'),
(426, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:40', '2026-02-13 16:39:40'),
(427, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:50', '2026-02-13 16:39:50'),
(428, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:39:55', '2026-02-13 16:39:55'),
(429, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:00', '2026-02-13 16:40:00'),
(430, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:05', '2026-02-13 16:40:05'),
(431, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:10', '2026-02-13 16:40:10'),
(432, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:15', '2026-02-13 16:40:15'),
(433, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:20', '2026-02-13 16:40:20'),
(434, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:25', '2026-02-13 16:40:25'),
(435, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:30', '2026-02-13 16:40:30'),
(436, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:35', '2026-02-13 16:40:35'),
(437, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:40', '2026-02-13 16:40:40'),
(438, 499, 2, 2, -8.41129500, 116.45734800, 3690, NULL, 'active', 100, 'Android', 3, '2026-02-13 16:40:42', '2026-02-13 16:40:42'),
(439, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:45', '2026-02-13 16:40:45'),
(440, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:50', '2026-02-13 16:40:50'),
(441, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:40:55', '2026-02-13 16:40:55'),
(442, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:00', '2026-02-13 16:41:00'),
(443, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:05', '2026-02-13 16:41:05'),
(444, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:10', '2026-02-13 16:41:10'),
(445, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:15', '2026-02-13 16:41:15'),
(446, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:20', '2026-02-13 16:41:20'),
(447, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:25', '2026-02-13 16:41:25'),
(448, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:30', '2026-02-13 16:41:30'),
(449, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:35', '2026-02-13 16:41:35'),
(450, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:40', '2026-02-13 16:41:40'),
(451, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:45', '2026-02-13 16:41:45'),
(452, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:50', '2026-02-13 16:41:50'),
(453, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:41:55', '2026-02-13 16:41:55'),
(454, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:00', '2026-02-13 16:42:00'),
(455, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:05', '2026-02-13 16:42:05'),
(456, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:10', '2026-02-13 16:42:10'),
(457, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:15', '2026-02-13 16:42:15'),
(458, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:20', '2026-02-13 16:42:20'),
(459, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:25', '2026-02-13 16:42:25'),
(460, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:30', '2026-02-13 16:42:30'),
(461, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:35', '2026-02-13 16:42:35'),
(462, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:40', '2026-02-13 16:42:40'),
(463, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:45', '2026-02-13 16:42:45'),
(464, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:50', '2026-02-13 16:42:50'),
(465, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:42:55', '2026-02-13 16:42:55'),
(466, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:00', '2026-02-13 16:43:00'),
(467, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:05', '2026-02-13 16:43:05'),
(468, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:10', '2026-02-13 16:43:10'),
(469, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:15', '2026-02-13 16:43:15'),
(470, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:20', '2026-02-13 16:43:20'),
(471, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:25', '2026-02-13 16:43:25'),
(472, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:30', '2026-02-13 16:43:30'),
(473, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:35', '2026-02-13 16:43:35'),
(474, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:40', '2026-02-13 16:43:40'),
(475, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:45', '2026-02-13 16:43:45'),
(476, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:50', '2026-02-13 16:43:50'),
(477, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:43:55', '2026-02-13 16:43:55'),
(478, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:00', '2026-02-13 16:44:00'),
(479, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:05', '2026-02-13 16:44:05'),
(480, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:10', '2026-02-13 16:44:10'),
(481, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:15', '2026-02-13 16:44:15'),
(482, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:20', '2026-02-13 16:44:20'),
(483, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:25', '2026-02-13 16:44:25'),
(484, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:30', '2026-02-13 16:44:30'),
(485, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:35', '2026-02-13 16:44:35'),
(486, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:40', '2026-02-13 16:44:40'),
(487, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:45', '2026-02-13 16:44:45'),
(488, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:50', '2026-02-13 16:44:50'),
(489, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:44:55', '2026-02-13 16:44:55'),
(490, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:00', '2026-02-13 16:45:00');
INSERT INTO `signal_points` (`id`, `user_id`, `gunung_id`, `jalur_id`, `latitude`, `longitude`, `altitude`, `accuracy`, `status`, `battery_level`, `provider`, `signal_strength`, `created_at`, `updated_at`) VALUES
(491, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:05', '2026-02-13 16:45:05'),
(492, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:10', '2026-02-13 16:45:10'),
(493, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:15', '2026-02-13 16:45:15'),
(494, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:20', '2026-02-13 16:45:20'),
(495, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:25', '2026-02-13 16:45:25'),
(496, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:30', '2026-02-13 16:45:30'),
(497, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:35', '2026-02-13 16:45:35'),
(498, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:40', '2026-02-13 16:45:40'),
(499, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:45', '2026-02-13 16:45:45'),
(500, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:50', '2026-02-13 16:45:50'),
(501, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:45:55', '2026-02-13 16:45:55'),
(502, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:00', '2026-02-13 16:46:00'),
(503, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:05', '2026-02-13 16:46:05'),
(504, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:10', '2026-02-13 16:46:10'),
(505, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:15', '2026-02-13 16:46:15'),
(506, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:20', '2026-02-13 16:46:20'),
(507, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:25', '2026-02-13 16:46:25'),
(508, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:30', '2026-02-13 16:46:30'),
(509, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:35', '2026-02-13 16:46:35'),
(510, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:40', '2026-02-13 16:46:40'),
(511, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:45', '2026-02-13 16:46:45'),
(512, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:50', '2026-02-13 16:46:50'),
(513, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:46:55', '2026-02-13 16:46:55'),
(514, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:00', '2026-02-13 16:47:00'),
(515, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:05', '2026-02-13 16:47:05'),
(516, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:10', '2026-02-13 16:47:10'),
(517, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:15', '2026-02-13 16:47:15'),
(518, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:20', '2026-02-13 16:47:20'),
(519, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:25', '2026-02-13 16:47:25'),
(520, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:30', '2026-02-13 16:47:30'),
(521, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:35', '2026-02-13 16:47:35'),
(522, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:40', '2026-02-13 16:47:40'),
(523, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:45', '2026-02-13 16:47:45'),
(524, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:50', '2026-02-13 16:47:50'),
(525, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:47:55', '2026-02-13 16:47:55'),
(526, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:00', '2026-02-13 16:48:00'),
(527, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:05', '2026-02-13 16:48:05'),
(528, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:10', '2026-02-13 16:48:10'),
(529, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:15', '2026-02-13 16:48:15'),
(530, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:20', '2026-02-13 16:48:20'),
(531, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:25', '2026-02-13 16:48:25'),
(532, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:30', '2026-02-13 16:48:30'),
(533, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:35', '2026-02-13 16:48:35'),
(534, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:40', '2026-02-13 16:48:40'),
(535, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:45', '2026-02-13 16:48:45'),
(536, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:50', '2026-02-13 16:48:50'),
(537, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:48:55', '2026-02-13 16:48:55'),
(538, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:00', '2026-02-13 16:49:00'),
(539, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:05', '2026-02-13 16:49:05'),
(540, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:10', '2026-02-13 16:49:10'),
(541, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:15', '2026-02-13 16:49:15'),
(542, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:20', '2026-02-13 16:49:20'),
(543, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:25', '2026-02-13 16:49:25'),
(544, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:30', '2026-02-13 16:49:30'),
(545, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:35', '2026-02-13 16:49:35'),
(546, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:40', '2026-02-13 16:49:40'),
(547, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:45', '2026-02-13 16:49:45'),
(548, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:50', '2026-02-13 16:49:50'),
(549, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:49:55', '2026-02-13 16:49:55'),
(550, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:00', '2026-02-13 16:50:00'),
(551, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:05', '2026-02-13 16:50:05'),
(552, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:10', '2026-02-13 16:50:10'),
(553, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:15', '2026-02-13 16:50:15'),
(554, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:20', '2026-02-13 16:50:20'),
(555, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:25', '2026-02-13 16:50:25'),
(556, 499, 2, NULL, -8.41129500, 116.45734830, 3690, NULL, 'active', 100, NULL, 4, '2026-02-13 16:50:30', '2026-02-13 16:50:30'),
(557, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:01:51', '2026-02-13 17:01:51'),
(558, 499, 14, 14, -8.41129500, 116.45734800, 0, NULL, 'active', 100, 'Android', 3, '2026-02-13 17:01:51', '2026-02-13 17:01:51'),
(559, 499, 14, 14, -8.41129500, 116.45734800, 0, NULL, 'active', 100, 'Android', 3, '2026-02-13 17:01:51', '2026-02-13 17:01:51'),
(560, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:01:53', '2026-02-13 17:01:53'),
(561, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:01:58', '2026-02-13 17:01:58'),
(562, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:02:03', '2026-02-13 17:02:03'),
(563, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:02:08', '2026-02-13 17:02:08'),
(564, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:02:13', '2026-02-13 17:02:13'),
(565, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:02:18', '2026-02-13 17:02:18'),
(566, 499, 14, 14, -8.41129500, 116.45734800, 0, NULL, 'active', 100, 'Android', 3, '2026-02-13 17:02:21', '2026-02-13 17:02:21'),
(567, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-13 17:02:23', '2026-02-13 17:02:23'),
(568, 499, 14, 14, -8.41129500, 116.45734800, 0, NULL, 'active', 100, 'Android', 3, '2026-02-14 18:07:43', '2026-02-14 18:07:43'),
(569, 499, 14, 14, -8.41129500, 116.45734800, 0, NULL, 'active', 100, 'Android', 3, '2026-02-14 18:07:43', '2026-02-14 18:07:43'),
(570, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(571, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(572, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(573, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(574, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(575, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(576, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(577, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00'),
(578, 499, 14, NULL, -8.41129500, 116.45734830, 0, NULL, 'active', 100, NULL, 4, '2026-02-14 18:11:00', '2026-02-14 18:11:00');

-- --------------------------------------------------------

--
-- Table structure for table `sos_alerts`
--

CREATE TABLE `sos_alerts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `altitude` int(11) DEFAULT NULL,
  `gunung_id` bigint(20) UNSIGNED DEFAULT NULL,
  `jalur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','acknowledged','responding','resolved','false_alarm') NOT NULL DEFAULT 'pending',
  `handled_by` int(10) UNSIGNED DEFAULT NULL,
  `handler_notes` text DEFAULT NULL,
  `acknowledged_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `battery_level` int(11) DEFAULT NULL,
  `network_type` varchar(255) DEFAULT NULL,
  `is_offline_queued` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user','sar','officer') NOT NULL DEFAULT 'user',
  `gunung_id` bigint(20) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `member_since` date DEFAULT NULL,
  `hiking_level` enum('Beginner','Intermediate','Advanced','Expert') DEFAULT NULL,
  `total_reviews` int(11) NOT NULL DEFAULT 0,
  `gender` enum('L','P') DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `profile_photo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `gunung_id`, `active`, `created_at`, `updated_at`, `name`, `email`, `fcm_token`, `avatar`, `member_since`, `hiking_level`, `total_reviews`, `gender`, `phone_number`, `profile_photo_path`) VALUES
(2, 'boy', '$2y$10$1QFNyKONqIErs2nngemHG..7HdD8ByByo2WAZ.y48U97nfKE.HUxy', 'admin', NULL, 1, '2025-08-27 03:35:56', '2026-02-04 21:28:28', NULL, NULL, NULL, 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop', NULL, NULL, 0, NULL, NULL, NULL),
(11, 'pel', '$2y$10$5BhQOOv2n.BFYxeZqr5PrOjioFDHUABAyVDv9zfThDfxG60oUrDz.', 'user', NULL, 1, '2025-11-11 07:28:27', '2026-02-04 21:28:28', 'pel', NULL, NULL, 'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop', '2025-11-11', 'Beginner', 0, NULL, NULL, NULL),
(15, 'jj', '$2y$10$c6qj4b89j9ROVg8/6lk50OuPt8ObGqmPITXBtBOqJ/18g5EX8YDxK', 'user', NULL, 1, '2025-11-12 07:39:20', '2025-11-12 07:39:20', 'ahmad', 'gjgj@gmail.com', NULL, 'https://ui-avatars.com/api/?name=ahmad', '2025-11-12', 'Beginner', 0, NULL, NULL, NULL),
(16, 'kaysee', '$2y$10$tF8UtlXJahXmh0jNY9vQ5O4.f1eUqWcv8R9Y3sFdE9hokJ9ExUYOm', 'officer', 1, 1, '2025-11-12 07:42:56', '2026-01-16 07:18:15', 'ukkasyah', '1@gmail.com', NULL, 'https://ui-avatars.com/api/?name=ukkasyah', '2025-11-12', 'Beginner', 0, NULL, NULL, NULL),
(17, 'uwo', '$2y$10$Oud92C9Q/.htIvJU3SZvTuRfWR3bWzDRGpZt/5.TWDa4ZwwUC0/9a', 'user', NULL, 1, '2025-12-31 21:09:07', '2026-02-04 21:28:28', 'uwo', NULL, NULL, 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop', '2026-01-01', 'Beginner', 0, NULL, NULL, NULL),
(19, 'pendaki456', '$2y$10$yVb7baEC14dkD/zGVl.t6u/drIBiZKreWwPJ4tkleA2hTmtR/OiNC', 'user', NULL, 1, '2026-01-03 20:42:49', '2026-01-03 20:42:49', 'Andi Wijaya', 'andi@gmail.com', NULL, 'https://ui-avatars.com/api/?name=Andi+Wijaya&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-04', 'Beginner', 0, NULL, NULL, NULL),
(20, 'daniel', '$2y$10$RJD7Wevwpbk9f/rxkNrU6ONRqVPHSzdayvm1FzGvtf0EiA8n5xJda', 'user', NULL, 1, '2026-01-03 20:50:21', '2026-01-03 20:50:21', 'jeri', 'rendy@gmail.com', NULL, 'https://ui-avatars.com/api/?name=jeri&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-04', 'Beginner', 0, NULL, NULL, NULL),
(21, 'bry', '$2y$10$pBgWPjXeNYn0FBVmR3aPlO2xkmubvdnWxwuPXqKSqr/N.3fQns2Y.', 'user', NULL, 1, '2026-01-05 02:54:25', '2026-01-05 02:54:25', 'Bry', 'cro@gmail.com', NULL, 'https://ui-avatars.com/api/?name=Bry&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-05', 'Beginner', 0, NULL, NULL, NULL),
(22, 'mifdhall', '$2y$10$ll8LRqVdzFGNF77WQhwXhO9gUMKlpzEnHExYMrZ6cV4J/1MnUYzlm', 'user', NULL, 1, '2026-01-09 07:16:38', '2026-01-23 21:27:22', 'athir mifdhal', 'mifdhal@gmail.com', NULL, 'https://ui-avatars.com/api/?name=athir+mifdhal&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-09', 'Advanced', 1, NULL, NULL, NULL),
(23, 'brot', '$2y$10$2pnBgKgc..l.tgrfbwCb3eQU412K6su3POMKPrufOrRlw0BhkFTSC', 'user', NULL, 1, '2026-01-16 01:30:32', '2026-02-04 21:28:28', 'brot', NULL, NULL, 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop', '2026-01-16', 'Beginner', 0, NULL, NULL, NULL),
(24, 'dafa', '$2y$10$rdWuf2TOgSp0ewf/jmeQeedsnxWW42J0DTjMVTNcljxQlTo9gwMSu', 'user', NULL, 1, '2026-01-16 16:30:27', '2026-01-16 16:36:03', 'dafa riszky', 'dafa@gmail.com', NULL, 'https://ui-avatars.com/api/?name=dafa+riszky&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-16', 'Beginner', 1, NULL, NULL, NULL),
(25, 'irysyad bro', '$2y$10$2fkwVHQSk5z3iSLoTDSD/u5Dy0dG8uRd8zixfhFbbr4DugON8forS', 'officer', 14, 1, '2026-01-16 20:25:23', '2026-02-06 16:06:44', 'irsyad', 'irsyad@gmail.com', NULL, 'https://ui-avatars.com/api/?name=irsyad&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-01-17', 'Beginner', 0, NULL, NULL, NULL),
(118, 'keys', '$2y$10$pfLnX3YpGhRe792MRDEcSOYha7Xo46MmPM6gm9XVVGncLFpNPR54e', 'user', NULL, 1, '2026-01-31 19:55:48', '2026-02-06 17:02:29', 'keys', 'keys@gmail.com', NULL, 'http://10.0.2.2:8000/storage/profile-photos/1770375445_avatar2573310696307567791.jpg', '2026-02-01', 'Intermediate', 1, NULL, NULL, 'profile-photos/1770375445_avatar2573310696307567791.jpg'),
(448, 'mountrack_operator', '$2y$10$z4OyJOUD6zOLG7L0.93nNePYVzU4x18mDT34/mlAFtD.IWKCLli3C', 'admin', NULL, 1, '2026-02-05 19:18:39', '2026-02-05 19:18:39', 'Mountrack Operator', 'operator@mountrack.com', NULL, 'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop', '2024-02-06', 'Expert', 0, 'P', NULL, NULL),
(449, 'ricotampubolon1', '$2y$10$jaroGlaKzw7mFS6zGtBZrunu7Iyk2ZVW5wwUXXJ63IPVS9r4.QHAi', 'user', NULL, 1, '2025-12-06 03:46:17', '2026-02-06 03:46:17', 'Rico Tampubolon', 'ricotampubolon1@example.com', NULL, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop', '2024-08-06', 'Expert', 0, 'L', NULL, NULL),
(450, 'sitirahma2', '$2y$10$SruTrz.Iysl4nzCX2u1ELektCB7FRIotvPhKH8bFoTgAhCV7sYZ9K', 'user', NULL, 1, '2026-01-06 03:46:17', '2026-02-06 03:46:17', 'Siti Rahma', 'sitirahma2@example.com', NULL, 'https://images.unsplash.com/photo-1629813583597-2a5b672859ec?w=400&h=400&fit=crop', '2024-04-06', 'Intermediate', 0, 'P', NULL, NULL),
(451, 'budisantoso3', '$2y$10$9KWMb/vNNdsIg6hSGf0UEuDn1BE5lH7q3CV3CbmWCs83xmEnfxvqy', 'user', NULL, 1, '2025-09-06 03:46:17', '2026-02-06 03:46:17', 'Budi Santoso', 'budisantoso3@example.com', NULL, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop', '2025-09-06', 'Intermediate', 0, 'L', NULL, NULL),
(452, 'liapermata4', '$2y$10$8O4W/WrebaM/KLulyWsTAOCKmoSNOXMEibkkBjfEf/2zunh3Ya4Vq', 'user', NULL, 1, '2025-07-06 03:46:17', '2026-02-06 03:46:17', 'Lia Permata', 'liapermata4@example.com', NULL, 'https://images.unsplash.com/photo-1628191139360-4083564d03fd?w=400&h=400&fit=crop', '2024-04-06', 'Intermediate', 0, 'P', NULL, NULL),
(453, 'aditwijaya5', '$2y$10$CB8hGNPpL0EyDLBzFbBtIOzOg4qfNLoiGUAQ5lnWxeOs1McBHU3Ou', 'user', NULL, 1, '2025-11-06 03:46:18', '2026-02-06 03:46:18', 'Adit Wijaya', 'aditwijaya5@example.com', NULL, 'https://images.unsplash.com/photo-1513910367299-bce8d8a0ebf6?w=400&h=400&fit=crop', '2025-07-06', 'Beginner', 0, 'L', NULL, NULL),
(454, 'mayaputri6', '$2y$10$chY1KGG6QRkEeJXGBzE1nubVahFbjW9JcWxTo7NNLGLcCBVfDajYi', 'user', NULL, 1, '2025-05-06 03:46:18', '2026-02-06 03:46:18', 'Maya Putri', 'mayaputri6@example.com', NULL, 'https://images.unsplash.com/photo-1628522695507-68b20e0e9095?w=400&h=400&fit=crop', '2025-06-06', 'Expert', 0, 'P', NULL, NULL),
(455, 'denisetiawan7', '$2y$10$y2T6co81eoy27gA1biss9OyDLfMSDgggBp0tytVWSB4L0/euoR8nu', 'user', NULL, 1, '2025-03-06 03:46:18', '2026-02-06 03:46:18', 'Deni Setiawan', 'denisetiawan7@example.com', NULL, 'https://images.unsplash.com/photo-1551632432-c735e7a030be?w=400&h=400&fit=crop', '2024-11-06', 'Intermediate', 0, 'L', NULL, NULL),
(456, 'novilestari8', '$2y$10$k4UTriqhR1FOzfbviou.b.HDdb6E.UprebrEmhI1TOyFJJOqQQV6K', 'user', NULL, 1, '2025-02-06 03:46:18', '2026-02-06 03:46:18', 'Novi Lestari', 'novilestari8@example.com', NULL, 'https://images.unsplash.com/photo-1614271790610-867c234a974b?w=400&h=400&fit=crop', '2025-07-06', 'Expert', 0, 'P', NULL, NULL),
(457, 'agusramadhan9', '$2y$10$mNEyTqzSTvlbEyAf1tBPruZeLMbsSAqoK./2iQuzK1giwD3s0mdNK', 'user', NULL, 1, '2025-08-06 03:46:18', '2026-02-06 03:46:18', 'Agus Ramadhan', 'agusramadhan9@example.com', NULL, 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?w=400&h=400&fit=crop', '2026-01-06', 'Advanced', 0, 'L', NULL, NULL),
(458, 'indahsari10', '$2y$10$qXN8MXwdH.opNYVB2FLNMeSl53gfSyehZyoqsMGMaGD/sdhKHGsne', 'user', NULL, 1, '2025-08-06 03:46:18', '2026-02-06 03:46:18', 'Indah Sari', 'indahsari10@example.com', NULL, 'https://images.unsplash.com/photo-1628522695507-68b20e0e9145?w=400&h=400&fit=crop', '2024-03-06', 'Advanced', 0, 'P', NULL, NULL),
(459, 'yudipratama11', '$2y$10$yFs41nTywoDz3eFhOAAQa.Zh338TPtJq6H2EjhrxIV4ZPCa3F4fmK', 'user', NULL, 1, '2025-08-06 03:46:18', '2026-02-06 03:46:18', 'Yudi Pratama', 'yudipratama11@example.com', NULL, 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=400&h=400&fit=crop', '2025-05-06', 'Intermediate', 0, 'L', NULL, NULL),
(460, 'ekawahyuni12', '$2y$10$L07jW5WPHdSHj4VUWku5f./zcab/qfyqPGzc9A6EN43nJbk2df9Mq', 'user', NULL, 1, '2025-12-06 03:46:19', '2026-02-06 03:46:19', 'Eka Wahyuni', 'ekawahyuni12@example.com', NULL, 'https://images.unsplash.com/photo-1614271929944-8848c772e42b?w=400&h=400&fit=crop', '2024-08-06', 'Advanced', 0, 'P', NULL, NULL),
(461, 'ferikurniawan13', '$2y$10$rtzL3P/QVWsW9BtoIUZTEuD879iZ.PoLqhUbWhhmdFja7tZNFPpDy', 'user', NULL, 1, '2025-04-06 03:46:19', '2026-02-06 03:46:19', 'Feri Kurniawan', 'ferikurniawan13@example.com', NULL, 'https://images.unsplash.com/photo-1504257432389-52343af06ae3?w=400&h=400&fit=crop', '2024-12-06', 'Intermediate', 0, 'L', NULL, NULL),
(462, 'dewianggraini14', '$2y$10$9jo6l6bBSamhuwAy6tGz4e7EjtXKxeVSMmqitL5FxxHbKJ/dwIGpS', 'user', NULL, 1, '2025-10-06 03:46:19', '2026-02-06 03:46:19', 'Dewi Anggraini', 'dewianggraini14@example.com', NULL, 'https://images.unsplash.com/photo-1506468203959-a06a860af7f0?w=400&h=400&fit=crop', '2025-01-06', 'Beginner', 0, 'P', NULL, NULL),
(463, 'rianhidayat15', '$2y$10$uzw7zMIi3P4nkyRrcf4BeOCi9jUorX6pzNlGbtt/fpeaaa9Sn6hmy', 'user', NULL, 1, '2025-09-06 03:46:19', '2026-02-06 03:46:19', 'Rian Hidayat', 'rianhidayat15@example.com', NULL, 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=400&h=400&fit=crop', '2024-08-06', 'Intermediate', 0, 'L', NULL, NULL),
(464, 'putriayu16', '$2y$10$uHFz9yO1dPtguw0ZRiNoNuVyMJDQupBIIoNo9Z5R1VlNh3kD.zp7e', 'user', NULL, 1, '2025-04-06 03:46:19', '2026-02-06 03:46:19', 'Putri Ayu', 'putriayu16@example.com', NULL, 'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop', '2024-12-06', 'Beginner', 0, 'P', NULL, NULL),
(465, 'bambangutomo17', '$2y$10$f1zc8Irz9EXweSbjTbFqW.OCOzJfwp2885JJUzdkElNMWuijrAVxW', 'user', NULL, 1, '2025-09-06 03:46:19', '2026-02-06 03:46:19', 'Bambang Utomo', 'bambangutomo17@example.com', NULL, 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop', '2024-07-06', 'Intermediate', 0, 'L', NULL, NULL),
(466, 'anisuryani18', '$2y$10$7rAXWn7Z35xzivk2xi2eCe10fOQ1p1W2p.92dAIKQ/pw7JlTjp6Z.', 'user', NULL, 1, '2025-04-06 03:46:19', '2026-02-06 03:46:19', 'Ani Suryani', 'anisuryani18@example.com', NULL, 'https://images.unsplash.com/photo-1632731835703-a25e98586071?w=400&h=400&fit=crop', '2024-10-06', 'Expert', 0, 'P', NULL, NULL),
(467, 'hendrakusuma19', '$2y$10$ut3HDG1xCPdwKKf/8t.lGOQdppUMTJ2gHoSe7hHbB17yjDh5lcGMu', 'user', NULL, 1, '2025-03-06 03:46:19', '2026-02-06 03:46:19', 'Hendra Kusuma', 'hendrakusuma19@example.com', NULL, 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop', '2025-07-06', 'Advanced', 0, 'L', NULL, NULL),
(468, 'rinamarlina20', '$2y$10$nFHO3nFVHj4PORM7rs9iIOX5s5ZahBQPlf4XFEHOtk0P1WWPiDUvG', 'user', NULL, 1, '2025-10-06 03:46:19', '2026-02-06 03:46:19', 'Rina Marlina', 'rinamarlina20@example.com', NULL, 'https://images.unsplash.com/photo-1614271804130-9759868770d1?w=400&h=400&fit=crop', '2025-08-06', 'Beginner', 0, 'P', NULL, NULL),
(469, 'taufikhidayat21', '$2y$10$Y7g92CDYT20Jtvmd67dieOcXh0CtzoDj9BvRTmy1b11d/nN0cmyIO', 'user', NULL, 1, '2025-06-06 03:46:20', '2026-02-06 03:46:20', 'Taufik Hidayat', 'taufikhidayat21@example.com', NULL, 'https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?w=400&h=400&fit=crop', '2026-01-06', 'Expert', 0, 'L', NULL, NULL),
(470, 'wulandari22', '$2y$10$5GNAp3m/xZohBghrL0WZCu1h.i5WLFX/NSc/rOoCOYvabaG/TPEbu', 'user', NULL, 1, '2026-01-06 03:46:20', '2026-02-06 03:46:20', 'Wulan Dari', 'wulandari22@example.com', NULL, 'https://images.unsplash.com/photo-1590422509176-805c871ecf9f?w=400&h=400&fit=crop', '2024-05-06', 'Beginner', 0, 'P', NULL, NULL),
(471, 'donisaputra23', '$2y$10$jtLXwCUE78ipYmBIyU/wrOuzndpquKbZ4.3rpjZl57z.hG7.3FK2C', 'user', NULL, 1, '2025-05-06 03:46:20', '2026-02-06 03:46:20', 'Doni Saputra', 'donisaputra23@example.com', NULL, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&h=400&fit=crop', '2024-04-06', 'Advanced', 0, 'L', NULL, NULL),
(472, 'siskaamelia24', '$2y$10$vN/8X4agMb5.LpHMzgbYWOExS63EoPnePrDc/LvnFcyy2XPYyUntm', 'user', NULL, 1, '2025-11-06 03:46:20', '2026-02-06 03:46:20', 'Siska Amelia', 'siskaamelia24@example.com', NULL, 'https://images.unsplash.com/photo-1633534578508-3603d6d6f228?w=400&h=400&fit=crop', '2024-10-06', 'Beginner', 0, 'P', NULL, NULL),
(473, 'andihakim25', '$2y$10$9yhVH92GmlV5BRIbz8Ta/uWuRj6.3VDufIgiEsIVbOKSWSWtrknta', 'user', NULL, 1, '2025-10-06 03:46:20', '2026-02-06 03:46:20', 'Andi Hakim', 'andihakim25@example.com', NULL, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop', '2024-04-06', 'Expert', 0, 'L', NULL, NULL),
(474, 'megasilviana26', '$2y$10$c5MOtCqKtDKBIO1pZ2Q.ye9jcmoktk2NPPr34W7BnjYECj7lEoQka', 'user', NULL, 1, '2025-10-06 03:46:20', '2026-02-06 03:46:20', 'Mega Silviana', 'megasilviana26@example.com', NULL, 'https://images.unsplash.com/photo-1628191138090-67c85854b73f?w=400&h=400&fit=crop', '2025-03-06', 'Advanced', 0, 'P', NULL, NULL),
(475, 'irfanbachdim27', '$2y$10$6OFr1sk91fPEbFrs6VKYmeYk1qF9yMLROTCg5lKgaimrqmgQDKWIW', 'user', NULL, 1, '2025-12-06 03:46:20', '2026-02-06 03:46:20', 'Irfan Bachdim', 'irfanbachdim27@example.com', NULL, 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?w=400&h=400&fit=crop', '2025-11-06', 'Intermediate', 0, 'L', NULL, NULL),
(476, 'gitagutawa28', '$2y$10$PaYCrKu4Ie8I9t4xEwYuwelGG6kyT1As0YirwOrVgSjJG2Huy9Kdy', 'user', NULL, 1, '2025-05-06 03:46:20', '2026-02-06 03:46:20', 'Gita Gutawa', 'gitagutawa28@example.com', NULL, 'https://images.unsplash.com/photo-1533038590840-1cde6e668a91?w=400&h=400&fit=crop', '2024-10-06', 'Expert', 0, 'P', NULL, NULL),
(477, 'kevinsanjaya29', '$2y$10$5aXAB4qd7/YQaRnEHpS3g.55MYn1Cro6LbAaVn/2D/842ZReh9Q6C', 'user', NULL, 1, '2026-01-06 03:46:20', '2026-02-06 03:46:20', 'Kevin Sanjaya', 'kevinsanjaya29@example.com', NULL, 'https://images.unsplash.com/photo-1488161628813-04466f872be2?w=400&h=400&fit=crop', '2024-11-06', 'Beginner', 0, 'L', NULL, NULL),
(478, 'greysiapolii30', '$2y$10$83Es0UaMcgKeP.hxLCDzgOGl6kUEt.Gvf13d76HWOtbK43tFvsD0e', 'user', NULL, 1, '2025-09-06 03:46:20', '2026-02-06 03:46:20', 'Greysia Polii', 'greysiapolii30@example.com', NULL, 'https://images.unsplash.com/photo-1541285168350-f9874a28c537?w=400&h=400&fit=crop', '2026-01-06', 'Intermediate', 0, 'P', NULL, NULL),
(479, 'budicahyadi31', '$2y$10$2daeaJ0CtNRMcvnLaJ1v8eRANhOJwFoqjUOHTvI2eUp.jPiQ7o.ym', 'user', NULL, 1, '2025-06-06 03:46:20', '2026-02-06 03:46:20', 'Budi Cahyadi', 'budicahyadi31@example.com', NULL, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=400&fit=crop', '2025-03-06', 'Beginner', 0, 'L', NULL, NULL),
(480, 'santimelani32', '$2y$10$15vuoGxUD76Xhk/TgxSE0uPRdx5O6z4LMZRAUHsNBkQwcqn68RVV2', 'user', NULL, 1, '2025-10-06 03:46:20', '2026-02-06 03:46:20', 'Santi Melani', 'santimelani32@example.com', NULL, 'https://images.unsplash.com/photo-1629813583597-2a5b672859ec?w=400&h=400&fit=crop', '2026-01-06', 'Advanced', 0, 'P', NULL, NULL),
(481, 'ekoprasetyo33', '$2y$10$lbC05pe/jMlbieBaXOKR8eFe5aJfL2eWXde0S9Uj/t2G6dJMYwXOy', 'user', NULL, 1, '2025-05-06 03:46:20', '2026-02-06 03:46:20', 'Eko Prasetyo', 'ekoprasetyo33@example.com', NULL, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop', '2024-11-06', 'Beginner', 0, 'L', NULL, NULL),
(482, 'lusifitriani34', '$2y$10$4/dlgBJvT2iTKE2QDgTLmOnOXp0T5D05urtWaSGGupTaDkXlerRZu', 'user', NULL, 1, '2025-03-06 03:46:20', '2026-02-06 03:46:20', 'Lusi Fitriani', 'lusifitriani34@example.com', NULL, 'https://images.unsplash.com/photo-1628191139360-4083564d03fd?w=400&h=400&fit=crop', '2024-06-06', 'Advanced', 0, 'P', NULL, NULL),
(483, 'fajarramadhan35', '$2y$10$UVryWHTwPcTb1DC44/ucoOQQBqzPgKYZDkMTUjfU3ryg6bjTzQ7yW', 'user', NULL, 1, '2025-06-06 03:46:20', '2026-02-06 03:46:20', 'Fajar Ramadhan', 'fajarramadhan35@example.com', NULL, 'https://images.unsplash.com/photo-1513910367299-bce8d8a0ebf6?w=400&h=400&fit=crop', '2025-11-06', 'Expert', 0, 'L', NULL, NULL),
(484, 'ratnasari36', '$2y$10$g52ro4OO0QluZy/oomVZZesqgofdW6FjNFqGBwGerK2ydxL9NjUSC', 'user', NULL, 1, '2025-05-06 03:46:20', '2026-02-06 03:46:20', 'Ratna Sari', 'ratnasari36@example.com', NULL, 'https://images.unsplash.com/photo-1628522695507-68b20e0e9095?w=400&h=400&fit=crop', '2024-12-06', 'Intermediate', 0, 'P', NULL, NULL),
(485, 'dikiwahyudi37', '$2y$10$kZBY5EFA9L6YM0/LRHijqOa/Qq9OVeNsMXT2zggbVxPrNJ6NjwHBC', 'user', NULL, 1, '2025-03-06 03:46:21', '2026-02-06 03:46:21', 'Diki Wahyudi', 'dikiwahyudi37@example.com', NULL, 'https://images.unsplash.com/photo-1551632432-c735e7a030be?w=400&h=400&fit=crop', '2024-07-06', 'Expert', 0, 'L', NULL, NULL),
(486, 'rinaamelia38', '$2y$10$MBd6GU5f8Iyqiv00fr6UZ.c.2/.8S1nvDW4cyju1XzwM67VoIgiSS', 'user', NULL, 1, '2025-03-06 03:46:21', '2026-02-06 03:46:21', 'Rina Amelia', 'rinaamelia38@example.com', NULL, 'https://images.unsplash.com/photo-1614271790610-867c234a974b?w=400&h=400&fit=crop', '2025-09-06', 'Expert', 0, 'P', NULL, NULL),
(487, 'asepsaepul39', '$2y$10$hTbTs131X8Ryxsg1GNYaL.jB1EbSmhAhz/1YgW2Fnd43EsAvX.i/q', 'user', NULL, 1, '2025-10-06 03:46:21', '2026-02-06 03:46:21', 'Asep Saepul', 'asepsaepul39@example.com', NULL, 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?w=400&h=400&fit=crop', '2025-11-06', 'Advanced', 0, 'L', NULL, NULL),
(488, 'yantisusanti40', '$2y$10$nAU87tvwD0.09Ii5GcNuOeZzR3J/ojbSqayeW.NA1gUav.K9W5aMm', 'user', NULL, 1, '2025-06-06 03:46:21', '2026-02-06 03:46:21', 'Yanti Susanti', 'yantisusanti40@example.com', NULL, 'https://images.unsplash.com/photo-1628522695507-68b20e0e9145?w=400&h=400&fit=crop', '2025-03-06', 'Beginner', 0, 'P', NULL, NULL),
(489, 'danikurnia41', '$2y$10$i3qe3kVPkxPch2VT.PrALecQFolM5AIuKjLYvorWMuY0Uw2by/wGO', 'user', NULL, 1, '2025-04-06 03:46:21', '2026-02-06 03:46:21', 'Dani Kurnia', 'danikurnia41@example.com', NULL, 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=400&h=400&fit=crop', '2025-03-06', 'Expert', 0, 'L', NULL, NULL),
(490, 'merylestari42', '$2y$10$jElkwpMJCtGsHJVKwpXrue5Ic1QUITTp0cWz/JWZxxEM./spH6sk6', 'user', NULL, 1, '2025-08-06 03:46:21', '2026-02-06 03:46:21', 'Mery Lestari', 'merylestari42@example.com', NULL, 'https://images.unsplash.com/photo-1614271929944-8848c772e42b?w=400&h=400&fit=crop', '2024-06-06', 'Beginner', 0, 'P', NULL, NULL),
(491, 'agussalim43', '$2y$10$oUctAg47DboLer5Xz6X5l.oAvuriKmQUdCDPYsycHHglNGxdRyHAq', 'user', NULL, 1, '2025-04-06 03:46:21', '2026-02-06 03:46:21', 'Agus Salim', 'agussalim43@example.com', NULL, 'https://images.unsplash.com/photo-1504257432389-52343af06ae3?w=400&h=400&fit=crop', '2024-12-06', 'Expert', 0, 'L', NULL, NULL),
(492, 'fitrihandayani44', '$2y$10$/J5Gzan12p9xRQNAuiZ1xO9I7OzXD1rni.ATeUjdeaFOhkUT8ZrYq', 'user', NULL, 1, '2025-05-06 03:46:21', '2026-02-06 03:46:21', 'Fitri Handayani', 'fitrihandayani44@example.com', NULL, 'https://images.unsplash.com/photo-1506468203959-a06a860af7f0?w=400&h=400&fit=crop', '2024-08-06', 'Expert', 0, 'P', NULL, NULL),
(493, 'herisusanto45', '$2y$10$lc53Q2VZHRdtHnVLTR3eHOAsnxEet/H.8GHflrN3IvrXglxuaZ18S', 'user', NULL, 1, '2025-08-06 03:46:21', '2026-02-06 03:46:21', 'Heri Susanto', 'herisusanto45@example.com', NULL, 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=400&h=400&fit=crop', '2024-06-06', 'Expert', 0, 'L', NULL, NULL),
(494, 'ninakartika46', '$2y$10$bYy/vECkjHO4n3XMc23J2udVYa6oGdeFyhn0U9K2v.eQtC4ErmG2.', 'user', NULL, 1, '2025-11-06 03:46:21', '2026-02-06 03:46:21', 'Nina Kartika', 'ninakartika46@example.com', NULL, 'https://images.unsplash.com/photo-1589156229687-496a31ad1d1f?w=400&h=400&fit=crop', '2024-07-06', 'Expert', 0, 'P', NULL, NULL),
(495, 'joniiskandar47', '$2y$10$CGth9lcLRexbTVvBVzHpm.1CKie/6CzOGjgWNwdY0bA2JlPm6R.QW', 'user', NULL, 1, '2025-06-06 03:46:21', '2026-02-06 03:46:21', 'Joni Iskandar', 'joniiskandar47@example.com', NULL, 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=400&fit=crop', '2025-08-06', 'Advanced', 0, 'L', NULL, NULL),
(496, 'dewipersik48', '$2y$10$XA.p.mjScHMpin8hayjjAesETwdmVGVGrFJuYGP14dVIlohg9Uam2', 'user', NULL, 1, '2025-02-06 03:46:21', '2026-02-06 03:46:21', 'Dewi Persik', 'dewipersik48@example.com', NULL, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=400&fit=crop', '2024-05-06', 'Beginner', 0, 'L', NULL, NULL),
(497, 'baimwong49', '$2y$10$2Cf74ThKe6cPXADuUaVjG.w3U7mqaHrP8o/FT3YhIap0ix8/y45LS', 'user', NULL, 1, '2025-04-06 03:46:21', '2026-02-06 03:46:21', 'Baim Wong', 'baimwong49@example.com', NULL, 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop', '2026-01-06', 'Advanced', 0, 'L', NULL, NULL),
(498, 'raffiahmad50', '$2y$10$5DJP1svluwSTdvg0pNXcteuydVKSxEdTeZdvy0wJcLgNUvfFCS3tS', 'user', NULL, 1, '2025-05-06 03:46:21', '2026-02-06 03:46:21', 'Raffi Ahmad', 'raffiahmad50@example.com', NULL, 'https://images.unsplash.com/photo-1513910367299-bce8d8a0ebf6?w=400&h=400&fit=crop', '2024-10-06', 'Advanced', 0, 'L', NULL, NULL),
(499, 'faishal', '$2y$10$y/OpFzs1K7Ze/B87byKG1eUnaG7C0gqLSd55nMiWiXkby0XDy2/4G', 'user', NULL, 1, '2026-02-07 03:12:26', '2026-02-07 03:12:26', 'faishal abdurrrahman', 'faishal@gmail.com', NULL, 'https://ui-avatars.com/api/?name=faishal+abdurrrahman&background=DC2626&color=ffffff&size=256&bold=1&rounded=1', '2026-02-07', 'Beginner', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_achievements`
--

CREATE TABLE `user_achievements` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `achievement_type` varchar(50) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `earned` tinyint(1) DEFAULT 0,
  `earned_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_achievements`
--

INSERT INTO `user_achievements` (`id`, `user_id`, `achievement_type`, `title`, `description`, `earned`, `earned_at`) VALUES
(13, 11, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(14, 11, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(15, 11, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(16, 11, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(17, 11, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(18, 11, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(37, 15, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(38, 15, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(39, 15, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(40, 15, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(41, 15, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(42, 15, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(43, 16, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(44, 16, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(45, 16, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(46, 16, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(47, 16, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(48, 16, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(49, 17, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(50, 17, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(51, 17, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(52, 17, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(53, 17, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(54, 17, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(61, 19, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(62, 19, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(63, 19, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(64, 19, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(65, 19, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(66, 19, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(67, 20, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(68, 20, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(69, 20, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(70, 20, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(71, 20, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(72, 20, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(73, 21, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(74, 21, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(75, 21, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(76, 21, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(77, 21, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(78, 21, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(79, 22, 'first_summit', 'First Summit', 'Completed your first mountain climb', 1, '2026-01-23 20:29:44'),
(80, 22, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(81, 22, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(82, 22, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 1, '2026-01-23 20:42:56'),
(83, 22, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(84, 22, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(85, 23, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(86, 23, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(87, 23, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(88, 23, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(89, 23, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(90, 23, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(91, 24, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(92, 24, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(93, 24, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(94, 24, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(95, 24, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(96, 24, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(97, 25, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(98, 25, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(99, 25, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(100, 25, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(101, 25, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(102, 25, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(103, 118, 'first_summit', 'First Summit', 'Completed your first mountain climb', 1, '2026-02-06 01:15:09'),
(104, 118, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(105, 118, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(106, 118, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(107, 118, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(108, 118, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL),
(109, 499, 'first_summit', 'First Summit', 'Completed your first mountain climb', 0, NULL),
(110, 499, 'review_master', 'Review Master', 'Written 5+ detailed reviews', 0, NULL),
(111, 499, 'explorer', 'Explorer', 'Added 10+ mountains to favorites', 0, NULL),
(112, 499, 'expert_climber', 'Expert Climber', 'Climbed 10+ mountains', 0, NULL),
(113, 499, 'community_helper', 'Community Helper', 'Received 100+ helpful votes', 0, NULL),
(114, 499, 'peak_master', 'Peak Master', 'Climbed 20+ mountains', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `water_sources`
--

CREATE TABLE `water_sources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gunung_id` bigint(20) UNSIGNED NOT NULL,
  `jalur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `status` enum('melimpah','kecil','kering') NOT NULL DEFAULT 'melimpah',
  `foto` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `water_sources`
--

INSERT INTO `water_sources` (`id`, `gunung_id`, `jalur_id`, `user_id`, `nama_lokasi`, `latitude`, `longitude`, `status`, `foto`, `is_verified`, `created_at`, `updated_at`) VALUES
(3, 14, NULL, 22, 'POS 2', -1.70110000, 101.26550000, 'melimpah', 'water_sources/wb6tmcWE6JZ8nPYvMY7xzMbdmZBnUJXWRWOrhN0r.jpg', 0, '2026-01-22 19:22:29', '2026-01-22 19:22:29'),
(4, 14, NULL, 118, 'pos', 0.00000000, 0.00000000, 'melimpah', 'water_sources/MLDdszQ73k5fGvZqtEOcnUh9rF9fhgqlHHA818Jl.jpg', 0, '2026-01-31 20:27:01', '2026-01-31 20:27:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan_gunung`
--
ALTER TABLE `aturan_gunung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gunung_id` (`gunung_id`);

--
-- Indexes for table `checkpoints`
--
ALTER TABLE `checkpoints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checkpoints_jalur_id_foreign` (`jalur_id`);

--
-- Indexes for table `climbing_history`
--
ALTER TABLE `climbing_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `gunung_id` (`gunung_id`),
  ADD KEY `jalur_id` (`jalur_id`);

--
-- Indexes for table `edukasis`
--
ALTER TABLE `edukasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_edukasi_gunung` (`gunung_id`);

--
-- Indexes for table `emergency_guides`
--
ALTER TABLE `emergency_guides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id_favorite`),
  ADD KEY `fk_favorites_user` (`id_user`),
  ADD KEY `fk_favorites_gunung` (`gunung_id`);

--
-- Indexes for table `gears`
--
ALTER TABLE `gears`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_guides_gunung` (`gunung_id`);

--
-- Indexes for table `gunungs`
--
ALTER TABLE `gunungs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gunung_gear`
--
ALTER TABLE `gunung_gear`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jalurs`
--
ALTER TABLE `jalurs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jalurs_gunungs` (`gunung_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `kondisi_gunung`
--
ALTER TABLE `kondisi_gunung`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_gunung` (`gunung_id`),
  ADD KEY `fk_jalur` (`jalur_id`);

--
-- Indexes for table `kontak_darurat`
--
ALTER TABLE `kontak_darurat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gunung_id` (`gunung_id`);

--
-- Indexes for table `laporan_user`
--
ALTER TABLE `laporan_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_laporan_user` (`user_id`),
  ADD KEY `fk_laporan_gunung` (`gunung_id`),
  ADD KEY `fk_laporan_jalur` (`jalur_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id_photo`),
  ADD KEY `fk_photos_gunungs` (`gunung_id`),
  ADD KEY `fk_photos_jalurs` (`jalur_id`);

--
-- Indexes for table `photo_comments`
--
ALTER TABLE `photo_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `photo_comments_photo_id_foreign` (`photo_id`);

--
-- Indexes for table `photo_likes`
--
ALTER TABLE `photo_likes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_review_user` (`user_id`),
  ADD KEY `fk_review_gunung` (`gunung_id`),
  ADD KEY `fk_review_jalur` (`jalur_id`);

--
-- Indexes for table `review_helpful`
--
ALTER TABLE `review_helpful`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_helpful` (`review_id`,`user_id`),
  ADD KEY `fk_helpful_review` (`review_id`),
  ADD KEY `fk_helpful_user` (`user_id`);

--
-- Indexes for table `signal_points`
--
ALTER TABLE `signal_points`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sos_alerts_user_id_index` (`user_id`),
  ADD KEY `sos_alerts_status_index` (`status`),
  ADD KEY `sos_alerts_gunung_id_index` (`gunung_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `users_gunung_id_foreign` (`gunung_id`);

--
-- Indexes for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `water_sources`
--
ALTER TABLE `water_sources`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan_gunung`
--
ALTER TABLE `aturan_gunung`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `checkpoints`
--
ALTER TABLE `checkpoints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `climbing_history`
--
ALTER TABLE `climbing_history`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `edukasis`
--
ALTER TABLE `edukasis`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `emergency_guides`
--
ALTER TABLE `emergency_guides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id_favorite` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `gears`
--
ALTER TABLE `gears`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `gunungs`
--
ALTER TABLE `gunungs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `gunung_gear`
--
ALTER TABLE `gunung_gear`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=538;

--
-- AUTO_INCREMENT for table `jalurs`
--
ALTER TABLE `jalurs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kondisi_gunung`
--
ALTER TABLE `kondisi_gunung`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kontak_darurat`
--
ALTER TABLE `kontak_darurat`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `laporan_user`
--
ALTER TABLE `laporan_user`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
  MODIFY `id_photo` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `photo_comments`
--
ALTER TABLE `photo_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `photo_likes`
--
ALTER TABLE `photo_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4491;

--
-- AUTO_INCREMENT for table `review_helpful`
--
ALTER TABLE `review_helpful`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `signal_points`
--
ALTER TABLE `signal_points`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=579;

--
-- AUTO_INCREMENT for table `sos_alerts`
--
ALTER TABLE `sos_alerts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=500;

--
-- AUTO_INCREMENT for table `user_achievements`
--
ALTER TABLE `user_achievements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `water_sources`
--
ALTER TABLE `water_sources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aturan_gunung`
--
ALTER TABLE `aturan_gunung`
  ADD CONSTRAINT `aturan_gunung_ibfk_1` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `checkpoints`
--
ALTER TABLE `checkpoints`
  ADD CONSTRAINT `checkpoints_jalur_id_foreign` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `climbing_history`
--
ALTER TABLE `climbing_history`
  ADD CONSTRAINT `climbing_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `climbing_history_ibfk_2` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `climbing_history_ibfk_3` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `edukasis`
--
ALTER TABLE `edukasis`
  ADD CONSTRAINT `fk_edukasi_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorites_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favorites_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `guides`
--
ALTER TABLE `guides`
  ADD CONSTRAINT `fk_guides_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jalurs`
--
ALTER TABLE `jalurs`
  ADD CONSTRAINT `fk_jalurs_gunungs` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kondisi_gunung`
--
ALTER TABLE `kondisi_gunung`
  ADD CONSTRAINT `fk_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jalur` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kontak_darurat`
--
ALTER TABLE `kontak_darurat`
  ADD CONSTRAINT `kontak_darurat_ibfk_1` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `laporan_user`
--
ALTER TABLE `laporan_user`
  ADD CONSTRAINT `fk_laporan_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_laporan_jalur` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_laporan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `fk_photos_gunungs` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_photos_jalurs` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `photo_comments`
--
ALTER TABLE `photo_comments`
  ADD CONSTRAINT `photo_comments_photo_id_foreign` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`id_photo`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_review_gunung` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_jalur` FOREIGN KEY (`jalur_id`) REFERENCES `jalurs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `review_helpful`
--
ALTER TABLE `review_helpful`
  ADD CONSTRAINT `fk_helpful_review` FOREIGN KEY (`review_id`) REFERENCES `reviews` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_helpful_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_gunung_id_foreign` FOREIGN KEY (`gunung_id`) REFERENCES `gunungs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_achievements`
--
ALTER TABLE `user_achievements`
  ADD CONSTRAINT `user_achievements_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;