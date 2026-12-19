<?php
/**
 * Direktori Rating Game IGRS (Indonesia Game Rating System - igrs.id)
 * Pendekatan PRD Only: PHP Native + MySQL (PDO) dengan fallback array otomatis.
 */

$dbHost = '127.0.0.1';
$dbName = 'igrs_redesign';
$dbUser = 'root';
$dbPass = '';

$fallbackGames = [
    [
        'id' => 1,
        'slug' => 'resident-evil-4',
        'title' => 'Resident Evil 4',
        'developer' => 'Capcom',
        'publisher' => 'Capcom',
        'release_year' => 2023,
        'genre' => 'Survival Horror',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S',
        'age_rating' => '18+',
        'rating_reason' => 'Mengandung adegan kekerasan intens, darah, mutilasi, serta tema horor dewasa.',
        'descriptors' => 'Kekerasan Intens, Darah & Gore, Bahasa Kasar',
        'cover_color' => '#4a1c1c',
    ],
    [
        'id' => 2,
        'slug' => 'resident-evil-village',
        'title' => 'Resident Evil Village',
        'developer' => 'Capcom',
        'publisher' => 'Capcom',
        'release_year' => 2021,
        'genre' => 'Survival Horror',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Xbox One',
        'age_rating' => '18+',
        'rating_reason' => 'Menampilkan kekerasan brutal, darah, horor psikologis, dan bahasa kasar dewasa.',
        'descriptors' => 'Kekerasan Intens, Darah & Gore, Bahasa Kasar',
        'cover_color' => '#3b2322',
    ],
    [
        'id' => 3,
        'slug' => 'resident-evil-2-remake',
        'title' => 'Resident Evil 2 Remake',
        'developer' => 'Capcom',
        'publisher' => 'Capcom',
        'release_year' => 2019,
        'genre' => 'Survival Horror',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Xbox One',
        'age_rating' => '18+',
        'rating_reason' => 'Mengandung adegan gore eksplisit, kekerasan senjata, dan suasana horor intens.',
        'descriptors' => 'Kekerasan Eksplisit, Darah & Gore, Horor',
        'cover_color' => '#2f1e1e',
    ],
    [
        'id' => 4,
        'slug' => 'genshin-impact',
        'title' => 'Genshin Impact',
        'developer' => 'HoYoverse',
        'publisher' => 'Cognosphere',
        'release_year' => 2020,
        'genre' => 'Action RPG',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Android, iOS',
        'age_rating' => '13+',
        'rating_reason' => 'Memiliki pertarungan fantasi ringan, interaksi daring, serta mekanik pembelian acak (gacha).',
        'descriptors' => 'Kekerasan Fantasi, Pembelian Dalam Gim, Interaksi Daring',
        'cover_color' => '#2b4c7e',
    ],
    [
        'id' => 5,
        'slug' => 'valorant',
        'title' => 'VALORANT',
        'developer' => 'Riot Games',
        'publisher' => 'Riot Games',
        'release_year' => 2020,
        'genre' => 'Tactical Shooter',
        'platforms' => 'PC, PlayStation 5, Xbox Series X/S',
        'age_rating' => '13+',
        'rating_reason' => 'Menampilkan pertempuran bersenjata api secara kompetitif dengan komunikasi suara/teks antarpemain.',
        'descriptors' => 'Kekerasan Bersenjata, Interaksi Daring, Pembelian Dalam Gim',
        'cover_color' => '#8c2d38',
    ],
    [
        'id' => 6,
        'slug' => 'mobile-legends',
        'title' => 'Mobile Legends',
        'developer' => 'Moonton',
        'publisher' => 'Moonton',
        'release_year' => 2016,
        'genre' => 'MOBA',
        'platforms' => 'Android, iOS',
        'age_rating' => '13+',
        'rating_reason' => 'Berisi pertarungan tim daring real-time, obrolan antarpemain, dan transaksi mikro dalam aplikasi.',
        'descriptors' => 'Kekerasan Fantasi, Interaksi Daring, Pembelian Dalam Gim',
        'cover_color' => '#1f3a60',
    ],
    [
        'id' => 7,
        'slug' => 'minecraft',
        'title' => 'Minecraft',
        'developer' => 'Mojang Studios',
        'publisher' => 'Xbox Game Studios',
        'release_year' => 2011,
        'genre' => 'Sandbox Survival',
        'platforms' => 'PC, PlayStation, Xbox, Nintendo Switch, Android, iOS',
        'age_rating' => '7+',
        'rating_reason' => 'Mengandung pertarungan blok bergaya kartun melawan monster tanpa darah serta mode multipemain.',
        'descriptors' => 'Kekerasan Kartun Ringan, Interaksi Daring',
        'cover_color' => '#3b6e3b',
    ],
    [
        'id' => 8,
        'slug' => 'stardew-valley',
        'title' => 'Stardew Valley',
        'developer' => 'ConcernedApe',
        'publisher' => 'ConcernedApe',
        'release_year' => 2016,
        'genre' => 'Farming Simulation RPG',
        'platforms' => 'PC, PlayStation, Xbox, Nintendo Switch, Android, iOS',
        'age_rating' => '7+',
        'rating_reason' => 'Simulasi bertani ramah keluarga dengan referensi minuman beralkohol ringan dan pertarungan gua sederhana.',
        'descriptors' => 'Kekerasan Fantasi Ringan, Referensi Alkohol Ringan',
        'cover_color' => '#5d7a3a',
    ],
    [
        'id' => 9,
        'slug' => 'paw-patrol-on-a-roll',
        'title' => 'PAW Patrol: On a Roll!',
        'developer' => 'Torus Games',
        'publisher' => 'Outright Games',
        'release_year' => 2018,
        'genre' => 'Platformer Edukasi',
        'platforms' => 'PC, PlayStation 4, Xbox One, Nintendo Switch',
        'age_rating' => '3+',
        'rating_reason' => 'Dirancang untuk anak usia dini dengan teka-teki sederhana dan tanpa unsur kekerasan.',
        'descriptors' => 'Konten Ramah Anak',
        'cover_color' => '#3a6ea5',
    ],
    [
        'id' => 10,
        'slug' => 'tetris-effect-connected',
        'title' => 'Tetris Effect: Connected',
        'developer' => 'Monstars, Resonair',
        'publisher' => 'Enhance',
        'release_year' => 2018,
        'genre' => 'Puzzle',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Nintendo Switch',
        'age_rating' => 'SU',
        'rating_reason' => 'Permainan puzzle abstrak yang aman dimainkan oleh semua kalangan usia tanpa konten sensitif.',
        'descriptors' => 'Tanpa Konten Sensitif',
        'cover_color' => '#222a42',
    ],
];

