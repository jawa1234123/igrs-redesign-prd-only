# Changelog

Semua perubahan penting pada proyek **IGRS Redesign (PRD Only)** dicatat di berkas ini.

## [v1.1.0] - 2026-12-19

### Changed
- **Improved clean UI while keeping PRD-only scope**:
  - Memperbarui tampilan `public/index.php` dan `index.html` menggunakan Google Fonts `Inter`, latar lembut `#F1F5F9`, header gradasi biru tua (`#0F172A` → `#1E3A8A`), navbar `IGRS Direktori`, serta kontainer kartu putih (`max-width: 1100px`, rounded corners, subtle shadow).
  - Menambahkan bar pencarian dengan input bulat, tombol **Cari** biru kontras, dan tombol **Reset**.
  - Mempercantik tabel daftar gim dengan header gelap, zebra striping, hover highlight, badge warna rating usia (`SU`, `3+`, `7+`, `13+`, `18+`), tag kecil platform, serta scroll horizontal responsif.
  - Menambahkan empty state rapi dengan ikon pencarian dan teks `"Data tidak ditemukan. Coba kata kunci lain atau klik Reset."`.
  - Tetap mempertahankan cakupan **PRD Only** (tanpa live autocomplete dropdown, fuzzy/typo tolerance, card grid cover art, clickable category chips, maupun modal edukasi rating).

## [v1.0.0] - 2026-12-19

### Added
- Dokumen PRD lengkap pada `README.md` dan file `.gitignore`.
- Skema database MySQL pada `database/igrs_redesign.sql` dengan tabel `games` dan 10 data sampel gim.
- Aplikasi PHP Native `public/index.php` (PDO + fallback array) dan versi statis `index.html` untuk GitHub Pages.
