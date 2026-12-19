# Changelog

Semua perubahan penting pada proyek **IGRS Redesign (PRD Only)** dicatat di berkas ini.

## [v1.0.0] - 2026-12-19

### Added
- Dokumen PRD lengkap pada `README.md` (tujuan, target pengguna Gamer & Orang Tua, 5 layar utama, struktur folder, link placeholder GitHub Pages, panduan Laragon, dan panduan GitHub Pages).
- File `.gitignore` untuk mengabaikan file environment (`.env`), `.DS_Store`, dan log lokal.
- Skema database MySQL pada `database/igrs_redesign.sql` dengan tabel `games` (`id`, `slug`, `title`, `developer`, `publisher`, `release_year`, `genre`, `platforms`, `age_rating` ENUM `'SU'`, `'3+'`, `'7+'`, `'13+'`, `'18+'`, `rating_reason`, `descriptors`, `cover_color`) beserta 10 data sampel gim.
- Aplikasi PHP Native satu file pada `public/index.php` (PDO + fallback array otomatis, pencarian `LIKE` manual tombol Cari, tabel HTML polos).
- Versi statis GitHub Pages pada `index.html` dengan data array JavaScript, tampilan, dan fitur pencarian yang identik dengan `public/index.php`.
