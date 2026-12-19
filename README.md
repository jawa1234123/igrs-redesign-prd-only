# IGRS Redesign — Direktori Rating Game Indonesia (PRD Only)

> **Pendekatan:** PRD Only (tanpa design system, komponen UI kustom, atau UX skill tambahan — menggunakan CSS minimal bawaan browser sebagai baseline perbandingan).

---

## 1. Tujuan & Deskripsi Proyek

**IGRS Redesign** adalah aplikasi web direktori klasifikasi usia permainan video (*Indonesia Game Rating System* / `igrs.id`) dalam Bahasa Indonesia. Proyek ini menyediakan:
- Versi dinamis **PHP Native + MySQL (PDO)** (`public/index.php`) dengan fallback array data otomatis untuk dijalankan di **Laragon**.
- Versi statis **HTML + JavaScript** (`index.html`) dengan tampilan dan fitur identik untuk dideploy langsung ke **GitHub Pages**.

### Link Live Website (Placeholder)
- **GitHub Pages:** `https://USERNAME.github.io/igrs-redesign-prd-only/`
- **Lokal (Laragon):** `http://localhost/igrs-redesign-prd-only/public/`

---

## 2. Target Pengguna

1. **Gamer**
   - Ingin mengecek klasifikasi usia, platform rilis, dan alasan penetapan rating suatu gim dengan cepat.
2. **Orang Tua / Wali**
   - Ingin memastikan gim yang dimainkan anak sesuai dengan batas usia (`SU`, `3+`, `7+`, `13+`, `18+`) serta memahami alasan rating kontennya.

---

## 3. Spesifikasi 5 Layar Utama (PRD)

1. **Beranda** — Halaman utama direktori IGRS berisi ringkasan portal dan akses langsung ke pencarian serta daftar gim.
2. **Search Autocomplete** — Pada implementasi *PRD Only* ini disederhanakan menjadi pencarian teks manual (pengguna menekan tombol **Cari** untuk menjalankan filter `LIKE` SQL / filter array JS).
3. **Daftar Permainan** — Tabel HTML polos berisi kolom **Judul**, **Developer**, **Tahun**, **Platform**, **Rating**, dan **Alasan**; menampilkan teks `"Data tidak ditemukan."` bila hasil kosong.
4. **Detail & Rating** — Informasi klasifikasi usia (`SU`, `3+`, `7+`, `13+`, `18+`) dan alasan penetapan rating (`rating_reason`) yang tersaji langsung pada baris tabel direktori.
5. **Edukasi Rating** — Penjelasan ringkas kategori usia IGRS pada dokumen/konten pendukung tanpa halaman edukasi terstruktur tambahan.

---

## 4. Struktur Folder

```text
igrs-redesign-prd-only/
├── database/
│   └── igrs_redesign.sql    # Skema tabel `games` dan 10 data sampel gim
├── public/
│   └── index.php            # Aplikasi PHP Native (PDO + fallback array)
├── .gitignore               # Abaikan .env, .DS_Store, dan log lokal
├── CHANGELOG.md             # Riwayat perubahan versi
├── index.html               # Versi statis GitHub Pages (data array JS)
└── README.md                # Dokumen PRD & panduan menjalankan
```

---

## 5. Cara Menjalankan di Laragon (PHP + MySQL)

1. Letakkan folder proyek di `D:\laragon\www\igrs-redesign-prd-only`.
2. Buka **Laragon** lalu klik **Start All** (Apache/Nginx dan MySQL).
3. Buka **HeidiSQL** atau **phpMyAdmin**, lalu import file `database/igrs_redesign.sql` (skema sudah menyertakan `CREATE DATABASE IF NOT EXISTS igrs_redesign`).
   - *Catatan:* Jika database belum di-import, `public/index.php` tetap berjalan menggunakan **fallback array** bawaan.
4. Buka browser dan akses:
   `http://localhost/igrs-redesign-prd-only/public/`

---

## 6. Cara Deploy ke GitHub Pages

1. Push seluruh isi repositori ke GitHub (branch `main`).
2. Buka repositori di GitHub → masuk ke menu **Settings** → **Pages**.
3. Pada bagian **Build and deployment**:
   - **Source:** `Deploy from a branch`
   - **Branch:** `main` dan folder `/ (root)`
4. Klik **Save** dan tunggu proses build selesai. Situs statis (`index.html`) akan aktif di `https://USERNAME.github.io/igrs-redesign-prd-only/`.
