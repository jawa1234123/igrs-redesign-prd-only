<?php
/**
 * Direktori Rating Game IGRS (Indonesia Game Rating System - igrs.id)
 * Pendekatan PRD Only (v1.1.0 - Improved clean UI while keeping PRD-only scope)
 * PHP Native + MySQL (PDO) dengan fallback array otomatis.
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

function ratingBadgeClass(string $rating): string
{
    switch ($rating) {
        case 'SU':
            return 'badge-su';
        case '3+':
            return 'badge-3';
        case '7+':
            return 'badge-7';
        case '13+':
            return 'badge-13';
        case '18+':
            return 'badge-18';
        default:
            return 'badge-default';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IGRS Direktori — Indonesia Game Rating System (igrs.id)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #F1F5F9;
            color: #0F172A;
            line-height: 1.5;
        }
        .navbar {
            background-color: #0F172A;
            color: #FFFFFF;
            padding: 14px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #FFFFFF;
            text-decoration: none;
        }
        .source-pill {
            font-size: 12px;
            color: #CBD5E1;
            background-color: rgba(255, 255, 255, 0.08);
            padding: 4px 10px;
            border-radius: 9999px;
        }
        .hero {
            background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
            color: #FFFFFF;
            padding: 36px 24px 56px;
        }
        .hero-inner {
            max-width: 1100px;
            margin: 0 auto;
        }
        .hero h1 {
            margin: 0 0 8px;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .hero p {
            margin: 0;
            font-size: 15px;
            color: #CBD5E1;
            max-width: 680px;
        }
        .main-container {
            max-width: 1100px;
            margin: -28px auto 48px;
            padding: 0 16px;
        }
        .card {
            background-color: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            border: 1px solid #E2E8F0;
            padding: 24px;
        }
        .search-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-input {
            flex: 1 1 280px;
            padding: 11px 16px;
            font-size: 14px;
            font-family: inherit;
            color: #0F172A;
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 9999px;
            outline: none;
        }
        .search-input:focus {
            border-color: #2563EB;
            background-color: #FFFFFF;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            border-radius: 9999px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .btn-primary {
            background-color: #2563EB;
            color: #FFFFFF;
        }
        .btn-primary:hover {
            background-color: #1D4ED8;
        }
        .btn-reset {
            background-color: #F1F5F9;
            color: #334155;
            border-color: #CBD5E1;
        }
        .btn-reset:hover {
            background-color: #E2E8F0;
        }
        .result-meta {
            font-size: 13px;
            color: #64748B;
            margin-bottom: 12px;
        }
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            font-size: 14px;
        }
        thead th {
            background-color: #0F172A;
            color: #F8FAFC;
            font-weight: 600;
            text-align: left;
            padding: 13px 16px;
            font-size: 13px;
            white-space: nowrap;
        }
        tbody td {
            padding: 14px 16px;
            border-top: 1px solid #E2E8F0;
            vertical-align: top;
            color: #1E293B;
        }
        tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        tbody tr:hover {
            background-color: #EFF6FF;
        }
        .game-title {
            font-weight: 600;
            color: #0F172A;
        }
        .platform-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .platform-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 500;
            color: #334155;
            background-color: #E2E8F0;
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
        }
        .rating-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 9999px;
            white-space: nowrap;
        }
        .badge-su {
            background-color: #DCFCE7;
            color: #166534;
        }
        .badge-3 {
            background-color: #E0F2FE;
            color: #075985;
        }
        .badge-7 {
            background-color: #DBEAFE;
            color: #1E40AF;
        }
        .badge-13 {
            background-color: #FFEDD5;
            color: #9A3412;
        }
        .badge-18 {
            background-color: #FEE2E2;
            color: #991B1B;
        }
        .badge-default {
            background-color: #E2E8F0;
            color: #334155;
        }
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: #475569;
            background-color: #F8FAFC;
            border: 1px dashed #CBD5E1;
            border-radius: 10px;
        }
        .empty-state svg {
            width: 36px;
            height: 36px;
            color: #94A3B8;
            margin-bottom: 10px;
        }
        .empty-state p {
            margin: 0;
            font-size: 15px;
        }
        @media (max-width: 640px) {
            .hero {
                padding: 28px 16px 46px;
            }
            .hero h1 {
                font-size: 22px;
            }
            .card {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand">IGRS Direktori</a>
            <span class="source-pill"><?= e($dataSource) ?></span>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-inner">
            <h1>Direktori Klasifikasi Gim Indonesia</h1>
            <p>Portal pencarian rating usia permainan video Indonesia Game Rating System (igrs.id) untuk Gamer dan Orang Tua.</p>
        </div>
    </header>

    <main class="main-container">
        <section class="card">
            <form method="get" action="" class="search-bar">
                <input
                    type="text"
                    id="q"
                    name="q"
                    class="search-input"
                    value="<?= e($keyword) ?>"
                    placeholder="Cari judul game, developer, platform, atau rating (contoh: Resident Evil, 13+, PC)..."
                    aria-label="Cari game"
                >
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="index.php" class="btn btn-reset">Reset</a>
            </form>

            <div class="result-meta">
                Menampilkan <strong><?= count($games) ?></strong> gim<?= $keyword !== '' ? ' untuk kata kunci "' . e($keyword) . '"' : '' ?>.
            </div>

            <?php if (count($games) === 0): ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                    <p>Data tidak ditemukan. Coba kata kunci lain atau klik Reset.</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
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
                                <?php $platformItems = array_filter(array_map('trim', explode(',', $game['platforms']))); ?>
                                <tr>
                                    <td class="game-title"><?= e($game['title']) ?></td>
                                    <td><?= e($game['developer']) ?></td>
                                    <td><?= e((string) $game['release_year']) ?></td>
                                    <td>
                                        <div class="platform-list">
                                            <?php foreach ($platformItems as $platform): ?>
                                                <span class="platform-tag"><?= e($platform) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="rating-badge <?= e(ratingBadgeClass($game['age_rating'])) ?>">
                                            <?= e($game['age_rating']) ?>
                                        </span>
                                    </td>
                                    <td><?= e($game['rating_reason']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
