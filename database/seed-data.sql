-- seed-data.sql
-- Data dummy untuk demo saat presentasi UAS.
-- Berlaku untuk skema SQL native (lihat schema.sql).
-- Jika dipakai lewat WordPress, isi data yang sama lewat wp-admin (Tambah Laptop / Tambah Jurusan).

INSERT INTO jurusan (nama, kode, cpu_min, ram_min) VALUES
('Informatika',        'JUR-01', 'Intel Core i5 Gen 10 / AMD Ryzen 5', 8),
('Sistem Informasi',   'JUR-02', 'Intel Core i5 Gen 10',               8),
('Teknik Sipil',       'JUR-03', 'Intel Core i5 Gen 10',               8),
('Arsitektur',         'JUR-04', 'Intel Core i7 Gen 11',               16),
('Desain Grafis',      'JUR-05', 'Intel Core i7 Gen 11 / AMD Ryzen 7', 16),
('Data Science',       'JUR-06', 'Intel Core i7 Gen 12',               16);

INSERT INTO laptop (nama, brand, harga, ram, cpu, gpu, kategori, gambar, deskripsi) VALUES
('Asus Vivobook 14',      'Asus',   7500000,  8,  'Intel Core i5-1135G7', 'Intel Iris Xe',        'ringan',   'vivobook14.jpg',  'Laptop ringan untuk kebutuhan office dan browsing.'),
('Lenovo IdeaPad Slim 5', 'Lenovo', 9800000,  16, 'AMD Ryzen 5 5500U',    'AMD Radeon Graphics',  'menengah', 'ideapad5.jpg',     'Cocok untuk programming dan multitasking ringan.'),
('Asus ROG Strix G15',    'Asus',   18500000, 16, 'AMD Ryzen 7 5800H',    'NVIDIA RTX 3060',      'berat',    'rogstrixg15.jpg',  'Untuk rendering, gaming, dan desain berat.'),
('HP Pavilion 14',        'HP',     8900000,  8,  'Intel Core i5-1235U',  'Intel Iris Xe',        'ringan',   'pavilion14.jpg',   'Desain tipis, cocok untuk mahasiswa non-teknik.'),
('MacBook Air M1',        'Apple',  13500000, 8,  'Apple M1',             'Apple 7-core GPU',     'menengah', 'macbookairm1.jpg', 'Baterai tahan lama, cocok untuk desain & coding ringan.'),
('Acer Predator Helios',  'Acer',   21000000, 32, 'Intel Core i7-12700H', 'NVIDIA RTX 3070',      'berat',    'predatorhelios.jpg','Performa tinggi untuk data science dan 3D rendering.');

-- Relasi laptop <-> jurusan (many-to-many)
INSERT INTO laptop_jurusan (laptop_id, jurusan_id) VALUES
(1, 2), (1, 3),          -- Vivobook 14      -> Sistem Informasi, Teknik Sipil
(2, 1), (2, 2),          -- IdeaPad Slim 5   -> Informatika, Sistem Informasi
(3, 1), (3, 6),          -- ROG Strix G15    -> Informatika, Data Science
(4, 2), (4, 3),          -- Pavilion 14      -> Sistem Informasi, Teknik Sipil
(5, 4), (5, 5),          -- MacBook Air M1   -> Arsitektur, Desain Grafis
(6, 6), (6, 1);          -- Predator Helios  -> Data Science, Informatika
