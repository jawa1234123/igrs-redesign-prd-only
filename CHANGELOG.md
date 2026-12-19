# Changelog

Semua perubahan penting pada proyek **IGRS Redesign (PRD Only)** dicatat di berkas ini.

## [v1.0.0] - 2026-12-19

### Added
- Dokumen PRD lengkap pada `README.md` (deskripsi proyek, target pengguna Gamer & Orang Tua, spesifikasi 5 layar utama, struktur folder, placeholder link website, dan panduan Laragon).
- Skema database MySQL pada `database/igrs_redesign.sql` dengan tabel `games` (kolom `id`, `slug`, `title`, `developer`, `publisher`, `release_year`, `genre`, `platforms`, `age_rating` ENUM `'SU'`, `'3+'`, `'7+'`, `'13+'`, `'18+'`, `rating_reason`, `descriptors`, `cover_color`) serta data sampel gim.
- Aplikasi PHP Native satu file pada `public/index.php` dengan koneksi MySQL via PDO, fallback array data otomatis jika database belum tersedia, pencarian `LIKE` manual dengan tombol Cari, serta tampilan tabel HTML polos dengan styling minimal bawaan browser.
