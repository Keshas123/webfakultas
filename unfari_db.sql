-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2026 at 05:22 PM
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
-- Database: `unfari_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-05 13:23:58'),
(2, 'kesha', '$2y$10$0y8bISa9QWy2uuRNGdCj2.XAm8V0TouDGcj60xpn25bVN8wakqnCK', '2026-05-11 07:11:20');

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `graduation_year` varchar(20) DEFAULT NULL,
  `major` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `job` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id`, `name`, `graduation_year`, `major`, `description`, `job`, `image`, `linkedin`, `instagram`, `created_at`) VALUES
(1, 'kesha', '2026', 'Sistem informasi', '', 'Admin bank BRI', 'assets/uploads/1778074945_69fb454120bfd.jpeg', '', '', '2026-05-06 13:42:25');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `imageUrl` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `title`, `description`, `imageUrl`, `date`, `views`, `created_at`) VALUES
(1, '🏆 Mahasiswa Sistem Informasi Universitas Al Ghifari Raih Juara 3 di Ajang Porprov 2025', 'Prestasi membanggakan kembali ditorehkan oleh mahasiswa Universitas Al Ghifari. Bambang Taruna Pratama Yudha, mahasiswa Program Studi Sistem Informasi angkatan 2025, berhasil meraih Juara 3 (Medali Perunggu) dalam ajang Pekan Olahraga Provinsi (Porprov) 2025.\r\nKejuaraan yang berlangsung pada tanggal 9–14 November 2025 di Bandung ini mempertemukan atlet-atlet terbaik dari berbagai daerah di Jawa Barat. Bambang berhasil menunjukkan kemampuan terbaiknya pada cabang olahraga Petanque kategori Triple Man, hingga berhasil membawa pulang medali perunggu.\r\nPrestasi ini menjadi bukti bahwa mahasiswa Universitas Al Ghifari tidak hanya unggul dalam bidang akademik, tetapi juga mampu berprestasi di bidang non-akademik, khususnya olahraga. Keberhasilan ini diharapkan dapat menjadi inspirasi bagi mahasiswa lainnya untuk terus mengembangkan potensi diri dan mengharumkan nama kampus.\r\nPihak Kemahasiswaan Universitas Al Ghifari turut memberikan apresiasi atas pencapaian tersebut dan berharap Bambang dapat terus meningkatkan prestasinya di tingkat yang lebih tinggi.\r\nDengan semangat “Lanjutkan Prestasimu!”, Universitas Al Ghifari berkomitmen untuk terus mendukung mahasiswa dalam meraih prestasi di berbagai bidang.', 'assets/uploads/1778063349_69fb17f57a194.jpeg', '2026-05-06', 8, '2026-05-06 10:29:09'),
(2, '🏆 Dosen dan Mahasiswa Raih Prestasi Gemilang di Bandung Datathon 2022', 'Prestasi membanggakan kembali diraih oleh sivitas akademika dalam ajang kompetisi Bandung Datathon 2022. Diasih Firdaus, M.T. bersama Pajar Purnama Sidik berhasil meraih gelar juara dalam kompetisi tersebut dengan menampilkan ide terbaik yang inovatif dan solutif.\r\nDalam kompetisi yang mempertemukan berbagai talenta di bidang data dan teknologi ini, keduanya berhasil menyajikan gagasan unggulan yang mampu menarik perhatian dewan juri. Atas pencapaian tersebut, mereka juga memperoleh apresiasi berupa penghargaan “Ide Terbaik” dengan hadiah sebesar Rp 500.000.\r\nKeberhasilan ini menjadi bukti nyata bahwa kolaborasi antara dosen dan mahasiswa mampu menghasilkan inovasi yang kompetitif di bidang teknologi informasi dan pengolahan data. Selain itu, prestasi ini juga menunjukkan komitmen dalam mengembangkan kemampuan analisis data serta kreativitas di era digital.\r\nDiharapkan pencapaian ini dapat menjadi motivasi bagi mahasiswa lainnya untuk terus berkarya, berinovasi, dan berprestasi di berbagai ajang kompetisi, baik di tingkat regional maupun nasional.\r\nDengan semangat kolaborasi dan inovasi, diharapkan akan semakin banyak prestasi yang dapat diraih di masa mendatang.', 'assets/uploads/1778063484_69fb187c5e265.jpeg', '2026-05-06', 1, '2026-05-06 10:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'kesha', 'nrkesha63@gmail.com', 'kesha', 'halo', '2026-05-06 10:25:54');

-- --------------------------------------------------------

--
-- Table structure for table `dekan`
--

CREATE TABLE `dekan` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dekan`
--

INSERT INTO `dekan` (`id`, `name`, `title`, `message`, `photo`) VALUES
(1, 'Idi Sumardi, S.T., M.T.', 'Dekan Fakultas Teknologi Informasi Universitas Al-Ghifari', 'Assalamu’alaikum warahmatullahi wabarakatuh,\r\nSalam sejahtera bagi kita semua.\r\n\r\nPuji dan syukur kita panjatkan ke hadirat Allah SWT atas segala rahmat dan karunia-Nya, sehingga kita semua dapat terus berkarya dan berkontribusi dalam dunia pendidikan, khususnya di bidang teknologi informasi.\r\n\r\nSelamat datang di Fakultas Teknologi Informasi Universitas Al-Ghifari Bandung. Fakultas ini memiliki komitmen untuk mencetak lulusan yang unggul, kompeten, serta mampu bersaing di era digital yang terus berkembang pesat.\r\n\r\nFakultas Teknologi Informasi menaungi dua program studi, yaitu Program Studi Sistem Informasi dan Program Studi Teknik Informatika. Kedua program studi ini dirancang untuk menjawab kebutuhan industri dan perkembangan teknologi saat ini.\r\n\r\nProgram Studi Sistem Informasi berfokus pada pengelolaan informasi, analisis sistem, serta pengembangan solusi berbasis teknologi untuk mendukung kebutuhan organisasi. Sementara itu, Program Studi Teknik Informatika menitikberatkan pada penguasaan ilmu komputasi, pemrograman, serta pengembangan perangkat lunak dan teknologi berbasis komputer.\r\n\r\nKami terus berupaya meningkatkan kualitas pendidikan melalui kurikulum yang relevan, tenaga pengajar yang kompeten, serta fasilitas pendukung yang memadai. Selain itu, kami juga mendorong mahasiswa untuk aktif dalam penelitian, inovasi, dan kegiatan organisasi guna mengembangkan soft skill maupun hard skill.\r\n\r\nHarapan kami, Fakultas Teknologi Informasi Universitas Al-Ghifari Bandung dapat menjadi wadah bagi generasi muda untuk berkembang, berinovasi, dan memberikan kontribusi nyata bagi masyarakat, bangsa, dan negara.\r\n\r\nAkhir kata, kami mengucapkan terima kasih atas kepercayaan yang diberikan kepada Fakultas Teknologi Informasi Universitas Al-Ghifari Bandung.\r\n\r\nWassalamu’alaikum warahmatullahi wabarakatuh.', 'assets/uploads/1777987870_69f9f11e2f21c.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `name`, `title`, `bio`, `photo`, `email`, `linkedin`, `instagram`) VALUES
(1, 'Komarudin Tasdik, S.Kom., M.Kom.', 'Kaprodi Sistem Informasi', '', 'assets/uploads/1778066581_69fb2495319ab.jpeg', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `downloads`
--

CREATE TABLE `downloads` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `downloads`
--

INSERT INTO `downloads` (`id`, `title`, `description`, `file_path`, `category`, `created_at`) VALUES
(1, 'Jadwal Seminar Proposal', '', '', 'Jadwal', '2026-05-11 08:17:35');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `name`, `description`, `image`) VALUES
(1, 'gedung', 'Gedung Fakultas Teknologi Informasi dirancang sebagai lingkungan yang nyaman dan representatif untuk mendukung kegiatan akademik dan administratif. Dilengkapi dengan ruang kelas yang modern, laboratorium komputer, ruang dosen, serta area pelayanan administrasi, gedung ini menjadi pusat aktivitas pembelajaran yang kondusif. Selain itu, tersedia fasilitas pendukung seperti ruang diskusi dan area umum yang menunjang interaksi dan kolaborasi antar civitas akademika.', 'assets/uploads/1778136968_69fc37888d794.webp'),
(2, 'Lab Komputer', 'Laboratorium Komputer Fakultas Teknologi Informasi Universitas Al-Ghifari merupakan fasilitas pendukung pembelajaran yang dilengkapi komputer modern dan jaringan internet untuk menunjang kegiatan praktikum, penelitian, serta pengembangan keterampilan mahasiswa di bidang teknologi informasi.\r\n', 'assets/uploads/1778137137_69fc38316fe9e.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('photo','video') NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `title`, `description`, `type`, `file_path`, `thumbnail_path`, `created_at`) VALUES
(1, 'Foto Seluruh Angkatan Pada Acara Genesis FTI', '', 'photo', 'assets/uploads/1778487500_6a0190ccd8349.jpeg', 'assets/uploads/1778487500_6a0190ccd8349.jpeg', '2026-05-11 08:18:20');

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `image_path`, `created_at`) VALUES
(1, 'assets/uploads/1777987554_69f9efe2a08e0.jpeg', '2026-05-05 13:25:54'),
(2, 'assets/uploads/1777987562_69f9efea0c66f.webp', '2026-05-05 13:26:02'),
(3, 'assets/uploads/1777987572_69f9eff4088b2.webp', '2026-05-05 13:26:12');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `imageUrl` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `title`, `description`, `imageUrl`, `date`, `views`, `created_at`) VALUES
(1, 'Webinar Critical Thinking & Problem Solving: Meningkatkan Literasi Digital Secara Bijak', 'Webinar ini merupakan kegiatan edukatif yang bertujuan untuk meningkatkan kemampuan berpikir kritis dan pemecahan masalah di era digital. Peserta akan diajak untuk memahami, menilai, serta menggunakan informasi digital secara bijak dan bertanggung jawab.\r\nMelalui pemaparan materi dari narasumber yang berpengalaman, diharapkan peserta dapat mengembangkan pola pikir yang lebih analitis, tidak mudah terpengaruh informasi yang belum tentu benar, serta mampu mengambil keputusan yang tepat dalam kehidupan sehari-hari.\r\nKegiatan ini juga memberikan berbagai manfaat, seperti pengetahuan baru yang bermanfaat, e-sertifikat bagi seluruh peserta, serta kesempatan mendapatkan hadiah menarik bagi peserta yang beruntung.', 'assets/uploads/1778063601_69fb18f1de59c.jpeg', '2026-05-06', 1, '2026-05-06 10:33:21'),
(2, 'GENESIS FTI 2025: Membangun Semangat Baru Mahasiswa Informatika yang Unggul dan Kolaboratif  Deskripsi / Kata-kata Kegiatan:', 'GENESIS FTI merupakan kegiatan pembinaan dan pengenalan yang ditujukan bagi mahasiswa Fakultas Teknologi Informasi untuk menumbuhkan semangat baru dalam berorganisasi, belajar, dan berkolaborasi. Kegiatan ini mengusung tema “Mewujudkan karakter mahasiswa FTI berkarakter unggul guna mengoptimalkan peran dan fungsi mahasiswa dengan semangat kolaboratif.”\r\nMelalui rangkaian kegiatan yang dilaksanakan, peserta diharapkan mampu mengembangkan karakter yang aktif, kritis, serta memiliki rasa tanggung jawab sebagai mahasiswa di bidang sistem informasi dan informatika. Selain itu, GENESIS FTI juga menjadi wadah untuk mempererat kebersamaan, meningkatkan soft skill, serta membangun jiwa kolaboratif antar mahasiswa.\r\nDengan adanya kegiatan ini, diharapkan mahasiswa tidak hanya unggul dalam akademik, tetapi juga mampu berkontribusi secara nyata di lingkungan kampus maupun masyarakat.', 'assets/uploads/1778063690_69fb194ad1ceb.jpeg', '2026-05-06', 0, '2026-05-06 10:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id`, `title`, `description`, `image`, `created_at`) VALUES
(1, '🏆 Mahasiswa Sistem Informasi Universitas Al Ghifari Raih Juara 3 di Ajang Porprov 2025', 'Prestasi membanggakan kembali ditorehkan oleh mahasiswa Universitas Al Ghifari. Bambang Taruna Pratama Yudha, mahasiswa Program Studi Sistem Informasi angkatan 2025, berhasil meraih Juara 3 (Medali Perunggu) dalam ajang Pekan Olahraga Provinsi (Porprov) 2025.\r\n\r\nKejuaraan yang berlangsung pada tanggal 9–14 November 2025 di Bandung ini mempertemukan atlet-atlet terbaik dari berbagai daerah di Jawa Barat. Bambang berhasil menunjukkan kemampuan terbaiknya pada cabang olahraga Petanque kategori Triple Man, hingga berhasil membawa pulang medali perunggu.\r\n\r\nPrestasi ini menjadi bukti bahwa mahasiswa Universitas Al Ghifari tidak hanya unggul dalam bidang akademik, tetapi juga mampu berprestasi di bidang non-akademik, khususnya olahraga. Keberhasilan ini diharapkan dapat menjadi inspirasi bagi mahasiswa lainnya untuk terus mengembangkan potensi diri dan mengharumkan nama kampus.\r\n\r\nPihak Kemahasiswaan Universitas Al Ghifari turut memberikan apresiasi atas pencapaian tersebut dan berharap Bambang dapat terus meningkatkan prestasinya di tingkat yang lebih tinggi.\r\n\r\nDengan semangat “Lanjutkan Prestasimu!”, Universitas Al Ghifari berkomitmen untuk terus mendukung mahasiswa dalam meraih prestasi di berbagai bidang.       ', 'assets/uploads/1778075129_69fb45f92e324.jpeg', '2026-05-06 13:45:29');

