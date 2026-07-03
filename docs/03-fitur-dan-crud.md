# 5. Fitur Aplikasi

| Fitur | Deskripsi |
|---|---|
| Katalog Laptop | Menampilkan daftar laptop dari database secara dinamis dengan gambar, brand, spesifikasi, dan harga |
| Filter Pencarian | User dapat menyaring laptop berdasarkan Jurusan, Budget maksimal, dan Brand secara real-time (AJAX) |
| Detail Laptop | Halaman detail per laptop (URL unik per produk, `/laptop/nama-laptop/`) menampilkan spesifikasi lengkap |
| Manajemen Data Laptop | Admin dapat menambah, mengubah, dan menghapus data laptop lewat wp-admin |
| Manajemen Data Jurusan | Admin dapat menambah, mengubah, dan menghapus data jurusan beserta spesifikasi minimum |
| Form Kontak | User dapat mengirim pesan (nama, email, isi pesan) yang tervalidasi dan tersimpan ke database |
| Manajemen Pesan Masuk | Admin dapat membaca dan menghapus pesan yang masuk dari form kontak |
| Validasi Form | Validasi client-side (HTML5 required/minlength) dan server-side (PHP) di seluruh form input |
| REST API Custom | Endpoint `laptopku/v1/laptop`, `laptopku/v1/jurusan` untuk integrasi data secara terprogram |

# 6. Proses CRUD

| Fitur / Entitas | Create | Read | Update | Delete |
|---|---|---|---|---|
| **Laptop** | Admin menambah laptop baru via wp-admin (Custom Post Type + Meta Box `class-admin-meta-box.php`) | Publik dapat melihat katalog & detail laptop (`class-rest-api.php` → `get_laptop_list`, template `detail-laptop.php`) | Admin mengedit data laptop (spesifikasi, harga) via wp-admin, tersimpan lewat `save_laptop_meta()` | Admin menghapus laptop via wp-admin, atau via endpoint `DELETE /laptopku/v1/laptop/{id}` (`delete_laptop()`) |
| **Jurusan** | Admin menambah jurusan baru beserta spesifikasi minimum via wp-admin (`class-jurusan-cpt.php` + meta box) | Publik dapat melihat daftar jurusan sebagai opsi filter (`get_jurusan_list()`) | Admin mengedit kode/spesifikasi jurusan via wp-admin (`save_jurusan_meta()`) | Admin menghapus data jurusan via wp-admin (bawaan WordPress untuk Custom Post Type) |
| **Pesan Kontak** | User mengirim pesan lewat form publik "Hubungi Kami" (`handle_kirim_pesan()`) | Admin membaca daftar pesan masuk via wp-admin | *(Tidak relevan — pesan tidak diedit, hanya dibaca/dihapus)* | Admin menghapus pesan yang sudah diproses via wp-admin |

**Catatan:** Semua operasi Create dan Update melewati validasi (`class-validasi.php`)
sebelum data disimpan ke database, untuk mencegah data kosong/tidak valid.
