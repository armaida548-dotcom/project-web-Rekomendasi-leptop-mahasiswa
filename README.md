# LaptopKu CRUD Plugin

Plugin WordPress custom untuk mengelola data **Laptop**, **Jurusan**, dan **Pesan
Kontak** secara dinamis (Create, Read, Update, Delete), dibangun sebagai proyek UAS
berdasarkan analisis website live: https://drf.chi.mybluehost.me/

## Fitur Utama
- Katalog laptop dinamis dengan filter Jurusan / Budget / Brand (AJAX, tanpa reload)
- Halaman detail laptop per-produk (URL unik)
- Form kontak dengan validasi client & server
- Manajemen penuh data lewat wp-admin (Create, Update, Delete)
- REST API custom (`/wp-json/laptopku/v1/`)

## Struktur Project
```
laptopku-crud/
├── laptopku-crud.php        # Entry point plugin
├── includes/                # Logic PHP (CPT, meta box, REST API, validasi, shortcode)
├── templates/               # Tampilan HTML/PHP untuk halaman publik
├── assets/                  # CSS & JS
├── database/                # Skema & data dummy
├── docs/                    # Dokumentasi UAS lengkap
└── presentasi/               # Outline slide presentasi
```

## Instalasi Cepat
1. Copy folder ini ke `wp-content/plugins/laptopku-crud/`
2. Aktifkan lewat **wp-admin → Plugins**
3. Buat halaman dengan shortcode `[laptopku_katalog]` dan `[laptopku_kontak]`

Panduan lengkap: lihat `docs/04-panduan-deployment.md`

## Dokumentasi
| File | Isi |
|---|---|
| `docs/01-latar-belakang-dan-tujuan.md` | Latar belakang & tujuan |
| `docs/02-tools-dan-arsitektur.md` | Tools, teknologi, diagram arsitektur |
| `docs/03-fitur-dan-crud.md` | Daftar fitur & tabel CRUD |
| `docs/04-panduan-deployment.md` | Instalasi lokal & deploy ke hosting |
| `presentasi/outline-ppt-uas.md` | Outline 17 slide untuk sidang UAS |

## Lisensi
Dibuat untuk keperluan tugas akademik (UAS).
