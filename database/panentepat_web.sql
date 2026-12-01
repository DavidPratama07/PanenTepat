-- ============================================================================
-- PanenTepat Web - Vegetable Crop Disease Detection & Farm Health Monitoring
-- Database Dump File for MySQL 8.4+ / phpMyAdmin / HeidiSQL
-- Target Database: panentepat_web
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `panentepat_web` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `panentepat_web`;

SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- ----------------------------------------------------------------------------
-- Drop tables in reverse dependency order to avoid foreign key constraint errors
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `forum_comments`;
DROP TABLE IF EXISTS `forum_posts`;
DROP TABLE IF EXISTS `diagnoses`;
DROP TABLE IF EXISTS `diseases`;
DROP TABLE IF EXISTS `vegetables`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

-- ----------------------------------------------------------------------------
-- Table structure for table `users`
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('petani','pakar','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petani',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dumping data for table `users`
-- (Passwords are hashed bcrypt for 'password')
-- ----------------------------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Budi Santoso (Petani Muda)', 'petani@panentepat.test', NOW(), '$2y$12$K8q00F2l3bFqW8l.9PZ.u.25H9/R7K9cW7jKz9l.F9kF9kF9kF9kF', 'petani', NULL, NOW(), NOW()),
(2, 'Dr. Ir. Siti Rahmawati, M.P. (Pakar Agroteknologi)', 'pakar@panentepat.test', NOW(), '$2y$12$K8q00F2l3bFqW8l.9PZ.u.25H9/R7K9cW7jKz9l.F9kF9kF9kF9kF', 'pakar', NULL, NOW(), NOW()),
(3, 'Administrator PanenTepat', 'admin@panentepat.test', NOW(), '$2y$12$K8q00F2l3bFqW8l.9PZ.u.25H9/R7K9cW7jKz9l.F9kF9kF9kF9kF', 'admin', NULL, NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- ----------------------------------------------------------------------------
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `sessions`
-- ----------------------------------------------------------------------------
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `vegetables`
-- ----------------------------------------------------------------------------
CREATE TABLE `vegetables` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scientific_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harvest_cycle_days` int unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dumping data for table `vegetables`
-- ----------------------------------------------------------------------------
INSERT INTO `vegetables` (`id`, `name`, `scientific_name`, `harvest_cycle_days`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Cabai Merah', 'Capsicum annuum L.', 80, 'Tanaman perdu semusim yang sangat populer di Indonesia, bernilai ekonomis tinggi, membutuhkan sinar matahari penuh dan drainase tanah yang baik.', NOW(), NOW()),
(2, 'Tomat', 'Solanum lycopersicum', 65, 'Sayuran buah kaya vitamin C dan likopen. Rentan terhadap kelembapan tinggi dan memerlukan ajir penopang serta pemangkasan tunas air secara teratur.', NOW(), NOW()),
(3, 'Sawi Pakcoy', 'Brassica rapa subsp. chinensis', 35, 'Sayuran daun hijau yang sangat digemari petani urban dan hidroponik karena masa tanam yang singkat, renyah, dan kaya serat.', NOW(), NOW()),
(4, 'Kangkung', 'Ipomoea aquatica', 25, 'Tanaman sayur daun yang sangat adaptif, berumur genjah, cepat dipanen, dan dapat dibudidayakan secara darat maupun semi-akuatik.', NOW(), NOW()),
(5, 'Terong', 'Solanum melongena', 75, 'Tanaman solanaceae dengan buah silindris berwarna ungu atau hijau, menyukai tanah gembur kaya humus dan intensitas sinar matahari cukup.', NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Table structure for table `diseases`
-- ----------------------------------------------------------------------------
CREATE TABLE `diseases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vegetable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pathogen_type` enum('virus','jamur','bakteri','hama','defisiensi_nutrisi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `symptoms` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `organic_treatment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `chemical_treatment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prevention` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `diseases_vegetable_id_foreign` (`vegetable_id`),
  CONSTRAINT `diseases_vegetable_id_foreign` FOREIGN KEY (`vegetable_id`) REFERENCES `vegetables` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dumping data for table `diseases`
-- ----------------------------------------------------------------------------
INSERT INTO `diseases` (`id`, `vegetable_id`, `name`, `pathogen_type`, `symptoms`, `organic_treatment`, `chemical_treatment`, `prevention`, `created_at`, `updated_at`) VALUES
(1, 1, 'Antraknosa (Patek)', 'jamur',
 'Bercak melingkar melekuk berwarna cokelat kehitaman pada buah cabai, kemudian timbul titik-titik spora berwarna oranye atau kehitaman konsentris. Buah membusuk kering dan gugur prematur.',
 'Semprotkan ekstrak daun mimba atau rendaman rimpang kunyit. Aplikasi agens hayati Trichoderma sp. atau Gliocladium sp. pada pangkal batang secara rutin sejak fase vegetatif.',
 'Gunakan fungisida berbahan aktif Mankozeb, Propineb, atau Azoksistrobin sesuai dosis anjuran. Lakukan rotasi bahan aktif untuk mencegah resistensi jamur.',
 'Gunakan benih cabai bersertifikat bebas patogen. Atur jarak tanam minimal 50-60 cm agar sirkulasi udara baik. Hindari penggunaan pupuk nitrogen berkadar tinggi secara berlebihan saat musim hujan.',
 NOW(), NOW()),

(2, 1, 'Layu Fusarium', 'jamur',
 'Tulang daun pucuk memucat, daun layu sebelah pada siang hari yang terik kemudian segar kembali di pagi/malam hari, hingga akhirnya seluruh tanaman layu permanen dan mati. Jika pangkal batang dibelah, tampak cincin berkas pembuluh berwarna cokelat gelap.',
 'Kocorkan suspensi Trichoderma harzianum pada lubang tanam seminggu sebelum pindah tanam. Cabut dan musnahkan tanaman yang layu parah, lalu taburkan kapur dolomit di bekas lubang tanam.',
 'Kocorkan fungisida sistemik berbahan aktif Karbendazim atau Benomil pada lubang tanam tanaman di sekitarnya untuk membatasi penyebaran miselium jamur di dalam tanah.',
 'Lakukan pergiliran tanaman bukan famili Solanaceae (cabai, tomat, terong) minimal selama 2-3 musim. Buat guludan/bedengan tinggi (minimal 40 cm) dengan saluran drainase yang lancar.',
 NOW(), NOW()),

(3, 2, 'Busuk Daun (Late Blight)', 'jamur',
 'Bercak basah berwarna hijau gelap keabu-abuan pada tepi atau ujung daun yang cepat membesar, menjadi cokelat nekrotik, dan tepi lesi tampak lapisan jamur putih keperakan saat kondisi lembap. Batang dan buah dapat terserang bercak cokelat berminyak.',
 'Semprotkan larutan baking soda (natrium bikarbonat 5 gram/liter air + sedikit sabun cair lembut) atau ekstrak bawang putih sebagai fungisida kontak alami.',
 'Aplikasi fungisida berbahan aktif Dimetomorf, Simoksanil, Klorotalonil, atau Tembaga Hidroksida secara preventif terutama ketika cuaca sering berkabut atau hujan rintik.',
 'Pasang mulsa plastik hitam perak untuk mencegah cipratan spora dari tanah ke daun bawah. Pangkas daun tua yang menyentuh tanah dan hindari penyiraman air dari atas (overhead watering).',
 NOW(), NOW()),

(4, 2, 'Bercak Daun Septoria', 'jamur',
 'Bercak-bercak kecil berbentuk bundar (diameter 2-3 mm) dengan tepi berwarna cokelat tua dan bagian tengah berwarna putih keabuan. Pada pusat bercak terdapat titik hitam kecil (piknidia). Daun bawah menguning lalu mengering.',
 'Pangkas dan bakar daun-daun bagian bawah yang terinfeksi. Semprotkan bioprotektan Bacillus subtilis atau suspensi mikroba fotosintetik secara berselang.',
 'Semprotkan fungisida kontak berbahan aktif Tembaga Oksiklorida atau Mankozeb pada permukaan atas dan bawah daun secara merata.',
 'Sanitasi sisa-sisa gulma di sekitar bedengan. Jangan bekerja atau menyentuh tanaman tomat saat dedaunan masih basah oleh embun pagi.',
 NOW(), NOW()),

(5, 3, 'Busuk Basah (Soft Rot)', 'bakteri',
 'Jaringan batang dan pangkal pelepah daun menjadi lembek, berair, berlendir, dan mengeluarkan aroma busuk yang sangat menyengat khas fermentasi bakteri. Tanaman cepat roboh dan hancur dalam 2-3 hari.',
 'Segera cabut dan buang tanaman yang terinfeksi ke dalam kantong tertutup jauh dari lahan. Siram tanah bekas tanaman dengan larutan asap cair (wood vinegar) konsentrasi 1:200.',
 'Gunakan bakterisida berbahan aktif Streptomisin Sulfat atau Kasugamisin secara berhati-hati pada tanaman sehat di sekeliling area terserang.',
 'Hindari melukai akar atau batang saat penyiangan gulma. Pastikan bedengan tidak tergenang air saat hujan lebat. Sterilisasi pisau panen dan alat pertanian dengan alkohol atau pemutih encer.',
 NOW(), NOW()),

(6, 3, 'Ulat Grayak (Spodoptera litura)', 'hama',
 'Daun berlubang-lubang tidak beraturan, bahkan menyisakan epidermis atas yang transparan tipis atau hanya menyisakan tulang daun pada serangan berat. Sering ditemukan kotoran ulat berwarna hitam kehijauan pada celah ketiak daun.',
 'Semprotkan bioinsektisida berbahan Bacillus thuringiensis (Bt) pada sore hari, atau pestisida nabati rebusan tembakau dan ekstrak daun sirsak.',
 'Semprotkan insektisida berbahan aktif Emamektin Benzoat, Klorantraniliprol, atau Spinetoram saat populasi ulat melewati ambang kendali ekonomi.',
 'Pasang perangkap feromon seksual dan lampu perangkap (light trap) di pinggir lahan untuk menangkap ngengat dewasa sebelum bertelur. Pasang jaring serangga (insect net) pada instalasi hidroponik.',
 NOW(), NOW()),

(7, 4, 'Karat Putih', 'jamur',
 'Muncul tonjolan bisul atau pustul berwarna putih kekuningan di bagian bawah daun kangkung. Pada bagian atas daun yang sejajar, tampak bercak klorotik kuning pucat. Daun menjadi keriting dan kaku.',
 'Semprotkan air rebusan sirih dan lengkuas yang telah disaring, atau aplikasi biofungisida berbahan Trichoderma secara preventif.',
 'Aplikasikan fungisida protektif berbahan aktif Ziram, Klorotalonil, atau Azoksistrobin dengan perekat perata pestisida agar larutan menempel pada daun kangkung yang berlilin.',
 'Gunakan jarak tanam yang tidak terlalu rapat (atur kerapatan tebar benih). Hindari genangan air yang mengendap terlalu lama pada budidaya kangkung darat.',
 NOW(), NOW()),

(8, 4, 'Bercak Daun Cercospora', 'jamur',
 'Bercak kecil berbentuk bulat konsentris berwarna cokelat kemerahan dengan cincin halo kuning di sekelilingnya. Jika bercak membesar, bagian tengahnya robek atau berlubang (shot-hole effect).',
 'Semprotkan larutan belerang cair (sulfur) konsentrasi rendah atau ekstrak daun nimba secara berkala tiap 5 hari.',
 'Semprotkan fungisida kontak Mankozeb atau Karbendazim sesuai dosis rekomendasi.',
 'Lakukan pergiliran komoditas sayuran daun. Bersihkan gulma inang di tepi pematang kebun.',
 NOW(), NOW()),

(9, 5, 'Layu Bakteri (Ralstonia)', 'bakteri',
 'Tanaman layu mendadak dan cepat dari pucuk ke bawah saat kondisi panas tanpa didahului penguningan daun yang jelas (daun tetap berwarna hijau saat layu). Jika pangkal batang dipotong dan dicelupkan ke segelas air bening, akan keluar eksudat benang lendir putih susu (bacterial ooze).',
 'Cabut dan bakar tanaman terinfeksi hingga ke akarnya. Tambahkan biokontrol Pseudomonas fluorescens pada lubang tanam di sekitarnya.',
 'Bakterisida Oksitetrasiklin atau Tembaga Oksisulfat dapat digunakan secara kocor pada tanaman di blok yang belum memperlihatkan gejala.',
 'Gunakan bibit hasil sambung pucuk (grafting) dengan batang bawah terong liar (takokak / Solanum torvum) yang tahan penyakit tular tanah. Atur pH tanah pada rentang netral (6.0 - 6.8).',
 NOW(), NOW()),

(10, 5, 'Virus Kuning / Gemini Virus (Vektor Kutu Kebul)', 'virus',
 'Helaian daun muda mengeriting ke atas, menyusut mengecil (cupping), tulang daun menebal, dan warna daun berubah menjadi mozaik belang kuning cerah. Tanaman tumbuh kerdil dan gagal menghasilkan buah.',
 'Kendalikan populasi vektor serangga (kutu kebul) dengan menyemprotkan minyak nimba murni (neem oil) atau sabun kalium cair. Pasang perangkap lekat kuning (yellow sticky trap) setinggi tajuk tanaman.',
 'Kendalikan kutu kebul vektor virus menggunakan insektisida sistemik berbahan aktif Tiametoksam, Imidakloprid, atau Asetamiprid.',
 'Gunakan mulsa plastik perak untuk memantulkan sinar ultraviolet yang mengusir kutu kebul. Eradikasi segera gulma babadotan (Ageratum conyzoides) di sekitar kebun yang menjadi reservoir virus.',
 NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Table structure for table `diagnoses`
-- ----------------------------------------------------------------------------
CREATE TABLE `diagnoses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `vegetable_id` bigint unsigned NOT NULL,
  `disease_id` bigint unsigned DEFAULT NULL,
  `detected_disease_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_healthy` tinyint(1) NOT NULL DEFAULT '0',
  `confidence_score` decimal(5,2) NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plant_block_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recovery_status` enum('sakit','dalam_perawatan','sembuh') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sakit',
  `ai_raw_recommendation` json NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `diagnoses_user_id_foreign` (`user_id`),
  KEY `diagnoses_vegetable_id_foreign` (`vegetable_id`),
  KEY `diagnoses_disease_id_foreign` (`disease_id`),
  CONSTRAINT `diagnoses_disease_id_foreign` FOREIGN KEY (`disease_id`) REFERENCES `diseases` (`id`) ON DELETE SET NULL,
  CONSTRAINT `diagnoses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `diagnoses_vegetable_id_foreign` FOREIGN KEY (`vegetable_id`) REFERENCES `vegetables` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table structure for table `forum_posts`
-- ----------------------------------------------------------------------------
CREATE TABLE `forum_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `vegetable_id` bigint unsigned NOT NULL,
  `diagnosis_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forum_posts_user_id_foreign` (`user_id`),
  KEY `forum_posts_vegetable_id_foreign` (`vegetable_id`),
  KEY `forum_posts_diagnosis_id_foreign` (`diagnosis_id`),
  CONSTRAINT `forum_posts_diagnosis_id_foreign` FOREIGN KEY (`diagnosis_id`) REFERENCES `diagnoses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `forum_posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `forum_posts_vegetable_id_foreign` FOREIGN KEY (`vegetable_id`) REFERENCES `vegetables` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dumping data for table `forum_posts`
-- ----------------------------------------------------------------------------
INSERT INTO `forum_posts` (`id`, `user_id`, `vegetable_id`, `diagnosis_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL,
 'Daun cabai merah saya timbul bercak cekung melingkar di bedeng A, apakah ini patek?',
 'Halo rekan petani dan pakar, musim hujan minggu ini intensitasnya cukup tinggi. Saya menemukan beberapa buah cabai merah di bedengan blok timur mengalami bercak hitam melekuk seperti terbakar rokok. Apakah ini gejala antraknosa (patek)? Mohon saran penanganan organik yang efektif agar tidak menular ke bedeng sebelah.',
 NOW(), NOW()),
(2, 1, 3, NULL,
 'Tips mencegah ulat grayak pada sawi pakcoy hidroponik tanpa racun kimia berbahaya',
 'Bagi teman-teman urban farming yang menanam pakcoy di greenhouse atau pekarangan rumah, bagaimana cara terbaik menangani kupu-kupu malam yang suka bertelur dan menetas jadi ulat grayak? Daun pakcoy saya mulai berlubang kecil-kecil.',
 NOW(), NOW());

-- ----------------------------------------------------------------------------
-- Table structure for table `forum_comments`
-- ----------------------------------------------------------------------------
CREATE TABLE `forum_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_verified_solution` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forum_comments_post_id_foreign` (`post_id`),
  KEY `forum_comments_user_id_foreign` (`user_id`),
  CONSTRAINT `forum_comments_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `forum_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `forum_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Dumping data for table `forum_comments`
-- ----------------------------------------------------------------------------
INSERT INTO `forum_comments` (`id`, `post_id`, `user_id`, `comment`, `is_verified_solution`, `created_at`, `updated_at`) VALUES
(1, 1, 2,
 'Salam sukses bertani, Mas Budi. Benar sekali, ciri lesi melingkar yang melekuk ke dalam pada buah cabai di musim hujan adalah gejala khas Antraknosa (Colletotrichum sp.). Langkah mendesak: 1) Segera petik dan kubur seluruh buah yang bergejala, jangan biarkan jatuh membusuk di bedengan. 2) Pangkas daun tua di bagian bawah untuk memperbaiki aerasi. 3) Semprotkan agens hayati Trichoderma atau ekstrak daun nimba dicampur rimpang kunyit selang 3 hari sekali pada sore hari. Pastikan drainase air lancar.',
 1, NOW(), NOW()),
(2, 2, 2,
 'Untuk pakcoy hidroponik, langkah terbaik adalah pasang insect net ukuran minimal 40 mesh di sekeliling instalasi agar ngengat tidak bisa masuk. Jika sudah ada ulat kecil yang menetas, semprotkan bioinsektisida Bacillus thuringiensis (Bt) pada sore hari menjelang malam saat ulat mulai aktif makan. Bt aman untuk manusia dan sayuran langsung bisa dicuci bersih saat panen.',
 1, NOW(), NOW());

SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
COMMIT;
