-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 17, 2024 at 04:17 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `she`
--

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `company_id` int(4) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `company_sub_name` varchar(100) NOT NULL,
  `company_subname_title` varchar(20) NOT NULL,
  `company_title` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`company_id`, `company_name`, `company_sub_name`, `company_subname_title`, `company_title`) VALUES
(100, 'HEAD OFFICE', 'Head Office', 'HO', 'HO'),
(111, 'KORINDO', 'PT. Dongbang Development', 'DD', 'DD'),
(112, 'KORINDO', 'PT. Aspex Kumbong', 'AK', 'AK'),
(113, 'KORINDO', 'PT. Bimaruna Marga Jaya', 'BMJ', 'BMJ'),
(114, 'KORINDO', 'PT. Bimaruna Jaya', 'BRJ', 'BRJ'),
(115, 'KORINDO', 'PT. Korindo Heavy Industry', 'KHI', 'KHI'),
(116, 'KORINDO', 'PT. Kenertec Power System', 'KPS', 'KPS'),
(117, 'KORINDO', 'PT. Belantara Subur', 'BS', 'BS'),
(118, 'KORINDO', 'PT. Balikpapan Wana Lestari', 'BWL', 'BWL'),
(120, 'KORINDO', 'PT. Korindo Ariabima Sari', 'KABS', 'KABS'),
(121, 'KORINDO', 'PT. Korintiga Hutani (HTI)', 'KTH HTI', 'KTH HTI'),
(122, 'KORINDO', 'PT. Korintiga Hutani (Industri)', 'KTHIND', 'KTH INDUSTRY'),
(124, 'KORINDO', 'PT. Korindo Abadi', 'KA', 'KA'),
(126, 'KORINDO', 'PT. Inocin Abadi', 'IA', 'IA'),
(127, 'KORINDO', 'PT. Tunas Timber Lestari', 'TTL', 'TTL'),
(128, 'KORINDO', 'PT. Panbers Jaya', 'PJ', 'PJ'),
(129, 'KORINDO & TSE', 'PPA / ASIKI', 'PPAMGMT', 'PPA MANAGEMENT'),
(130, 'TSE', 'PT. Tunas Sawa Erma A', 'TSEA', 'TSE A'),
(131, 'TSE', 'PT. Tunas Sawa Erma B', 'TSEB', 'TSE B'),
(132, 'TSE', 'PT. Berkat Cipta Abadi', 'BCA', 'BCA'),
(133, 'TSE', 'PT. Papua Agro Lestari', 'PAL', 'PAL'),
(134, 'TSE', 'PT. Dongin Prabhawa', 'DP', 'DP'),
(135, 'TSE', 'PT. Gelora Mandiri Membangun', 'GMM', 'GMM');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `employee_id` int(11) NOT NULL,
  `employee_name` varchar(200) NOT NULL,
  `employee_dept` int(11) NOT NULL,
  `employee_jabat` int(11) NOT NULL,
  `employee_company` int(11) NOT NULL,
  `employee_email` varchar(200) NOT NULL,
  `employee_avatar` varchar(255) NOT NULL,
  `employee_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`employee_id`, `employee_name`, `employee_dept`, `employee_jabat`, `employee_company`, `employee_email`, `employee_avatar`, `employee_status`) VALUES
(100, 'JANG WOO SANG', 374, 207, 122, 'wsjang@korindo.co.id', '', 2),
(874, 'Mun Sungho', 352, 207, 112, 'munsh@korindo.co.id', '', 1),
(947, 'Kang Sunggu', 348, 207, 112, 'kang8322@korindo.co.id', '', 1),
(958, 'Kim Geuntae', 410, 207, 112, 'gtkim@korindo.co.id', '', 1),
(1119, 'Setiyono', 305, 306, 100, 'setiyono@korindo.co.id', '', 1),
(1122, 'DONA SETIAWAN', 417, 202, 120, 'donasetiawan27@gmail.com', '', 1),
(1137, 'AGUNG PRANDIKA', 419, 204, 120, 'agungprandikas8@gmail.com', '', 1),
(1208, 'RENDY', 305, 306, 100, 'rendy@korindo.co.id', 'avatar.jpg', 1),
(100001, 'JIMMY', 305, 306, 100, 'jimmymf@korindo.co.id', 'avatar.jpg', 1),
(100008, 'ADYA P', 305, 306, 100, 'adyapradhana@korindo.co.id', '', 0),
(100010, 'HERI', 417, 201, 100, 'herysusanto@korindo.co.id', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `event_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `modul_hse`
--

CREATE TABLE `modul_hse` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `tgl` date NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `modul_hse`
--

INSERT INTO `modul_hse` (`id`, `foto`, `title`, `subtitle`, `tgl`, `description`) VALUES
(1, 'SFT.png', 'Performance', '<p class=\"java\">Metode untuk pengukuran dan pemantauan kinerja K3 secara teratur sebagai satu kesatuan bagian dari keseluruhan sistem manajemen Perusahaan</p>', '0000-00-00', ''),
(2, 'legal.png', 'Legal Document', '<p class=\"python\">Dokumen tersebut membahas tentang aspek-aspek hukum dan pedoman keselamatan dan kesehatan kerja (K3) di Lingkungan Kerja</p>', '0000-00-00', ''),
(3, 'competence2.png', 'Personnel Competence', '<p class=\"cSharp\">Merupakan salah satu pekerjaan yang memiliki tugas dan tanggung jawab besar karena profesi berhubungan dengan kesehatan dan keselamatan kerja semua orang yang terlibat dalam sebuah instansi.</p>', '0000-00-00', ''),
(4, 'testing.png', 'Testing & Measurement', '<p class=\"php\">Pengujian merupakan kegiatan pengetesan dan pengukuran kondisi Lingkungan Kerja yang bersumber dari alat, bahan, dan proses kerja</p>', '0000-00-00', ''),
(5, 'compliance.png', 'Compliance', '<p class=\"vb\">Identifikasi risiko dan pengawasan kepatuhan K3 (Keselamatan dan Kesehatan Kerja) memiliki hubungan yang erat dengan Risk and Compliance Management K3</p>', '0000-00-00', '');

-- --------------------------------------------------------

--
-- Table structure for table `m_ak3u`
--

