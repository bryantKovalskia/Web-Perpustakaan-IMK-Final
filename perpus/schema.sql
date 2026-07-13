-- =====================================================
-- Database: perpustakaan_digital
-- =====================================================
CREATE DATABASE IF NOT EXISTS perpustakaan_digital;
USE perpustakaan_digital;

-- Tabel Users (Anggota & Admin jadi satu tabel dengan role)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_anggota VARCHAR(20) UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL, -- plain text sesuai permintaan
    no_telepon VARCHAR(20),
    foto VARCHAR(255) DEFAULT NULL,
    role ENUM('admin','anggota') DEFAULT 'anggota',
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
);

-- Tabel Buku
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    isbn VARCHAR(30),
    kategori_id INT,
    tahun YEAR,
    sinopsis TEXT,
    cover VARCHAR(255) DEFAULT NULL,
    stok INT DEFAULT 1,
    status ENUM('tersedia','dipinjam') DEFAULT 'tersedia',
    populer TINYINT(1) DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel Peminjaman
CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    buku_id INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    status ENUM('aktif','terlambat','selesai') DEFAULT 'aktif',
    denda INT DEFAULT 0,
    denda_dibayar TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
);

-- ================== DATA AWAL ==================
INSERT INTO kategori (nama_kategori) VALUES ('Fiksi'),('Sains'),('Sejarah'),('Biografi'),('Teknologi');

-- Admin default (password plain text: admin123)
INSERT INTO users (no_anggota, nama, email, password, no_telepon, role, status)
VALUES ('ADM001','Administrator','admin@perpus.com','admin123','081234567890','admin','aktif');

-- Anggota default (password plain text: anggota123)
INSERT INTO users (no_anggota, nama, email, password, no_telepon, role, status)
VALUES ('ANG0001','Budi Santoso','budi@mail.com','anggota123','081234567891','anggota','aktif');

-- Contoh buku
INSERT INTO buku (judul, pengarang, isbn, kategori_id, tahun, sinopsis, stok, status, populer, featured) VALUES
('Laskar Pelangi','Andrea Hirata','9789793062792',1,2005,'Kisah perjuangan anak-anak Belitung meraih pendidikan.',3,'tersedia',1,1),
('Sapiens','Yuval Noah Harari','9789602911409',3,2011,'Sejarah singkat umat manusia.',2,'tersedia',1,0),
('Cosmos','Carl Sagan','9780345539434',2,1980,'Eksplorasi alam semesta secara ilmiah.',1,'dipinjam',0,0),
('Bumi Manusia','Pramoedya Ananta Toer','9789799731213',1,1980,'Novel sejarah era kolonial Indonesia.',2,'tersedia',1,0);
