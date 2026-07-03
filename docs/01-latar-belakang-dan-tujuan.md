# 1. Latar Belakang

Memilih laptop yang tepat sering menjadi kendala bagi mahasiswa baru, karena kebutuhan
spesifikasi laptop berbeda-beda tergantung jurusan yang diambil. Mahasiswa Desain Grafis
atau Arsitektur, misalnya, membutuhkan RAM dan GPU yang jauh lebih besar dibanding
mahasiswa jurusan non-teknis, sementara mahasiswa dengan budget terbatas kesulitan
menyaring pilihan yang sesuai dari ratusan model laptop yang beredar di pasaran.

Website **LaptopKu** hadir sebagai platform yang memetakan kebutuhan spesifikasi laptop
berdasarkan jurusan kuliah dan budget, sehingga pengguna dapat langsung melihat
rekomendasi laptop yang relevan tanpa harus riset manual satu per satu.

Setelah dilakukan analisis terhadap versi live website (`https://drf.chi.mybluehost.me/`),
ditemukan bahwa versi tersebut masih berupa **halaman statis berbasis WordPress + page
builder**, di mana data laptop belum tersimpan sebagai record dinamis di database
(seluruh tombol "Lihat Detail" mengarah ke satu URL yang sama). Oleh karena itu, project
ini dibangun ulang dengan tetap mempertahankan stack aslinya (**PHP, MySQL, WordPress**)
namun mengubah pengelolaan data menjadi **dinamis dan ber-CRUD penuh**, dalam bentuk
plugin custom `laptopku-crud`.

# 2. Tujuan Pembuatan Aplikasi

1. Membangun sistem pengelolaan data laptop dan jurusan yang **dinamis** (tersimpan di
   database, bukan hardcode di halaman).
2. Menyediakan fitur **CRUD penuh** (Create, Read, Update, Delete) untuk data Laptop,
   Jurusan, dan Pesan Kontak, sebagai pemenuhan syarat teknis mata kuliah pemrograman
   web / UAS.
3. Memberikan pengalaman pencarian laptop yang **interaktif** (filter jurusan, budget,
   dan brand) tanpa perlu reload halaman, menggunakan REST API custom dan AJAX.
4. Menerapkan **validasi form** baik di sisi client (HTML5) maupun server (PHP) untuk
   menjaga integritas data.
5. Menghasilkan dokumentasi teknis lengkap (struktur project, arsitektur sistem, panduan
   deployment) yang siap dipresentasikan pada sidang UAS.
