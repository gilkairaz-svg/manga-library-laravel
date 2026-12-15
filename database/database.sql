CREATE DATABASE IF NOT EXISTS manga_library
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE manga_library;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS manga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    genre VARCHAR(80) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    jumlah_volume INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL,
    is_sample TINYINT(1) NOT NULL DEFAULT 0,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun awal dibuat otomatis oleh setup_admin.php setelah database diimpor.
-- Data di bawah ini adalah data contoh untuk mencoba pagination.
INSERT INTO manga (judul, penulis, genre, tahun_terbit, jumlah_volume, deskripsi, gambar, is_sample) VALUES
('Demon Slayer (Data Contoh)', 'Koyoharu Gotouge', 'Action', 2016, 23, 'Data contoh untuk demonstrasi tampilan koleksi.', 'kimetsu-no-yaiba.jpg', 1),
('Death Note (Data Contoh)', 'Tsugumi Ohba', 'Mystery', 2003, 12, 'Data contoh untuk demonstrasi tampilan koleksi.', 'death-note.jpg', 1),
('Noragami (Data Contoh)', 'Adachitoka', 'Fantasy', 2010, 27, 'Data contoh untuk demonstrasi tampilan koleksi.', 'noragami.jpg', 1),
('Jujutsu Kaisen (Data Contoh)', 'Gege Akutami', 'Action', 2018, 30, 'Data contoh untuk demonstrasi tampilan koleksi.', 'jujutsu-kaisen.jpg', 1),
('Naruto (Data Contoh)', 'Masashi Kishimoto', 'Adventure', 1999, 72, 'Data contoh untuk demonstrasi tampilan koleksi.', 'naruto.webp', 1),
('One Piece (Data Contoh)', 'Eiichiro Oda', 'Adventure', 1997, 100, 'Data contoh tambahan agar pagination dapat dicoba.', 'kimetsu-no-yaiba.jpg', 1),
('Bleach (Data Contoh)', 'Tite Kubo', 'Action', 2001, 74, 'Data contoh tambahan agar pagination dapat dicoba.', 'death-note.jpg', 1);
