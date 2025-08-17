-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 23, 2024 at 04:45 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_eskulbasket_skansanesia`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota_lakilaki`
--

CREATE TABLE `anggota_lakilaki` (
  `nis` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(100) NOT NULL,
  `notelp` varchar(50) NOT NULL DEFAULT '0',
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota_lakilaki`
--

INSERT INTO `anggota_lakilaki` (`nis`, `nama`, `kelas`, `notelp`, `alamat`) VALUES
(19038, 'rafli', 'X_MPLB_1', '09876789', 'ytfjvg'),
(19039, 'subhi', 'XI_PM_2', '098765434567', '911');

-- --------------------------------------------------------

--
-- Table structure for table `anggota_perempuan`
--

CREATE TABLE `anggota_perempuan` (
  `nis` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(100) NOT NULL,
  `notelp` varchar(100) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota_perempuan`
--

INSERT INTO `anggota_perempuan` (`nis`, `nama`, `kelas`, `notelp`, `alamat`) VALUES
(1111, 'wu', 'XII_MPLB_2', '12345', 'Banjarnegara');

-- --------------------------------------------------------

--
-- Table structure for table `bendahara1`
--

CREATE TABLE `bendahara1` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bendahara1`
--

INSERT INTO `bendahara1` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_bendahara1/673171ce520f4.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `bendahara2`
--

CREATE TABLE `bendahara2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bendahara2`
--

INSERT INTO `bendahara2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_bendahara2/673171ddcbe6c.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int NOT NULL,
  `h6` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `h4` varchar(50) NOT NULL,
  `img` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `h6`, `h4`, `img`) VALUES
