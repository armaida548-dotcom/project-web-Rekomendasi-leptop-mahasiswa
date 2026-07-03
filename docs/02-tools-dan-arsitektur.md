# 3. Tools dan Teknologi

| Kategori | Teknologi yang Digunakan | Keterangan |
|---|---|---|
| Bahasa Pemrograman | PHP 8+, JavaScript (Vanilla JS), HTML5, CSS3 | Sesuai stack asli website (WordPress berbasis PHP) |
| Framework/CMS | WordPress (custom plugin `laptopku-crud`) | Dipilih agar tetap konsisten dengan hosting & stack asli |
| UI Framework | Bootstrap 5.3.3 (CDN) | Untuk tampilan responsif sesuai syarat tugas |
| Database | MySQL (tabel inti WordPress: `wp_posts`, `wp_postmeta`, `wp_terms`) | Standar database WordPress di hosting cPanel |
| API | WordPress REST API custom (`namespace laptopku/v1`) | Untuk fitur filter/AJAX tanpa reload halaman |
| Hosting | Bluehost (cPanel, mybluehost.me) | Sesuai environment hosting yang sudah ada |
| Version Control | Git & GitHub | Untuk pengelolaan source code project |
| Code Editor | VS Code / editor pilihan mahasiswa | — |

# 4. Arsitektur Sistem

```
                ┌───────────────┐
                │     User      │
                │ (Mahasiswa)   │
                └───────┬───────┘
                        │  HTTP Request (browser)
                        ▼
                ┌───────────────┐
                │   Frontend    │
                │ (Tema WP +    │
                │  Bootstrap 5  │
                │  + filter.js) │
                └───────┬───────┘
                        │  AJAX (fetch) ke REST API
                        ▼
                ┌───────────────┐
                │   Backend     │
                │ (Plugin PHP:  │
                │  CPT, Meta    │
                │  Box, REST    │
                │  API, Validasi)│
                └───────┬───────┘
                        │  Query / Insert / Update / Delete
                        ▼
                ┌───────────────┐
                │   Database    │
                │    (MySQL:    │
                │  wp_posts,    │
                │  wp_postmeta, │
                │  wp_terms)    │
                └───────────────┘
```

**Alur singkat:**
1. User membuka halaman "Temukan Laptop" di browser (Frontend).
2. `filter.js` memanggil REST API custom (`/wp-json/laptopku/v1/laptop`) secara AJAX.
3. Backend plugin memproses request, menjalankan `WP_Query` / `$wpdb` ke MySQL.
4. Hasil data dikembalikan dalam format JSON, lalu dirender ulang oleh JavaScript
   menjadi kartu-kartu laptop di halaman, tanpa reload.
5. Untuk Create/Update, admin login ke wp-admin dan mengisi form (CPT + Meta Box),
   diproses dan divalidasi oleh `class-admin-meta-box.php` & `class-validasi.php`
   sebelum disimpan ke database.