-- --------------------------------------------------------

--
-- Table structure for table `program_studi`
--

CREATE TABLE `program_studi` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `keunggulan` text DEFAULT NULL,
  `akreditasi_image` varchar(255) DEFAULT NULL,
  `karir_image` varchar(255) DEFAULT NULL,
  `karir_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_studi`
--

INSERT INTO `program_studi` (`id`, `name`, `description`, `image`, `keunggulan`, `akreditasi_image`, `karir_image`, `karir_text`) VALUES
(1, 'Sistem Informasi', 'Fokus pada integrasi TI dengan proses bisnis.', NULL, 'Sistem Informasi adalah bidang keilmuan yang menggabungkan ilmu komputer dengan bisnis dan manajemen. Selain belajar teknik pemrograman, kamu juga mempelajari proses bisnis agar dapat mengembangkan sebuah sistem pengolahan data dari berbagai sumber untuk dapat disajikan sebagai informasi yang bermanfaat bagi perusahaan.\r\n<b>Superintensif Technopreneurship</b>\r\nProgram penguatan di luar mata kuliah yang membangun portofolio IT mahasiswa agar siap kerja atau berkarir sebelum lulus.\r\n<b>Insan IT Yang Unggul Berkarakter</b>\r\nMahasiswa berpeluang mendapatkan pengalaman kerja dan atau penelitian bidang IT, baik tingkat nasional maupun internasional, sesuai potensi masing-masing. Think Globally, Act Locally.\r\n<b>Peta Karir</b>\r\nMelalui program Superintensif, mahasiswa sejak masuk kuliah diarahkan membangun portofolio sesuai minat, antara lain sesuai peluang karir di bidang IT atau komputer.', 'assets/uploads/1778073906_69fb41325ae5c.jpeg', 'assets/uploads/1778073906_69fb41325b543.png', '1. Business Intelligence analyst (AI)\r\n2. Data analyst\r\n3. System analyst\r\n4. Software developer (Programmer)\r\n5. Database Specialist\r\n6. UI/UX engineer\r\n7. IT consultant\r\n8. Pengusaha IT'),
(2, 'Teknik Informatika', 'Fokus pada rekayasa perangkat lunak dan infrastruktur.', NULL, 'Teknik Informatika merupakan bidang ilmu yang mempelajari bagaimana menggunakan teknologi komputer secara optimal guna menanganai masalah tranformasi atau penngolahan data dengan proses logika. Di Jurusan Teknik Informatika kamu akan mempelajari berbagai prinsip terkait Ilmu Komputer mulai dari proses perancangan, pengembangan, pengujian, hingga evaluasi sistem operasi perangkat lunak. Selama kuliah kamu akan banyak mengkaji pemrograman dan komputasi, dan dibekali pula dengan keterampilan merancang perangkat lunak.\r\nPerkembangan teknologii membuat Jurusan Teknik Informatika menjadi salah satu jurusan yang memiliki banyak peminat. Tidaklah mengherankan, karena jenis pekerjaan menjanjikan di masa depan berhubungan erat dengan lulusan dari jurusan ini. Adapun pengembangan pembelajaran meliputi : Rekayasa Perangkat Lunak, Pengembangan Teknologi Informasi, Pemrograman Web, Multimedia dan Animasi. Belum lagi, besaran penghasilan yang berpotensi didapatkan pun sangatlah besar. Agar lebih memahami jurusan IT ini, mari kita pelajari lebih lanjut.', 'assets/uploads/1778074768_69fb449091f6e.jpeg', 'assets/uploads/1778074768_69fb449092567.png', '1. Software developer (analisis, desain, coding, pengujian)\r\n2. game developer\r\n3. database specialist\r\n4. data analyst\r\n5. UI/UX engineer\r\n6. IT consultant');

