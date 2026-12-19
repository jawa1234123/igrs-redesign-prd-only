<?php
/**
 * Portal Direktori IGRS (Indonesia Game Rating System) - PRD Only
 * PHP Native + MySQL (PDO) dengan fallback array data dan tampilan HTML polos.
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
        'id' => 3,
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
        'id' => 4,
        'slug' => 'mobile-legends-bang-bang',
        'title' => 'Mobile Legends: Bang Bang',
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
        'id' => 5,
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
        'id' => 6,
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
        'id' => 7,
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
        'id' => 8,
        'slug' => 'a-space-for-the-unbound',
        'title' => 'A Space for the Unbound',
        'developer' => 'Mojiken Studio',
        'publisher' => 'Toge Productions',
        'release_year' => 2023,
        'genre' => 'Adventure Narrative',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Nintendo Switch',
        'age_rating' => '13+',
        'rating_reason' => 'Mengangkat tema kesehatan mental, perundungan remaja, dan konflik emosional ringan.',
        'descriptors' => 'Tema Emosional Remaja, Kekerasan Ringan',
        'cover_color' => '#6c4f70',
    ],
    [
        'id' => 9,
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
    [
        'id' => 10,
        'slug' => 'grand-theft-auto-v',
        'title' => 'Grand Theft Auto V',
        'developer' => 'Rockstar North',
        'publisher' => 'Rockstar Games',
        'release_year' => 2013,
        'genre' => 'Action Adventure',
        'platforms' => 'PC, PlayStation 5, PlayStation 4, Xbox Series X/S, Xbox One',
        'age_rating' => '18+',
        'rating_reason' => 'Mengandung kekerasan eksplisit, kriminalitas, bahasa kasar berat, dan konten dewasa.',
        'descriptors' => 'Kekerasan Eksplisit, Bahasa Kasar, Konten Dewasa, Pembelian Dalam Gim',
        'cover_color' => '#334d3b',
    ],
];

$keyword = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$selectedSlug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';

$games = [];
$selectedGame = null;
$dataSource = 'MySQL (PDO)';
$dbError = '';

try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if ($keyword !== '') {
        $like = '%' . $keyword . '%';
        $stmt = $pdo->prepare(
            'SELECT * FROM games
             WHERE title LIKE :q1
                OR developer LIKE :q2
                OR publisher LIKE :q3
                OR genre LIKE :q4
                OR platforms LIKE :q5
                OR age_rating LIKE :q6
             ORDER BY id ASC'
        );
        $stmt->execute([
            ':q1' => $like,
            ':q2' => $like,
            ':q3' => $like,
            ':q4' => $like,
            ':q5' => $like,
            ':q6' => $like,
        ]);
        $games = $stmt->fetchAll();
    } else {
        $stmt = $pdo->query('SELECT * FROM games ORDER BY id ASC');
        $games = $stmt->fetchAll();
    }

    if ($selectedSlug !== '') {
        $detailStmt = $pdo->prepare('SELECT * FROM games WHERE slug = :slug LIMIT 1');
        $detailStmt->execute([':slug' => $selectedSlug]);
        $selectedGame = $detailStmt->fetch() ?: null;
    }
} catch (PDOException $e) {
    $dataSource = 'Fallback Array PHP (Database belum terhubung / belum di-import)';
    $dbError = $e->getMessage();

    if ($keyword !== '') {
        $needle = mb_strtolower($keyword, 'UTF-8');
        $games = array_values(array_filter($fallbackGames, static function (array $game) use ($needle): bool {
            $haystack = mb_strtolower(
                $game['title'] . ' ' .
                $game['developer'] . ' ' .
                $game['publisher'] . ' ' .
                $game['genre'] . ' ' .
                $game['platforms'] . ' ' .
                $game['age_rating'],
                'UTF-8'
            );
            return mb_strpos($haystack, $needle, 0, 'UTF-8') !== false;
        }));
    } else {
        $games = $fallbackGames;
    }

    if ($selectedSlug !== '') {
        foreach ($fallbackGames as $item) {
            if ($item['slug'] === $selectedSlug) {
                $selectedGame = $item;
                break;
            }
        }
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
    <title>IGRS - Portal Direktori Klasifikasi Gim (PRD Only)</title>
</head>
<body>
    <h1>Indonesia Game Rating System (IGRS) - Portal Direktori</h1>
    <p>Versi prototipe <strong>PRD Only</strong> (tampilan HTML polos bawaan browser).</p>
    <p><strong>Sumber Data:</strong> <?= e($dataSource) ?></p>
    <?php if ($dbError !== ''): ?>
        <p><small>Info koneksi DB: <?= e($dbError) ?></small></p>
    <?php endif; ?>

    <hr>

    <h2>1. Pencarian Gim (LIKE Manual)</h2>
    <form method="get" action="">
        <label for="q">Kata kunci (judul, developer, genre, platform, atau rating):</label><br>
        <input
            type="text"
            id="q"
            name="q"
            size="45"
            value="<?= e($keyword) ?>"
            placeholder="Contoh: Resident Evil, 13+, RPG, PC"
        >
        <button type="submit">Cari</button>
        <?php if ($keyword !== '' || $selectedSlug !== ''): ?>
            <a href="index.php">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($selectedGame !== null): ?>
        <hr>
        <h2>Detail &amp; Rating Permainan</h2>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th align="left">Judul</th>
                <td><?= e($selectedGame['title']) ?></td>
            </tr>
            <tr>
                <th align="left">Slug</th>
                <td><?= e($selectedGame['slug']) ?></td>
            </tr>
            <tr>
                <th align="left">Pengembang / Penerbit</th>
                <td><?= e($selectedGame['developer']) ?> / <?= e($selectedGame['publisher']) ?></td>
            </tr>
            <tr>
                <th align="left">Tahun Rilis</th>
                <td><?= e((string) $selectedGame['release_year']) ?></td>
            </tr>
            <tr>
                <th align="left">Genre</th>
                <td><?= e($selectedGame['genre']) ?></td>
            </tr>
            <tr>
                <th align="left">Platform</th>
                <td><?= e($selectedGame['platforms']) ?></td>
            </tr>
            <tr>
                <th align="left">Klasifikasi Usia</th>
                <td><strong><?= e($selectedGame['age_rating']) ?></strong></td>
            </tr>
            <tr>
                <th align="left">Deskriptor Konten</th>
                <td><?= e($selectedGame['descriptors']) ?></td>
            </tr>
            <tr>
                <th align="left">Alasan Penetapan Rating</th>
                <td><?= e($selectedGame['rating_reason']) ?></td>
            </tr>
            <tr>
                <th align="left">Kode Warna Sampul</th>
                <td><?= e($selectedGame['cover_color']) ?></td>
            </tr>
        </table>
    <?php endif; ?>

    <hr>

    <h2>2. Daftar Permainan (<?= count($games) ?> hasil)</h2>
    <?php if (count($games) === 0): ?>
        <p>Tidak ada permainan yang cocok dengan kata kunci "<strong><?= e($keyword) ?></strong>".</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Developer</th>
                    <th>Publisher</th>
                    <th>Tahun</th>
                    <th>Genre</th>
                    <th>Platform</th>
                    <th>Rating Usia</th>
                    <th>Deskriptor</th>
                    <th>Alasan Rating</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                    <tr>
                        <td><?= e((string) $game['id']) ?></td>
                        <td><?= e($game['title']) ?></td>
                        <td><?= e($game['developer']) ?></td>
                        <td><?= e($game['publisher']) ?></td>
                        <td><?= e((string) $game['release_year']) ?></td>
                        <td><?= e($game['genre']) ?></td>
                        <td><?= e($game['platforms']) ?></td>
                        <td><strong><?= e($game['age_rating']) ?></strong></td>
                        <td><?= e($game['descriptors']) ?></td>
                        <td><?= e($game['rating_reason']) ?></td>
                        <td>
                            <a href="?slug=<?= urlencode($game['slug']) ?><?= $keyword !== '' ? '&q=' . urlencode($keyword) : '' ?>">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>

    <h2>3. Edukasi Klasifikasi Usia IGRS</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>SU</strong></td>
                <td>Semua Umur — Aman dimainkan oleh seluruh kelompok usia tanpa konten sensitif.</td>
            </tr>
            <tr>
                <td><strong>3+</strong></td>
                <td>Usia 3 tahun ke atas — Konten ramah anak usia dini tanpa unsur kekerasan.</td>
            </tr>
            <tr>
                <td><strong>7+</strong></td>
                <td>Usia 7 tahun ke atas — Dapat mengandung kekerasan kartun ringan atau elemen fantasi sederhana.</td>
            </tr>
            <tr>
                <td><strong>13+</strong></td>
                <td>Usia 13 tahun ke atas — Dapat mengandung kekerasan fantasi/bersenjata ringan, interaksi daring, atau transaksi dalam gim.</td>
            </tr>
            <tr>
                <td><strong>18+</strong></td>
                <td>Usia 18 tahun ke atas — Khusus dewasa; dapat mengandung kekerasan intens, darah, bahasa kasar, atau tema dewasa.</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
