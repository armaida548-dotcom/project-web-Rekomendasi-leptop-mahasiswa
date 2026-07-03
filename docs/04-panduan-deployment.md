# Panduan Instalasi & Deployment

## A. Instalasi di Lokal (XAMPP/Laragon) untuk Development

1. Install WordPress secara lokal:
   - Download WordPress dari https://wordpress.org/download/
   - Ekstrak ke folder `htdocs` (XAMPP) atau `www` (Laragon)
2. Buat database MySQL baru lewat phpMyAdmin, misalnya `laptopku_db`.
3. Salin `.env.example` menjadi konfigurasi `wp-config.php`:
   ```php
   define( 'DB_NAME', 'laptopku_db' );
   define( 'DB_USER', 'root' );
   define( 'DB_PASSWORD', '' );
   define( 'DB_HOST', 'localhost' );
   ```
4. Jalankan instalasi WordPress lewat browser (`http://localhost/laptopku/wp-admin/install.php`),
   ikuti wizard (isi judul situs, username admin, password admin).
5. Copy folder plugin `laptopku-crud/` ke:
   ```
   wp-content/plugins/laptopku-crud/
   ```
6. Masuk ke **wp-admin → Plugins**, aktifkan plugin **"LaptopKu CRUD"**.
7. Buat halaman baru di **Pages**:
   - Halaman "Temukan Laptop" → isi dengan shortcode `[laptopku_katalog]`
   - Halaman "Hubungi Kami" → isi dengan shortcode `[laptopku_kontak]`
8. Import data contoh (opsional) lewat menu **Data Laptop → Tambah Laptop** dan
   **Data Jurusan → Tambah Jurusan**, isi sesuai `database/seed-data.sql`.

## B. Konfigurasi Database

- Struktur data memakai tabel inti WordPress (`wp_posts`, `wp_postmeta`, `wp_terms`,
  `wp_term_relationships`) — tidak perlu membuat tabel manual.
- Jika ingin memakai skema database custom murni (tanpa WordPress), jalankan:
  ```bash
  mysql -u root -p laptopku_db < database/schema.sql
  mysql -u root -p laptopku_db < database/seed-data.sql
  ```

## C. Menjalankan Aplikasi

- Lokal: buka `http://localhost/laptopku/`
- Login admin: `http://localhost/laptopku/wp-admin/`
- Uji REST API: `http://localhost/laptopku/wp-json/laptopku/v1/laptop`

## D. Deploy ke Hosting (Bluehost / cPanel)

1. **Upload file:**
   - Masuk ke cPanel → File Manager, atau gunakan FTP (FileZilla).
   - Upload folder `laptopku-crud/` ke `public_html/wp-content/plugins/`.
2. **Import database (jika perlu tabel custom):**
   - Buka **phpMyAdmin** dari cPanel.
   - Pilih database yang dipakai website (lihat `wp-config.php` yang sudah ada di server).
   - Jalankan `database/schema.sql` lalu `database/seed-data.sql` lewat tab **Import**.
3. **Aktifkan plugin:**
   - Login ke `https://drf.chi.mybluehost.me/wp-admin/`
   - Masuk ke **Plugins → Installed Plugins**, aktifkan **"LaptopKu CRUD"**.
4. **Buat/edit halaman:**
   - Edit halaman "Temukan Laptop" yang sudah ada, ganti kontennya dengan shortcode
     `[laptopku_katalog]`.
   - Edit halaman "Hubungi Kami", ganti dengan shortcode `[laptopku_kontak]`.
5. **Verifikasi:**
   - Buka `https://drf.chi.mybluehost.me/temukan-laptop/` — pastikan filter & katalog
     tampil dan berfungsi.
   - Coba tambah 1 data laptop baru via wp-admin, lalu cek apakah muncul di katalog publik.

## E. Struktur Repository GitHub

```
laptopku-crud/                  <- root repository
├── laptopku-crud.php
├── includes/
│   ├── class-laptop-cpt.php
│   ├── class-jurusan-cpt.php
│   ├── class-kontak-cpt.php
│   ├── class-admin-meta-box.php
│   ├── class-rest-api.php
│   ├── class-shortcode.php
│   └── class-validasi.php
├── templates/
│   ├── katalog-laptop.php
│   ├── detail-laptop.php
│   └── form-kontak.php
├── assets/
│   ├── css/style.css
│   └── js/filter.js
├── database/
│   ├── schema.sql
│   └── seed-data.sql
├── docs/
│   ├── 01-latar-belakang-dan-tujuan.md
│   ├── 02-tools-dan-arsitektur.md
│   ├── 03-fitur-dan-crud.md
│   └── 04-panduan-deployment.md
├── presentasi/
│   └── outline-ppt-uas.md
├── .env.example
├── .gitignore
└── README.md
```

**Rekomendasi commit history yang rapi untuk penilaian dosen:**
```
git init
git add laptopku-crud.php includes/ README.md
git commit -m "feat: bootstrap plugin dan CPT Laptop & Jurusan"

git add includes/class-admin-meta-box.php includes/class-validasi.php
git commit -m "feat: tambah meta box & validasi form Create/Update"

git add includes/class-rest-api.php assets/js/filter.js templates/katalog-laptop.php
git commit -m "feat: REST API custom + filter AJAX (Read)"

git add includes/class-shortcode.php templates/form-kontak.php includes/class-kontak-cpt.php
git commit -m "feat: form kontak dan penyimpanan pesan (Create)"

git add database/ docs/ presentasi/
git commit -m "docs: tambah skema database, dokumentasi UAS, dan outline PPT"

git remote add origin https://github.com/username/laptopku-crud.git
git branch -M main
git push -u origin main
```