(27, '2024-11-03', 'New Team 2024/2025', 'Up_galeri/674203f302fae.png'),
(28, '2024-08-13', 'New Srikandi', 'Up_galeri/WhatsApp Image 2024-11-17 at 20.13.17.jpeg'),
(29, '2024-10-25', 'New Orion', 'Up_galeri/Screenshot 2024-11-23 223111.png'),
(30, '2024-09-27', 'Latihan Harian', 'Up_galeri/WhatsApp Image 2024-11-17 at 20.13.16.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `home1`
--

CREATE TABLE `home1` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `img` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `home1`
--

INSERT INTO `home1` (`id`, `title`, `subtitle`, `img`) VALUES
(5, 'SPORT', 'Welcome With Skansa Basket', 'Up_home1/6741fc088a32d.png');

-- --------------------------------------------------------

--
-- Table structure for table `home2`
--

CREATE TABLE `home2` (
  `id` int NOT NULL,
  `title` varchar(50) NOT NULL,
  `subtitle` varchar(50) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `home2`
--

INSERT INTO `home2` (`id`, `title`, `subtitle`, `img`) VALUES
(3, 'ORION', 'Boy Team', 'Up_home2/672c612dbb9e1.png');

-- --------------------------------------------------------

--
-- Table structure for table `home3`
--

CREATE TABLE `home3` (
  `id` int NOT NULL,
  `title` varchar(50) DEFAULT NULL,
  `subtitle` varchar(50) DEFAULT NULL,
  `img` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `home3`
--

INSERT INTO `home3` (`id`, `title`, `subtitle`, `img`) VALUES
(1, 'SRIKANDI', 'Girl Team', 'Up_home3/673ab6e3af2b1.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `humas1`
--

CREATE TABLE `humas1` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `humas1`
--

INSERT INTO `humas1` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_humas1/673171f515a86.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `humas2`
--

CREATE TABLE `humas2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL DEFAULT '',
  `notelp` varchar(255) NOT NULL DEFAULT '',
  `img` varchar(500) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `humas2`
--

INSERT INTO `humas2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_humas2/6731720a1774b.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int NOT NULL,
  `tempat` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `lokasi` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `hari` varchar(50) NOT NULL DEFAULT '',
  `waktu` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `img` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `tempat`, `lokasi`, `hari`, `waktu`, `img`) VALUES
(2, 'GOR', 'SMK n1 Bawang', 'kamis', '14:00', 'Up_jadwal/674200d38b2e0.jpg'),
(6, 'HALAMAN UTAMAa', 'SMK n1 Bawangg', 'selasa', '15:45', 'Up_jadwal/674201a55e529.jpg'),
(8, 'GOR', 'SMA Bawang', 'sabtu', '12:45', 'Up_jadwal/1732378667_sma.jpg'),
(9, 'Lap Pucang', 'PUCANG', 'minggu', '23:45', 'Up_jadwal/1732378744_WhatsApp Image 2024-10-10 at 12.44.54.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `ketua`
--

CREATE TABLE `ketua` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(50) NOT NULL,
  `img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ketua`
--

INSERT INTO `ketua` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_ketua/6731710b48f2e.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `tgl` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `judul` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `text` text NOT NULL,
  `img` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `tgl`, `judul`, `text`, `img`) VALUES
(22, '2024-09-30', 'Orion Juara 1 POPDA ', 'Akhirnya setelah sekian lama puasa gelar, Orion team basket laki-laki SMK n1 Bawang mendapatkan gelar juara 1,di hari senin 30/09/2024 bertempat di gor belakang SMP n1 Banjarnegara Orion menghajar SMAN Bawang dengan score tipis 125-120. Kemenangan ini merupakan pertama kalinya team basket laki-laki SMK n1 Bawang bisa memenangkan POPDA tingkat kabupaten Banjarnegara.\r\nDi pertandingan itu SMAN Bawang membawa sporter sebanyak 2 truk, sdangkan SMK n1 Bawang hanya membawa sekitar 30 orang saja,namun dengan semangat yang tangguh mereka bisa menundukan SMAN Bawang walaupun di tengah hiruk pikuk suara dari suporter SMA n Bawang.\r\nSetelah pertandingan itu kesokan harinya mereka semua anggota orion dan staf disambut dan diberi ucapan selamat oleh Bapak ketua sekolah Supriadi.spd.Sungguh mengesankan , orion 2024/2025 mencetak sejarah besar untuk basket SKANSANESIA.', 'Up_berita/6741f55e8fb6d.png'),
(24, '1917-09-07', 'Bolshevik Revolution', 'Revolusi Bolshevik pada **November 1917** di Rusia adalah peristiwa penting yang mengubah tatanan politik negara dan dunia. Berikut adalah ringkasan berita terkait revolusi tersebut:\r\n\r\n### 1. **Krisis di Rusia (1917)**\r\n   - **Ketidakpuasan rakyat** akibat **Perang Dunia I** dan kondisi ekonomi yang buruk menyebabkan revolusi. Tsar Nicholas II digulingkan pada **Maret 1917** (Februari menurut kalender Julian), dan pemerintahan sementara dibentuk, namun tidak mampu mengatasi krisis.\r\n   \r\n### 2. **Kemunculan Bolshevik dan Lenin**\r\n   - **Vladimir Lenin** kembali ke Rusia pada **April 1917** dan memimpin gerakan Bolshevik untuk menggulingkan pemerintahan sementara. Lenin berjanji kepada rakyat: **&quot;roti, damai, dan tanah.&quot;**\r\n   \r\n### 3. **Revolusi Oktober (November) 1917**\r\n   - Pada **7 November 1917** (25 Oktober menurut kalender Julian), Bolshevik merebut kekuasaan dengan **membawa pasukan ke Istana Musim Dingin** di Petrograd (sekarang St. Petersburg).\r\n   - **Lenin** mengumumkan **pemerintahan Soviet**, menggulingkan pemerintahan sementara yang dipimpin oleh **Kerensky**.\r\n\r\n### 4. **Dekrit Lenin**\r\n   - Setelah revolusi, **Dekrit Tanah** membagikan tanah kepada petani, dan **Dekrit Perdamaian** mengusulkan penghentian Perang Dunia I.\r\n   - Media Bolshevik seperti **Pravda** menyebarkan ideologi revolusi ke seluruh Rusia.\r\n\r\n### 5. **Reaksi Dunia**\r\n   - Negara-negara Sekutu, seperti **Inggris**, **Prancis**, dan **AS**, mengirimkan pasukan untuk melawan Bolshevik, yang memicu **Perang Saudara Rusia** (1918-1922).\r\n   - Meskipun mendapat perlawanan, Bolshevik akhirnya menang, dan pada **1922**, terbentuklah **Uni Soviet**.\r\n\r\nRevolusi Bolshevik mengakhiri kekuasaan Tsar dan membawa perubahan radikal dengan mendirikan negara komunis pertama di dunia.', 'Up_berita/1732375249_bolshevik revolution.webp'),
(25, '1789-05-05', 'Srikandi raih prestasi', 'Srikandi Basket SMKN 1 Bawang Menjuarai Turnamen Basket Antar-Sekolah\r\n\r\nBawang, 23 November 2024 – Tim basket putri dari SMKN 1 Bawang berhasil meraih juara pertama dalam Turnamen Basket Antar-Sekolah yang diselenggarakan di kota Bawang. Tim yang dikenal dengan nama Srikandi SMKN 1 Bawang ini berhasil mengalahkan tim-tim tangguh lainnya dalam laga final yang berlangsung sengit pada tanggal 22 November 2024.\r\n\r\nPerjalanan Menuju Juara\r\nPerjalanan tim basket wanita SMKN 1 Bawang menuju juara tidaklah mudah. Dimulai dari babak penyisihan, mereka menunjukkan permainan solid dan tak tergoyahkan. Dengan strategi permainan yang matang, mereka berhasil menundukkan beberapa tim besar yang sebelumnya diprediksi sebagai favorit juara. Keberhasilan ini tidak lepas dari kerja keras para pemain yang dilatih oleh Coach Andi serta semangat juang yang tinggi dari seluruh anggota tim.\r\n\r\nFinal yang Menegangkan\r\nPada pertandingan final, Srikandi SMKN 1 Bawang berhadapan dengan tim tangguh dari SMA Negeri 2 Bawang. Laga berlangsung sangat ketat, dengan kedua tim saling bertukar keunggulan sepanjang pertandingan. Namun, di detik-detik terakhir, Siti Nurhaliza, pemain andalan SMKN 1 Bawang, berhasil mencetak poin krusial yang memastikan kemenangan timnya dengan skor 58-55.\r\n\r\nPelatih dan Pemain Mempersembahkan Kemenangan\r\nPelatih tim basket SMKN 1 Bawang, Coach Andi, mengungkapkan rasa bangganya terhadap pencapaian timnya. “Ini adalah hasil dari kerja keras dan dedikasi para pemain. Mereka berlatih keras setiap hari, dan akhirnya semua usaha itu terbayar dengan kemenangan ini. Saya sangat bangga dengan semangat dan kekompakan mereka,” ujarnya.\r\n\r\nSalah satu pemain bintang tim, Siti Nurhaliza, yang juga terpilih sebagai Pemain Terbaik dalam turnamen, mengatakan, “Kemenangan ini bukan hanya milik saya, tapi milik seluruh tim dan pendukung kami. Kami bermain sebagai satu kesatuan, dan itulah kunci kesuksesan kami.”\r\n\r\nHarapan untuk Ke Depan\r\nKemenangan ini menjadi prestasi yang sangat membanggakan bagi SMKN 1 Bawang. Banyak pihak berharap prestasi ini bisa menjadi pemicu bagi tim basket lainnya di daerah untuk terus berjuang dan memberikan yang terbaik. Pihak sekolah pun berencana untuk meningkatkan fasilitas dan pelatihan bagi tim olahraga, termasuk basket, agar lebih banyak talenta-talenta muda yang bisa mengharumkan nama sekolah di level yang lebih tinggi.\r\n\r\n“Ini baru permulaan. Kami akan terus berusaha dan bekerja keras untuk mempertahankan gelar ini dan meraih lebih banyak kemenangan lagi di masa depan,” tambah Coach Andi dengan penuh semangat.\r\n\r\nDengan gelar juara ini, tim basket wanita SMKN 1 Bawang semakin menunjukkan eksistensinya di dunia olahraga, membuktikan bahwa perempuan juga bisa menjadi juara di dunia basket yang sebelumnya lebih didominasi oleh tim pria.\r\n\r\nSelamat kepada Tim Basket Wanita SMKN 1 Bawang! Semoga sukses terus di turnamen-turnamen selanjutnya', 'Up_berita/1732375825_WhatsApp Image 2024-11-17 at 20.13.17.jpeg'),
(26, '1965-09-30', 'ready to win', 'Tim Basket Orion dan Srikandi SMKN 1 Bawang Siap Bertarung di Kompetisi POPDA 2024\r\nBawang, 23 November 2024 – Tim Basket Orion (putra) dan Srikandi (putri) dari SMKN 1 Bawang semakin menunjukkan kesiapannya untuk bertanding di ajang Pekan Olahraga Pelajar Daerah (POPDA) yang akan digelar pada bulan depan. Kedua tim ini telah melewati tahap seleksi dan persiapan yang intens, dengan tujuan untuk meraih prestasi terbaik di tingkat daerah.\r\n\r\nTim Basket Orion: Mengincar Kemenangan di POPDA\r\nTim basket putra Orion SMKN 1 Bawang telah mempersiapkan diri dengan keras untuk kompetisi POPDA 2024. Tim yang dipimpin oleh pelatih berpengalaman, Coach Ardi, memiliki kekuatan utama di sektor permainan cepat dan serangan balik. “Kami tahu kompetisi POPDA sangat ketat, tetapi kami sudah mempersiapkan strategi dan teknik yang akan membuat tim Orion unggul. Kami fokus pada penguatan mental dan kekompakan tim,” ujar Coach Ardi.\r\n\r\nPemain kunci tim Orion, Randy Pratama, yang dikenal dengan kecepatan dan keterampilannya dalam menyerang, mengatakan, “Kami tidak hanya berlatih fisik, tetapi juga berlatih mental agar tetap fokus meski tekanan semakin tinggi. Tim kami sangat solid dan siap bersaing di POPDA.”\r\n\r\nSelama beberapa bulan terakhir, tim basket Orion telah menjalani sesi latihan yang padat, baik di lapangan sekolah maupun di pusat latihan eksternal. Mereka fokus pada penguatan permainan tim, strategi serangan, dan pertahanan yang solid. Dengan kehadiran beberapa pemain muda berbakat seperti Randy, Dika, dan Farhan, tim Orion memiliki potensi besar untuk mengalahkan tim-tim lawan di kompetisi mendatang.\r\n\r\nSrikandi SMKN 1 Bawang: Penuh Semangat dan Kepercayaan Diri\r\nTidak hanya tim putra, tim basket putri Srikandi SMKN 1 Bawang juga siap untuk bersaing di POPDA 2024. Tim yang dipimpin oleh pelatih Coach Dita ini memiliki sejumlah pemain bintang yang tidak kalah tangguh. Salah satu pemain andalan mereka, Siti Nurhaliza, yang juga menjadi Pemain Terbaik di turnamen sebelumnya, menegaskan bahwa timnya memiliki tekad kuat untuk meraih kemenangan. “Kami sudah berlatih dengan keras dan mengasah keterampilan individu maupun tim. Tujuan kami adalah untuk membawa pulang gelar juara dan mengharumkan nama sekolah,” katanya dengan penuh semangat.\r\n\r\nTim Srikandi telah membuktikan kemampuannya dalam berbagai turnamen sebelumnya dan kini semakin matang menjelang POPDA. Amira, salah satu pemain muda berbakat dalam tim ini, menambahkan, “Kami berlatih dengan penuh semangat, tidak hanya untuk diri sendiri, tetapi untuk tim dan sekolah. Kami ingin menunjukkan bahwa perempuan juga bisa tampil hebat di dunia basket.”\r\n\r\nPersiapan Menuju POPDA: Latihan Intensif dan Dukungan Penuh\r\nCoach Dita menjelaskan bahwa persiapan tim basket putri SMKN 1 Bawang tidak hanya mengutamakan aspek fisik, tetapi juga pentingnya kekompakan tim dan mental bertanding. “Kompetisi POPDA akan sangat menuntut, jadi kami pastikan tim kami siap, baik secara fisik maupun mental,” ujarnya. Srikandi juga rutin melakukan latihan bersama, di mana mereka fokus pada penguatan teknik dasar, kerja sama tim, dan taktik permainan.\r\n\r\nTak hanya pelatih dan pemain, dukungan dari pihak sekolah juga sangat besar. Kepala Sekolah SMKN 1 Bawang, Bapak Ahmad Firdaus, mengungkapkan kebanggaannya terhadap prestasi tim basket baik putra maupun putri. “Kami sangat mendukung penuh tim basket, baik Orion maupun Srikandi, untuk meraih yang terbaik di POPDA. Kami berharap mereka tidak hanya menjadi juara, tetapi juga dapat menginspirasi siswa-siswi lain untuk berprestasi,” katanya.\r\n\r\nHarapan dan Target di POPDA 2024\r\nDengan persiapan yang matang, baik tim Orion maupun Srikandi memiliki harapan besar untuk mengukir prestasi di POPDA 2024. Meskipun tantangan besar akan dihadapi, kedua tim ini sangat optimistis dapat meraih hasil yang membanggakan.\r\n\r\n“Kami akan berjuang sekuat tenaga untuk mengharumkan nama SMKN 1 Bawang dan membawa pulang medali. Kami ingin menunjukkan bahwa dengan kerja keras dan semangat, tidak ada yang tidak mungkin,” kata Randy Pratama.\r\n\r\nBagi Siti Nurhaliza, kemenangan bukan hanya tentang gelar, tetapi juga tentang proses. “Kami ingin menunjukkan bahwa kerja keras, disiplin, dan kebersamaan adalah kunci sukses dalam meraih kemenangan,” ujarnya.', 'Up_berita/1732376302_WhatsApp Image 2024-11-17 at 20.13.16.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pembina1`
--

CREATE TABLE `pembina1` (
  `id` int NOT NULL,
  `nama` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `notelp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `img` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembina1`
--

INSERT INTO `pembina1` (`id`, `nama`, `notelp`, `img`) VALUES
(5, 'Mr.Holids', '088', 'Up_pembina1/6741fcc2850a4.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pembina2`
--

CREATE TABLE `pembina2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(500) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembina2`
--

INSERT INTO `pembina2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'Mr.Farizz', '0987', 'Up_pembina2/673170fd24ab1.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_lakilaki`
--

CREATE TABLE `pendaftaran_lakilaki` (
  `nis` int NOT NULL,
  `nama` varchar(500) NOT NULL DEFAULT '',
  `kelas` varchar(255) NOT NULL DEFAULT '',
  `notelp` varchar(500) NOT NULL DEFAULT '',
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran_lakilaki`
--

INSERT INTO `pendaftaran_lakilaki` (`nis`, `nama`, `kelas`, `notelp`, `alamat`) VALUES
(19038, 'unknown', 'X_TJKT_2', '0987654321', 'Banjarnegara');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_perempuan`
--

CREATE TABLE `pendaftaran_perempuan` (
  `nis` int NOT NULL,
  `nama` varchar(500) NOT NULL DEFAULT '',
  `kelas` varchar(255) NOT NULL DEFAULT '',
  `notelp` varchar(500) NOT NULL DEFAULT '',
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pendaftaran_perempuan`
--

INSERT INTO `pendaftaran_perempuan` (`nis`, `nama`, `kelas`, `notelp`, `alamat`) VALUES
(1111, 'wu', 'X_AKL_1', '087715769043', 'Banjarnegara');

-- --------------------------------------------------------

--
-- Table structure for table `peralatan1`
--

CREATE TABLE `peralatan1` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL DEFAULT '',
  `notelp` varchar(255) NOT NULL DEFAULT '',
  `img` varchar(500) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peralatan1`
--

INSERT INTO `peralatan1` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_peralatan1/673172196e62f.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `peralatan2`
--

CREATE TABLE `peralatan2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peralatan2`
--

INSERT INTO `peralatan2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '088', 'Up_peralatan2/6741fda0389e0.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pesan`
--

CREATE TABLE `pesan` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesan`
--

INSERT INTO `pesan` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(22, 'Rafli Subhi', 'raflisubhi11@gmail.com', 'push your care push your burdens aside erase everything inside and leave just one thing on your mind', '2024-11-23 22:43:13');

-- --------------------------------------------------------

--
-- Table structure for table `sejarah`
--

CREATE TABLE `sejarah` (
  `id` int NOT NULL,
  `text` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sejarah`
--

INSERT INTO `sejarah` (`id`, `text`) VALUES
(1, 'sejarah singkat basket skansa Srikandi adalah sebutan lain dari tim putri basket SMK 1 bawang, sedangkan Orion adalah sebutan lain dari tim putra SMK N 1 bawang. Srikandi sudah lama menyetak sejarah dari tahun 2016 hingga 2019 karena srikandi telah memenangkan banyak kejuaraan mulai dari 3×3,Popda,dan event basket Banjarnegara maupun luar kota,tetapi setelah munculnya covid-19 Srikandi mulai tidak memiliki penerus, dikarenakan adanya karantina dan senior pada saat itu mulai lulus 1 per satu. Dan pada tahun ajaran 2023/2024 yang lalu,SMK N 1 bawang mendapatkan beberapa peserta didik baru yang memiliki riwayat pengalaman basket dan saat mengikuti Popda pada tahun 2024 bulan februari kemarin Srikandi mulai kembali mendapatkan kejuaraan yaitu juara 3 bersama.sedangkan Orion merupakan tim putra yang baru terjun mengikuti event pada tahun 2022/2023 kemarin, dikarenakan ditahun sebelumnya tidak ada penerus ataupun siswa yang memiliki pengalaman bermain basket tetapi pada tahun 2024 bulan februari kemarin Orion juga tidak kalah dengan Srikandi yaitu  membawa kejuaraan pada Popda kemarin yaitu mendapatkan juara 3');

-- --------------------------------------------------------

--
-- Table structure for table `sekre1`
--

CREATE TABLE `sekre1` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(255) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sekre1`
--

INSERT INTO `sekre1` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_sekre1/67317183d0df2.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `sekre2`
--

CREATE TABLE `sekre2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL DEFAULT '',
  `notelp` varchar(255) NOT NULL DEFAULT '',
  `img` varchar(500) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sekre2`
--

INSERT INTO `sekre2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknow', '---', 'Up_sekre2/67317197d9fcb.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tbadmin`
--

CREATE TABLE `tbadmin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `notelp` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbadmin`
--

INSERT INTO `tbadmin` (`id`, `username`, `notelp`, `password`) VALUES
(1, 'subhi', '087715769043', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `tbpemegang`
--

CREATE TABLE `tbpemegang` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `notelp` varchar(50) NOT NULL DEFAULT '',
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbpemegang`
--

INSERT INTO `tbpemegang` (`id`, `username`, `alamat`, `notelp`, `password`) VALUES
(1, 'pembina', 'argasoka', '0987654321', '202cb962ac59075b964b07152d234b70'),
(4, 'wakil1', 'argasoka', '12345', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Table structure for table `wakil1`
--

CREATE TABLE `wakil1` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(50) NOT NULL,
  `img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wakil1`
--

INSERT INTO `wakil1` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '---', 'Up_wakil1/67317118a7e24.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `wakil2`
--

CREATE TABLE `wakil2` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `notelp` varchar(500) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `wakil2`
--

INSERT INTO `wakil2` (`id`, `nama`, `notelp`, `img`) VALUES
(1, 'unknown', '--', 'Up_wakil2/6731714e37972.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota_lakilaki`
--
ALTER TABLE `anggota_lakilaki`
  ADD PRIMARY KEY (`nis`);

--
-- Indexes for table `anggota_perempuan`
--
ALTER TABLE `anggota_perempuan`
  ADD PRIMARY KEY (`nis`);

--
-- Indexes for table `bendahara1`
--
ALTER TABLE `bendahara1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bendahara2`
--
ALTER TABLE `bendahara2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home1`
--
ALTER TABLE `home1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home2`
--
ALTER TABLE `home2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home3`
--
ALTER TABLE `home3`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `humas1`
--
ALTER TABLE `humas1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `humas2`
--
ALTER TABLE `humas2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ketua`
--
ALTER TABLE `ketua`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembina1`
--
ALTER TABLE `pembina1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembina2`
--
ALTER TABLE `pembina2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_lakilaki`
--
ALTER TABLE `pendaftaran_lakilaki`
  ADD PRIMARY KEY (`nis`);

--
-- Indexes for table `pendaftaran_perempuan`
--
ALTER TABLE `pendaftaran_perempuan`
  ADD PRIMARY KEY (`nis`);

--
-- Indexes for table `peralatan1`
--
ALTER TABLE `peralatan1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `peralatan2`
--
ALTER TABLE `peralatan2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sekre1`
--
ALTER TABLE `sekre1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sekre2`
--
ALTER TABLE `sekre2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbadmin`
--
ALTER TABLE `tbadmin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbpemegang`
--
ALTER TABLE `tbpemegang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wakil1`
--
ALTER TABLE `wakil1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wakil2`
--
ALTER TABLE `wakil2`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_lakilaki`
--
ALTER TABLE `anggota_lakilaki`
  MODIFY `nis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9876544;

--
-- AUTO_INCREMENT for table `anggota_perempuan`
--
ALTER TABLE `anggota_perempuan`
  MODIFY `nis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=456882773;

--
-- AUTO_INCREMENT for table `bendahara1`
--
ALTER TABLE `bendahara1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bendahara2`
--
ALTER TABLE `bendahara2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `home1`
--
ALTER TABLE `home1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `home2`
--
ALTER TABLE `home2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home3`
--
ALTER TABLE `home3`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `humas1`
--
ALTER TABLE `humas1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `humas2`
--
ALTER TABLE `humas2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ketua`
--
ALTER TABLE `ketua`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pembina1`
--
ALTER TABLE `pembina1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembina2`
--
ALTER TABLE `pembina2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pendaftaran_lakilaki`
--
ALTER TABLE `pendaftaran_lakilaki`
  MODIFY `nis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19087;

--
-- AUTO_INCREMENT for table `pendaftaran_perempuan`
--
ALTER TABLE `pendaftaran_perempuan`
  MODIFY `nis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=456882773;

--
-- AUTO_INCREMENT for table `peralatan1`
--
ALTER TABLE `peralatan1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `peralatan2`
--
ALTER TABLE `peralatan2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sekre1`
--
ALTER TABLE `sekre1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sekre2`
--
ALTER TABLE `sekre2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbadmin`
--
ALTER TABLE `tbadmin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbpemegang`
--
ALTER TABLE `tbpemegang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `wakil1`
--
ALTER TABLE `wakil1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wakil2`
--
ALTER TABLE `wakil2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