$keyword = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$games = [];
$dataSource = 'MySQL (PDO)';

try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if ($keyword !== '') {
        $like = '%' . $keyword . '%';
        $stmt = $pdo->prepare(
            'SELECT title, developer, release_year, platforms, age_rating, rating_reason
             FROM games
             WHERE title LIKE :q1
                OR developer LIKE :q2
                OR platforms LIKE :q3
                OR age_rating LIKE :q4
             ORDER BY id ASC'
        );
        $stmt->execute([
            ':q1' => $like,
            ':q2' => $like,
            ':q3' => $like,
            ':q4' => $like,
        ]);
        $games = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query(
            'SELECT title, developer, release_year, platforms, age_rating, rating_reason
             FROM games
             ORDER BY id ASC'
        );
        $games = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $dataSource = 'Fallback Array (Database belum di-import)';

    if ($keyword !== '') {
        $needle = mb_strtolower($keyword, 'UTF-8');
        $games = array_values(array_filter($fallbackGames, static function (array $game) use ($needle): bool {
            $haystack = mb_strtolower(
                $game['title'] . ' ' .
                $game['developer'] . ' ' .
                $game['platforms'] . ' ' .
                $game['age_rating'],
                'UTF-8'
            );
            return mb_strpos($haystack, $needle, 0, 'UTF-8') !== false;
        }));
    } else {
        $games = $fallbackGames;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Rating Game IGRS (igrs.id)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #000000;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #000000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
    </style>
</head>
<body>
    <h1>Direktori Rating Game IGRS (igrs.id)</h1>
    <p>Indonesia Game Rating System - Versi PRD Only</p>
    <p><small>Sumber data: <?= e($dataSource) ?></small></p>

    <form method="get" action="">
        <label for="q">Cari Game:</label>
        <input type="text" id="q" name="q" value="<?= e($keyword) ?>" placeholder="Judul, developer, platform, atau rating">
        <button type="submit">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="index.php">Reset</a>
        <?php endif; ?>
    </form>

    <?php if (count($games) === 0): ?>
        <p>Data tidak ditemukan.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Developer</th>
                    <th>Tahun</th>
                    <th>Platform</th>
                    <th>Rating</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                    <tr>
                        <td><?= e($game['title']) ?></td>
                        <td><?= e($game['developer']) ?></td>
                        <td><?= e((string) $game['release_year']) ?></td>
                        <td><?= e($game['platforms']) ?></td>
                        <td><?= e($game['age_rating']) ?></td>
                        <td><?= e($game['rating_reason']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
