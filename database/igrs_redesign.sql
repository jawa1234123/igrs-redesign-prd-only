-- Skema Database IGRS Redesign (PRD Only)
-- Kompatibel dengan MySQL / MariaDB pada Laragon

CREATE DATABASE IF NOT EXISTS `igrs_redesign`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `igrs_redesign`;

DROP TABLE IF EXISTS `games`;

CREATE TABLE `games` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(150) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `developer` VARCHAR(150) NOT NULL,
  `publisher` VARCHAR(150) NOT NULL,
  `release_year` YEAR NOT NULL,
  `genre` VARCHAR(120) NOT NULL,
  `platforms` VARCHAR(200) NOT NULL,
  `age_rating` ENUM('SU', '3+', '7+', '13+', '18+') NOT NULL,
  `rating_reason` TEXT NOT NULL,
  `descriptors` VARCHAR(255) NOT NULL,
  `cover_color` VARCHAR(20) NOT NULL DEFAULT '#cccccc',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_games_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `games` (
  `slug`,
  `title`,
  `developer`,
  `publisher`,
  `release_year`,
  `genre`,
  `platforms`,
  `age_rating`,
  `rating_reason`,
  `descriptors`,
  `cover_color`
) VALUES
(
  'resident-evil-4',
  'Resident Evil 4',
  'Capcom',
  'Capcom',
  2023,
  'Survival Horror',
  'PC, PlayStation 5, PlayStation 4, Xbox Series X/S',
  '18+',
  'Mengandung adegan kekerasan intens, darah, mutilasi, serta tema horor dewasa.',
  'Kekerasan Intens, Darah & Gore, Bahasa Kasar',
  '#4a1c1c'
),
(
  'genshin-impact',
  'Genshin Impact',
  'HoYoverse',
  'Cognosphere',
  2020,
  'Action RPG',
  'PC, PlayStation 5, PlayStation 4, Android, iOS',
  '13+',
  'Memiliki pertarungan fantasi ringan, interaksi daring, serta mekanik pembelian acak (gacha).',
  'Kekerasan Fantasi, Pembelian Dalam Gim, Interaksi Daring',
  '#2b4c7e'
),
(
  'valorant',
  'VALORANT',
  'Riot Games',
  'Riot Games',
  2020,
  'Tactical Shooter',
  'PC, PlayStation 5, Xbox Series X/S',
  '13+',
  'Menampilkan pertempuran bersenjata api secara kompetitif dengan komunikasi suara/teks antarpemain.',
  'Kekerasan Bersenjata, Interaksi Daring, Pembelian Dalam Gim',
  '#8c2d38'
),
(
  'mobile-legends-bang-bang',
  'Mobile Legends: Bang Bang',
  'Moonton',
  'Moonton',
  2016,
  'MOBA',
  'Android, iOS',
  '13+',
  'Berisi pertarungan tim daring real-time, obrolan antarpemain, dan transaksi mikro dalam aplikasi.',
  'Kekerasan Fantasi, Interaksi Daring, Pembelian Dalam Gim',
  '#1f3a60'
),
(
  'minecraft',
  'Minecraft',
  'Mojang Studios',
  'Xbox Game Studios',
  2011,
  'Sandbox Survival',
  'PC, PlayStation, Xbox, Nintendo Switch, Android, iOS',
  '7+',
  'Mengandung pertarungan blok bergaya kartun melawan monster tanpa darah serta mode multipemain.',
  'Kekerasan Kartun Ringan, Interaksi Daring',
  '#3b6e3b'
),
(
  'stardew-valley',
  'Stardew Valley',
  'ConcernedApe',
  'ConcernedApe',
  2016,
  'Farming Simulation RPG',
  'PC, PlayStation, Xbox, Nintendo Switch, Android, iOS',
  '7+',
  'Simulasi bertani ramah keluarga dengan referensi minuman beralkohol ringan dan pertarungan gua sederhana.',
  'Kekerasan Fantasi Ringan, Referensi Alkohol Ringan',
  '#5d7a3a'
),
(
  'paw-patrol-on-a-roll',
  'PAW Patrol: On a Roll!',
  'Torus Games',
  'Outright Games',
  2018,
  'Platformer Edukasi',
  'PC, PlayStation 4, Xbox One, Nintendo Switch',
  '3+',
  'Dirancang untuk anak usia dini dengan teka-teki sederhana dan tanpa unsur kekerasan.',
  'Konten Ramah Anak',
  '#3a6ea5'
),
(
  'a-space-for-the-unbound',
  'A Space for the Unbound',
  'Mojiken Studio',
  'Toge Productions',
  2023,
  'Adventure Narrative',
  'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Nintendo Switch',
  '13+',
  'Mengangkat tema kesehatan mental, perundungan remaja, dan konflik emosional ringan.',
  'Tema Emosional Remaja, Kekerasan Ringan',
  '#6c4f70'
),
(
  'tetris-effect-connected',
  'Tetris Effect: Connected',
  'Monstars, Resonair',
  'Enhance',
  2018,
  'Puzzle',
  'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Nintendo Switch',
  'SU',
  'Permainan puzzle abstrak yang aman dimainkan oleh semua kalangan usia tanpa konten sensitif.',
  'Tanpa Konten Sensitif',
  '#222a42'
),
(
  'grand-theft-auto-v',
  'Grand Theft Auto V',
  'Rockstar North',
  'Rockstar Games',
  2013,
  'Action Adventure',
  'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Xbox One',
  '18+',
  'Mengandung kekerasan eksplisit, kriminalitas, bahasa kasar berat, dan konten dewasa.',
  'Kekerasan Eksplisit, Bahasa Kasar, Konten Dewasa, Pembelian Dalam Gim',
  '#334d3b'
);
