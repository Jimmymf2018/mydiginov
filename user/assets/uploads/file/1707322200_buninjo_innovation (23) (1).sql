-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Feb 2024 pada 12.02
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `buninjo_innovation`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `approved_team`
--

CREATE TABLE `approved_team` (
  `teams_id` int(11) NOT NULL,
  `facilitator_id` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `date_approved` date NOT NULL,
  `approved_status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `approved_team`
--

INSERT INTO `approved_team` (`teams_id`, `facilitator_id`, `dept_id`, `company_id`, `date_approved`, `approved_status`) VALUES
(0, 100003, 301, 122, '0000-00-00', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `blitz_improvement`
--

CREATE TABLE `blitz_improvement` (
  `id` int(11) NOT NULL,
  `code_blitz` varchar(30) NOT NULL,
  `problem` varchar(255) NOT NULL,
  `improvement` varchar(255) NOT NULL,
  `impact` varchar(255) NOT NULL,
  `saving_cost` int(11) NOT NULL,
  `file_dok` varchar(255) NOT NULL,
  `facilitator` int(11) NOT NULL,
  `fea` int(11) NOT NULL,
  `promotor` int(11) NOT NULL,
  `approve_blitz1` int(11) NOT NULL,
  `desc_blitz1` varchar(200) NOT NULL,
  `date_approve_blitz1` date NOT NULL,
  `approve_blitz2` int(11) NOT NULL,
  `desc_blitz2` varchar(200) NOT NULL,
  `date_approve_blitz2` date NOT NULL,
  `approve_blitz3` int(11) NOT NULL,
  `desc_blitz3` varchar(200) NOT NULL,
  `date_approve_blitz3` date NOT NULL,
  `reject_blitz1` int(11) NOT NULL,
  `reject_blitz2` int(11) NOT NULL,
  `reject_blitz3` int(11) NOT NULL,
  `status_blitz` int(11) NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `company`
--

CREATE TABLE `company` (
  `company_id` int(4) NOT NULL,
  `company_name` varchar(100) NOT NULL,
  `company_sub_name` varchar(100) NOT NULL,
  `company_subname_title` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `company`
--

INSERT INTO `company` (`company_id`, `company_name`, `company_sub_name`, `company_subname_title`) VALUES
(100, 'Head Office', 'Head Office', 'HO'),
(111, 'KORINDO', 'PT. Dongbang Development', 'DD'),
(112, 'KORINDO', 'PT. Aspex Kumbong', 'AK'),
(113, 'KORINDO', 'PT. Bimaruna Marga Jaya', 'BMJ'),
(114, 'KORINDO', 'PT. Bimaruna Jaya', 'BRJ'),
(115, 'KORINDO', 'PT. Korindo Heavy Industry', 'KHI'),
(116, 'KORINDO', 'PT. Kenertec Power System', 'KPS'),
(117, 'KORINDO', 'PT. Belantara Subur', 'BS'),
(118, 'KORINDO', 'PT. Balikpapan Wana Lestari', 'BWL'),
(119, 'KORINDO', 'PT.Balikpapan Forest Indo', 'BFI'),
(120, 'KORINDO', 'PT. Korindo Ariabima Sari', 'KABS'),
(121, 'KORINDO', 'PT. Korintiga Hutani (HTI)', 'HTI'),
(122, 'KORINDO', 'PT. Korintiga Hutani (Industri)', 'KTH'),
(124, 'KORINDO', 'PT. Korindo Abadi', 'KA'),
(126, 'KORINDO', 'PT. Inocin Abadi', 'IA'),
(127, 'KORINDO', 'PT. Tunas Timber Lestari', 'TTL'),
(128, 'KORINDO', 'PT. Panbers Jaya', 'PJ'),
(129, 'TSE', 'PPA / ASIKI', 'PPA'),
(130, 'TSE', 'Tunas Sawa Erma A', 'TSEA'),
(131, 'TSE', 'Tunas Sawa Erma B', 'TSEB'),
(132, 'TSE', 'PT. Berkat Cipta Abadi', 'BCA'),
(133, 'TSE', 'PT. Papua Agro Lestari', 'PAL'),
(134, 'TSE', 'PT. Dongin Prabhawa', 'DP'),
(135, 'TSE', 'PT. Gelora Mandiri Membangun', 'GMM');

-- --------------------------------------------------------

--
-- Struktur dari tabel `effect`
--

CREATE TABLE `effect` (
  `id` int(11) NOT NULL,
  `teams_id` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `effect1` varchar(2) NOT NULL,
  `effect2` varchar(2) NOT NULL,
  `effect3` varchar(2) NOT NULL,
  `effect4` varchar(2) NOT NULL,
  `effect5` varchar(2) NOT NULL,
  `effect6` varchar(2) NOT NULL,
  `date_effect` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `effect`
--

INSERT INTO `effect` (`id`, `teams_id`, `project_id`, `effect1`, `effect2`, `effect3`, `effect4`, `effect5`, `effect6`, `date_effect`) VALUES
(1, 'TAK2400001', 'PAK2400001', '1', '', '', '', '5', '', '2024-02-06'),
(2, 'TAK2400001', 'PAK2400001', '1', '', '', '', '5', '', '2024-02-06'),
(3, 'TAK2400001', 'PAK2400001', '', '2', '', '', '5', '', '2024-02-06'),
(4, 'TAK2400001', 'PAK2400002', '', '', '3', '', '', '', '2024-02-06'),
(5, 'TAK2400002', 'PAK2400003', '', '', '3', '', '5', '', '2024-02-06'),
(6, 'TAK2400003', 'PAK2400004', '1', '', '3', '', '', '', '2024-02-06'),
(7, 'TAK2400004', 'PAK2400005', '1', '', '', '', '', '', '2024-02-06'),
(8, 'TKABS2400005', 'PKABS2400001', '', '2', '', '', '5', '', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `employee`
--

CREATE TABLE `employee` (
  `employee_id` int(11) NOT NULL,
  `employee_name` varchar(200) NOT NULL,
  `employee_dept` int(11) NOT NULL,
  `employee_jabat` int(11) NOT NULL,
  `employee_company` int(11) NOT NULL,
  `employee_email` varchar(200) NOT NULL,
  `employee_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `employee`
--

INSERT INTO `employee` (`employee_id`, `employee_name`, `employee_dept`, `employee_jabat`, `employee_company`, `employee_email`, `employee_status`) VALUES
(100000, 'Setiyono', 304, 207, 100, 'setiyono2@korindo.co.id', 1),
(100001, 'Jimmy', 304, 306, 100, 'jimmymf2@korindo.co.id', 1),
(100002, 'Ruslan', 304, 306, 100, 'ruslansupriyadi2@korindo.co.id', 1),
(100003, 'Hasan', 304, 305, 100, 'hasanbasri2@korindo.co.id', 1),
(100004, 'Lee', 304, 302, 100, 'lee2@korindo.co.id', 1),
(100005, 'Noviadi', 304, 303, 100, 'noviadiedwar2@korindo.co.id', 1),
(100006, 'Venna', 304, 304, 100, 'venna.m2@korindo.co.id', 1),
(100007, 'Derryl', 304, 301, 100, 'derrylfabio2@korindo.co.id', 1),
(100008, 'Adya', 304, 305, 100, 'adyapradhana2@korindo.co.id', 1),
(100009, 'Fauzan', 305, 207, 120, 'fauzanfirdaus2@korindo.co.id', 1),
(100010, 'Heri', 305, 206, 120, 'herysusanto2@korindo.co.id', 1),
(100011, 'Rendy', 305, 203, 120, 'rendy2@korindo.co.id', 1),
(100012, 'Ayu', 305, 205, 120, 'ayu2@korindo.co.id', 1),
(100013, 'BUDIMANSYAH', 305, 202, 120, 'budimansyah2@korindo.co.id', 1),
(100014, 'LATIFAH', 305, 209, 120, 'latifah2@korindo.co.id', 1),
(100015, 'NURROHMAD', 305, 208, 120, 'nurrohmad2@korindo.co.id', 1),
(100016, 'NURDIN', 305, 201, 120, 'nurdin2@korindo.co.id', 1),
(100017, 'ANDI FITRIA', 305, 202, 120, 'andifitria2@korindo.co.id', 1),
(100018, 'SYAMSUL RIZAL', 306, 207, 122, 'syamsulrizal2@korindo.co.id', 1),
(100019, 'GUNAWAN', 306, 206, 122, 'gunawan2@korindo.co.id', 1),
(100020, 'ESTIKA', 306, 203, 122, 'estika2@korindo.co.id', 1),
(100021, 'LUSI', 306, 205, 122, 'lusi2@korindo.co.id', 1),
(100022, 'FAUZI', 306, 202, 122, 'fauzi2@korindo.co.id', 1),
(100023, 'REFLY', 306, 209, 122, 'refly2@korindo.co.id', 1),
(100024, 'GUNADI', 305, 208, 122, 'gunadi2@korindo.co.id', 1),
(100025, 'MOH SANTOSO', 305, 201, 122, 'msantoso2@korindo.co.id', 1),
(100026, 'EKO', 305, 202, 122, 'eko2@korindo.co.id', 1),
(100027, 'SUHERI', 304, 207, 112, 'suheri2@korindo.co.id', 1),
(100028, 'RIKSON', 304, 206, 112, 'rikson2@korindo.co.id', 1),
(100029, 'BANI 1', 304, 203, 112, 'bani12@korindo.co.id', 1),
(100030, 'BANI 2', 304, 205, 112, 'bani22@korindo.co.id', 1),
(100031, 'IDA', 304, 202, 112, 'ida2@korindo.co.id', 1),
(100032, 'BAMBANG', 304, 209, 112, 'bambang2@korindo.co.id', 1),
(100033, 'Fajar Nuryanto', 304, 208, 112, 'fajarnuryanto2@korindo.co.id', 1),
(100034, 'Rosida Dg. Hanafi', 304, 201, 112, 'rosida.hanafi2@korindo.co.id', 1),
(100035, 'Saepudin', 306, 202, 112, 'saepudin2@korindo.co.id', 1),
(100036, 'Anggota1', 306, 201, 112, 'k1@kor.com', 1),
(100037, 'Anggota2', 306, 201, 112, 'k2@kor.com', 1),
(100038, 'Anggota3', 306, 205, 112, 'k3@kor.com', 1),
(100039, 'Anggota4', 306, 201, 120, 'k4@kor.com', 1),
(100040, 'Anggota5', 306, 201, 120, 'k5@kor.com', 1),
(100041, 'Anggota6', 306, 205, 120, 'k6@kor.com', 1),
(100042, 'Anggota7', 306, 201, 122, 'k7@kor.com', 1),
(100043, 'Anggota8', 306, 201, 122, 'k8@kor.com', 1),
(100044, 'Anggota9', 306, 205, 122, 'k9@kor.com', 1),
(100045, 'Anggota10', 306, 203, 112, 'k10@kor.com', 1),
(100046, 'Anggota11', 306, 208, 112, 'k11@kor.com', 1),
(100047, 'Anggota12', 306, 204, 112, 'k12@kor.com', 1),
(100048, 'Anggota13', 306, 203, 120, 'k13@kor.com', 1),
(100049, 'Anggota14', 306, 208, 120, 'k14@kor.com', 1),
(100050, 'Anggota15', 306, 204, 120, 'k15@kor.com', 1),
(100051, 'Anggota16', 306, 203, 122, 'k16@kor.com', 1),
(100052, 'Anggota17', 306, 208, 122, 'k17@kor.com', 1),
(100053, 'Anggota18', 306, 204, 122, 'k18@kor.com', 1),
(100054, 'Anggota19', 306, 204, 112, 'k19@kor.com', 1),
(100055, 'Anggota20', 306, 204, 112, 'k20@kor.com', 1),
(100056, 'Anggota21', 306, 204, 112, 'k22@kor.com', 1),
(100057, 'Anggota22', 306, 204, 120, 'k23@kor.com', 1),
(100058, 'Anggota23', 306, 204, 120, 'k24@kor.com', 1),
(100059, 'Anggota24', 306, 204, 120, 'k25@kor.com', 1),
(100060, 'Anggota25', 306, 204, 122, 'k26@kor.com', 1),
(100061, 'Anggota26', 306, 204, 122, 'k27@kor.com', 1),
(100062, 'Anggota27', 306, 204, 122, 'k28@kor.com', 1),
(100063, 'Anggota28', 306, 204, 122, 'k29@kor.com', 1),
(100064, 'Anggota29', 306, 204, 122, 'k30@kor.com', 1),
(100065, 'Anggota30', 306, 204, 122, 'k31@kor.com', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `level_emp`
--

CREATE TABLE `level_emp` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `level_emp`
--

INSERT INTO `level_emp` (`level_id`, `level_name`) VALUES
(1, 'Promotor'),
(2, 'Facilitator'),
(3, 'Secretary'),
(4, 'Leader'),
(5, 'Member');

-- --------------------------------------------------------

--
-- Struktur dari tabel `management`
--

CREATE TABLE `management` (
  `management_id` int(11) NOT NULL,
  `management_name` varchar(100) NOT NULL,
  `management_level` varchar(100) NOT NULL,
  `management_company` int(11) NOT NULL,
  `management_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `management`
--

INSERT INTO `management` (`management_id`, `management_name`, `management_level`, `management_company`, `management_status`) VALUES
(100001, 'Setiyono', 'General Manager', 122, 1),
(100002, 'Lee', 'Direktur', 123, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_dept`
--

CREATE TABLE `m_dept` (
  `dept_id` int(10) NOT NULL,
  `dept_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `m_dept`
--

INSERT INTO `m_dept` (`dept_id`, `dept_name`) VALUES
(301, 'Management'),
(302, 'Finance'),
(303, 'Accounting'),
(304, 'GA'),
(305, 'HRD'),
(306, 'IT');

-- --------------------------------------------------------

--
-- Struktur dari tabel `m_jabat`
--

CREATE TABLE `m_jabat` (
  `jabat_id` int(2) NOT NULL,
  `jabat_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `m_jabat`
--

INSERT INTO `m_jabat` (`jabat_id`, `jabat_name`) VALUES
(201, 'Ketua Team'),
(202, 'Sekretaris'),
(203, 'Fasilitator'),
(204, 'Anggota'),
(205, 'Mentor'),
(206, 'Administrator'),
(207, 'Promotore'),
(208, 'Admin Location'),
(209, 'FEA'),
(301, 'Ketua Tim'),
(302, 'Sekretaris'),
(303, 'Fasilitator'),
(304, 'Admin Lokasi'),
(305, 'Mentor'),
(306, 'Administrator'),
(307, 'Promotore');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pdca`
--

CREATE TABLE `pdca` (
  `id` int(11) NOT NULL,
  `pdca` int(11) NOT NULL,
  `pdca_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `progress_schedule`
--

CREATE TABLE `progress_schedule` (
  `id` int(11) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `schedule_p` int(11) NOT NULL,
  `schedule_d` int(11) NOT NULL,
  `schedule_c` int(11) NOT NULL,
  `schedule_f` int(11) NOT NULL,
  `schedule_r` int(11) NOT NULL,
  `date_schedule` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_check`
--

CREATE TABLE `project_check` (
  `id` int(11) NOT NULL,
  `project_check` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `project_y` varchar(100) NOT NULL,
  `project_unit` varchar(50) NOT NULL,
  `project_baseline` varchar(50) NOT NULL,
  `project_target` varchar(50) NOT NULL,
  `project_result` varchar(50) NOT NULL,
  `project_achievement` varchar(50) NOT NULL,
  `standard` varchar(50) NOT NULL,
  `cost_before` varchar(50) NOT NULL,
  `cost_after` varchar(50) NOT NULL,
  `cost_saving` varchar(20) NOT NULL,
  `p_plan` varchar(50) NOT NULL,
  `p_do` varchar(50) NOT NULL,
  `p_check` varchar(50) NOT NULL,
  `p_final` varchar(50) NOT NULL,
  `a_plan` varchar(50) NOT NULL,
  `a_do` varchar(50) NOT NULL,
  `a_check` varchar(50) NOT NULL,
  `a_final` varchar(50) NOT NULL,
  `file_dok` varchar(200) NOT NULL,
  `approve_check` int(11) NOT NULL,
  `approve_check2` int(11) NOT NULL,
  `approve_check3` int(11) NOT NULL,
  `date_approve_check` date NOT NULL,
  `date_approve_check2` date NOT NULL,
  `date_approve_check3` date NOT NULL,
  `desc_check1` varchar(100) NOT NULL,
  `desc_check2` varchar(200) NOT NULL,
  `desc_check3` varchar(200) NOT NULL,
  `reject1` int(11) NOT NULL,
  `reject2` int(11) NOT NULL,
  `date_reject1` date DEFAULT NULL,
  `date_reject2` date DEFAULT NULL,
  `desc_reject1` varchar(200) NOT NULL,
  `desc_reject2` varchar(200) NOT NULL,
  `status_check` int(11) NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_do`
--

CREATE TABLE `project_do` (
  `id` int(11) NOT NULL,
  `project_do` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `desc_do` varchar(100) NOT NULL,
  `d_kpi` varchar(100) NOT NULL,
  `d_unit` varchar(20) NOT NULL,
  `d_baseline` varchar(20) NOT NULL,
  `d_target` varchar(20) NOT NULL,
  `project_y` varchar(100) NOT NULL,
  `x1_problem` varchar(50) NOT NULL,
  `x2_problem` varchar(50) NOT NULL,
  `x3_problem` varchar(50) NOT NULL,
  `x4_problem` varchar(50) NOT NULL,
  `x5_problem` varchar(50) NOT NULL,
  `x1_improvement` varchar(50) NOT NULL,
  `x2_improvement` varchar(50) NOT NULL,
  `x3_improvement` varchar(50) NOT NULL,
  `x4_improvement` varchar(50) NOT NULL,
  `x5_improvement` varchar(50) NOT NULL,
  `x1_when` varchar(50) NOT NULL,
  `x2_when` varchar(50) NOT NULL,
  `x3_when` varchar(50) NOT NULL,
  `x4_when` varchar(50) NOT NULL,
  `x5_when` varchar(50) NOT NULL,
  `d_plan` varchar(50) NOT NULL,
  `d_do` varchar(50) NOT NULL,
  `d_check` varchar(50) NOT NULL,
  `d_final` varchar(50) NOT NULL,
  `a_plan` varchar(50) NOT NULL,
  `a_do` varchar(50) NOT NULL,
  `a_check` varchar(50) NOT NULL,
  `a_final` varchar(50) NOT NULL,
  `file_dok` varchar(255) NOT NULL,
  `approve_do` int(11) NOT NULL,
  `approve_do2` int(11) NOT NULL,
  `approve_do3` int(11) NOT NULL,
  `date_approve_do` date NOT NULL,
  `date_approve_do2` date NOT NULL,
  `date_approve_do3` date NOT NULL,
  `desc_do1` varchar(100) NOT NULL,
  `desc_do2` varchar(200) NOT NULL,
  `desc_do3` varchar(200) NOT NULL,
  `reject1` int(11) NOT NULL,
  `desc_reject1` varchar(200) NOT NULL,
  `date_reject1` date DEFAULT NULL,
  `reject2` int(11) NOT NULL,
  `desc_reject2` varchar(200) NOT NULL,
  `date_reject2` varchar(200) NOT NULL,
  `status_do` int(11) NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `project_do`
--

INSERT INTO `project_do` (`id`, `project_do`, `project_id`, `desc_do`, `d_kpi`, `d_unit`, `d_baseline`, `d_target`, `project_y`, `x1_problem`, `x2_problem`, `x3_problem`, `x4_problem`, `x5_problem`, `x1_improvement`, `x2_improvement`, `x3_improvement`, `x4_improvement`, `x5_improvement`, `x1_when`, `x2_when`, `x3_when`, `x4_when`, `x5_when`, `d_plan`, `d_do`, `d_check`, `d_final`, `a_plan`, `a_do`, `a_check`, `a_final`, `file_dok`, `approve_do`, `approve_do2`, `approve_do3`, `date_approve_do`, `date_approve_do2`, `date_approve_do3`, `desc_do1`, `desc_do2`, `desc_do3`, `reject1`, `desc_reject1`, `date_reject1`, `reject2`, `desc_reject2`, `date_reject2`, `status_do`, `date_created`) VALUES
(24, 'DOAK2400001', 'PAK2400002', '\r\n Sensor error sering terjadi dan losses time nya terakumulasi   ', ' Losses time Sensor E  ', ' Kali / bulan  ', ' 12  ', ' 2  ', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-02-07', '2024-02-12', '2024-02-13', '2024-02-14', '2024-02-07  ', '2024-02-07', '', '', '1707215100_kisspng-social-media-social-innovation-entrepreneurship-bu-creativity-idea-5b0913e7563418.7599591715273215753531.jpg', 0, 1, 0, '0000-00-00', '2024-02-06', '0000-00-00', '', ' Lanjutkan', '', 0, '', NULL, 0, '', '', 1, '2024-02-06'),
(25, 'DOAK2400002', 'PAK2400001', '\r\n perusahaan yang menjunjung tinggi keharmonisan dan keberlanjutan, TSE Group terus berupaya mengem', ' Scrap Produksi Pelle  ', ' %  ', ' 15  ', ' 5  ', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-02-06', '2024-02-08', '2024-02-10', '2024-02-12', '2024-02-07  ', '2024-02-07', '', '', '1707216180_Logo korindo HR - JPG.jpg', 0, 1, 0, '0000-00-00', '2024-02-07', '0000-00-00', '', ' lanjut', '', 0, '', NULL, 0, '', '', 1, '2024-02-06'),
(26, 'DOAK2400003', 'PAK2400005', '6/2/2024', ' KPI Plan  ', '  Tes 2  ', ' Tes 3  ', ' 1700  ', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-02-06', '2024-02-07', '2024-02-08', '2024-02-09', '2024-02-07  ', '2024-02-07', '', '', '1707217140_Logo korindo HR - JPG.jpg', 0, 1, 0, '0000-00-00', '2024-02-06', '0000-00-00', '', ' okeh', '', 0, '', NULL, 0, '', '', 1, '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_drop`
--

CREATE TABLE `project_drop` (
  `id` int(11) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `description_drop` varchar(200) NOT NULL,
  `drop_status` int(11) NOT NULL,
  `date_drop` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_final`
--

CREATE TABLE `project_final` (
  `id` int(11) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `project_final` varchar(30) NOT NULL,
  `project_y` varchar(100) NOT NULL,
  `project_unit` varchar(50) NOT NULL,
  `project_baseline` varchar(50) NOT NULL,
  `project_target` varchar(50) NOT NULL,
  `project_result` varchar(50) NOT NULL,
  `project_achievement` varchar(50) NOT NULL,
  `standard` varchar(50) NOT NULL,
  `cost_before` varchar(50) NOT NULL,
  `cost_after` varchar(50) NOT NULL,
  `cost_saving` varchar(50) NOT NULL,
  `mon_project_y` varchar(50) NOT NULL,
  `mon_project_unit` varchar(50) NOT NULL,
  `mon_project_baseline` varchar(50) NOT NULL,
  `mon_project_target` varchar(50) NOT NULL,
  `month1_project` date DEFAULT NULL,
  `month2_project` date DEFAULT NULL,
  `month3_project` date DEFAULT NULL,
  `month4_project` date DEFAULT NULL,
  `month5_project` date DEFAULT NULL,
  `month6_project` date DEFAULT NULL,
  `month7_project` date DEFAULT NULL,
  `month8_project` date DEFAULT NULL,
  `month9_project` date DEFAULT NULL,
  `month10_project` date DEFAULT NULL,
  `month11_project` date DEFAULT NULL,
  `month12_project` date DEFAULT NULL,
  `file_dok` varchar(200) NOT NULL,
  `approve_final` int(11) NOT NULL,
  `approve_final2` int(11) NOT NULL,
  `approve_final3` int(11) NOT NULL,
  `date_approve_final` date NOT NULL,
  `date_approve_final2` date DEFAULT NULL,
  `date_approve_final3` date DEFAULT NULL,
  `desc_final1` varchar(100) NOT NULL,
  `desc_final2` varchar(200) NOT NULL,
  `desc_final3` varchar(200) NOT NULL,
  `date_reject1` date DEFAULT NULL,
  `date_reject2` date DEFAULT NULL,
  `reject_final1` int(11) NOT NULL,
  `reject_final2` int(11) NOT NULL,
  `desc_reject1` varchar(200) NOT NULL,
  `desc_reject2` varchar(200) NOT NULL,
  `status_final` int(11) NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_list`
--

CREATE TABLE `project_list` (
  `id` int(30) NOT NULL,
  `project_id` varchar(50) NOT NULL,
  `project_name` varchar(200) NOT NULL,
  `company_id` int(10) NOT NULL,
  `teams_id` varchar(200) NOT NULL,
  `mentor` int(11) NOT NULL,
  `fea` int(11) NOT NULL,
  `leader` int(11) NOT NULL,
  `descrip` varchar(200) NOT NULL,
  `financial_cost` int(11) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `approve1` int(11) NOT NULL,
  `date_approve1` date NOT NULL,
  `description1` varchar(200) NOT NULL,
  `reject1` int(11) NOT NULL,
  `date_reject1` date DEFAULT NULL,
  `desc_reject1` varchar(100) NOT NULL,
  `facilitator_id` int(11) NOT NULL,
  `approve2` int(11) NOT NULL,
  `approve3` int(11) NOT NULL,
  `date_approve2` date NOT NULL,
  `date_approve3` date DEFAULT NULL,
  `description2` varchar(200) NOT NULL,
  `description3` varchar(200) NOT NULL,
  `reject2` int(11) NOT NULL,
  `date_reject2` date DEFAULT NULL,
  `desc_reject2` varchar(100) NOT NULL,
  `status_project` int(11) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `project_list`
--

INSERT INTO `project_list` (`id`, `project_id`, `project_name`, `company_id`, `teams_id`, `mentor`, `fea`, `leader`, `descrip`, `financial_cost`, `manager_id`, `approve1`, `date_approve1`, `description1`, `reject1`, `date_reject1`, `desc_reject1`, `facilitator_id`, `approve2`, `approve3`, `date_approve2`, `date_approve3`, `description2`, `description3`, `reject2`, `date_reject2`, `desc_reject2`, `status_project`, `date_created`) VALUES
(3, 'PAK2400001', 'Menurunkan Scrap produksi pellet dari 15% / bulan menjadi 5% / bulan 2', 112, 'TAK2400001', 100030, 100032, 100034, 'perusahaan yang menjunjung tinggi keharmonisan dan keberlanjutan, TSE Group terus berupaya mengembangkan masyarakat yang berkelanjutan di berbagai bidang melalui Corporate Social Contributions', 2, 100027, 1, '2024-02-06', ' ok', 0, '0000-00-00', '', 100029, 1, 0, '2024-02-06', NULL, ' ok', '', 0, '0000-00-00', '', 4, '2024-02-06 07:05:50'),
(4, 'PAK2400002', 'Menghllangkan losses time sensor error di mc XYZ 12 dari rata - rata 12 kali per shift menjadi 2 kali per shift', 112, 'TAK2400001', 100030, 100032, 100034, 'Sensor error sering terjadi dan losses time nya terakumulasi ', 1, 100027, 1, '2024-02-06', ' Do it', 0, '0000-00-00', '', 100029, 1, 0, '2024-02-06', NULL, ' Langsung lakukan ', '', 0, '0000-00-00', '', 4, '2024-02-06 07:40:48'),
(5, 'PAK2400003', 'Mngurangi over konsumsi Air baku dalam proses pembuatan X1 daro 5% menjadi 0.5 %', 112, 'TAK2400002', 100038, 100032, 100034, 'Air semakin mahal , perusahaan rugi', 1, 100027, 1, '2024-02-06', ' Do it', 0, '0000-00-00', '', 100029, 1, 0, '2024-02-06', NULL, ' Lanjut\r\n', '', 0, '0000-00-00', '', 3, '2024-02-06 07:44:43'),
(6, 'PAK2400004', 'Mengurangi konsumsi Bahan bakar boiler dari 20 ton BB / ton steam menjadi 19 BB / ton Steam ', 112, 'TAK2400003', 100038, 100032, 100034, 'Jika halini tidak diperbaiki maka perusahaan merugi karena bahan bakar semakin mahal', 1, 100027, 1, '2024-02-06', ' Lanjutkan ', 0, '0000-00-00', '', 100029, 1, 0, '2024-02-06', NULL, ' Lanjut', '', 0, '0000-00-00', '', 3, '2024-02-06 07:54:16'),
(7, 'PAK2400005', 'menurunkan total break Down Sheet break dari 6% perbulan menjadi 1,5% perbulan', 112, 'TAK2400004', 100038, 100032, 100036, 'Downtime tinggi sehingga produktivitas rendah... supply demand tidak terpenuhi', 1, 0, 1, '2024-02-06', ' OK', 0, '2024-02-06', '', 100045, 1, 0, '2024-02-06', NULL, ' OK', '', 0, '2024-02-06', '', 4, '2024-02-06 08:03:06'),
(8, 'PKABS2400001', 'Merapat', 120, 'TKABS2400005', 100012, 100014, 100016, 'melalui anak-anak perusahaannya telah memiliki delapan perkebunan kelapa sawit yang berlokasi di Kabupaten Boven Digoel dan Kabupaten Merauke,', 2, 100009, 1, '2024-02-06', ' ok sip', 0, '0000-00-00', '', 100011, 1, 0, '2024-02-06', NULL, ' baik', '', 0, '0000-00-00', '', 4, '2024-02-06 08:53:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_plan`
--

CREATE TABLE `project_plan` (
  `id` int(11) NOT NULL,
  `project_plan` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `desc_plan` varchar(100) NOT NULL,
  `p_kpi` varchar(20) NOT NULL,
  `p_unit` varchar(20) NOT NULL,
  `p_baseline` varchar(20) NOT NULL,
  `p_target` varchar(20) NOT NULL,
  `project_y` varchar(100) NOT NULL,
  `p_plan` varchar(50) NOT NULL,
  `p_do` varchar(50) NOT NULL,
  `p_check` varchar(50) NOT NULL,
  `p_final` varchar(50) NOT NULL,
  `a_plan` varchar(50) NOT NULL,
  `a_do` varchar(50) NOT NULL,
  `a_check` varchar(50) NOT NULL,
  `a_final` varchar(50) NOT NULL,
  `file_dok` varchar(255) NOT NULL,
  `approve_plan` int(11) NOT NULL,
  `approve_plan2` int(11) NOT NULL,
  `approve_plan3` int(11) NOT NULL,
  `date_approve_plan` date NOT NULL,
  `date_approve_plan3` date DEFAULT NULL,
  `date_approve_plan2` date DEFAULT NULL,
  `desc_plan1` varchar(100) NOT NULL,
  `desc_plan2` varchar(200) NOT NULL,
  `desc_plan3` varchar(200) NOT NULL,
  `reject1` int(11) NOT NULL,
  `reject2` int(11) NOT NULL,
  `date_reject1` date DEFAULT NULL,
  `date_reject2` date DEFAULT NULL,
  `desc_reject1` varchar(200) NOT NULL,
  `desc_reject2` varchar(200) NOT NULL,
  `status_plan` int(11) NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `project_plan`
--

INSERT INTO `project_plan` (`id`, `project_plan`, `project_id`, `desc_plan`, `p_kpi`, `p_unit`, `p_baseline`, `p_target`, `project_y`, `p_plan`, `p_do`, `p_check`, `p_final`, `a_plan`, `a_do`, `a_check`, `a_final`, `file_dok`, `approve_plan`, `approve_plan2`, `approve_plan3`, `date_approve_plan`, `date_approve_plan3`, `date_approve_plan2`, `desc_plan1`, `desc_plan2`, `desc_plan3`, `reject1`, `reject2`, `date_reject1`, `date_reject2`, `desc_reject1`, `desc_reject2`, `status_plan`, `date_created`) VALUES
(2, 'PLAK2400001', 'PAK2400004', ' Jika halini tidak diperbaiki maka perusahaan merugi karena bahan bakar semakin mahal  ', 'Konsusi Bahan Bakar ', '%', '20', '19', '', '2024-02-06', '2024-02-06', '2024-02-10', '2024-02-10', '2024-02-06', '', '', '', '1707212700_1704276240_TSE Logo.jpg', 0, 1, 0, '0000-00-00', '0000-00-00', '2024-02-06', '', ' go', '', 0, 0, '0000-00-00', '2024-02-06', '', ' Due date plan koreksi', 1, '2024-02-06'),
(3, 'PLAK2400002', 'PAK2400005', ' Downtime tinggi sehingga produktivitas rendah... supply demand tidak terpenuhi  ', 'KPI Plan', ' Tes 2', 'Tes 3', '1700', '', '2024-02-07', '2024-02-12', '2024-02-13', '2024-02-13', '2024-02-07', '', '', '', '1707213060_', 0, 1, 0, '0000-00-00', '0000-00-00', '2024-02-06', '', ' Ok', '', 0, 0, '0000-00-00', '2024-02-06', '', ' Due date plan koreksi lagi', 1, '2024-02-06'),
(4, 'PLKABS2400003', 'PKABS2400001', '\r\n melalui anak-anak perusahaannya telah memiliki delapan perkebunan kelapa sawit yang berlokasi di ', 'Pelet kayu dicetak p', 'Cm3', '1500', '5000', '', '2024-02-06', '2024-02-06', '2024-02-07', '2024-02-12', '2024-02-16', '', '', '', '1707207120_1704276240_TSE Logo.jpg', 0, 0, 0, '0000-00-00', '0000-00-00', '0000-00-00', '', '', '', 0, 0, '0000-00-00', '0000-00-00', '', '', 1, '2024-02-06'),
(5, 'PLAK2400004', 'PAK2400003', '\r\n Air semakin mahal , perusahaan rugi  ', 'Konsumsi Air baku di', '%', '5', '0.5', '', '2024-02-06', '2024-02-14', '2024-02-16', '2024-02-23', '2024-02-17', '', '', '', '1707208680_korindo-new-Slogan.png', 0, 1, 0, '0000-00-00', '0000-00-00', '2024-02-06', '', ' Ok', '', 0, 0, '0000-00-00', '0000-00-00', '', '', 1, '2024-02-06'),
(6, 'PLAK2400005', 'PAK2400002', '\r\n Sensor error sering terjadi dan losses time nya terakumulasi   ', 'Losses time Sensor E', 'Kali / bulan', '12', '2', '', '2024-02-07', '2024-02-13', '', '2024-02-14', '2024-02-07', '', '', '', '1707213420_kisspng-social-media-social-innovation-entrepreneurship-bu-creativity-idea-5b0913e7563418.7599591715273215753531.jpg', 0, 1, 0, '0000-00-00', '0000-00-00', '2024-02-06', '', ' OK', '', 0, 0, '0000-00-00', '0000-00-00', '', '', 1, '2024-02-06'),
(7, 'PLAK2400006', 'PAK2400001', ' perusahaan yang menjunjung tinggi keharmonisan dan keberlanjutan, TSE Group terus berupaya mengem', 'Scrap Produksi Pelle', '%', '15', '5', '', '2024-02-06', '2024-02-10', '', '2024-02-12', '2024-02-07', '', '', '', '1707213960_', 0, 1, 0, '0000-00-00', '0000-00-00', '2024-02-07', '', 'Okeh dei', '', 0, 0, '0000-00-00', '2024-02-06', '', ' Judul koreksi ', 1, '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_target`
--

CREATE TABLE `project_target` (
  `project_id` varchar(50) NOT NULL,
  `target_indicator` varchar(100) NOT NULL,
  `target_unit` varchar(10) NOT NULL,
  `target_baseline` varchar(50) NOT NULL,
  `target_target` varchar(200) NOT NULL,
  `target_ratio` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedule_time`
--

CREATE TABLE `schedule_time` (
  `project_id` varchar(50) NOT NULL,
  `schedule_plan` date NOT NULL,
  `schedule_do` date NOT NULL,
  `schedule_action` date NOT NULL,
  `schedule_final` date NOT NULL,
  `date_schedule` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `schedule_time`
--

INSERT INTO `schedule_time` (`project_id`, `schedule_plan`, `schedule_do`, `schedule_action`, `schedule_final`, `date_schedule`) VALUES
('PAK2400001', '2024-02-06', '2024-02-08', '2024-02-10', '2024-02-12', '2024-02-06'),
('PAK2400002', '2024-02-07', '2024-02-12', '2024-02-13', '2024-02-14', '2024-02-06'),
('PAK2400003', '2024-02-06', '2024-02-07', '2024-02-12', '2024-02-13', '2024-02-06'),
('PAK2400004', '2024-02-06', '2024-02-07', '2024-02-08', '2024-02-12', '2024-02-06'),
('PAK2400005', '2024-02-06', '2024-02-07', '2024-02-08', '2024-02-09', '2024-02-06'),
('PKABS2400001', '2024-02-06', '2024-02-14', '2024-02-16', '2024-02-23', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedule_time_do`
--

CREATE TABLE `schedule_time_do` (
  `id` int(11) NOT NULL,
  `project_id` varchar(50) NOT NULL,
  `project_do` varchar(30) NOT NULL,
  `schedule_plan` date NOT NULL,
  `schedule_do` date NOT NULL,
  `schedule_action` date NOT NULL,
  `schedule_final` date NOT NULL,
  `date_schedule` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `schedule_time_do`
--

INSERT INTO `schedule_time_do` (`id`, `project_id`, `project_do`, `schedule_plan`, `schedule_do`, `schedule_action`, `schedule_final`, `date_schedule`) VALUES
(20, 'PAK2400002', 'DOAK2400001', '2024-02-07', '2024-02-07', '0000-00-00', '0000-00-00', '2024-02-06'),
(21, 'PAK2400001', 'DOAK2400002', '2024-02-07', '2024-02-07', '0000-00-00', '0000-00-00', '2024-02-06'),
(22, 'PAK2400005', 'DOAK2400003', '2024-02-07', '2024-02-07', '0000-00-00', '0000-00-00', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `schedule_time_plan`
--

CREATE TABLE `schedule_time_plan` (
  `id` int(11) NOT NULL,
  `project_id` varchar(50) NOT NULL,
  `project_plan` varchar(30) NOT NULL,
  `schedule_plan` date NOT NULL,
  `schedule_do` date NOT NULL,
  `schedule_action` date NOT NULL,
  `schedule_final` date NOT NULL,
  `date_schedule` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `schedule_time_plan`
--

INSERT INTO `schedule_time_plan` (`id`, `project_id`, `project_plan`, `schedule_plan`, `schedule_do`, `schedule_action`, `schedule_final`, `date_schedule`) VALUES
(62, 'PAK2400004', 'PLAK2400001', '2024-02-06', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06'),
(63, 'PAK2400005', 'PLAK2400002', '2024-02-07', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06'),
(64, 'PKABS2400001', 'PLKABS2400003', '2024-02-16', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06'),
(65, 'PAK2400003', 'PLAK2400004', '2024-02-17', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06'),
(66, 'PAK2400002', 'PLAK2400005', '2024-02-07', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06'),
(67, 'PAK2400001', 'PLAK2400006', '2024-02-07', '0000-00-00', '0000-00-00', '0000-00-00', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `system_settings`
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
-- Dumping data untuk tabel `system_settings`
--

INSERT INTO `system_settings` (`id`, `name`, `email`, `contact`, `address`, `cover_img`) VALUES
(1, 'BUNINJO INNOVATION', 'jimmymf@korindo.co.id', '087770409250', 'JL MT Haryono', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `task_list`
--

CREATE TABLE `task_list` (
  `id` int(30) NOT NULL,
  `project_id` int(30) NOT NULL,
  `user_ids` int(11) NOT NULL,
  `task` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `file_dok` text NOT NULL,
  `status` tinyint(4) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `teams_id` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `emp1` int(11) NOT NULL,
  `emp2` int(11) NOT NULL,
  `emp3` int(11) NOT NULL,
  `emp4` int(11) NOT NULL,
  `emp5` int(11) NOT NULL,
  `emp6` int(11) NOT NULL,
  `emp7` int(11) NOT NULL,
  `emp8` int(11) NOT NULL,
  `emp9` int(11) NOT NULL,
  `emp10` int(11) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `date_teams` date NOT NULL,
  `status_team` int(11) NOT NULL,
  `company_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams_sheet`
--

CREATE TABLE `teams_sheet` (
  `id` int(11) NOT NULL,
  `teams_id` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `company_id` int(11) NOT NULL,
  `emp` int(11) NOT NULL,
  `level_emp` int(11) NOT NULL,
  `date_teams` date NOT NULL,
  `status_team` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `teams_sheet`
--

INSERT INTO `teams_sheet` (`id`, `teams_id`, `project_id`, `company_id`, `emp`, `level_emp`, `date_teams`, `status_team`) VALUES
(1, 'TAK2400001', '', 112, 100029, 2, '2024-02-06', 1),
(2, 'TAK2400001', '', 112, 100031, 3, '2024-02-06', 1),
(3, 'TAK2400001', '', 112, 100001, 1, '2024-02-06', 1),
(4, 'TAK2400001', '', 112, 100034, 4, '2024-02-06', 1),
(5, 'TAK2400002', '', 112, 100029, 2, '2024-02-06', 1),
(6, 'TAK2400002', '', 112, 100035, 3, '2024-02-06', 1),
(7, 'TAK2400002', '', 112, 100001, 1, '2024-02-06', 1),
(8, 'TAK2400002', '', 112, 100034, 4, '2024-02-06', 1),
(9, 'TAK2400003', '', 112, 100029, 2, '2024-02-06', 1),
(10, 'TAK2400003', '', 112, 100035, 3, '2024-02-06', 1),
(11, 'TAK2400003', '', 112, 100001, 1, '2024-02-06', 1),
(12, 'TAK2400003', '', 112, 100034, 4, '2024-02-06', 1),
(13, 'TAK2400004', '', 112, 100045, 2, '2024-02-06', 1),
(14, 'TAK2400004', '', 112, 100031, 3, '2024-02-06', 1),
(15, 'TAK2400004', '', 112, 100001, 1, '2024-02-06', 1),
(16, 'TAK2400004', '', 112, 100036, 4, '2024-02-06', 1),
(17, 'TKABS2400005', '', 120, 100011, 2, '2024-02-06', 1),
(18, 'TKABS2400005', '', 120, 100017, 3, '2024-02-06', 1),
(19, 'TKABS2400005', '', 120, 100009, 1, '2024-02-06', 1),
(20, 'TKABS2400005', '', 120, 100016, 4, '2024-02-06', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `team_list`
--

CREATE TABLE `team_list` (
  `id` int(30) NOT NULL,
  `dept_id` int(11) NOT NULL,
  `company_id` int(10) NOT NULL,
  `management_id` int(11) NOT NULL,
  `facilitator_id` int(11) NOT NULL,
  `secretary_id` int(11) NOT NULL,
  `teams_id` varchar(50) NOT NULL,
  `teams_name` varchar(200) NOT NULL,
  `slogan_teams` varchar(200) NOT NULL,
  `approve1` int(11) NOT NULL,
  `date_approve1` date DEFAULT NULL,
  `description1` varchar(200) NOT NULL,
  `leader_id` int(11) NOT NULL,
  `emp1` int(11) NOT NULL,
  `emp2` int(11) NOT NULL,
  `emp3` int(11) NOT NULL,
  `emp4` int(11) NOT NULL,
  `emp5` int(11) NOT NULL,
  `emp6` int(11) NOT NULL,
  `emp7` int(11) NOT NULL,
  `emp8` int(11) NOT NULL,
  `emp9` int(11) NOT NULL,
  `emp10` int(11) NOT NULL,
  `approve2` int(11) NOT NULL,
  `date_approve2` date DEFAULT NULL,
  `description2` varchar(200) NOT NULL,
  `approve3` int(11) NOT NULL,
  `date_approve3` date NOT NULL,
  `description3` varchar(200) NOT NULL,
  `file_image` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `status_team` int(11) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `team_list`
--

INSERT INTO `team_list` (`id`, `dept_id`, `company_id`, `management_id`, `facilitator_id`, `secretary_id`, `teams_id`, `teams_name`, `slogan_teams`, `approve1`, `date_approve1`, `description1`, `leader_id`, `emp1`, `emp2`, `emp3`, `emp4`, `emp5`, `emp6`, `emp7`, `emp8`, `emp9`, `emp10`, `approve2`, `date_approve2`, `description2`, `approve3`, `date_approve3`, `description3`, `file_image`, `user_id`, `status_team`, `date_created`) VALUES
(1, 303, 112, 100027, 100029, 100031, 'TAK2400001', 'Tim Cartenz', 'Suka Tolong Menolong', 0, '0000-00-00', '', 100034, 100047, 100054, 100055, 0, 0, 0, 0, 0, 0, 0, 1, '2024-02-06', ' ok', 0, '0000-00-00', '', '1707195780_1704709980_jr.PNG', 35, 1, '2024-02-06 06:03:14'),
(2, 304, 112, 100027, 100029, 100035, 'TAK2400002', 'PRODIN', 'Jaya jaya jaya ,,,, Jossss', 0, '0000-00-00', '', 100034, 100055, 100056, 0, 0, 0, 0, 0, 0, 0, 0, 1, '2024-02-06', ' sip', 0, '0000-00-00', '', '1707195840_1704186300_kisspng-social-media-social-innovation-entrepreneurship-bu-creativity-idea-5b0913e7563418.7599591715273215753531.jpg', 35, 1, '2024-02-06 06:04:47'),
(3, 303, 112, 100027, 100029, 100035, 'TAK2400003', 'Gagah ', 'MAju terus', 0, '0000-00-00', '', 100034, 100047, 100054, 100055, 0, 0, 100056, 0, 0, 0, 0, 1, '2024-02-06', ' GAs\r\n', 0, '0000-00-00', '', '1707199740_png-transparent-innovation-brand-retail-logo-innovative-ideas-text-retail-innovation-thumbnail.png', 8, 1, '2024-02-06 07:09:05'),
(4, 303, 112, 100027, 100045, 100031, 'TAK2400004', 'BOBA', 'Merdeka terus', 0, '0000-00-00', '', 100036, 100047, 100054, 100055, 100056, 0, 0, 0, 0, 0, 0, 1, '2024-02-06', ' Go Ahead', 0, '0000-00-00', '', '1707199800_TSE Logo.jpg', 8, 1, '2024-02-06 07:10:16'),
(5, 305, 120, 100009, 100011, 100017, 'TKABS2400005', 'Tim Merdeka', 'Maju Terus Jangan Mundur', 0, '0000-00-00', '', 100016, 100050, 100057, 100058, 100059, 0, 0, 0, 0, 0, 0, 1, '2024-02-06', ' ok', 0, '0000-00-00', '', '1707205620_1705635900_energy-management-system.png', 12, 1, '2024-02-06 08:47:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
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
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `employee_id`, `username`, `email`, `password`, `jabatan`, `dept`, `company_id`, `avatar`, `login`, `date_created`) VALUES
(1, '100000', 'admin', 'admin@admin.com', '202cb962ac59075b964b07152d234b70', 206, 306, 120, 'no-image-available.png', 0, '2020-11-26 10:57:04'),
(2, '100000', 'Setiyono', 'setiyono2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 307, 304, 100, '', 0, '2024-02-06 05:54:29'),
(3, '100001', 'Jimmy', 'jimmymf2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 304, 100, '', 0, '2024-02-06 05:54:29'),
(4, '100002', 'Ruslan', 'ruslansupriyadi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 306, 304, 100, '', 0, '2024-02-06 05:54:29'),
(5, '100003', 'Hasan', 'hasanbasri2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 305, 304, 100, '', 0, '2024-02-06 05:54:29'),
(6, '100004', 'Lee', 'lee2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 302, 304, 100, '', 0, '2024-02-06 05:54:29'),
(7, '100005', 'Noviadi', 'noviadiedwar2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 303, 304, 100, '', 0, '2024-02-06 05:54:29'),
(8, '100006', 'Venna', 'venna.m2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 304, 304, 100, '', 0, '2024-02-06 05:54:29'),
(9, '100007', 'Derryl', 'derrylfabio2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 301, 304, 100, '', 0, '2024-02-06 05:54:29'),
(10, '100008', 'Adya', 'adyapradhana2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 305, 304, 100, '', 0, '2024-02-06 05:54:29'),
(11, '100009', 'Fauzan', 'fauzanfirdaus2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 207, 305, 120, '', 0, '2024-02-06 05:54:29'),
(12, '100010', 'Heri', 'herysusanto2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 206, 305, 120, '', 0, '2024-02-06 05:54:29'),
(13, '100011', 'Rendy', 'rendy2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 203, 305, 120, '', 0, '2024-02-06 05:54:29'),
(14, '100012', 'Ayu', 'ayu2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 205, 305, 120, '', 0, '2024-02-06 05:54:29'),
(15, '100013', 'BUDIMANSYAH', 'budimansyah2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 305, 120, '', 0, '2024-02-06 05:54:29'),
(16, '100014', 'LATIFAH', 'latifah2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 209, 305, 120, '', 0, '2024-02-06 05:54:29'),
(17, '100015', 'NURROHMAD', 'nurrohmad2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 208, 305, 120, '', 0, '2024-02-06 05:54:29'),
(18, '100016', 'NURDIN', 'nurdin2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 201, 305, 120, '', 0, '2024-02-06 05:54:29'),
(19, '100017', 'ANDI FITRIA', 'andifitria2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 305, 120, '', 0, '2024-02-06 05:54:29'),
(20, '100018', 'SYAMSUL RIZAL', 'syamsulrizal2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 207, 306, 122, '', 0, '2024-02-06 05:54:29'),
(21, '100019', 'GUNAWAN', 'gunawan2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 206, 306, 122, '', 0, '2024-02-06 05:54:29'),
(22, '100020', 'ESTIKA', 'estika2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 203, 306, 122, '', 0, '2024-02-06 05:54:29'),
(23, '100021', 'LUSI', 'lusi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 205, 306, 122, '', 0, '2024-02-06 05:54:29'),
(24, '100022', 'FAUZI', 'fauzi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 306, 122, '', 0, '2024-02-06 05:54:29'),
(25, '100023', 'REFLY', 'refly2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 209, 306, 122, '', 0, '2024-02-06 05:54:29'),
(26, '100024', 'GUNADI', 'gunadi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 208, 305, 122, '', 0, '2024-02-06 05:54:29'),
(27, '100025', 'MOH SANTOSO', 'msantoso2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 201, 305, 122, '', 0, '2024-02-06 05:54:29'),
(28, '100026', 'EKO', 'eko2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 305, 122, '', 0, '2024-02-06 05:54:29'),
(29, '100027', 'SUHERI', 'suheri2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 207, 304, 112, '', 0, '2024-02-06 05:54:29'),
(30, '100028', 'RIKSON', 'rikson2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 206, 304, 112, '', 0, '2024-02-06 05:54:29'),
(31, '100029', 'BANI 1', 'bani12@korindo.co.id', '202cb962ac59075b964b07152d234b70', 205, 304, 112, '', 0, '2024-02-06 05:54:29'),
(32, '100030', 'BANI 2', 'bani22@korindo.co.id', '202cb962ac59075b964b07152d234b70', 205, 304, 112, '', 0, '2024-02-06 05:54:29'),
(33, '100031', 'IDA', 'ida2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 304, 112, '', 0, '2024-02-06 05:54:29'),
(34, '100032', 'BAMBANG', 'bambang2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 209, 304, 112, '', 0, '2024-02-06 05:54:29'),
(35, '100033', 'Fajar Nuryanto', 'fajarnuryanto2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 208, 304, 112, '', 0, '2024-02-06 05:54:29'),
(36, '100034', 'Rosida Dg. Hanafi', 'rosida.hanafi2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 201, 304, 112, '', 0, '2024-02-06 05:54:29'),
(37, '100035', 'Saepudin', 'saepudin2@korindo.co.id', '202cb962ac59075b964b07152d234b70', 202, 306, 112, '', 0, '2024-02-06 05:54:29'),
(38, '100036', 'Anggota1', 'k1@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 112, '', 0, '2024-02-06 05:54:29'),
(39, '100037', 'Anggota2', 'k2@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 112, '', 0, '2024-02-06 05:56:42'),
(40, '100038', 'Anggota3', 'k3@kor.com', '202cb962ac59075b964b07152d234b70', 205, 306, 112, '', 0, '2024-02-06 05:56:42'),
(41, '100039', 'Anggota4', 'k4@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 120, '', 0, '2024-02-06 05:56:42'),
(42, '100040', 'Anggota5', 'k5@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 120, '', 0, '2024-02-06 05:56:42'),
(43, '100041', 'Anggota6', 'k6@kor.com', '202cb962ac59075b964b07152d234b70', 205, 306, 120, '', 0, '2024-02-06 05:56:42'),
(44, '100042', 'Anggota7', 'k7@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 122, '', 0, '2024-02-06 05:56:42'),
(45, '100043', 'Anggota8', 'k8@kor.com', '202cb962ac59075b964b07152d234b70', 201, 306, 122, '', 0, '2024-02-06 05:56:42'),
(46, '100044', 'Anggota9', 'k9@kor.com', '202cb962ac59075b964b07152d234b70', 205, 306, 122, '', 0, '2024-02-06 05:56:42'),
(47, '100045', 'Anggota10', 'k10@kor.com', '202cb962ac59075b964b07152d234b70', 203, 306, 112, '', 0, '2024-02-06 05:56:42'),
(48, '100046', 'Anggota11', 'k11@kor.com', '202cb962ac59075b964b07152d234b70', 208, 306, 112, '', 0, '2024-02-06 05:56:42'),
(49, '100047', 'Anggota12', 'k12@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 112, '', 0, '2024-02-06 05:56:42'),
(50, '100048', 'Anggota13', 'k13@kor.com', '202cb962ac59075b964b07152d234b70', 203, 306, 120, '', 0, '2024-02-06 05:56:42'),
(51, '100049', 'Anggota14', 'k14@kor.com', '202cb962ac59075b964b07152d234b70', 208, 306, 120, '', 0, '2024-02-06 05:56:42'),
(52, '100050', 'Anggota15', 'k15@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 120, '', 0, '2024-02-06 05:56:42'),
(53, '100051', 'Anggota16', 'k16@kor.com', '202cb962ac59075b964b07152d234b70', 203, 306, 122, '', 0, '2024-02-06 05:56:42'),
(54, '100052', 'Anggota17', 'k17@kor.com', '202cb962ac59075b964b07152d234b70', 208, 306, 122, '', 0, '2024-02-06 05:56:42'),
(55, '100053', 'Anggota18', 'k18@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(56, '100054', 'Anggota19', 'k19@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 112, '', 0, '2024-02-06 05:56:42'),
(57, '100055', 'Anggota20', 'k20@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 112, '', 0, '2024-02-06 05:56:42'),
(58, '100056', 'Anggota21', 'k22@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 112, '', 0, '2024-02-06 05:56:42'),
(59, '100057', 'Anggota22', 'k23@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 120, '', 0, '2024-02-06 05:56:42'),
(60, '100058', 'Anggota23', 'k24@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 120, '', 0, '2024-02-06 05:56:42'),
(61, '100059', 'Anggota24', 'k25@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 120, '', 0, '2024-02-06 05:56:42'),
(62, '100060', 'Anggota25', 'k26@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(63, '100061', 'Anggota26', 'k27@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(64, '100062', 'Anggota27', 'k28@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(65, '100063', 'Anggota28', 'k29@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(66, '100064', 'Anggota29', 'k30@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42'),
(67, '100065', 'Anggota30', 'k31@kor.com', '202cb962ac59075b964b07152d234b70', 204, 306, 122, '', 0, '2024-02-06 05:56:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_productivity`
--

CREATE TABLE `user_productivity` (
  `id` int(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `task_id` int(30) NOT NULL,
  `comment` text NOT NULL,
  `subject` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `user_id` int(30) NOT NULL,
  `time_rendered` float NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `x_problem_do`
--

CREATE TABLE `x_problem_do` (
  `id` int(11) NOT NULL,
  `project_do` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `x_no` varchar(10) NOT NULL,
  `x_problem` varchar(100) NOT NULL,
  `x_improvement` varchar(200) NOT NULL,
  `x_when` date NOT NULL,
  `x_action` date NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `x_problem_do`
--

INSERT INTO `x_problem_do` (`id`, `project_do`, `project_id`, `x_no`, `x_problem`, `x_improvement`, `x_when`, `x_action`, `date_created`) VALUES
(28, 'DOAK2400001', 'PAK2400002', 'X1', 'Sensor berubah posisi karena getaran ', 'Inspeksi dan pengencangan harian', '2024-02-06', '2024-02-06', '2024-02-06'),
(29, 'DOAK2400001', 'PAK2400002', 'X2', 'Dudukan Sensor Aus', 'Perbaiikan Dudukan dan bantalan Sensor ', '2024-02-07', '2024-02-07', '2024-02-06'),
(30, 'DOAK2400001', 'PAK2400002', 'X3', 'Sensore sudah lemah karena life time ', 'Penggantian berdasarkan life time ', '2024-02-06', '2024-02-06', '2024-02-06'),
(31, 'DOAK2400001', 'PAK2400002', 'X4', 'Sensor rusak tidak diganti, Tidak ada stok, karena tidak diketahui life time nya ', 'Standarisasi life time dan stock sensor', '2024-02-06', '2024-02-06', '2024-02-06'),
(32, 'DOAK2400002', 'PAK2400001', 'X1', 'Mould Pellet sudah usang, tidak diketahui ', 'Pengecekan Standar ukuran Mould ', '2024-02-06', '2024-02-06', '2024-02-06'),
(33, 'DOAK2400002', 'PAK2400001', 'X2', 'Bahan Baku tidak sesuai ', 'Penerapan proses passed by qc sebelum dipakai', '2024-02-06', '2024-02-06', '2024-02-06'),
(34, 'DOAK2400002', 'PAK2400001', 'X3', 'Alat ukur mould tidak presisi', 'pembersihan dan kalibrasi alat ukur mould ', '2024-02-07', '2024-02-07', '2024-02-06'),
(35, 'DOAK2400002', 'PAK2400001', 'X3', 'Alat ukur mould tidak presisi', 'pembersihan dan kalibrasi alat ukur mould ', '2024-02-07', '2024-02-07', '2024-02-06'),
(36, 'DOAK2400003', 'PAK2400005', 'X1', 'Plan Problem', 'Plan Improvement', '2024-02-06', '2024-02-06', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `x_problem_plan`
--

CREATE TABLE `x_problem_plan` (
  `id` int(11) NOT NULL,
  `project_plan` varchar(30) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `x_no` varchar(10) NOT NULL,
  `x_problem` varchar(100) NOT NULL,
  `x_improvement` varchar(200) NOT NULL,
  `x_when` date NOT NULL,
  `x_action` date NOT NULL,
  `date_created` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `x_problem_plan`
--

INSERT INTO `x_problem_plan` (`id`, `project_plan`, `project_id`, `x_no`, `x_problem`, `x_improvement`, `x_when`, `x_action`, `date_created`) VALUES
(0, 'PLAK2400002', 'PAK2400005', 'X1', 'Plan Problem', 'Plan Improvement', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400001', 'PAK2400004', 'X1', 'Menambahkan Partikel', 'Partikel Beta', '2024-02-06', '0000-00-00', '2024-02-22'),
(0, 'PLKABS2400003', 'PKABS2400001', 'X1', 'Biomasa', 'Plan Improvement', '2024-02-15', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400004', 'PAK2400003', 'X1', 'Pipa banyak yang bocor', 'Pergantian dan pengecekan berkala', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400004', 'PAK2400003', 'X2', 'Keran air tidak ditutup karena jauh ', 'Ganti kerna otomatis', '2024-02-07', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400004', 'PAK2400003', 'X3', 'Tidak ada kontrol konsumsi Air baku di X1', 'pasang meteran dan pencatatan Air per shift', '2024-02-08', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400004', 'PAK2400003', 'X4', 'Penggunaan Air tambahan untuk gagal proses ', 'Chemical dan bahan baku tidak standar', '2024-02-09', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400005', 'PAK2400002', 'X1', 'Sensor berubah posisi karena getaran ', 'Inspeksi dan pengencangan harian', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400005', 'PAK2400002', 'X2', 'Dudukan Sensor Aus', 'Perbaiikan Dudukan dan bantalan Sensor ', '2024-02-07', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400005', 'PAK2400002', 'X3', 'Sensore sudah lemah karena life time ', 'Penggantian berdasarkan life time ', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400005', 'PAK2400002', 'X4', 'Sensor rusak tidak diganti, Tidak ada stok, karena tidak diketahui life time nya ', 'Standarisasi life time dan stock sensor', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400006', 'PAK2400001', 'X1', 'Mould Pellet sudah usang, tidak diketahui ', 'Pengecekan Standar ukuran Mould ', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400006', 'PAK2400001', 'X2', 'Bahan Baku tidak sesuai ', 'Penerapan proses passed by qc sebelum dipakai', '2024-02-06', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400006', 'PAK2400001', 'X3', 'Alat ukur mould tidak presisi', 'pembersihan dan kalibrasi alat ukur mould ', '2024-02-07', '0000-00-00', '2024-02-06'),
(0, 'PLAK2400006', 'PAK2400001', 'X3', 'Alat ukur mould tidak presisi', 'pembersihan dan kalibrasi alat ukur mould ', '2024-02-07', '0000-00-00', '2024-02-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `y_monitoring`
--

CREATE TABLE `y_monitoring` (
  `id` int(11) NOT NULL,
  `project_id` varchar(30) NOT NULL,
  `item` varchar(100) NOT NULL,
  `date_input` date NOT NULL,
  `m1` int(11) NOT NULL,
  `m2` int(11) NOT NULL,
  `m3` int(11) NOT NULL,
  `m4` int(11) NOT NULL,
  `m5` int(11) NOT NULL,
  `m6` int(11) NOT NULL,
  `m7` int(11) NOT NULL,
  `m8` int(11) NOT NULL,
  `m9` int(11) NOT NULL,
  `m10` int(11) NOT NULL,
  `m11` int(11) NOT NULL,
  `m12` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `approved_team`
--
ALTER TABLE `approved_team`
  ADD PRIMARY KEY (`teams_id`);

--
-- Indeks untuk tabel `blitz_improvement`
--
ALTER TABLE `blitz_improvement`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indeks untuk tabel `effect`
--
ALTER TABLE `effect`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indeks untuk tabel `management`
--
ALTER TABLE `management`
  ADD PRIMARY KEY (`management_id`);

--
-- Indeks untuk tabel `m_jabat`
--
ALTER TABLE `m_jabat`
  ADD PRIMARY KEY (`jabat_id`);

--
-- Indeks untuk tabel `progress_schedule`
--
ALTER TABLE `progress_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_check`
--
ALTER TABLE `project_check`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_do`
--
ALTER TABLE `project_do`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_drop`
--
ALTER TABLE `project_drop`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_final`
--
ALTER TABLE `project_final`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_list`
--
ALTER TABLE `project_list`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_plan`
--
ALTER TABLE `project_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `project_target`
--
ALTER TABLE `project_target`
  ADD PRIMARY KEY (`project_id`);

--
-- Indeks untuk tabel `schedule_time`
--
ALTER TABLE `schedule_time`
  ADD PRIMARY KEY (`project_id`);

--
-- Indeks untuk tabel `schedule_time_do`
--
ALTER TABLE `schedule_time_do`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `schedule_time_plan`
--
ALTER TABLE `schedule_time_plan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `task_list`
--
ALTER TABLE `task_list`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `teams_sheet`
--
ALTER TABLE `teams_sheet`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `team_list`
--
ALTER TABLE `team_list`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user_productivity`
--
ALTER TABLE `user_productivity`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `x_problem_do`
--
ALTER TABLE `x_problem_do`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `y_monitoring`
--
ALTER TABLE `y_monitoring`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `blitz_improvement`
--
ALTER TABLE `blitz_improvement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `effect`
--
ALTER TABLE `effect`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `progress_schedule`
--
ALTER TABLE `progress_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `project_check`
--
ALTER TABLE `project_check`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `project_do`
--
ALTER TABLE `project_do`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `project_drop`
--
ALTER TABLE `project_drop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `project_final`
--
ALTER TABLE `project_final`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `project_list`
--
ALTER TABLE `project_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `project_plan`
--
ALTER TABLE `project_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `schedule_time_do`
--
ALTER TABLE `schedule_time_do`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `schedule_time_plan`
--
ALTER TABLE `schedule_time_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `task_list`
--
ALTER TABLE `task_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `teams_sheet`
--
ALTER TABLE `teams_sheet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `team_list`
--
ALTER TABLE `team_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `user_productivity`
--
ALTER TABLE `user_productivity`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `x_problem_do`
--
ALTER TABLE `x_problem_do`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `y_monitoring`
--
ALTER TABLE `y_monitoring`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