CREATE TABLE `m_ak3u` (
  `id` int(11) NOT NULL,
  `tipe` varchar(30) NOT NULL,
  `personal` varchar(100) NOT NULL,
  `class` varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_ak3u`
--

INSERT INTO `m_ak3u` (`id`, `tipe`, `personal`, `class`) VALUES
(1, 'P01', 'AK3U', 'A'),
(2, 'P02', 'AUDITOR SMK3', 'A'),
(3, 'P03', 'K3 LINGKER', 'A'),
(4, 'P04', 'DOKTER', 'A'),
(5, 'P05', 'PARAMEDIS', 'A'),
(6, 'P06', 'P3K', 'A'),
(7, 'P07', 'AHLI', 'B'),
(8, 'P08', 'OPERATOR', 'B'),
(9, 'P09', 'TEKNISI', 'B'),
(10, 'P10', 'AHLI', 'C'),
(11, 'P11', 'PETUGAS', 'C'),
(12, 'P12', 'PETUGAS\r\n', 'D'),
(13, 'P13', 'KOORDINATOR', 'D'),
(14, 'P14', 'REGU', 'D'),
(15, 'P15', 'AHLI', 'D'),
(16, 'P16', 'AHLI', 'E'),
(17, 'P17', 'TEKNISI', 'E'),
(18, 'P18', 'PETUGAS\r\n', 'F'),
(19, 'P19', 'RESCUER', 'F'),
(20, 'P20', 'TKBT', 'G'),
(21, 'P21', 'TKPK', 'G'),
(22, 'P23', 'OPERATOR', 'H'),
(23, 'P24', 'TEKNISI', 'H'),
(24, 'P25', 'JURU', 'I');

-- --------------------------------------------------------

--
-- Table structure for table `m_cidera`
--

CREATE TABLE `m_cidera` (
  `id` int(11) NOT NULL,
  `cidera_name` varchar(200) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_cidera`
--

INSERT INTO `m_cidera` (`id`, `cidera_name`, `keterangan`, `status`) VALUES
(1, 'Mata/Eye (s)', '', 0),
(2, 'Lengan/Arm (s)', '', 0),
(3, 'Jari Tangan/Finger (s)', '', 0),
(4, 'Jari Kaki/Toe ', '', 0),
(5, 'Batang Tubuh/Body', '', 0),
(6, 'Sistem Tubuh', '', 0),
(7, 'Tungkai/ Leg', '', 0),
(8, 'Punggung/Back', '', 0),
(9, 'Kaki/Feet', '', 0),
(10, 'Tangan/Hand', '', 0),
(11, 'Lainnya', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `m_dept`
--

CREATE TABLE `m_dept` (
  `id` int(11) NOT NULL,
  `dept_id` int(10) NOT NULL,
  `dept_name` varchar(200) NOT NULL,
  `dept_sub` varchar(50) NOT NULL,
  `dept_company` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_dept`
--

INSERT INTO `m_dept` (`id`, `dept_id`, `dept_name`, `dept_sub`, `dept_company`) VALUES
(1, 301, 'Management', '', 100),
(2, 302, 'Finance', '', 100),
(3, 303, 'Accounting', '', 100),
(4, 304, 'GA', '', 100),
(5, 305, 'HRD', '', 100),
(6, 306, 'IT', '', 100),
(7, 307, 'Engineering', '', 100),
(8, 308, 'Logistic', '', 100),
(9, 309, 'Mechanical', '', 100),
(10, 310, 'Accounting', '', 100),
(11, 311, 'Chemical', '', 100),
(12, 312, 'Plantation', '', 100),
(13, 313, 'CSR', '', 100),
(14, 314, 'Electric', '', 100),
(15, 315, 'HRD & GA', '', 115),
(16, 316, 'ACCOUNTING', '', 115),
(17, 317, 'PURCHASING', '', 115),
(18, 318, 'MAINTENANCE', '', 115),
(19, 319, 'ENGINEERING', '', 115),
(20, 320, 'QA-QC', '', 115),
(21, 321, 'LOGISTIK', '', 115),
(22, 322, 'PRODUKSI-SS', '', 115),
(23, 323, 'PRODUKSI-SPV', '', 115),
(24, 324, 'R & D-SPV', '', 115),
(25, 325, 'Binamarga', '', 121),
(26, 326, 'Perencanaan', '', 121),
(27, 327, 'Tanam Pelihara', '', 121),
(28, 328, 'HRGA', '', 121),
(29, 329, 'PMDH', '', 121),
(30, 330, 'Elektrik', '', 121),
(31, 331, 'HTR', '', 121),
(32, 332, 'Lingkungan', '', 121),
(33, 333, 'Litbang', '', 121),
(34, 334, 'Persemaian', '', 121),
(35, 335, 'Produksi', '', 121),
(36, 336, 'Supply', '', 121),
(37, 337, 'Workshop', '', 121),
(38, 338, 'Keuangan', '', 121),
(39, 339, 'HRD-GA', 'Umum', 112),
(40, 340, 'HSE ', 'Umum', 112),
(41, 341, 'Security', 'Umum', 112),
(42, 342, 'Carpenter', 'Umum', 112),
(43, 343, 'Pemadam', 'Umum', 112),
(44, 344, 'Gudang ONP', 'Produksi 1', 112),
(45, 345, 'Sorting 2', 'Produksi 1', 112),
(46, 346, 'Sorting 3', 'Produksi 1', 112),
(47, 347, 'SPE 2', 'Produksi 1', 112),
(48, 348, 'SPE 3', 'Produksi 1', 112),
(49, 349, 'PM 2', 'Produksi 2', 112),
(50, 350, 'PM 3', 'Produksi 2', 112),
(51, 351, 'TMC 1', 'Produksi 2', 112),
(52, 352, 'Gudang Produksi', 'Produksi 2', 112),
(53, 353, 'Papercore', 'Produksi 2', 112),
(54, 354, 'Substation', 'Electric', 112),
(55, 355, 'Cogen-Turbin', 'Electric', 112),
(56, 356, 'Coal Boiler', 'Electric', 112),
(57, 357, 'Maintenance', 'Engineering', 112),
(58, 358, 'Workshop', 'Engineering', 112),
(59, 359, 'Mekanik', 'EngineeringEngineering', 112),
(60, 360, 'Incinerator', 'Engineering', 112),
(61, 361, 'Production Innovation (PI) ', 'Production Innovation (PI) ', 112),
(62, 362, 'WWT-FWT', 'WWT-FWT', 112),
(63, 363, 'PMT', 'Project Management', 115),
(64, 364, 'HRD-GA', 'HRDGA', 122),
(65, 365, 'Security', 'Security', 122),
(66, 366, 'Safety', 'HSE', 122),
(67, 367, 'Environment', 'HSE', 122),
(68, 368, 'Health', 'HSE', 122),
(69, 369, 'Loading', 'Produksi', 122),
(70, 370, 'Faktur', 'Produksi', 122),
(71, 371, 'Chipmill', 'Chipmill', 122),
(72, 372, 'Pellet Mill', 'Pellet Mill', 122),
(73, 373, 'Bengkel', 'Bengkel', 122),
(74, 374, 'Maintenance', 'Maintenance', 122),
(75, 375, 'Boiler', 'Boiler', 122),
(76, 376, 'Elektrik', 'Elektrik', 122),
(77, 377, 'Purchasing', 'Purchasing', 122),
(78, 378, 'Binamarga', 'Binamarga', 122),
(79, 379, 'HRD', 'UMUM', 113),
(80, 380, 'GA & DRIVER', 'UMUM', 113),
(81, 381, 'BSF', 'UMUM', 113),
(82, 382, 'HSE', 'UMUM', 113),
(83, 383, 'Outsourcing', 'UMUM', 113),
(84, 384, 'Security', 'UMUM', 113),
(85, 385, 'Cleaning Service', 'UMUM', 113),
(86, 386, 'Landscape', 'UMUM', 113),
(87, 387, 'Staff Operational', 'SPBU', 113),
(88, 388, 'Kasir', 'SPBU', 113),
(89, 389, 'Kepala Regu', 'SPBU', 113),
(90, 390, 'Operator', 'SPBU', 113),
(91, 391, 'Finance', 'Finance', 113),
(92, 392, 'Marketing', 'Marketing', 113),
(93, 393, 'Maintenance Engineering', 'Maintenance Engineering', 113),
(94, 394, 'UMUM', 'Umum', 133),
(95, 395, 'UMUM', 'Humas', 133),
(96, 396, 'UMUM', 'Kasir', 133),
(97, 397, 'UMUM', 'Klinik', 133),
(98, 398, 'HR', 'HR', 133),
(99, 399, 'PERENCANAAN', 'PERENCANAAN', 133),
(100, 400, 'BENGKEL', 'BENGKEL', 133),
(101, 401, 'LOGISTIK', 'LOGISTIK', 133),
(102, 402, 'BINAMARGA', 'BINAMARGA', 133),
(103, 403, 'DIV 1', 'Afd 1', 133),
(104, 404, 'DIV 1', 'Afd 2', 133),
(105, 405, 'DIV 2', 'Afd 3', 133),
(106, 406, 'DIV 2', 'Afd 4', 133),
(107, 407, 'DIV 3', 'Afd 6', 133),
(108, 408, 'DIV 3', 'Afd 7', 133),
(109, 409, 'DIV 4', 'Afd 5', 133),
(110, 110, 'SECURITY', 'SECURITY', 133),
(111, 410, 'Purchasing', 'Umum', 112),
(112, 411, 'Accounting', 'Umum', 112),
(113, 413, 'ELECTRIC', 'Umum', 112),
(114, 414, 'Produksi 1', '', 120),
(115, 415, 'Produksi 2', '', 120),
(116, 416, 'Chemical', '', 120),
(117, 417, 'Bengkel', '', 120),
(118, 418, 'Mekanik', '', 120),
(119, 419, 'Listrik', '', 120),
(120, 420, 'Boiler', '', 120),
(121, 421, 'HRD', '', 120),
(122, 422, 'PPIC', '', 120),
(123, 423, 'SUPPLY LOGISTIK', '', 120),
(124, 424, 'QUALITY CONTROL', '', 120),
(125, 425, 'KEUANGAN', 'KEUANGAN', 120);

-- --------------------------------------------------------

--
-- Table structure for table `m_jabat`
--

CREATE TABLE `m_jabat` (
  `id` int(11) NOT NULL,
  `jabat_id` int(2) NOT NULL,
  `jabat_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_jabat`
--

INSERT INTO `m_jabat` (`id`, `jabat_id`, `jabat_name`) VALUES
(1, 201, 'Operator'),
(2, 202, 'Staff'),
(3, 203, 'Officer'),
(4, 204, 'Manajer'),
(5, 205, 'Supplier/Mitra Kerja/Kontraktor'),
(13, 306, 'Adminisrator');

-- --------------------------------------------------------

--
-- Table structure for table `m_jenis_kec`
--

CREATE TABLE `m_jenis_kec` (
  `id` int(11) NOT NULL,
  `jenis_kec` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `m_jenis_kec`
--

INSERT INTO `m_jenis_kec` (`id`, `jenis_kec`, `keterangan`, `status`) VALUES
(1, 'Menabrak sesuatu', '', 0),
(2, 'Ditabrak sesuatu', '', 0),
(3, 'Jatuh atau kejatuhan', '', 0),
(4, 'Jatuh pada permukaan yang sama ( tergelincir/ terpeleset/ terjatuh/ terguling )', '', 0),
(5, 'Kontak dengan permukaan kerja (barang kasar/ tajam/ tersayat        ', '', 0),
(6, 'Terjepit didalam/diantara atau terkait pada', '', 0),
(7, 'Terkena suhu yang ekstrim (luka baker heat stroke,         Frostbite, dll )', '', 0),
(8, 'Kontak dengan listrik, radiasi, bahan kimia, racun, dll', '', 0),
(9, 'Masuknya benda asing (debu, serpihan logam, dll) ketubuh ( mata, kulit, dll )', '', 0),
(10, 'Tekanan berlebihan/beban berlebihan digunakan secara berlebihan ( dipaksakan )', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `m_kriteria_inspeksi`
--

CREATE TABLE `m_kriteria_inspeksi` (
  `id` int(11) NOT NULL,
  `kode` varchar(2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(200) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `cover_img` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `address`, `cover_img`) VALUES
(1, 'BUNINJO INNOVATION', 'jimmymf@korindo.co.id', '087770409250', 'JL MT Haryono', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_alat`
--

CREATE TABLE `tb_alat` (
  `id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `alat` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_alat`
--

INSERT INTO `tb_alat` (`id`, `alat_id`, `alat`, `ket`) VALUES
(1, 1, 'Kendaraan', ''),
(2, 2, 'Alat Berat', ''),
(3, 3, 'Peralatan', ''),
(4, 4, 'Lainnya', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_equip`
--

CREATE TABLE `tb_equip` (
  `id` int(11) NOT NULL,
  `no_equip` varchar(10) NOT NULL,
  `nama_equip` varchar(255) NOT NULL,
  `type_equip` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_equip`
--

INSERT INTO `tb_equip` (`id`, `no_equip`, `nama_equip`, `type_equip`) VALUES
(1, 'E01', 'GENSET', 'PTP'),
(2, 'E02', 'FURNACE', 'PTP'),
(3, 'E03', 'MESIN BUBUT', 'PTP'),
(4, 'E04', 'PERKAKAS', 'PTP'),
(5, 'E05', 'FORKLIFT', 'PAA'),
(6, 'E06', 'CRANE', 'PAA'),
(7, 'E07', 'HOIST', 'PAA'),
(8, 'E08', 'CONVEYOR', 'PAA'),
(9, 'E09', 'LIFT', 'PAA'),
(10, 'E10', 'LOADER', 'PAA'),
(11, 'E11', 'EXCAVATOR', 'PAA'),
(12, 'E12', 'DUMP TRUCK', 'PAA'),
(13, 'E13', 'BOILER', 'PUBT'),
(14, 'E14', 'TANGKI GAS', 'PUBT'),
(15, 'E15', 'TANGKI SOLAR', 'PUBT'),
(16, 'E16', 'CHILLER', 'PUBT'),
(17, 'E17', 'TANGKI TIMBUN', 'PUBT'),
(18, 'E18', 'COMPRESSOR', 'PUBT');

-- --------------------------------------------------------

--
-- Table structure for table `tb_info_category`
--

CREATE TABLE `tb_info_category` (
  `id` bigint(10) NOT NULL,
  `no_dok` varchar(15) NOT NULL,
  `frequency_rate` int(2) NOT NULL,
  `severity_rate` int(2) NOT NULL,
  `unsafe_action` int(2) NOT NULL,
  `unsafe_condition` int(2) NOT NULL,
  `nearmiss` int(2) NOT NULL,
  `first_aid_case` int(2) NOT NULL,
  `medical_treatment` int(2) NOT NULL,
  `restricted_work` int(2) NOT NULL,
  `lost_time` int(2) NOT NULL,
  `fatality` int(2) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='List Category Accident' ROW_FORMAT=COMPRESSED;

--
-- Dumping data for table `tb_info_category`
--

INSERT INTO `tb_info_category` (`id`, `no_dok`, `frequency_rate`, `severity_rate`, `unsafe_action`, `unsafe_condition`, `nearmiss`, `first_aid_case`, `medical_treatment`, `restricted_work`, `lost_time`, `fatality`, `tgl`) VALUES
(28, 'HS.HO.2400001', 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, '0000-00-00'),
(29, 'HS.HO.2400002', 0, 0, 0, 0, 0, 6, 0, 0, 0, 0, '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_inf_kec`
--

CREATE TABLE `tb_inf_kec` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(200) NOT NULL,
  `no_lap` varchar(200) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `jabat_id` int(11) NOT NULL,
  `jkel` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `lokasi` int(11) NOT NULL,
  `alat` varchar(200) NOT NULL,
  `nomor_alat` varchar(200) NOT NULL,
  `desc_kec` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_inf_kor_kec`
--

CREATE TABLE `tb_inf_kor_kec` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(15) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `usia` varchar(2) NOT NULL,
  `jns_kel` varchar(20) NOT NULL,
  `jabatan` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `dept` int(11) NOT NULL,
  `lama_kerja` int(11) NOT NULL,
  `lokasi` int(11) NOT NULL,
  `alat` varchar(200) NOT NULL,
  `nomor_alat` varchar(200) NOT NULL,
  `desc_kec` varchar(200) NOT NULL,
  `tgl` date NOT NULL,
  `hari` int(11) NOT NULL,
  `rekomendasi` varchar(255) NOT NULL,
  `app_emp_pic` varchar(10) NOT NULL,
  `app_pic` int(11) NOT NULL,
  `app_emp_mgr` varchar(10) NOT NULL,
  `app_mgr` int(11) NOT NULL,
  `app_emp_p2k3` varchar(10) NOT NULL,
  `app_p2k3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_inf_kor_kec`
--

INSERT INTO `tb_inf_kor_kec` (`id`, `no_dok`, `nama`, `usia`, `jns_kel`, `jabatan`, `company_id`, `dept`, `lama_kerja`, `lokasi`, `alat`, `nomor_alat`, `desc_kec`, `tgl`, `hari`, `rekomendasi`, `app_emp_pic`, `app_pic`, `app_emp_mgr`, `app_mgr`, `app_emp_p2k3`, `app_p2k3`) VALUES
(7, 'HS.HO.2400001', 'TESLA', '65', '1', 203, 100, 307, 45, 2, '2', 'NGB4234GB23', 'OK', '2024-07-16', 15, '', '100010', 0, '100004', 0, '100009', 0),
(8, 'HS.HO.2400002', 'Siti Nurlela', '40', '2', 201, 100, 308, 3, 2, '3', 'pro-001', 'Ketika sdr. Nurlela sedang bekerja memasukkan material ke dalam mesin pro-001, korban kurang fokus sehingga tangan korban terjepit dan menyebabkan luka.', '2024-07-16', 15, '', '100010', 0, '100004', 0, '100009', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_inspeksi_kriteria`
--

CREATE TABLE `tb_inspeksi_kriteria` (
  `id` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `kode_kriteria` varchar(20) NOT NULL,
  `kode_inspeksi` varchar(20) NOT NULL,
  `tgl_inspeksi` date NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_kecelakaan`
--

CREATE TABLE `tb_kecelakaan` (
  `id_kecelakaan` int(11) NOT NULL,
  `no_ref` varchar(30) NOT NULL,
  `id_subjkecel` int(11) DEFAULT NULL,
  `id_subjkecel2` int(11) DEFAULT NULL,
  `tgl_kejadian` date NOT NULL,
  `tgl_lapor` date NOT NULL,
  `judul_kejadian` text NOT NULL,
  `tempat` text NOT NULL,
  `jam_kejadian` varchar(50) NOT NULL,
  `jam_lapor` varchar(50) NOT NULL,
  `pelapor` varchar(100) NOT NULL,
  `laporke` varchar(100) NOT NULL,
  `uraian` text NOT NULL,
  `kerugian` text NOT NULL,
  `nama_pjlokasi` varchar(50) NOT NULL,
  `saksi1` varchar(50) NOT NULL,
  `saksi2` varchar(50) NOT NULL,
  `jabatan_saksi1` varchar(50) NOT NULL,
  `jabatan_saksi2` varchar(50) NOT NULL,
  `kontak_saksi1` varchar(50) NOT NULL,
  `kontak_saksi2` varchar(50) NOT NULL,
  `ketua_timinv` varchar(50) NOT NULL,
  `tglmulai_timinv` varchar(50) NOT NULL,
  `tglakhir_timinv` varchar(50) NOT NULL,
  `status` int(11) NOT NULL,
  `jabatan_pjlokasi` varchar(50) NOT NULL,
  `kontak_pjlokasi` varchar(50) NOT NULL,
  `jabatan_pelapor` varchar(50) NOT NULL,
  `jabatan_laporke` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_kecelakaan`
--

INSERT INTO `tb_kecelakaan` (`id_kecelakaan`, `no_ref`, `id_subjkecel`, `id_subjkecel2`, `tgl_kejadian`, `tgl_lapor`, `judul_kejadian`, `tempat`, `jam_kejadian`, `jam_lapor`, `pelapor`, `laporke`, `uraian`, `kerugian`, `nama_pjlokasi`, `saksi1`, `saksi2`, `jabatan_saksi1`, `jabatan_saksi2`, `kontak_saksi1`, `kontak_saksi2`, `ketua_timinv`, `tglmulai_timinv`, `tglakhir_timinv`, `status`, `jabatan_pjlokasi`, `kontak_pjlokasi`, `jabatan_pelapor`, `jabatan_laporke`) VALUES
(1, 'KK-PKG 23.10.2012', NULL, NULL, '2012-10-23', '2012-10-23', 'pengemudi minibus menabrak pohon  di jalan pabrik I', 'jalan Tri Dharma - Timur Gerbang Bagian Transport', '16.50', '17.00', 'Muhammad Ya', 'Bagian K3', 'Pada hari Senin sekitar pukul 16.50, MY mengedarai Dumptruck dari arah pelabuhan menuju  400 untuk memarkir dumptruck dan bersiap untuk pulang . pada saat akan menikung , MY mendengar suara tabrakan dan memutuskan untuk menikung  pada tikungan yang kedua , tetapi tabrakan tidak dapat terhindarkan sehingga menyebabkan motor AAB terlindas ban depan dumptruck dan AAB terhampar ke samping jalan', 'cidera pada Bapak AAB masih dalam perawatan RS. Dr. Soetomo untuk dilakukan pemneriksaan lebih lanjut (mekanisme kejadian masih dalam investigasi)', '', '', '', '', '', '', '', '4', '4', '4', 0, '', '', '', ''),
(3, 'KK-PKG 19.12.2012', 4, NULL, '2012-12-13', '2012-12-13', 'Belt conveyor M0706A putus terbakar', 'pabrik III - UBB (Utaqra Barak Operator)', '(approx.)10.30-12.15', '12.30', 'hartyanto', 'bagian PMK', 'pada hari kamis tanggal 13 desember 2012 pukul 09.00 dilakukan pengelasan oleh pihak reakanan PT. Putra Baru Sentosa (PBS) pada bagian chute Inlet Conveyor sampai pukul 10.30\r\nsekitar pukul 12.15 pada saat operator akan menjalankan conveyor , terlihat asap di belt conveyor  M0706A putus', 'belt conveyor', '', '', '', '', '', '', '', 'hkjhjk', '', '', 0, '', '', '', ''),
(4, 'KK-PKG-001 22.10.2012', 1, 3, '2012-10-22', '2012-10-22', 'pengendara sepeda motor tertabrak dumptruck', 'jalan Pabrik II - Pelabuhan (tikungan menuju 400 - Gudang KCi)', '16.50', '17.00', 'Muhammad Yasin', 'Bagian K3', 'Pada hari Senin sekitar pukul 16.50, MY mengedarai Dumptruck dari arah pelabuhan menuju  400 untuk memarkir dumptruck dan bersiap untuk pulang . pada saat akan menikung , MY mendengar suara tabrakan dan memutuskan untuk menikung  pada tikungan yang kedua , tetapi tabrakan tidak dapat terhindarkan sehingga menyebabkan motor AAB terlindas ban depan dumptruck dan AAB terhampar ke samping jalan', 'cidera pada Bapak AAB masih dalam perawatan RS. Dr. Soetomo untuk dilakukan pemneriksaan lebih lanjut (mekanisme kejadian masih dalam investigasi)', '-', '-', '-', '-', '-', '-', '-', '4', '4', '4', 0, '-', '-', '-', '-');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_inspection`
--

CREATE TABLE `tb_lead_inspection` (
  `id` int(11) NOT NULL,
  `id_inspection` varchar(10) NOT NULL,
  `inrum` int(11) NOT NULL,
  `inspek` int(11) NOT NULL,
  `invest` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `jam` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_inspection`
--

INSERT INTO `tb_lead_inspection` (`id`, `id_inspection`, `inrum`, `inspek`, `invest`, `tgl`, `jam`, `tempat`, `ket`) VALUES
(0, 'INS-HO2400', 1, 0, 0, '2024-06-24', '16:44:00', 'Lobby', 'Rawan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_mcu`
--

CREATE TABLE `tb_lead_mcu` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `pkp` int(11) NOT NULL,
  `pps` int(11) NOT NULL,
  `ppms` int(11) NOT NULL,
  `vaksin` int(11) NOT NULL,
  `torch` int(11) NOT NULL,
  `bmd` int(11) NOT NULL,
  `tiroid` int(11) NOT NULL,
  `usg` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `jam` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_mcu_berkala`
--

CREATE TABLE `tb_lead_mcu_berkala` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama_karyawan` varchar(200) NOT NULL,
  `fisik` int(11) NOT NULL,
  `rontgen` int(11) NOT NULL,
  `labs` int(11) NOT NULL,
  `mata` int(11) NOT NULL,
  `telinga` int(11) NOT NULL,
  `dll` int(11) NOT NULL,
  `audiometri` int(11) NOT NULL,
  `hepatitis` int(11) NOT NULL,
  `cholineterase` int(11) NOT NULL,
  `darah` int(11) NOT NULL,
  `aberasi_kromosom` int(11) NOT NULL,
  `penyelenggara` varchar(255) NOT NULL,
  `tgl_periksa` date NOT NULL,
  `masa_kerja` varchar(3) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `jabatan` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL,
  `file_pjk3` varchar(255) NOT NULL,
  `file_sumary` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_mcu_berkala`
--

INSERT INTO `tb_lead_mcu_berkala` (`id`, `id_mcu`, `nama_karyawan`, `fisik`, `rontgen`, `labs`, `mata`, `telinga`, `dll`, `audiometri`, `hepatitis`, `cholineterase`, `darah`, `aberasi_kromosom`, `penyelenggara`, `tgl_periksa`, `masa_kerja`, `dokter`, `jabatan`, `ket`, `file_pjk3`, `file_sumary`) VALUES
(3, 'MCB-HO2400', 'Dadang', 0, 0, 0, 0, 5, 0, 0, 0, 0, 0, 0, 'PT Aspex', '2024-06-11', '15', 'Eny A', '203', 'Tes', '1719199020_HSE.pdf', '1719199020_Kolling Mapping.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_mcu_karyawan`
--

CREATE TABLE `tb_lead_mcu_karyawan` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama_karyawan` varchar(200) NOT NULL,
  `fisik` int(11) NOT NULL,
  `rontgen` int(11) NOT NULL,
  `labs` int(11) NOT NULL,
  `mata` int(11) NOT NULL,
  `telinga` int(11) NOT NULL,
  `dll` int(11) NOT NULL,
  `audiometri` int(11) NOT NULL,
  `hepatitis` int(11) NOT NULL,
  `cholineterase` int(11) NOT NULL,
  `darah` int(11) NOT NULL,
  `aberasi_kromosom` int(11) NOT NULL,
  `penyelenggara` varchar(255) NOT NULL,
  `tgl_periksa` date NOT NULL,
  `tgl_masuk` date NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `jabatan` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL,
  `file_pjk3` varchar(255) NOT NULL,
  `file_sumary` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_mcu_karyawan`
--

INSERT INTO `tb_lead_mcu_karyawan` (`id`, `id_mcu`, `nama_karyawan`, `fisik`, `rontgen`, `labs`, `mata`, `telinga`, `dll`, `audiometri`, `hepatitis`, `cholineterase`, `darah`, `aberasi_kromosom`, `penyelenggara`, `tgl_periksa`, `tgl_masuk`, `dokter`, `jabatan`, `ket`, `file_pjk3`, `file_sumary`) VALUES
(2, 'MCK-HO2400', 'Budi', 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 'PT KHI', '2024-06-18', '2024-06-06', 'Bukan', '203', 'Tes', '1718952420_FORMULIR KEHADIRAN 6 Oktober 2023.pdf', '1718952420_TATAKERJA PENYELESAIAN BARANG IMPOR.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_mcu_khusus`
--

CREATE TABLE `tb_lead_mcu_khusus` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama_karyawan` varchar(200) NOT NULL,
  `fisik` int(11) NOT NULL,
  `rontgen` int(11) NOT NULL,
  `labs` int(11) NOT NULL,
  `mata` int(11) NOT NULL,
  `telinga` int(11) NOT NULL,
  `dll` int(11) NOT NULL,
  `audiometri` int(11) NOT NULL,
  `hepatitis` int(11) NOT NULL,
  `cholineterase` int(11) NOT NULL,
  `darah` int(11) NOT NULL,
  `aberasi_kromosom` int(11) NOT NULL,
  `penyelenggara` varchar(255) NOT NULL,
  `tgl_periksa` date NOT NULL,
  `masa_kerja` varchar(3) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `jabatan` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL,
  `file_pjk3` varchar(255) NOT NULL,
  `file_sumary` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_mcu_khusus`
--

INSERT INTO `tb_lead_mcu_khusus` (`id`, `id_mcu`, `nama_karyawan`, `fisik`, `rontgen`, `labs`, `mata`, `telinga`, `dll`, `audiometri`, `hepatitis`, `cholineterase`, `darah`, `aberasi_kromosom`, `penyelenggara`, `tgl_periksa`, `masa_kerja`, `dokter`, `jabatan`, `ket`, `file_pjk3`, `file_sumary`) VALUES
(2, 'MCS-HO2400', 'Budi Doremi', 0, 0, 0, 0, 0, 0, 0, 8, 0, 0, 0, 'PT KPS', '2024-06-13', '44', 'Eko B', '205', 'TES', '1719199380_Book1.pdf', '1719199380_YAMAHA Parts Catalogue - SHOCK BREAKER.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_meeting`
--

CREATE TABLE `tb_lead_meeting` (
  `id` int(11) NOT NULL,
  `id_meet` varchar(10) NOT NULL,
  `sato` int(11) NOT NULL,
  `timan` int(11) NOT NULL,
  `rapat` int(11) NOT NULL,
  `rakor` int(11) NOT NULL,
  `orientasi` int(11) NOT NULL,
  `pengunjung` int(11) NOT NULL,
  `internal` int(11) NOT NULL,
  `external` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `jam` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_meeting`
--

INSERT INTO `tb_lead_meeting` (`id`, `id_meet`, `sato`, `timan`, `rapat`, `rakor`, `orientasi`, `pengunjung`, `internal`, `external`, `tgl`, `jam`, `tempat`, `ket`) VALUES
(10, 'MHO2400001', 2, 0, 0, 0, 0, 0, 0, 0, '2024-04-17', '13:21:00', 'Aula', 'Menuju Senja'),
(11, 'MHO2400002', 0, 0, 0, 0, 0, 0, 0, 8, '2024-04-30', '11:28:00', 'Laboratorium', 'TES');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta`
--

CREATE TABLE `tb_lead_peserta` (
  `id` int(11) NOT NULL,
  `id_meet` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_peserta`
--

INSERT INTO `tb_lead_peserta` (`id`, `id_meet`, `nama`, `dept`, `jabatan`, `keterangan`) VALUES
(12, 'MHO2400001', 'Sip', '303', '203', 'Iya'),
(13, 'MHO2400001', 'udi', '311', '204', 'Yi'),
(14, 'MHO2400002', 'AA Unang', '314', '204', 'Hadir'),
(15, 'MHO2400002', 'Jajang', '316', '306', 'OK'),
(16, 'MHO2400001', 'ABC', '303', '204', 'peserta');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta_inspection`
--

CREATE TABLE `tb_lead_peserta_inspection` (
  `id` int(11) NOT NULL,
  `id_inspection` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_peserta_inspection`
--

INSERT INTO `tb_lead_peserta_inspection` (`id`, `id_inspection`, `nama`, `dept`, `jabatan`, `keterangan`) VALUES
(1, 'INS-HO2400', 'Bapuk', '316', '205', 'TES');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta_mcu`
--

CREATE TABLE `tb_lead_peserta_mcu` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_peserta_mcu`
--

INSERT INTO `tb_lead_peserta_mcu` (`id`, `id_mcu`, `nama`, `dept`, `jabatan`, `keterangan`) VALUES
(3, 'MCK-HO2400', 'Akang', '310', '204', 'Sakit');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta_mcu_berkala`
--

CREATE TABLE `tb_lead_peserta_mcu_berkala` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta_mcu_khusus`
--

CREATE TABLE `tb_lead_peserta_mcu_khusus` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_peserta_training`
--

CREATE TABLE `tb_lead_peserta_training` (
  `id` int(11) NOT NULL,
  `id_training` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_peserta_training`
--

INSERT INTO `tb_lead_peserta_training` (`id`, `id_training`, `nama`, `dept`, `jabatan`, `keterangan`) VALUES
(1, '', 'Ujang', '311', '202', 'OK'),
(2, 'MHO2400001', 'Ujang', '307', '202', 'OK');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_risalah`
--

CREATE TABLE `tb_lead_risalah` (
  `id` int(11) NOT NULL,
  `id_meet` varchar(10) NOT NULL,
  `agenda` varchar(100) NOT NULL,
  `ringkasan` varchar(200) NOT NULL,
  `lanjut` varchar(200) NOT NULL,
  `penanggung` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_risalah`
--

INSERT INTO `tb_lead_risalah` (`id`, `id_meet`, `agenda`, `ringkasan`, `lanjut`, `penanggung`, `waktu`, `keterangan`) VALUES
(7, 'MHO2400001', 'Matimatika', 'Sulit', 'Kerjakan', 'Guru', '2024-04-11', 'Baik'),
(8, 'MHO2400002', 'Aljabar', 'Sulit', 'Kerjakan', 'Dosen', '2024-04-11', 'OK');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_risalah_inspection`
--

CREATE TABLE `tb_lead_risalah_inspection` (
  `id` int(11) NOT NULL,
  `id_inspection` varchar(10) NOT NULL,
  `agenda` varchar(100) NOT NULL,
  `ringkasan` varchar(200) NOT NULL,
  `lanjut` varchar(200) NOT NULL,
  `penanggung` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_risalah_inspection`
--

INSERT INTO `tb_lead_risalah_inspection` (`id`, `id_inspection`, `agenda`, `ringkasan`, `lanjut`, `penanggung`, `waktu`, `keterangan`) VALUES
(2, 'INS-HO2400', 'Keamanan', 'Pengawasan', 'Pncegahan', 'Hansip', '2024-06-26', 'Rawan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_risalah_mcu`
--

CREATE TABLE `tb_lead_risalah_mcu` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `agenda` varchar(100) NOT NULL,
  `ringkasan` varchar(200) NOT NULL,
  `lanjut` varchar(200) NOT NULL,
  `penanggung` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_risalah_mcu`
--

INSERT INTO `tb_lead_risalah_mcu` (`id`, `id_mcu`, `agenda`, `ringkasan`, `lanjut`, `penanggung`, `waktu`, `keterangan`) VALUES
(2, 'MCU-HO2400', 'Rutin Check', 'Pengawasan kesehatan karyawan', 'Memberikan Penyuluhan', 'Dr Boyke', '2024-06-27', 'Laksanakan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_risalah_mcu_karyawan`
--

CREATE TABLE `tb_lead_risalah_mcu_karyawan` (
  `id` int(11) NOT NULL,
  `id_mcu` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `dept` int(11) NOT NULL,
  `jenis_mcu` varchar(200) NOT NULL,
  `hasil_mcu` varchar(200) NOT NULL,
  `waktu` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_risalah_training`
--

CREATE TABLE `tb_lead_risalah_training` (
  `id` int(11) NOT NULL,
  `id_training` varchar(10) NOT NULL,
  `agenda` varchar(100) NOT NULL,
  `ringkasan` varchar(200) NOT NULL,
  `lanjut` varchar(200) NOT NULL,
  `penanggung` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_risalah_training`
--

INSERT INTO `tb_lead_risalah_training` (`id`, `id_training`, `agenda`, `ringkasan`, `lanjut`, `penanggung`, `waktu`, `keterangan`) VALUES
(1, 'MHO2400001', 'Safety Talk', 'Meningkatkan peran karyawan dalam K3 Safety Talk', 'Ceramah', 'Rendy', '2024-06-13', 'Persiapan Matang'),
(2, 'TR-HO24000', '', 'Budi Pekerti dan sopan santun', 'Ketegasan', 'Novi', '2024-06-20', 'Peningkatan SDM');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lead_training`
--

CREATE TABLE `tb_lead_training` (
  `id` int(11) NOT NULL,
  `id_training` varchar(10) NOT NULL,
  `tm` int(11) NOT NULL,
  `tst` int(11) NOT NULL,
  `tp2k` int(11) NOT NULL,
  `tk` int(11) NOT NULL,
  `tkb` int(11) NOT NULL,
  `tsi` int(11) NOT NULL,
  `internal` int(11) NOT NULL,
  `external` int(11) NOT NULL,
  `tgl` date NOT NULL,
  `jam` time NOT NULL,
  `tempat` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lead_training`
--

INSERT INTO `tb_lead_training` (`id`, `id_training`, `tm`, `tst`, `tp2k`, `tk`, `tkb`, `tsi`, `internal`, `external`, `tgl`, `jam`, `tempat`, `ket`) VALUES
(0, 'MHO2400001', 0, 2, 0, 0, 0, 0, 0, 0, '2024-06-12', '14:30:00', 'Aula', 'Persiapan Matang'),
(0, 'TR-HO24000', 1, 0, 0, 0, 0, 0, 0, 0, '2024-06-27', '09:30:00', 'Jakarta', 'Peningkatan SDM');

-- --------------------------------------------------------

--
-- Table structure for table `tb_lokasi`
--

CREATE TABLE `tb_lokasi` (
  `id` int(11) NOT NULL,
  `lok_id` int(11) NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_lokasi`
--

INSERT INTO `tb_lokasi` (`id`, `lok_id`, `lokasi`, `ket`) VALUES
(1, 1, 'Kantor', ''),
(2, 2, 'Produksi', ''),
(3, 3, 'Gudang', ''),
(4, 4, 'Lainnya', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_personal_ak3u`
--

CREATE TABLE `tb_personal_ak3u` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tipe` varchar(200) NOT NULL,
  `no_keterangan` varchar(50) NOT NULL,
  `tgl_uji` date NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_personal_ak3u`
--

INSERT INTO `tb_personal_ak3u` (`id`, `nama`, `tipe`, `no_keterangan`, `tgl_uji`, `tgl_berlaku`, `keterangan`) VALUES
(4, 'Joko', 'P02', '1123232', '2024-05-01', '2024-05-31', 'TES'),
(5, 'Budi', 'P05', '094563', '2024-05-15', '2024-05-20', 'TEY');

-- --------------------------------------------------------

--
-- Table structure for table `tb_potential`
--

CREATE TABLE `tb_potential` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `usafe` int(11) NOT NULL,
  `klinik` varchar(200) NOT NULL,
  `rumah_sakit` varchar(200) NOT NULL,
  `desc_temuan` varchar(255) NOT NULL,
  `kronologi_kec` varchar(255) NOT NULL,
  `desc_perbaikan` varchar(255) NOT NULL,
  `kec_kerja` varchar(255) NOT NULL,
  `kon_korban` varchar(255) NOT NULL,
  `p_target` varchar(255) NOT NULL,
  `penanggung` varchar(200) NOT NULL,
  `dept` int(11) NOT NULL,
  `company_id` varchar(10) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_potential`
--

INSERT INTO `tb_potential` (`id`, `no_dok`, `usafe`, `klinik`, `rumah_sakit`, `desc_temuan`, `kronologi_kec`, `desc_perbaikan`, `kec_kerja`, `kon_korban`, `p_target`, `penanggung`, `dept`, `company_id`, `foto`) VALUES
(5, 'HS.HO.2400001', 2, 'RSUD', 'RSTES #', 'TES #', 'TES #', 'TES #', 'TES #', 'TES #', 'TES #', 'TES1TES #', 3, '100', '1721224860_tes.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_regulation`
--

CREATE TABLE `tb_regulation` (
  `id` int(11) NOT NULL,
  `nama_aturan` varchar(200) NOT NULL,
  `nomor_aturan` varchar(255) NOT NULL,
  `file_reg` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_regulation`
--

INSERT INTO `tb_regulation` (`id`, `nama_aturan`, `nomor_aturan`, `file_reg`, `keterangan`) VALUES
(2, 'KEPRESS', 'KEPRES-01/2024', '1714100100_EPP Customer Journey.pdf', 'TOP'),
(3, 'KEPMEN', 'KEPMEN-02/2024', '1714100460_REPORT SLP HO & DD 2024 (1).pdf', 'SIP'),
(4, 'KHI', 'KEPRET 03-04-2024', '1715153820_HSE.pdf', 'TEST ');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_biaya_kec`
--

CREATE TABLE `tb_rinc_biaya_kec` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `fakman` varchar(30) NOT NULL,
  `fakamp` varchar(30) NOT NULL,
  `total` varchar(50) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_biaya_kec`
--

INSERT INTO `tb_rinc_biaya_kec` (`id`, `no_dok`, `fakman`, `fakamp`, `total`, `tgl`) VALUES
(57, 'HS.HO.2400001', 'Rp 1,000.00', '2000', '', '2024-07-16'),
(58, 'HS.HO.2400002', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_akibat`
--

CREATE TABLE `tb_rinc_cidera_akibat` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `sab1` varchar(200) NOT NULL,
  `sab2` varchar(200) NOT NULL,
  `sab3` varchar(200) NOT NULL,
  `sbb1` varchar(200) NOT NULL,
  `sbb2` varchar(200) NOT NULL,
  `sbb3` varchar(200) NOT NULL,
  `scb1` varchar(200) NOT NULL,
  `scb2` varchar(200) NOT NULL,
  `scb3` varchar(200) NOT NULL,
  `sdb1` varchar(200) NOT NULL,
  `sdb2` varchar(200) NOT NULL,
  `sdb3` varchar(200) NOT NULL,
  `seb1` varchar(200) NOT NULL,
  `seb2` varchar(200) NOT NULL,
  `seb3` varchar(200) NOT NULL,
  `sfb1` varchar(200) NOT NULL,
  `sfb2` varchar(200) NOT NULL,
  `sfb3` varchar(200) NOT NULL,
  `sgb1` varchar(200) NOT NULL,
  `sgb2` varchar(200) NOT NULL,
  `sgb3` varchar(200) NOT NULL,
  `shb1` varchar(200) NOT NULL,
  `shb2` varchar(200) NOT NULL,
  `shb3` varchar(200) NOT NULL,
  `sib1` varchar(200) NOT NULL,
  `sib2` varchar(200) NOT NULL,
  `sib3` varchar(200) NOT NULL,
  `sjb1` varchar(200) NOT NULL,
  `sjb2` varchar(200) NOT NULL,
  `sjb3` varchar(200) NOT NULL,
  `skb1` varchar(200) NOT NULL,
  `skb2` varchar(200) NOT NULL,
  `skb3` varchar(200) NOT NULL,
  `slb1` varchar(200) NOT NULL,
  `slb2` varchar(200) NOT NULL,
  `slb3` varchar(200) NOT NULL,
  `smb1` varchar(200) NOT NULL,
  `smb2` varchar(200) NOT NULL,
  `smb3` varchar(200) NOT NULL,
  `snb1` varchar(200) NOT NULL,
  `snb2` varchar(200) NOT NULL,
  `snb3` varchar(200) NOT NULL,
  `sob1` varchar(200) NOT NULL,
  `sob2` varchar(200) NOT NULL,
  `sob3` varchar(200) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_akibat`
--

INSERT INTO `tb_rinc_cidera_akibat` (`id`, `no_dok`, `sab1`, `sab2`, `sab3`, `sbb1`, `sbb2`, `sbb3`, `scb1`, `scb2`, `scb3`, `sdb1`, `sdb2`, `sdb3`, `seb1`, `seb2`, `seb3`, `sfb1`, `sfb2`, `sfb3`, `sgb1`, `sgb2`, `sgb3`, `shb1`, `shb2`, `shb3`, `sib1`, `sib2`, `sib3`, `sjb1`, `sjb2`, `sjb3`, `skb1`, `skb2`, `skb3`, `slb1`, `slb2`, `slb3`, `smb1`, `smb2`, `smb3`, `snb1`, `snb2`, `snb3`, `sob1`, `sob2`, `sob3`, `tgl`) VALUES
(5, 'HS.HO.2400001', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16'),
(6, 'HS.HO.2400002', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'tidak pakai sarung tangan', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_faktor`
--

CREATE TABLE `tb_rinc_cidera_faktor` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `sebab1` varchar(200) NOT NULL,
  `sebab2` varchar(200) NOT NULL,
  `sebab3` varchar(200) NOT NULL,
  `sebab4` varchar(200) NOT NULL,
  `sebab5` varchar(200) NOT NULL,
  `sebab6` varchar(200) NOT NULL,
  `sebab7` varchar(200) NOT NULL,
  `sebab8` varchar(200) NOT NULL,
  `sebab9` varchar(200) NOT NULL,
  `sebab10` varchar(200) NOT NULL,
  `sebab11` varchar(200) NOT NULL,
  `sebab12` varchar(200) NOT NULL,
  `sebab13` varchar(200) NOT NULL,
  `sebab14` varchar(200) NOT NULL,
  `sebab15` varchar(200) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_faktor`
--

INSERT INTO `tb_rinc_cidera_faktor` (`id`, `no_dok`, `sebab1`, `sebab2`, `sebab3`, `sebab4`, `sebab5`, `sebab6`, `sebab7`, `sebab8`, `sebab9`, `sebab10`, `sebab11`, `sebab12`, `sebab13`, `sebab14`, `sebab15`, `tgl`) VALUES
(35, 'HS.HO.2400001', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16'),
(36, 'HS.HO.2400002', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_kec`
--

CREATE TABLE `tb_rinc_cidera_kec` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `rujukan` varchar(200) NOT NULL,
  `perawat` varchar(200) NOT NULL,
  `biaya` decimal(18,2) NOT NULL,
  `hari` date NOT NULL,
  `desc_cidera` varchar(255) NOT NULL,
  `tgl` date NOT NULL,
  `app_emp_pic` varchar(10) NOT NULL,
  `app_pic` int(11) NOT NULL,
  `app_emp_mgr` varchar(10) NOT NULL,
  `app_mgr` int(11) NOT NULL,
  `app_emp_p2k3` varchar(10) NOT NULL,
  `app_p2k3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_kec`
--

INSERT INTO `tb_rinc_cidera_kec` (`id`, `no_dok`, `rujukan`, `perawat`, `biaya`, `hari`, `desc_cidera`, `tgl`, `app_emp_pic`, `app_pic`, `app_emp_mgr`, `app_mgr`, `app_emp_p2k3`, `app_p2k3`) VALUES
(55, 'HS.HO.2400001', 'RSUP Cipto', 'Tante Sis', '450000000.00', '0000-00-00', 'TES V', '2024-07-16', '', 0, '', 0, '', 0),
(56, 'HS.HO.2400002', '-', '-', '0.00', '0000-00-00', 'luka di tangan kanan', '2024-07-16', '', 0, '', 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_kerja`
--

CREATE TABLE `tb_rinc_cidera_kerja` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `kpa1` varchar(200) NOT NULL,
  `kpa2` varchar(200) NOT NULL,
  `kpa3` varchar(200) NOT NULL,
  `kpb1` varchar(200) NOT NULL,
  `kpb2` varchar(200) NOT NULL,
  `kpb3` varchar(200) NOT NULL,
  `kpc1` varchar(200) NOT NULL,
  `kpc2` varchar(200) NOT NULL,
  `kpc3` varchar(200) NOT NULL,
  `kpd1` varchar(200) NOT NULL,
  `kpd2` varchar(200) NOT NULL,
  `kpd3` varchar(200) NOT NULL,
  `kpe1` varchar(200) NOT NULL,
  `kpe2` varchar(200) NOT NULL,
  `kpe3` varchar(200) NOT NULL,
  `kpf1` varchar(200) NOT NULL,
  `kpf2` varchar(200) NOT NULL,
  `kpf3` varchar(200) NOT NULL,
  `kpg1` varchar(200) NOT NULL,
  `kpg2` varchar(200) NOT NULL,
  `kpg3` varchar(200) NOT NULL,
  `kph1` varchar(200) NOT NULL,
  `kph2` varchar(200) NOT NULL,
  `kph3` varchar(200) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_kerja`
--

INSERT INTO `tb_rinc_cidera_kerja` (`id`, `no_dok`, `kpa1`, `kpa2`, `kpa3`, `kpb1`, `kpb2`, `kpb3`, `kpc1`, `kpc2`, `kpc3`, `kpd1`, `kpd2`, `kpd3`, `kpe1`, `kpe2`, `kpe3`, `kpf1`, `kpf2`, `kpf3`, `kpg1`, `kpg2`, `kpg3`, `kph1`, `kph2`, `kph3`, `tgl`) VALUES
(19, 'HS.HO.2400001', '', '', '', '', '', '', 'Benar', 'Benar', 'Benar', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16'),
(20, 'HS.HO.2400002', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_pribadi`
--

CREATE TABLE `tb_rinc_cidera_pribadi` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `kfa1` varchar(200) NOT NULL,
  `kfa2` varchar(200) NOT NULL,
  `kfa3` varchar(200) NOT NULL,
  `kfb1` varchar(200) NOT NULL,
  `kfb2` varchar(200) NOT NULL,
  `kfb3` varchar(200) NOT NULL,
  `kfc1` varchar(200) NOT NULL,
  `kfc2` varchar(200) NOT NULL,
  `kfc3` varchar(200) NOT NULL,
  `kfd1` varchar(200) NOT NULL,
  `kfd2` varchar(200) NOT NULL,
  `kfd3` varchar(200) NOT NULL,
  `kfe1` varchar(255) NOT NULL,
  `kfe2` varchar(255) NOT NULL,
  `kfe3` varchar(255) NOT NULL,
  `kff1` varchar(200) NOT NULL,
  `kff2` varchar(200) NOT NULL,
  `kff3` varchar(200) NOT NULL,
  `kfg1` varchar(200) NOT NULL,
  `kfg2` varchar(200) NOT NULL,
  `kfg3` varchar(200) NOT NULL,
  `kfh1` varchar(200) NOT NULL,
  `kfh2` varchar(200) NOT NULL,
  `kfh3` varchar(200) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_pribadi`
--

INSERT INTO `tb_rinc_cidera_pribadi` (`id`, `no_dok`, `kfa1`, `kfa2`, `kfa3`, `kfb1`, `kfb2`, `kfb3`, `kfc1`, `kfc2`, `kfc3`, `kfd1`, `kfd2`, `kfd3`, `kfe1`, `kfe2`, `kfe3`, `kff1`, `kff2`, `kff3`, `kfg1`, `kfg2`, `kfg3`, `kfh1`, `kfh2`, `kfh3`, `tgl`) VALUES
(19, 'HS.HO.2400001', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Tes', '', '2024-07-16'),
(20, 'HS.HO.2400002', '', '', '', '', '', '', '', '', '', '', '', 'TES 4e', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_sebab`
--

CREATE TABLE `tb_rinc_cidera_sebab` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `kba1` varchar(200) NOT NULL,
  `kba2` varchar(200) NOT NULL,
  `kba3` varchar(200) NOT NULL,
  `kbb1` varchar(200) NOT NULL,
  `kbb2` varchar(200) NOT NULL,
  `kbb3` varchar(200) NOT NULL,
  `kbc1` varchar(200) NOT NULL,
  `kbc2` varchar(200) NOT NULL,
  `kbc3` varchar(200) NOT NULL,
  `kbd1` varchar(200) NOT NULL,
  `kbd2` varchar(200) NOT NULL,
  `kbd3` varchar(200) NOT NULL,
  `kbe1` varchar(200) NOT NULL,
  `kbe2` varchar(200) NOT NULL,
  `kbe3` varchar(200) NOT NULL,
  `kbf1` varchar(200) NOT NULL,
  `kbf2` varchar(200) NOT NULL,
  `kbf3` varchar(200) NOT NULL,
  `kbg1` varchar(200) NOT NULL,
  `kbg2` varchar(200) NOT NULL,
  `kbg3` varchar(200) NOT NULL,
  `kbh1` varchar(200) NOT NULL,
  `kbh2` varchar(200) NOT NULL,
  `kbh3` varchar(200) NOT NULL,
  `kbi1` varchar(200) NOT NULL,
  `kbi2` varchar(200) NOT NULL,
  `kbi3` varchar(200) NOT NULL,
  `kbj1` varchar(200) NOT NULL,
  `kbj2` varchar(200) NOT NULL,
  `kbj3` varchar(200) NOT NULL,
  `kbk1` varchar(200) NOT NULL,
  `kbk2` varchar(200) NOT NULL,
  `kbk3` varchar(200) NOT NULL,
  `kbl1` varchar(200) NOT NULL,
  `kbl2` varchar(200) NOT NULL,
  `kbl3` varchar(200) NOT NULL,
  `kbm1` varchar(200) NOT NULL,
  `kbm2` varchar(200) NOT NULL,
  `kbm3` varchar(200) NOT NULL,
  `kbn1` varchar(200) NOT NULL,
  `kbn2` varchar(200) NOT NULL,
  `kbn3` varchar(200) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_sebab`
--

INSERT INTO `tb_rinc_cidera_sebab` (`id`, `no_dok`, `kba1`, `kba2`, `kba3`, `kbb1`, `kbb2`, `kbb3`, `kbc1`, `kbc2`, `kbc3`, `kbd1`, `kbd2`, `kbd3`, `kbe1`, `kbe2`, `kbe3`, `kbf1`, `kbf2`, `kbf3`, `kbg1`, `kbg2`, `kbg3`, `kbh1`, `kbh2`, `kbh3`, `kbi1`, `kbi2`, `kbi3`, `kbj1`, `kbj2`, `kbj3`, `kbk1`, `kbk2`, `kbk3`, `kbl1`, `kbl2`, `kbl3`, `kbm1`, `kbm2`, `kbm3`, `kbn1`, `kbn2`, `kbn3`, `tgl`) VALUES
(19, 'HS.HO.2400001', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Benar', 'Benar', 'Benar', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16'),
(20, 'HS.HO.2400002', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_cidera_sel`
--

CREATE TABLE `tb_rinc_cidera_sel` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(30) NOT NULL,
  `mata` int(11) NOT NULL,
  `lengan` int(11) NOT NULL,
  `tubuh` int(11) NOT NULL,
  `sistem` int(11) NOT NULL,
  `kaki` int(11) NOT NULL,
  `tangan` int(11) NOT NULL,
  `jari_tangan` int(11) NOT NULL,
  `jari_kaki` int(11) NOT NULL,
  `tungkai` int(11) NOT NULL,
  `punggung` int(11) NOT NULL,
  `lainnya` int(11) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_cidera_sel`
--

INSERT INTO `tb_rinc_cidera_sel` (`id`, `no_dok`, `mata`, `lengan`, `tubuh`, `sistem`, `kaki`, `tangan`, `jari_tangan`, `jari_kaki`, `tungkai`, `punggung`, `lainnya`, `tgl`) VALUES
(61, 'HS.HO.2400001', 1, 0, 3, 0, 0, 0, 0, 0, 0, 0, 0, '2024-07-16'),
(62, 'HS.HO.2400002', 0, 0, 0, 0, 0, 6, 0, 0, 0, 0, 0, '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_jenis_kec`
--

CREATE TABLE `tb_rinc_jenis_kec` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `ket1` varchar(255) NOT NULL,
  `ket2` varchar(255) NOT NULL,
  `ket3` varchar(255) NOT NULL,
  `ket4` varchar(255) NOT NULL,
  `ket5` varchar(255) NOT NULL,
  `ket6` varchar(255) NOT NULL,
  `ket7` varchar(255) NOT NULL,
  `ket8` varchar(255) NOT NULL,
  `ket9` varchar(255) NOT NULL,
  `ket10` varchar(255) NOT NULL,
  `ket11` varchar(255) NOT NULL,
  `tgl` date NOT NULL,
  `app_emp_pic` varchar(10) NOT NULL,
  `app_pic` int(11) NOT NULL,
  `app_emp_mgr` varchar(10) NOT NULL,
  `app_mgr` int(11) NOT NULL,
  `app_emp_p2k3` varchar(10) NOT NULL,
  `app_p2k3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_jenis_kec`
--

INSERT INTO `tb_rinc_jenis_kec` (`id`, `no_dok`, `ket1`, `ket2`, `ket3`, `ket4`, `ket5`, `ket6`, `ket7`, `ket8`, `ket9`, `ket10`, `ket11`, `tgl`, `app_emp_pic`, `app_pic`, `app_emp_mgr`, `app_mgr`, `app_emp_p2k3`, `app_p2k3`) VALUES
(59, 'HS.HO.2400001', '', '', 'Duren Jatuh', '', '', '', '', '', '', '', '', '2024-07-16', '', 0, '', 0, '', 0),
(60, 'HS.HO.2400002', '', '', '', '', '', 'peralatan pro-001', '', '', '', '', '', '2024-07-16', '', 0, '', 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_rusak_kec_a`
--

CREATE TABLE `tb_rinc_rusak_kec_a` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `a_jenis` varchar(100) NOT NULL,
  `a_alat` varchar(255) NOT NULL,
  `a_tipe` varchar(255) NOT NULL,
  `a_derajat` varchar(30) NOT NULL,
  `a_hari` int(11) NOT NULL,
  `a_perbiaya` varchar(30) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_rusak_kec_a`
--

INSERT INTO `tb_rinc_rusak_kec_a` (`id`, `no_dok`, `a_jenis`, `a_alat`, `a_tipe`, `a_derajat`, `a_hari`, `a_perbiaya`, `tgl`) VALUES
(33, 'HS.HO.2400001', 'Alat ( A )', 'Motor', 'Beat', '20', 1, 'Rp 34,500,000.00', '2024-07-16'),
(34, 'HS.HO.2400002', 'Alat ( A )', 'gerinda', 'MVG', 'sedang', 10, 'Rp 14,500,000.00', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_rusak_kec_l`
--

CREATE TABLE `tb_rinc_rusak_kec_l` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `l_jenis` varchar(100) NOT NULL,
  `l_alat` varchar(255) NOT NULL,
  `l_tipe` varchar(255) NOT NULL,
  `l_derajat` varchar(30) NOT NULL,
  `l_hari` int(11) NOT NULL,
  `l_perbiaya` varchar(30) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_rusak_kec_l`
--

INSERT INTO `tb_rinc_rusak_kec_l` (`id`, `no_dok`, `l_jenis`, `l_alat`, `l_tipe`, `l_derajat`, `l_hari`, `l_perbiaya`, `tgl`) VALUES
(32, 'HS.HO.2400001', '', '', '', '', 0, '', '0000-00-00'),
(33, 'HS.HO.2400002', '', '', '', '', 0, '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_rusak_kec_m`
--

CREATE TABLE `tb_rinc_rusak_kec_m` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `m_jenis` varchar(100) NOT NULL,
  `m_alat` varchar(255) NOT NULL,
  `m_tipe` varchar(255) NOT NULL,
  `m_derajat` varchar(30) NOT NULL,
  `m_hari` int(11) NOT NULL,
  `m_perbiaya` varchar(30) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_rusak_kec_m`
--

INSERT INTO `tb_rinc_rusak_kec_m` (`id`, `no_dok`, `m_jenis`, `m_alat`, `m_tipe`, `m_derajat`, `m_hari`, `m_perbiaya`, `tgl`) VALUES
(34, 'HS.HO.2400001', '', '', '', '', 0, '', '0000-00-00'),
(35, 'HS.HO.2400002', '', '', '', '', 0, '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_rusak_kec_p`
--

CREATE TABLE `tb_rinc_rusak_kec_p` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `p_jenis` varchar(100) NOT NULL,
  `p_alat` varchar(255) NOT NULL,
  `p_tipe` varchar(255) NOT NULL,
  `p_derajat` varchar(30) NOT NULL,
  `p_hari` int(11) NOT NULL,
  `p_perbiaya` varchar(30) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_rinc_rusak_kec_p`
--

INSERT INTO `tb_rinc_rusak_kec_p` (`id`, `no_dok`, `p_jenis`, `p_alat`, `p_tipe`, `p_derajat`, `p_hari`, `p_perbiaya`, `tgl`) VALUES
(32, 'HS.HO.2400001', '', '', '', '', 0, '', '0000-00-00'),
(33, 'HS.HO.2400002', '', '', '', '', 0, '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_tindakan`
--

CREATE TABLE `tb_rinc_tindakan` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `pic` int(11) NOT NULL,
  `tindakan` varchar(255) NOT NULL,
  `waktu` date NOT NULL,
  `verifikasi` date NOT NULL,
  `tgl` date NOT NULL,
  `staf` int(11) NOT NULL,
  `supervisor` int(11) NOT NULL,
  `manager` int(11) NOT NULL,
  `saksi` varchar(200) NOT NULL,
  `app_emp_pic` varchar(10) NOT NULL,
  `app_pic` int(11) NOT NULL,
  `app_emp_mgr` varchar(10) NOT NULL,
  `app_mgr` int(11) NOT NULL,
  `app_emp_p2k3` varchar(10) NOT NULL,
  `app_p2k3` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_rinc_tindakan_a`
--

CREATE TABLE `tb_rinc_tindakan_a` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `fakman` decimal(10,0) NOT NULL,
  `fakamp` decimal(10,0) NOT NULL,
  `total` decimal(10,0) NOT NULL,
  `foto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_safety`
--

CREATE TABLE `tb_safety` (
  `id` int(11) NOT NULL,
  `nama_aturan` varchar(200) NOT NULL,
  `nomor_aturan` varchar(255) NOT NULL,
  `file_reg` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_safety`
--

INSERT INTO `tb_safety` (`id`, `nama_aturan`, `nomor_aturan`, `file_reg`, `keterangan`) VALUES
(2, 'Safety Awarness', 'SMS-0001', '1719813900_HSE.pdf', 'Safety Awarness'),
(3, '6S', 'SMS-0002', '1719814200_default.pdf', '6S');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sketetapan`
--

CREATE TABLE `tb_sketetapan` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `no_ketetapan` varchar(50) NOT NULL,
  `tgl_ketetapan` date NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_sket_alat`
--

CREATE TABLE `tb_sket_alat` (
  `id` int(11) NOT NULL,
  `tipe` varchar(10) NOT NULL,
  `ahli` varchar(10) NOT NULL,
  `no_keterangan` varchar(50) NOT NULL,
  `tgl_uji` date NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_sket_alat`
--

INSERT INTO `tb_sket_alat` (`id`, `tipe`, `ahli`, `no_keterangan`, `tgl_uji`, `tgl_berlaku`, `keterangan`) VALUES
(2, 'PTP', 'P09', '1123232', '2024-05-12', '2024-05-24', 'TESD'),
(3, 'PAA', 'P08', '5673221', '2024-05-21', '2024-06-07', 'YOI'),
(4, 'PUBT', 'P08', '7833542', '2024-05-13', '2024-05-30', 'GIF');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sket_emg`
--

CREATE TABLE `tb_sket_emg` (
  `id` int(11) NOT NULL,
  `equip` varchar(10) NOT NULL,
  `no_keterangan` varchar(50) NOT NULL,
  `tgl_uji` date NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_sket_emg`
--

INSERT INTO `tb_sket_emg` (`id`, `equip`, `no_keterangan`, `tgl_uji`, `tgl_berlaku`, `keterangan`) VALUES
(2, 'APAR', 'SKC3', '2024-04-13', '2024-04-19', 'TESCBEA '),
(4, 'DAMKAR', 'SCKCE', '2024-04-11', '2024-04-17', 'RFS '),
(8, 'ALARM', 'A09382', '2024-05-16', '2024-06-07', 'TQBSSES '),
(13, 'UKUR', 'U067584', '2024-05-02', '2024-05-29', 'JKDFD'),
(15, 'PETIR', 'PT-00321', '2024-05-03', '2024-06-08', 'TEBN');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sket_equip`
--

CREATE TABLE `tb_sket_equip` (
  `id` int(11) NOT NULL,
  `tipe` varchar(10) NOT NULL,
  `equip` varchar(10) NOT NULL,
  `no_keterangan` varchar(50) NOT NULL,
  `tgl_uji` date NOT NULL,
  `tgl_berlaku` date NOT NULL,
  `keterangan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_sket_equip`
--

INSERT INTO `tb_sket_equip` (`id`, `tipe`, `equip`, `no_keterangan`, `tgl_uji`, `tgl_berlaku`, `keterangan`) VALUES
(5, 'PUBT', 'E18', 'SKKB5', '2024-04-14', '2024-04-20', 'Tes3 '),
(12, 'KIMIA', 'P11', '7877547', '2024-05-08', '2024-05-16', 'TOP'),
(13, 'FIRE', 'P14', 'F435632', '2024-05-15', '2024-05-23', 'OK'),
(15, 'ROOM', 'P19', '907907', '2024-05-16', '2024-06-07', 'YAI'),
(18, 'WELDING', 'P25', 'W673221', '2024-05-15', '2024-05-23', 'JOI'),
(20, 'AK3U', 'P02', 'A5643003', '2024-05-01', '2024-06-01', 'YH'),
(21, 'ELECTRIC', 'P17', 'E678675', '2024-05-14', '2024-05-13', 'TIZP'),
(25, 'PAA', 'E12', 'SKCK092', '2024-05-13', '2024-05-18', 'TES '),
(28, 'ELEVATOR', 'P23', 'E9301938', '2024-04-30', '2024-05-10', 'Masih layak pakai');

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic`
--

CREATE TABLE `tb_statistic` (
  `id` int(11) NOT NULL,
  `no_desc` varchar(10) NOT NULL,
  `desc_stat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic_bln`
--

CREATE TABLE `tb_statistic_bln` (
  `id` int(11) NOT NULL,
  `month` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `no_month` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `tb_statistic_bln`
--

INSERT INTO `tb_statistic_bln` (`id`, `month`, `no_month`) VALUES
(1, 'Januari', 1),
(2, 'Februari', 2),
(3, 'Maret', 3),
(4, 'April', 4),
(5, 'Mei', 5),
(6, 'Juni', 6),
(7, 'Juli', 7),
(8, 'Agustus', 8),
(9, 'September', 9),
(10, 'Oktober', 10),
(11, 'November', 11),
(12, 'Desember', 12);

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic_category`
--

CREATE TABLE `tb_statistic_category` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(15) NOT NULL,
  `no_desc` varchar(10) NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_statistic_category`
--

INSERT INTO `tb_statistic_category` (`id`, `no_dok`, `no_desc`, `tgl`) VALUES
(25, 'HS.HO.2400001', '3', '2024-07-16'),
(26, 'HS.HO.2400002', '0', '2024-07-16');

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic_kejadian`
--

CREATE TABLE `tb_statistic_kejadian` (
  `id` int(11) NOT NULL,
  `no_desc` varchar(10) NOT NULL,
  `desc` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_statistic_kejadian`
--

INSERT INTO `tb_statistic_kejadian` (`id`, `no_desc`, `desc`) VALUES
(1, '1', 'Frequency Rate (FR)'),
(2, '2', 'Severity Rate (SR)'),
(3, '3', 'Unsafe Action'),
(4, '4', 'Unsafe Condition'),
(5, '5', 'Nearmiss'),
(6, '6', 'First Aid Case (FAC)'),
(7, '7', 'Medical Treatment Case (MTC)'),
(8, '8', 'Restricted Work Day Case (RWDC)'),
(9, '9', 'Lost Time Incident (LTI)'),
(10, '10', 'Fatality');

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic_lagging`
--

CREATE TABLE `tb_statistic_lagging` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `no_desc` varchar(10) NOT NULL,
  `no_power` varchar(10) NOT NULL,
  `bln_1` decimal(18,2) NOT NULL,
  `bln_2` decimal(18,2) NOT NULL,
  `bln_3` decimal(18,2) NOT NULL,
  `bln_4` decimal(18,2) NOT NULL,
  `bln_5` decimal(18,2) NOT NULL,
  `bln_6` decimal(18,2) NOT NULL,
  `bln_7` decimal(18,2) NOT NULL,
  `bln_8` decimal(18,2) NOT NULL,
  `bln_9` decimal(18,2) NOT NULL,
  `bln_10` decimal(18,2) NOT NULL,
  `bln_11` decimal(18,2) NOT NULL,
  `bln_12` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_statistic_lagging`
--

INSERT INTO `tb_statistic_lagging` (`id`, `no_dok`, `no_desc`, `no_power`, `bln_1`, `bln_2`, `bln_3`, `bln_4`, `bln_5`, `bln_6`, `bln_7`, `bln_8`, `bln_9`, `bln_10`, `bln_11`, `bln_12`) VALUES
(1, 'HS.HO.2400001', 'K01', 'P01', '0.00', '0.00', '14.58', '0.00', '0.00', '34.00', '13.18', '0.00', '0.00', '0.00', '32.90', '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_statistic_tenaga`
--

CREATE TABLE `tb_statistic_tenaga` (
  `id` int(11) NOT NULL,
  `no_power` varchar(10) NOT NULL,
  `desc_power` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_statistic_tenaga`
--

INSERT INTO `tb_statistic_tenaga` (`id`, `no_power`, `desc_power`) VALUES
(1, 'P01', 'Jumlah Tenaga Kerja Perusahaan'),
(2, 'P02', 'Jumlah Tenaga Kerja Subkontraktor');

-- --------------------------------------------------------

--
-- Table structure for table `tb_testing_means`
--

CREATE TABLE `tb_testing_means` (
  `id` int(11) NOT NULL,
  `nomor` varchar(50) NOT NULL,
  `tipe` varchar(30) NOT NULL,
  `tgl_test` date NOT NULL,
  `nab` varchar(100) NOT NULL,
  `hasil_uji` varchar(200) NOT NULL,
  `lab` varchar(200) NOT NULL,
  `ket` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_testing_means`
--

INSERT INTO `tb_testing_means` (`id`, `nomor`, `tipe`, `tgl_test`, `nab`, `hasil_uji`, `lab`, `ket`) VALUES
(24, 'K00001', 'KIMIA', '2024-05-29', 'BANGKU', 'SIKU', 'KAYU', 'BV'),
(27, 'B00001', 'BIOLOGI', '2024-06-08', 'SEL', 'AMOEBA', 'BAKTERI', 'IYA'),
(28, 'E00001', 'ERGONOMI', '2024-05-25', 'EKONOMIS', 'GERIMIS', 'LAPIS', 'YUPI'),
(29, 'P00001', 'PSIKOLOGI', '2024-05-26', 'OTAK', 'SINDROM', 'JIWA', 'OK'),
(30, 'F00001', 'FISIKA', '2024-05-03', 'NEWTON', 'GAYA I', 'PRESISI', 'TESA'),
(31, 'P00002', 'PSIKOLOGI', '2024-06-07', 'MATA', 'SPY', 'BELEQ', 'OK');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindak_kec_1`
--

CREATE TABLE `tb_tindak_kec_1` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `tindakan` varchar(100) NOT NULL,
  `pic` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `verifikasi` varchar(30) NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_tindak_kec_1`
--

INSERT INTO `tb_tindak_kec_1` (`id`, `no_dok`, `tindakan`, `pic`, `waktu`, `verifikasi`, `tanggal`) VALUES
(9, 'HS.HO.2400001', 'Benar', 'Benar', '2', 'Benar', '2024-07-16'),
(10, 'HS.HO.2400002', '', '', '10', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindak_kec_2`
--

CREATE TABLE `tb_tindak_kec_2` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `tindakan` varchar(100) NOT NULL,
  `pic` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `verifikasi` varchar(30) NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_tindak_kec_2`
--

INSERT INTO `tb_tindak_kec_2` (`id`, `no_dok`, `tindakan`, `pic`, `waktu`, `verifikasi`, `tanggal`) VALUES
(9, 'HS.HO.2400001', '', '', '', '', '0000-00-00'),
(10, 'HS.HO.2400002', '', '', '', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindak_kec_3`
--

CREATE TABLE `tb_tindak_kec_3` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `tindakan` varchar(100) NOT NULL,
  `pic` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `verifikasi` varchar(30) NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_tindak_kec_3`
--

INSERT INTO `tb_tindak_kec_3` (`id`, `no_dok`, `tindakan`, `pic`, `waktu`, `verifikasi`, `tanggal`) VALUES
(9, 'HS.HO.2400001', '', '', '', '', '0000-00-00'),
(10, 'HS.HO.2400002', '', '', '', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindak_kec_4`
--

CREATE TABLE `tb_tindak_kec_4` (
  `id` int(11) NOT NULL,
  `no_dok` varchar(50) NOT NULL,
  `tindakan` varchar(100) NOT NULL,
  `pic` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL,
  `verifikasi` varchar(30) NOT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tb_tindak_kec_4`
--

INSERT INTO `tb_tindak_kec_4` (`id`, `no_dok`, `tindakan`, `pic`, `waktu`, `verifikasi`, `tanggal`) VALUES
(9, 'HS.HO.2400001', '', '', '', '', '0000-00-00'),
(10, 'HS.HO.2400002', '', '', '', '', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(30) NOT NULL,
  `employee_id` varchar(50) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` text NOT NULL,
  `jabatan` int(11) NOT NULL,
  `dept` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `avatar` text NOT NULL,
  `login` int(11) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `employee_id`, `username`, `email`, `password`, `jabatan`, `dept`, `company_id`, `avatar`, `login`, `date_created`) VALUES
(1, '100055', 'lic', 'lic.korindo@gmail.com', '202cb962ac59075b964b07152d234b70', 306, 306, 100, 'no-image-available.png', 0, '2020-11-26 10:57:04'),
(2, '100000', 'Setiyono', 'setiyono@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 305, 100, '', 0, '2024-02-06 05:54:29'),
(3, '100001', 'Jimmy', 'jimmymf@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 305, 100, '1698301920_1605855780_avatar.jpg', 0, '2024-02-06 05:54:29'),
(4, '100002', 'Ruslan', 'ruslansupriyadi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 201, 100, '', 0, '2024-02-06 05:54:29'),
(5, '100003', 'Hasan', 'hasanbasri2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 305, 305, 100, '', 0, '2024-02-06 05:54:29'),
(6, '100004', 'Sunghoon Lee', 'leesh@korindo.co.id', '202cb962ac59075b964b07152d234b70', 204, 305, 100, 'Lee.png', 0, '2024-02-06 05:54:29'),
(7, '100005', 'Noviadi', 'noviadiedwar@korindo.co.id', '202cb962ac59075b964b07152d234b70', 305, 305, 100, '', 0, '2024-02-06 05:54:29'),
(8, '100006', 'Venna', 'venna.m2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 304, 305, 100, '', 0, '2024-02-06 05:54:29'),
(9, '100007', 'Derryl', 'derrylfabio@korindo.co.id', '202cb962ac59075b964b07152d234b70', 301, 305, 100, '', 0, '2024-02-06 05:54:29'),
(10, '100008', 'Adya', 'adyapradhana@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 305, 100, '', 0, '2024-02-06 05:54:29'),
(11, '100009', 'Fauzan', 'fauzanfirdaus@korindo.co.id', '202cb962ac59075b964b07152d234b70', 203, 305, 100, '', 0, '2024-02-06 05:54:29'),
(12, '100010', 'Heri', 'herysusanto@korindo.co.id', '202cb962ac59075b964b07152d234b70', 201, 305, 100, '', 0, '2024-02-06 05:54:29'),
(13, '100011', 'Rendy', 'rendy@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 305, 100, '', 0, '2024-02-06 05:54:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modul_hse`
--
ALTER TABLE `modul_hse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_ak3u`
--
ALTER TABLE `m_ak3u`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_cidera`
--
ALTER TABLE `m_cidera`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_jabat`
--
ALTER TABLE `m_jabat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_jenis_kec`
--
ALTER TABLE `m_jenis_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `m_kriteria_inspeksi`
--
ALTER TABLE `m_kriteria_inspeksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_alat`
--
ALTER TABLE `tb_alat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_equip`
--
ALTER TABLE `tb_equip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_info_category`
--
ALTER TABLE `tb_info_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_inf_kec`
--
ALTER TABLE `tb_inf_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_inf_kor_kec`
--
ALTER TABLE `tb_inf_kor_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_inspeksi_kriteria`
--
ALTER TABLE `tb_inspeksi_kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_mcu`
--
ALTER TABLE `tb_lead_mcu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_mcu_berkala`
--
ALTER TABLE `tb_lead_mcu_berkala`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_mcu_karyawan`
--
ALTER TABLE `tb_lead_mcu_karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_mcu_khusus`
--
ALTER TABLE `tb_lead_mcu_khusus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_meeting`
--
ALTER TABLE `tb_lead_meeting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta`
--
ALTER TABLE `tb_lead_peserta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta_inspection`
--
ALTER TABLE `tb_lead_peserta_inspection`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta_mcu`
--
ALTER TABLE `tb_lead_peserta_mcu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta_mcu_berkala`
--
ALTER TABLE `tb_lead_peserta_mcu_berkala`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta_mcu_khusus`
--
ALTER TABLE `tb_lead_peserta_mcu_khusus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_peserta_training`
--
ALTER TABLE `tb_lead_peserta_training`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_risalah`
--
ALTER TABLE `tb_lead_risalah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_risalah_inspection`
--
ALTER TABLE `tb_lead_risalah_inspection`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_risalah_mcu`
--
ALTER TABLE `tb_lead_risalah_mcu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lead_risalah_training`
--
ALTER TABLE `tb_lead_risalah_training`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_lokasi`
--
ALTER TABLE `tb_lokasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_personal_ak3u`
--
ALTER TABLE `tb_personal_ak3u`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_potential`
--
ALTER TABLE `tb_potential`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_regulation`
--
ALTER TABLE `tb_regulation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_biaya_kec`
--
ALTER TABLE `tb_rinc_biaya_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_akibat`
--
ALTER TABLE `tb_rinc_cidera_akibat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_faktor`
--
ALTER TABLE `tb_rinc_cidera_faktor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_kec`
--
ALTER TABLE `tb_rinc_cidera_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_kerja`
--
ALTER TABLE `tb_rinc_cidera_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_pribadi`
--
ALTER TABLE `tb_rinc_cidera_pribadi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_sebab`
--
ALTER TABLE `tb_rinc_cidera_sebab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_cidera_sel`
--
ALTER TABLE `tb_rinc_cidera_sel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_jenis_kec`
--
ALTER TABLE `tb_rinc_jenis_kec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_rusak_kec_a`
--
ALTER TABLE `tb_rinc_rusak_kec_a`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_rusak_kec_l`
--
ALTER TABLE `tb_rinc_rusak_kec_l`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_rusak_kec_m`
--
ALTER TABLE `tb_rinc_rusak_kec_m`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_rusak_kec_p`
--
ALTER TABLE `tb_rinc_rusak_kec_p`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_tindakan`
--
ALTER TABLE `tb_rinc_tindakan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_rinc_tindakan_a`
--
ALTER TABLE `tb_rinc_tindakan_a`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_safety`
--
ALTER TABLE `tb_safety`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_sketetapan`
--
ALTER TABLE `tb_sketetapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_sket_alat`
--
ALTER TABLE `tb_sket_alat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_sket_emg`
--
ALTER TABLE `tb_sket_emg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_sket_equip`
--
ALTER TABLE `tb_sket_equip`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_statistic_bln`
--
ALTER TABLE `tb_statistic_bln`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_statistic_category`
--
ALTER TABLE `tb_statistic_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_statistic_kejadian`
--
ALTER TABLE `tb_statistic_kejadian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_statistic_lagging`
--
ALTER TABLE `tb_statistic_lagging`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_statistic_tenaga`
--
ALTER TABLE `tb_statistic_tenaga`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_testing_means`
--
ALTER TABLE `tb_testing_means`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_tindak_kec_1`
--
ALTER TABLE `tb_tindak_kec_1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_tindak_kec_2`
--
ALTER TABLE `tb_tindak_kec_2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_tindak_kec_3`
--
ALTER TABLE `tb_tindak_kec_3`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_tindak_kec_4`
--
ALTER TABLE `tb_tindak_kec_4`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `modul_hse`
--
ALTER TABLE `modul_hse`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `m_ak3u`
--
ALTER TABLE `m_ak3u`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `m_cidera`
--
ALTER TABLE `m_cidera`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `m_jabat`
--
ALTER TABLE `m_jabat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `m_jenis_kec`
--
ALTER TABLE `m_jenis_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_alat`
--
ALTER TABLE `tb_alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_equip`
--
ALTER TABLE `tb_equip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tb_info_category`
--
ALTER TABLE `tb_info_category`
  MODIFY `id` bigint(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tb_inf_kec`
--
ALTER TABLE `tb_inf_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_inf_kor_kec`
--
ALTER TABLE `tb_inf_kor_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_inspeksi_kriteria`
--
ALTER TABLE `tb_inspeksi_kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_lead_mcu`
--
ALTER TABLE `tb_lead_mcu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_lead_mcu_berkala`
--
ALTER TABLE `tb_lead_mcu_berkala`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_lead_mcu_karyawan`
--
ALTER TABLE `tb_lead_mcu_karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lead_mcu_khusus`
--
ALTER TABLE `tb_lead_mcu_khusus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lead_meeting`
--
ALTER TABLE `tb_lead_meeting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_lead_peserta`
--
ALTER TABLE `tb_lead_peserta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tb_lead_peserta_inspection`
--
ALTER TABLE `tb_lead_peserta_inspection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_lead_peserta_mcu`
--
ALTER TABLE `tb_lead_peserta_mcu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_lead_peserta_mcu_berkala`
--
ALTER TABLE `tb_lead_peserta_mcu_berkala`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_lead_peserta_mcu_khusus`
--
ALTER TABLE `tb_lead_peserta_mcu_khusus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_lead_peserta_training`
--
ALTER TABLE `tb_lead_peserta_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lead_risalah`
--
ALTER TABLE `tb_lead_risalah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_lead_risalah_inspection`
--
ALTER TABLE `tb_lead_risalah_inspection`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lead_risalah_mcu`
--
ALTER TABLE `tb_lead_risalah_mcu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lead_risalah_training`
--
ALTER TABLE `tb_lead_risalah_training`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_lokasi`
--
ALTER TABLE `tb_lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_personal_ak3u`
--
ALTER TABLE `tb_personal_ak3u`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_potential`
--
ALTER TABLE `tb_potential`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_regulation`
--
ALTER TABLE `tb_regulation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_rinc_biaya_kec`
--
ALTER TABLE `tb_rinc_biaya_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_akibat`
--
ALTER TABLE `tb_rinc_cidera_akibat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_faktor`
--
ALTER TABLE `tb_rinc_cidera_faktor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_kec`
--
ALTER TABLE `tb_rinc_cidera_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_kerja`
--
ALTER TABLE `tb_rinc_cidera_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_pribadi`
--
ALTER TABLE `tb_rinc_cidera_pribadi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_sebab`
--
ALTER TABLE `tb_rinc_cidera_sebab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_rinc_cidera_sel`
--
ALTER TABLE `tb_rinc_cidera_sel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `tb_rinc_jenis_kec`
--
ALTER TABLE `tb_rinc_jenis_kec`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `tb_rinc_rusak_kec_a`
--
ALTER TABLE `tb_rinc_rusak_kec_a`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tb_rinc_rusak_kec_l`
--
ALTER TABLE `tb_rinc_rusak_kec_l`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tb_rinc_rusak_kec_m`
--
ALTER TABLE `tb_rinc_rusak_kec_m`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tb_rinc_rusak_kec_p`
--
ALTER TABLE `tb_rinc_rusak_kec_p`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tb_rinc_tindakan`
--
ALTER TABLE `tb_rinc_tindakan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_rinc_tindakan_a`
--
ALTER TABLE `tb_rinc_tindakan_a`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_safety`
--
ALTER TABLE `tb_safety`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_sketetapan`
--
ALTER TABLE `tb_sketetapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_sket_alat`
--
ALTER TABLE `tb_sket_alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_sket_emg`
--
ALTER TABLE `tb_sket_emg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_sket_equip`
--
ALTER TABLE `tb_sket_equip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tb_statistic_bln`
--
ALTER TABLE `tb_statistic_bln`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_statistic_category`
--
ALTER TABLE `tb_statistic_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tb_statistic_kejadian`
--
ALTER TABLE `tb_statistic_kejadian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_statistic_lagging`
--
ALTER TABLE `tb_statistic_lagging`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tb_statistic_tenaga`
--
ALTER TABLE `tb_statistic_tenaga`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_testing_means`
--
ALTER TABLE `tb_testing_means`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `tb_tindak_kec_1`
--
ALTER TABLE `tb_tindak_kec_1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_tindak_kec_2`
--
ALTER TABLE `tb_tindak_kec_2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_tindak_kec_3`
--
ALTER TABLE `tb_tindak_kec_3`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_tindak_kec_4`
--
ALTER TABLE `tb_tindak_kec_4`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
