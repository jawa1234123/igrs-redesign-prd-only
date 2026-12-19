# IGRS Redesign — Portal Direktori Klasifikasi Gim Indonesia (PRD Only)

> **Pendekatan:** PRD Only (tanpa design system, komponen UI kustom, atau UX skill tambahan — menggunakan tampilan HTML polos dengan styling minimal bawaan browser sebagai baseline perbandingan).

---

## 1. Deskripsi Proyek

**IGRS Redesign** adalah prototipe portal web direktori klasifikasi usia gim (*Indonesia Game Rating System* / `igrs.id`) berbasis **PHP Native + MySQL (PDO)** yang kompatibel dengan lingkungan **Laragon**. Proyek ini menyediakan pencarian dan penelusuran informasi rating usia permainan video (`SU`, `3+`, `7+`, `13+`, `18+`) beserta alasan penetapan rating, deskriptor konten, pengembang, penerbit, dan platform yang didukung.

### Link Website (Placeholder)
- **URL Lokal (Laragon):** `http://igrs-redesign-prd-only.test` atau `http://localhost/igrs-redesign-prd-only/public/`
- **URL Produksi (Placeholder):** `https://igrs.id` *(placeholder)*

---

## 2. Target Pengguna

1. **Gamer**
   - Ingin memeriksa klasifikasi usia, platform rilis, genre, serta deskriptor konten suatu gim dengan cepat sebelum membeli atau mengunduh.
2. **Orang Tua / Wali**
   - Ingin memastikan gim yang dimainkan anak sesuai dengan batas usia (`SU`, `3+`, `7+`, `13+`, `18+`) dan memahami alasan penetapan rating (misalnya kekerasan, interaksi daring, atau transaksi dalam gim).

---

## 3. Spesifikasi Fitur (5 Layar Utama dalam PRD)

1. **Beranda**
   - Menampilkan ringkasan portal direktori IGRS, kolom pencarian cepat, serta akses langsung ke daftar permainan dan ringkasan klasifikasi usia.
2. **Search Autocomplete**
   - Pencarian judul gim, pengembang, penerbit, atau genre. Pada implementasi *PRD Only* baseline ini, pencarian menggunakan input teks standar, tombol **Cari**, dan query SQL `LIKE` manual ke database (atau filter array fallback jika database belum di-import).
3. **Daftar Permainan**
   - Menampilkan seluruh atau hasil filter daftar permainan dalam bentuk tabel HTML polos berisi kolom: judul, pengembang/penerbit, tahun rilis, genre, platform, kategori usia, deskriptor, dan alasan rating.
4. **Detail & Rating**
   - Menampilkan informasi detail setiap gim termasuk klasifikasi usia (`SU`, `3+`, `7+`, `13+`, `18+`), deskriptor konten, serta `rating_reason` yang menjelaskan pertimbangan rating.
5. **Edukasi Rating**
   - Penjelasan ringkas mengenai 5 kategori usia IGRS (`SU` - Semua Umur, `3+`, `7+`, `13+`, `18+`) sebagai panduan bagi orang tua dan pemain.

---

## 4. Struktur Folder

```text
igrs-redesign-prd-only/
├── database/
│   └── igrs_redesign.sql    # Skema tabel `games` dan data sampel awal
├── public/
│   └── index.php            # Aplikasi PHP Native satu file (PDO + fallback array)
├── CHANGELOG.md             # Riwayat perubahan versi
└── README.md                # Dokumen PRD & panduan instalasi
```

---

## 5. Cara Menjalankan di Laragon

1. **Letakkan Proyek di Direktori Web Laragon**
   - Pastikan folder proyek berada di `D:\laragon\www\igrs-redesign-prd-only` (atau direktori `www` Laragon Anda).
2. **Jalankan Laragon**
   - Buka aplikasi Laragon lalu klik **Start All** untuk mengaktifkan Apache/Nginx dan MySQL.
3. **Import Database MySQL**
   - Buka **HeidiSQL** / **phpMyAdmin** dari Laragon (atau via terminal MySQL).
   - Buat database baru bernama `igrs_redesign` (atau langsung jalankan file SQL karena skema sudah menyertakan `CREATE DATABASE IF NOT EXISTS`).
   - Import file `database/igrs_redesign.sql`.
   - *(Opsional)* Jika database belum di-import, aplikasi di `public/index.php` tetap dapat berjalan menggunakan **fallback array data** bawaan.
4. **Konfigurasi Koneksi (Jika Diperlukan)**
   - Secara default `public/index.php` menggunakan kredensial standar Laragon:
     - Host: `127.0.0.1`
     - Database: `igrs_redesign`
     - User: `root`
     - Password: *(kosong)*
5. **Akses Melalui Browser**
   - Buka `http://localhost/igrs-redesign-prd-only/public/` atau `http://igrs-redesign-prd-only.test/public/` (sesuai konfigurasi virtual host Laragon).
