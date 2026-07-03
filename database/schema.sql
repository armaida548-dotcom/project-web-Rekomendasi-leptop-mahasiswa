-- schema.sql
-- Catatan: WordPress TIDAK membuat tabel baru untuk Custom Post Type.
-- Data "laptop", "jurusan", dan "pesan_kontak" otomatis tersimpan
-- di tabel inti WordPress berikut (sudah dibuat otomatis saat instalasi WP):
--
--   wp_posts            -> menyimpan setiap "Laptop", "Jurusan", "Pesan Kontak" sebagai baris/post
--   wp_postmeta         -> menyimpan field custom (harga, ram, cpu, gpu, kode jurusan, dst)
--   wp_terms            -> menyimpan nama jurusan (untuk taxonomy jurusan_terkait)
--   wp_term_taxonomy    -> menghubungkan wp_terms ke taxonomy 'jurusan_terkait'
--   wp_term_relationships -> relasi many-to-many antara laptop <-> jurusan
--
-- Di bawah ini adalah representasi LOGIS struktur data (bukan tabel fisik baru)
-- agar mudah dipahami saat presentasi UAS / dijadikan diagram ERD.

-- ============================================
-- Entitas: laptop (post_type = 'laptop')
-- ============================================
-- id            -> wp_posts.ID
-- nama          -> wp_posts.post_title
-- deskripsi     -> wp_posts.post_content
-- brand         -> wp_postmeta (_laptop_brand)
-- harga         -> wp_postmeta (_laptop_harga)
-- ram           -> wp_postmeta (_laptop_ram)
-- cpu           -> wp_postmeta (_laptop_cpu)
-- gpu           -> wp_postmeta (_laptop_gpu)
-- kategori      -> wp_postmeta (_laptop_kategori)
-- gambar        -> wp_postmeta (_thumbnail_id, relasi ke wp_posts attachment)

-- ============================================
-- Entitas: jurusan (post_type = 'jurusan')
-- ============================================
-- id            -> wp_posts.ID
-- nama          -> wp_posts.post_title
-- kode          -> wp_postmeta (_jurusan_kode)
-- cpu_min       -> wp_postmeta (_jurusan_cpu_min)
-- ram_min       -> wp_postmeta (_jurusan_ram_min)

-- ============================================
-- Entitas: pesan_kontak (post_type = 'pesan_kontak')
-- ============================================
-- id            -> wp_posts.ID
-- nama          -> wp_posts.post_title
-- pesan         -> wp_posts.post_content
-- email         -> wp_postmeta (_kontak_email)

-- ============================================
-- Relasi Many-to-Many: laptop <-> jurusan
-- ============================================
-- wp_term_relationships (object_id = laptop.ID, term_taxonomy_id = jurusan_terkait.term_id)

-- Jika di kemudian hari project di-migrasi ke tabel custom murni (tanpa WordPress),
-- berikut skema setara dalam SQL native:

CREATE TABLE IF NOT EXISTS jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    kode VARCHAR(20) NOT NULL,
    cpu_min VARCHAR(150) NOT NULL,
    ram_min INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS laptop (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    harga INT UNSIGNED NOT NULL,
    ram INT UNSIGNED NOT NULL,
    cpu VARCHAR(150) NOT NULL,
    gpu VARCHAR(150),
    kategori ENUM('ringan','menengah','berat') NOT NULL,
    gambar VARCHAR(255),
    deskripsi TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS laptop_jurusan (
    laptop_id INT NOT NULL,
    jurusan_id INT NOT NULL,
    PRIMARY KEY (laptop_id, jurusan_id),
    FOREIGN KEY (laptop_id) REFERENCES laptop(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pesan_kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
