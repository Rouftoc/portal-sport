-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2025 at 02:05 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_portal_sport`
--

-- --------------------------------------------------------

--
-- Table structure for table `article_news`
--

CREATE TABLE `article_news` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `is_featured` enum('featured','not_featured') NOT NULL DEFAULT 'not_featured',
  `category_id` bigint UNSIGNED NOT NULL,
  `author_id` bigint UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `article_news`
--

INSERT INTO `article_news` (`id`, `name`, `content`, `thumbnail`, `is_featured`, `category_id`, `author_id`, `slug`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Argentina Juara Dunia Sepakbola', '<p>Argentina Juara Dunia: Penantian 36 Tahun Berakhir dalam Final Paling Dramatis Sepanjang Sejarah</p><p>Sebuah takdir telah tuntas. Lionel Messi akhirnya berdiri di puncak dunia. Setelah 36 tahun penantian yang menyiksa, Argentina sekali lagi adalah juara Piala Dunia. Gelar ini tidak datang dengan mudah. Gelar ini direbut melalui salah satu, jika bukan yang paling, pertandingan final paling gila, paling emosional, dan paling dramatis yang pernah disaksikan dalam sejarah sepak bola.</p><p>Pada malam yang magis di Lusail Stadium, Qatar, Argentina mengalahkan sang juara bertahan, Prancis, melalui adu penalti (4-2) setelah pertandingan berakhir dengan skor 3-3 yang tak terlupakan. Ini adalah laga yang memiliki segalanya: dominasi, kebangkitan, pahlawan, penjahat, dan dua superstar, Lionel Messi dan Kylian Mbappé, yang bertarung habis-habisan dalam duel yang akan dikenang selamanya.</p><p>Ini adalah kisah tentang bagaimana Albiceleste akhirnya memberikan mahkota yang paling didambakan kepada raja mereka, Lionel Messi, dan mengakhiri perdebatan \'GOAT\' untuk selamanya.</p><p>Dominasi Total dan Tarian Terakhir Di Maria</p><p>Selama 80 menit, ini bukan pertandingan; ini adalah penobatan. Skuad asuhan Lionel Scaloni tampil nyaris sempurna. Taktik brilian dengan memasang Ángel Di María di sayap kiri pemain yang selalu menjadi jimat di final menghancurkan pertahanan Prancis.</p><p>Prancis, yang didera virus dan kelelahan, tampak lesu dan tidak berdaya. Di María, dalam tarian terakhirnya di panggung dunia, menjadi bintang utama. Ia memenangkan penalti pada menit ke-23 setelah dijatuhkan oleh Ousmane Dembélé. Lionel Messi, sang kapten, melangkah maju. Dengan ketenangan yang membekukan, ia menipu Hugo Lloris dan menceploskan bola ke gawang. 1-0. Stadion meledak dalam lautan biru dan putih.</p><p>Argentina tidak mengendurkan tekanan. Pada menit ke-36, mereka mencetak gol yang disebut-sebut sebagai salah satu gol terbaik dalam sejarah final Piala Dunia. Sebuah serangan balik kilat yang dimulai dari Molina, diteruskan oleh Messi, dioper dengan brilian oleh Julián Álvarez, dan disodorkan oleh Alexis Mac Allister, diselesaikan dengan sempurna oleh Di María. 2-0. Di María menangis. Seluruh Argentina menangis bersamanya. Kemenangan tampak sudah di depan mata.</p><p>Kebangkitan 97 Detik Kylian Mbappé</p><p>Sepak bola adalah permainan yang kejam. Saat Argentina mulai menghitung mundur waktu, bencana terjadi. Pada menit ke-80, Kolo Muani dijatuhkan di kotak penalti. Kylian Mbappé, yang nyaris tak terlihat sepanjang laga, mengambil penalti dan menaklukkan Emi Martínez. 2-1.</p><p>Stadion terdiam. Ketegangan mulai terasa. Dan hanya 97 detik kemudian, dunia terhenti. Sebuah umpan cungkil brilian disambut Mbappé dengan tendangan voli first-time yang menghujam gawang Martínez. 2-2. Dari surga, Argentina dilempar kembali ke bumi. Keunggulan dua gol musnah dalam sekejap mata. Pertandingan yang tampak sudah selesai, kini harus berlanjut ke babak tambahan waktu.</p><p>Babak Tambahan: Messi vs Mbappé</p><p>Babak tambahan waktu adalah murni drama yang menguras jantung. Kedua tim saling serang, kelelahan, namun didorong oleh adrenalin.</p><p>Pada menit ke-108, takdir sepertinya memanggil Messi lagi. Sebuah kemelut di depan gawang, tendangan keras Lautaro Martínez ditepis Lloris, dan Messi ada di sana untuk menyambar bola rebound. 3-2! Messi merayakannya dengan emosional. Para pemain cadangan Argentina berlarian ke lapangan. Ini pasti akhirnya. Argentina kembali memimpin.</p><p>Tapi tidak. Kylian Mbappé menolak untuk menyerah. Pada menit ke-118, tendangannya mengenai tangan Gonzalo Montiel. Penalti. Sekali lagi. Mbappé melangkah, dan sekali lagi ia menaklukkan Martínez, mencatatkan <em>hat-trick</em> di final Piala Dunia yang pertama sejak 1966. Skor 3-3.</p><p>Di detik-detik terakhir, drama belum usai. Randal Kolo Muani berhadapan satu lawan satu dengan Emi Martínez. Ini adalah momen penentu. Muani menendang keras, namun \"Dibu\" Martínez melakukan penyelamatan paling krusial dalam sejarah Argentina, membentangkan kaki kirinya untuk mementahkan bola. Sebuah penyelamatan yang harganya setara dengan sebuah trofi.</p><p>Adu Penalti dan Penahbisan Sang Raja</p><p>Setelah 120 menit yang menguras emosi, pemenang harus ditentukan lewat adu penalti. Di sinilah Emi Martínez, sang spesialis, mengambil panggung. Ia menepis tendangan Kingsley Coman. Kemudian, ia melakukan tarian psikologisnya saat Aurélien Tchouaméni melepaskan tendangan yang melebar.</p><p>Messi, Dybala, dan Paredes sukses menjalankan tugas mereka. Beban itu kini ada di pundak Gonzalo Montiel pria yang menyebabkan penalti ketiga Prancis. Dengan langkah tenang, ia mengirim Hugo Lloris ke arah yang salah.</p><p>GOL. Argentina adalah Juara Dunia.</p><p>Lionel Messi jatuh berlutut. Air mata kebahagiaan mengalir. Setelah lima edisi Piala Dunia, setelah kekalahan menyakitkan di final 2014, setelah pensiun dan kembali, penantiannya berakhir. Pria dari Rosario itu akhirnya mengangkat trofi emas yang selama ini menghindarinya. Ia telah menamatkan sepak bola. Penantian 36 tahun sejak era Diego Maradona berakhir. Malam itu, di Lusail, sepak bola telah bersikap adil.</p>', '01KA7M1R46TRK3V2RD419JYCS0.jpg', 'featured', 2, 1, 'argentina-juara-dunia-sepakbola', NULL, '2025-11-16 17:39:45', '2025-11-16 17:43:26'),
(2, 'Kejurnas Karate 2025: Dominasi Atlet Muda dan Lahirnya Bintang Baru', '<p>Jakarta – Kejuaraan Nasional (Kejurnas) Karate Senior 2025 yang baru saja berakhir di Istora Senayan, Jakarta, telah resmi ditutup dan meninggalkan banyak catatan impresif. Turnamen tahun ini menjadi saksi pergeseran kekuatan, dengan banyak atlet muda non-unggulan yang berhasil mendobrak dominasi para senior dan mengamankan tempat di podium juara.</p><p>Persaingan paling ketat terlihat di nomor Kumite Putra -75kg, yang sering disebut sebagai \"kelas neraka\".</p><p>Kejutan di Kelas Neraka</p><p>Fokus utama tertuju pada final Kumite Putra -75kg yang mempertemukan atlet veteran, Bima Sakti (DKI Jakarta), dengan pendatang baru berusia 19 tahun, Ardiansyah (Jawa Barat). Bima, yang merupakan peraih medali emas SEA Games, jelas diunggulkan.</p><p>Namun, Ardiansyah tampil tanpa beban. Pertarungan berlangsung sengit sejak detik pertama. Bima unggul cepat 2-0 melalui <em>mae geri</em> (tendangan depan). Namun, Ardiansyah dengan cerdik membalas lewat <em>gyaku zuki</em> (pukulan terbalik) cepat yang memberinya satu poin (<em>Yuko</em>).</p><p>Di 30 detik terakhir, dalam kedudukan 2-1, Ardiansyah mengambil risiko besar. Ia melancarkan serangan <em>Ura Mawashi Geri</em> (tendangan tumit memutar) yang tak terduga dan berhasil mendarat bersih di kepala Bima. Wasit memberikan tiga poin (<em>Ippon</em>). Skor berbalik menjadi 4-2 untuk Ardiansyah dan bertahan hingga akhir. Kemenangan ini sontak membuatnya menjadi bintang baru yang paling diperbincangkan.</p><p>\"Saya hanya berusaha fokus dan menikmati pertandingan. Bertemu idola saya (Bima) di final sudah merupakan mimpi, dan bisa menang adalah bonus luar biasa,\" ujar Ardiansyah sambil terisak haru setelah pertandingan.</p><p>Dominasi di Nomor Kata</p><p>Sementara nomor Kumite (tarung) penuh kejutan, nomor Kata (jurus) masih didominasi oleh atlet pelatnas. Di nomor Kata Perorangan Putri, Ayu Kirana (Bali) berhasil mempertahankan medali emasnya untuk ketiga kali berturut-turut. Tampil membawakan jurus \"Unsu\", Ayu memukau juri dengan presisi, kecepatan, dan tenaga yang nyaris sempurna.</p><p>\"Tantangan terberat bukan dari lawan, tapi dari diri sendiri. Bagaimana tetap konsisten dan tidak membuat kesalahan sedikit pun. Saya senang bisa kembali memberikan yang terbaik,\" kata Ayu.</p><p>Ketua Umum FORKI, Jenderal (Purn) Hadi Tjahjanto, yang hadir menutup acara, menyatakan kegembiraannya atas regenerasi atlet yang berjalan baik. \"Lahirnya juara-juara baru seperti Ardiansyah membuktikan bahwa pembinaan di daerah berjalan dengan baik. Ini adalah modal besar kita untuk menghadapi kejuaraan dunia tahun depan,\" tuturnya.</p>', '01KA7NXQ2GRAHAM9QYEBD83VHQ.jpg', 'not_featured', 1, 1, 'kejurnas-karate-2025-dominasi-atlet-muda-dan-lahirnya-bintang-baru', NULL, '2025-11-16 18:12:30', '2025-11-16 18:12:30'),
(3, 'Comeback Dramatis di Final All England: Sugiarto/Wijaya Tumbangkan Unggulan Denmark!', '<p>Birmingham – Utilita Arena Birmingham menjadi saksi bisu salah satu final ganda putra paling menegangkan dalam sejarah All England. Pasangan muda Indonesia, Leo Sugiarto dan Bayu Wijaya, secara heroik merebut gelar juara setelah menaklukkan unggulan kedua asal Denmark, Kim Astrup dan Anders Rasmussen, dalam pertarungan rubber game yang menguras emosi.</p><p>Kemenangan dengan skor 18-21, 21-19, dan 23-21 ini menandai lahirnya kekuatan baru di panggung bulu tangkis dunia dan kembalinya gelar bergengsi ke tanah air.</p><p>Set Pertama: Tekanan Tembok Denmark</p><p>Sejak awal, Astrup/Rasmussen yang lebih berpengalaman langsung menerapkan permainan drive cepat dan menekan. Tembok pertahanan mereka yang kokoh dan serangan-serangan tajam di depan net membuat Leo/Bayu kesulitan mengembangkan permainan.</p><p>Pasangan Indonesia tampak gugup di panggung final besar pertama mereka, beberapa kali melakukan kesalahan sendiri yang tidak perlu. Meski sempat memberikan perlawanan dan mengejar ketertinggalan, pengalaman Denmark berbicara. Mereka harus merelakan set pertama dengan skor 18-21.</p><p>Titik Balik di Set Kedua</p><p>Memasuki set kedua, Leo/Bayu mengubah total strategi permainan mereka atas arahan pelatih dari pinggir lapangan. \"Kami mengubah pola main di set kedua. Kami tidak mau lagi terbawa irama cepat mereka,\" ujar Bayu setelah laga.</p><p>Terbukti, Leo/Bayu mulai berani bermain lebih sabar dengan variasi bola-bola lob serang yang akurat ke lini belakang, diselingi permainan net tipis yang cerdik dari Bayu Wijaya. Taktik ini berhasil memecah konsentrasi dan merusak ritme permainan Denmark. Setelah unggul tipis 11-10 di interval, mereka berhasil menjaga momentum dan memaksakan rubber game setelah merebut set kedua 21-19.</p><p>Duel Maut di Set Penentuan</p><p>Set ketiga adalah puncak dari segala drama. Kejar-mengejar angka terjadi sejak poin pertama. Kedua pasangan menolak untuk menyerah, menyajikan reli-reli panjang yang memukau penonton.</p><p>Ketegangan mencapai puncaknya saat Denmark meraih championship point pada kedudukan 20-19. Seluruh penonton menahan napas. Namun, sebuah smes lurus keras dari Leo Sugiarto yang mendarat tipis di garis belakang berhasil membatalkan kemenangan di depan mata Denmark.</p><p>Dalam adu setting yang menegangkan, Leo/Bayu tampil lebih berani dan lebih tenang. Di kedudukan 22-21, sebuah pengembalian bola yang tanggung dari Rasmussen langsung disambar oleh Bayu Wijaya dengan smes cepat di depan net. Poin 23-21. Arena bergemuruh.</p><p>Ini adalah gelar All England pertama bagi Sugiarto/Wijaya, sekaligus sinyal kuat bagi regenerasi ganda putra Indonesia. \"Gelar ini untuk seluruh rakyat Indonesia. Kami tidak pernah menyerah dan kami membuktikan bahwa kami bisa,\" tutup Leo Sugiarto sambil memegang trofi kemenangannya.</p>', '01KA7P51EG1Z6GGZEYC6M37RN4.jpg', 'not_featured', 3, 1, 'comeback-dramatis-di-final-all-england-sugiartowijaya-tumbangkan-unggulan-denmark', NULL, '2025-11-16 18:16:30', '2025-11-16 18:16:30'),
(4, 'Satriya Muda Runtuhkan Dominasi Pelita Jaya Lewat Comeback Ajaib di Kuarter Keempat', '<p>Jakarta – Pertarungan klasik tersaji di Hall A Basket Senayan tadi malam saat Satriya Muda Pertamina (SM) menjamu rival abadi mereka, Pelita Jaya Bakrie (PJ). Dalam laga yang disiarkan langsung di televisi nasional, Satriya Muda berhasil membalikkan keadaan secara dramatis di kuarter keempat untuk mengamankan kemenangan 85-81.</p><p>Kemenangan ini tidak hanya memutus rekor 10 kemenangan beruntun Pelita Jaya, tetapi juga menandai kembalinya SM sebagai penantang serius gelar IBL musim ini.</p><p>Kuarter 1-3: Dominasi Penuh Pelita Jaya</p><p>Sejak peluit pertama dibunyikan, Pelita Jaya langsung tancap gas. Duet guard mereka, Andakara Prastawa dan Yesaya Saudale, tampil solid dengan tembakan-tembakan tiga angka yang akurat. Di bawah ring, center impor mereka, Thomas Robinson, menjadi monster yang tak terbendung, mendulang poin dan rebound dengan mudah.</p><p>Satriya Muda tampak kesulitan menembus pertahanan rapat yang diterapkan PJ. Serangan mereka terlalu bertumpu pada Arki Dikania Wisnu yang mendapat penjagaan ketat. Pelita Jaya menutup paruh pertama dengan keunggulan nyaman 45-32.</p><p>Dominasi berlanjut di kuarter ketiga. Setiap kali SM mencoba mendekat, PJ selalu bisa menjawab. Puncaknya, tembakan tiga angka Prastawa di akhir kuarter ketiga membawa Pelita Jaya unggul jauh 18 poin di angka 68-50. Para penonton SM yang memadati Senayan pun mulai terlihat lesu.</p><p>Kuarter Empat: Badai Sempurna dari Satriya Muda</p><p>Tidak ada yang menyangka apa yang akan terjadi di kuarter terakhir. Pelatih SM, Youbel Sondakh, menerapkan strategi \"full-court press\" yang membuat para pemain PJ panik dan melakukan 5 turnover beruntun di tiga menit pertama.</p><p>Momentum berpindah total. Didorong oleh teriakan ribuan pendukungnya, SM tampil kesetanan. Abraham Damar Grahita, yang dingin di tiga kuarter pertama, tiba-tiba \"panas\". Ia mencetak tiga kali tembakan tiga angka beruntun yang memangkas jarak menjadi hanya 5 poin.</p><p>Puncaknya terjadi di satu menit terakhir. Skor 79-81 masih untuk keunggulan PJ. Arki Wisnu yang lolos dari penjagaan melakukan drive-in dan berhasil mencetak \"and-one\" (dua poin plus satu tembakan bebas). Tembakan bebasnya masuk, skor berbalik 82-81 untuk SM.</p><p>Pelita Jaya yang panik gagal mencetak poin di sisa waktu, sementara SM berhasil menambah tiga poin lagi dari tembakan bebas. Skor akhir 85-81 menutup malam ajaib di Senayan.</p><p>\"Kami tidak pernah menyerah. Pelatih bilang di awal kuarter keempat, \'Ini belum selesai. Tunjukkan mental kalian!\' Dan kami melakukannya sebagai tim,\" ujar Abraham Damar, yang menjadi pahlawan dengan 15 poin di kuarter keempat.</p>', '01KA7PSTQC73Y01N7ZADMX2W05.jpg', 'not_featured', 4, 1, 'satriya-muda-runtuhkan-dominasi-pelita-jaya-lewat-comeback-ajaib-di-kuarter-keempat', NULL, '2025-11-16 18:27:51', '2025-11-16 18:27:51'),
(5, 'Comeback Gemilang! Jakarta LavAni Tundukkan Palembang Bank SumselBabel di Final Proliga', '<p>Yogyakarta – Gelar juara Proliga 2025 akhirnya kembali ke pelukan Jakarta LavAni Allobank. Dalam laga final yang digelar di GOR Among Rogo, Yogyakarta, LavAni sukses menumbangkan perlawanan sengit Palembang Bank SumselBabel (BSB) lewat pertarungan lima set yang epik dan menguras tenaga.</p><p>Kemenangan dengan skor 3-2 (22-25, 20-25, 25-21, 25-18, 15-10) ini terasa sangat istimewa karena diraih dengan cara <em>reverse sweep</em> (membalikkan keadaan) setelah tertinggal dua set terlebih dahulu.</p><p>Tertinggal Dua Set, Mental Juara Diuji</p><p>Palembang BSB, yang tampil sebagai kuda hitam sepanjang musim, memulai pertandingan dengan luar biasa. Dipimpin oleh <em>opposite hitter</em> asing mereka, Mark Davidson, BSB menggempur pertahanan LavAni dengan servis tajam dan <em>spike-spike</em> keras yang menembus blok.</p><p>LavAni, yang diunggulkan, justru tampak tertekan dan banyak melakukan kesalahan sendiri di dua set awal. Penerimaan bola pertama (receive) mereka berantakan, membuat <em>setter</em> utama, Dio Zulfikri, kesulitan mengatur serangan. Set pertama dan kedua pun menjadi milik BSB dengan skor 22-25 dan 20-25. GOR Among Rogo hening, para pendukung LavAni tampak cemas. Kemenangan BSB sudah di depan mata.</p><p>Kebangkitan Sang Juara Bertahan</p><p>Di sinilah mental juara berbicara. Memasuki set ketiga yang krusial, pelatih LavAni, Nicolas Vives, melakukan perubahan strategi. Ia menginstruksikan para pemainnya untuk lebih fokus pada <em>block</em> dan memperkuat <em>receive</em>.</p><p>Perlahan tapi pasti, LavAni mulai menemukan ritme mereka. Fahri Septian dan <em>opposite</em> baru mereka, Renan Buiatti, mulai menemukan performa terbaiknya. <em>Block-block</em> rapat dari Hendra Kurniawan berulang kali mematikan serangan Davidson. LavAni berhasil \"mencuri\" set ketiga dengan skor 25-21, memperpanjang napas mereka.</p><p>Momentum kini sepenuhnya beralih. Di set keempat, BSB yang mulai kelelahan tidak mampu lagi mengimbangi permainan cepat LavAni. Mereka merebut set keempat dengan skor telak 25-18 dan memaksakan digelarnya set penentuan.</p><p>Set Penentuan yang Menegangkan</p><p>Di set kelima (penentuan), kedua tim saling kejar-mengejar angka hingga 8-8. Namun, dua servis <em>ace</em> beruntun dari Fahri Septian membawa LavAni unggul 10-8. Keunggulan psikologis ini tidak pernah terkejar lagi.</p><p>Sebuah <em>spike</em> keras dari Renan Buiatti yang gagal diblok sempurna oleh pemain BSB akhirnya menutup pertandingan dengan skor 15-10. Seluruh pemain LavAni langsung berlari ke tengah lapangan, merayakan gelar Proliga ketiga mereka.</p><p>Renan Buiatti dinobatkan sebagai Pemain Terbaik (MVP) setelah mencetak 34 poin di laga final ini. \"Kami hanya saling percaya. Saat tertinggal 0-2, kami bilang satu sama lain, \'Ini belum selesai\'. Kami berjuang poin demi poin, dan kami berhasil,\" ujar Dio Zulfikri usai laga.</p>', '01KA7Q0A54PZJD16V90P3330BW.jpg', 'not_featured', 5, 1, 'comeback-gemilang-jakarta-lavani-tundukkan-palembang-bank-sumselbabel-di-final-proliga', NULL, '2025-11-16 18:31:23', '2025-11-16 18:31:23'),
(6, 'Sepak Bola', '<p>jkJAJSJDHH</p>', '01KA7R8FVPA5J950XFCNF1JMHD.jpg', 'not_featured', 2, 1, 'sepak-bola', NULL, '2025-11-16 18:53:20', '2025-11-16 18:53:20');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `slug`, `avatar`, `occupation`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Seftia', 'seftia', '01KA7KKQC7JMVCPYMND0Q7WW6A.JPG', 'Project Manager', NULL, '2025-11-16 17:32:05', '2025-11-16 17:32:05');

-- --------------------------------------------------------

--
-- Table structure for table `banner_advertisments`
--

CREATE TABLE `banner_advertisments` (
  `id` bigint UNSIGNED NOT NULL,
  `link` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'banner',
  `thumbnail` varchar(255) NOT NULL,
  `is_active` enum('active','not_active') NOT NULL DEFAULT 'not_active',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1763344434),
('356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1763344434;', 1763344434),
('livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3', 'i:1;', 1763339513),
('livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3:timer', 'i:1763339513;', 1763339513);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Karate', 'karate', NULL, '2025-11-16 02:57:56', '2025-11-16 02:57:56'),
(2, 'Sepak Bola', 'sepak-bola', NULL, '2025-11-16 02:59:30', '2025-11-16 02:59:30'),
(3, 'Badminton', 'badminton', NULL, '2025-11-16 02:59:42', '2025-11-16 02:59:42'),
(4, 'Basket', 'basket', NULL, '2025-11-16 03:00:00', '2025-11-16 03:00:00'),
(5, 'Volley', 'volley', NULL, '2025-11-16 03:00:17', '2025-11-16 03:00:17');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(9, '0001_01_01_000000_create_users_table', 1),
(10, '0001_01_01_000001_create_cache_table', 1),
(11, '0001_01_01_000002_create_jobs_table', 1),
(12, '2025_11_16_042551_create_categories_table', 1),
(13, '2025_11_16_042658_create_authors_table', 1),
(14, '2025_11_16_042721_create_article_news_table', 1),
(15, '2025_11_16_042741_create_banner_advertisments_table', 1),
(16, '2025_11_16_095431_remove_icon_from_categories_table', 1),
(17, '2025_11_16_100638_create_schedules_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `team_a_name` varchar(255) NOT NULL,
  `team_b_name` varchar(255) NOT NULL,
  `team_a_logo` varchar(255) DEFAULT NULL,
  `team_b_logo` varchar(255) DEFAULT NULL,
  `match_datetime` datetime NOT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `competition` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'upcoming',
  `score_a` int DEFAULT NULL,
  `score_b` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `category_id`, `team_a_name`, `team_b_name`, `team_a_logo`, `team_b_logo`, `match_datetime`, `venue`, `competition`, `status`, `score_a`, `score_b`, `created_at`, `updated_at`) VALUES
(1, 2, 'England', 'Spain', 'logos/01KA7KV5JSQXCA80DTJEMYHV0C.jpg', 'logos/01KA7KV5K0VM90K38KW4FGN2MA.jpg', '2025-11-17 07:34:05', 'Lapangan Bola', 'Piala Dunia', 'upcoming', NULL, NULL, '2025-11-16 17:36:09', '2025-11-16 17:36:09');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('vGm0kJhpXBo2hEPakemrzSLdPDlCjlRlDSsuFZOr', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiS2Jub1kwdHRrSVN2YnBqOHBiN0pvQkI2bEtXaEljMjJDc2hYU1YzZSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvY2F0ZWdvcnkvc2VwYWstYm9sYSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjA6IiQyeSQxMiR6akV3T21iZnF5N29ia3Q1WnhyLkV1OVMwZ0FHLlZXbjJtUnFtMEZWQkR3cnRzd04uZjcwUyI7czo4OiJmaWxhbWVudCI7YTowOnt9fQ==', 1763344835);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'seftia', 'seftia@gmail.com', NULL, '$2y$12$zjEwOmbfqy7obkt5Zxr.Eu9S0gAG.VWn2mRqm0FVBDwrtswN.f70S', NULL, '2025-11-16 02:57:30', '2025-11-16 02:57:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `article_news`
--
ALTER TABLE `article_news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_news_slug_unique` (`slug`),
  ADD KEY `article_news_category_id_foreign` (`category_id`),
  ADD KEY `article_news_author_id_foreign` (`author_id`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `authors_slug_unique` (`slug`);

--
-- Indexes for table `banner_advertisments`
--
ALTER TABLE `banner_advertisments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_category_id_foreign` (`category_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `article_news`
--
ALTER TABLE `article_news`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banner_advertisments`
--
ALTER TABLE `banner_advertisments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article_news`
--
ALTER TABLE `article_news`
  ADD CONSTRAINT `article_news_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_news_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