-- --------------------------------------------------------

--
-- Table structure for table `sejarah`
--

CREATE TABLE `sejarah` (
  `id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sejarah`
--

INSERT INTO `sejarah` (`id`, `description`, `visi`, `misi`, `image`, `updated_at`) VALUES
(1, 'Fakultas Teknologi Informasi (FTI) di Universitas Al-Ghifari (UNFARI) Bandung merupakan salah satu fakultas yang terus berkembang, berakar dari berdirinya universitas pada 15 Agustus 2002. FTI mengelola program studi unggulan seperti Teknik Informatika dan Sistem Informasi, berfokus pada pendidikan berlandaskan nilai Islam, kewirausahaan, dan kearifan lokal.', '\"Menjadi Perguruan Tinggi yang Unggul dalam bidang Teknologi Informasi dan Komunikasi yang fokus pada Rekayasa Perangkat Lunak di tingkat Regional pada tahun 2037\"', 'Menyelenggarakan pendidikan bidang Teknologi Informasi dan Komunikasi yang profesional dan berkualitas dalam rekayasa perangkat lunak.\r\nMenyelenggarakan penelitian dalam bidang Teknologi Informasi dan Komunikasi yang mampu menyelesaikan masalah rekayasa perangkat lunak.\r\nMenyelenggarakan pengabdian pada masyarakat yang berkualitas dan mengaplikasikan ilmu Teknologi Informasi dan Komunikasi khususnya rekayasa perangkat lunak.', NULL, '2026-05-06 10:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `site_options`
--

CREATE TABLE `site_options` (
  `option_name` varchar(100) NOT NULL,
  `option_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_options`
--

INSERT INTO `site_options` (`option_name`, `option_value`) VALUES
('contact_address', 'Jl. Soekarno-Hatta No.777, Bandung'),
('contact_email', 'fti@unfari.ac.id'),
('contact_instagram', 'https://www.instagram.com/ftiunfari/'),
('contact_map_embed', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6048560523545!2d107.67459927403573!3d-6.937738867911492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c2a5af7ef721%3A0xec854cfd0f788bdd!2sSTMIK%20JABAR!5e0!3m2!1sid!2sid!4v1777988042828!5m2!1sid!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>'),
('contact_phone', '(022) 7335108'),
('contact_tiktok', 'https://www.tiktok.com/@ftiunfari'),
('dosen_header_desc', 'Dosen Fakultas Teknologi Informasi merupakan tenaga pendidik profesional yang memiliki kompetensi di bidang teknologi dan sistem informasi. Dengan latar belakang pendidikan yang relevan serta pengalaman akademik dan praktis, para dosen berperan dalam melaksanakan kegiatan pendidikan, penelitian, dan pengabdian kepada masyarakat. Dosen juga berkomitmen untuk membimbing mahasiswa dalam mengembangkan kemampuan berpikir kritis, inovatif, dan adaptif terhadap perkembangan teknologi.'),
('fasilitas_header_desc', 'Fakultas Teknologi Informasi menyediakan berbagai fasilitas penunjang yang dirancang untuk mendukung kegiatan pembelajaran, penelitian, dan pengembangan mahasiswa. Fasilitas tersebut meliputi laboratorium komputer, ruang kelas berbasis teknologi, akses internet, serta ruang diskusi yang nyaman. Dengan fasilitas yang memadai, diharapkan tercipta lingkungan akademik yang kondusif dan mendukung peningkatan kualitas pembelajaran.'),
('karir_alumni_header_desc', 'Pengembangan Karir dan Alumni Fakultas Teknologi Informasi bertujuan untuk mempersiapkan mahasiswa dan lulusan agar siap menghadapi dunia kerja. Melalui berbagai program seperti pelatihan, seminar, dan kerja sama dengan industri, fakultas mendukung peningkatan kompetensi serta peluang karir bagi mahasiswa. Selain itu, hubungan dengan alumni terus dijalin untuk memperkuat jaringan profesional, berbagi pengalaman, serta memberikan kontribusi dalam pengembangan fakultas.'),
('kurikulum_desc', ''),
('kurikulum_points', ''),
('mbkm_desc', ''),
('mbkm_points', ''),
('pimpinan_description', 'Pimpinan Fakultas Teknologi Informasi merupakan unsur pengelola yang bertanggung jawab dalam perencanaan, pelaksanaan, dan pengembangan kegiatan akademik maupun non-akademik di lingkungan fakultas. Dengan kepemimpinan yang visioner, pimpinan berkomitmen untuk meningkatkan kualitas pendidikan, penelitian, dan pengabdian kepada masyarakat, serta menciptakan lulusan yang unggul, kompeten, dan siap menghadapi perkembangan teknologi di era digital.'),
('prestasi_header_desc', 'Prestasi Mahasiswa Fakultas Teknologi Informasi merupakan wujud nyata dari kualitas akademik dan non-akademik yang dimiliki mahasiswa. Berbagai pencapaian telah diraih baik di tingkat regional, nasional, maupun internasional dalam bidang teknologi, inovasi, dan kompetisi lainnya. Prestasi ini menjadi bukti komitmen fakultas dalam mendukung pengembangan potensi mahasiswa secara optimal.'),
('staff_header_desc', 'Staff Fakultas Teknologi Informasi merupakan tenaga pendukung yang berperan penting dalam kelancaran operasional dan pelayanan administrasi di lingkungan fakultas. Dengan profesionalisme dan dedikasi yang tinggi, staff membantu mendukung kegiatan akademik maupun non-akademik, sehingga tercipta layanan yang efektif, efisien, dan berkualitas bagi seluruh civitas akademika.'),
('sumberdaya_header_desc', 'Fakultas Teknologi Informasi didukung oleh fasilitas yang memadai serta sumber daya manusia yang kompeten untuk menunjang proses pembelajaran dan pengembangan mahasiswa. Berbagai fasilitas seperti laboratorium komputer, ruang kelas berbasis teknologi, akses internet, dan ruang diskusi disediakan guna menciptakan lingkungan belajar yang nyaman dan efektif. Selain itu, dosen dan tenaga kependidikan yang profesional dan berpengalaman berperan aktif dalam memberikan pendidikan berkualitas, mendorong inovasi, serta membekali mahasiswa dengan kemampuan yang siap menghadapi perkembangan teknologi di era digital.');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `role`, `bio`, `photo`, `email`, `linkedin`, `instagram`) VALUES
(1, 'kesha', 'administrasi', '', 'assets/uploads/1778072391_69fb3b4721c08.jpeg', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `struktur`
--

CREATE TABLE `struktur` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struktur`
--

INSERT INTO `struktur` (`id`, `title`, `content`, `image`) VALUES
(1, 'Struktur Organisasi Fakultas Teknologi Informasi', '', 'assets/uploads/1778066632_69fb24c818048.png');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_stats`
--

CREATE TABLE `visitor_stats` (
  `id` int(11) NOT NULL,
  `visit_date` date DEFAULT NULL,
  `visit_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitor_stats`
--

INSERT INTO `visitor_stats` (`id`, `visit_date`, `visit_count`) VALUES
(1, '2026-05-11', 99),
(100, '2026-05-15', 102),
(202, '2026-05-17', 53);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dekan`
--
ALTER TABLE `dekan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_studi`
--
ALTER TABLE `program_studi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_options`
--
ALTER TABLE `site_options`
  ADD PRIMARY KEY (`option_name`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur`
--
ALTER TABLE `struktur`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitor_stats`
--
ALTER TABLE `visitor_stats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visit_date` (`visit_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dekan`
--
ALTER TABLE `dekan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `program_studi`
--
ALTER TABLE `program_studi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `struktur`
--
ALTER TABLE `struktur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visitor_stats`
--
ALTER TABLE `visitor_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=255;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
