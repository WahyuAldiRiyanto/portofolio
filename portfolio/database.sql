-- =========================================================
-- database.sql
-- Struktur database untuk Website Portofolio Pribadi
-- Cara pakai:
-- 1. Buka phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Klik tab "Import" lalu pilih file ini, ATAU
--    copy-paste seluruh isi file ini ke tab "SQL" lalu klik "Go"
-- =========================================================

-- Membuat database baru bernama portfolio_db
CREATE DATABASE IF NOT EXISTS portfolio_db;

-- Memilih database yang akan digunakan
USE portfolio_db;

-- =========================================================
-- Tabel users
-- Digunakan untuk menyimpan akun admin yang bisa login
-- ke halaman admin (CRUD portofolio)
-- =========================================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- password disimpan dalam bentuk hash (bcrypt)
    PRIMARY KEY (id),
    UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================================
-- Tabel portfolio
-- Digunakan untuk menyimpan daftar proyek yang ditampilkan
-- di halaman Portofolio
-- =========================================================
CREATE TABLE IF NOT EXISTS portfolio (
    id INT(11) NOT NULL AUTO_INCREMENT,
    judul_project VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    tanggal DATE NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================================================
-- Data awal (default)
-- =========================================================

-- Akun admin default
-- username : admin
-- password : admin123
-- (password di bawah ini sudah dalam bentuk hash bcrypt dari "admin123")
INSERT INTO users (username, password) VALUES
('admin', '$2b$12$JV0KGZsVjFqNcNqyuSVTXO3jG9c130UjB/JsO6yNhoFb/NACdokhy');

-- Beberapa contoh data proyek portofolio
INSERT INTO portfolio (judul_project, deskripsi, tanggal) VALUES
('Aplikasi Analisis Sentimen Bahasa Indonesia', 'Membangun web app berbasis Flask untuk analisis sentimen teks Bahasa Indonesia menggunakan model SVM, Logistic Regression, Random Forest, dan Naive Bayes dengan TF-IDF sebagai fitur ekstraksi.', '2025-03-10'),
('Sistem Prediksi Cuaca Wilayah Riau', 'Mengembangkan sistem prediksi cuaca berbasis FastAPI dan Machine Learning (XGBoost, Random Forest, Neural Network) yang ditampilkan melalui dashboard React dengan desain glassmorphism.', '2025-05-20'),
('Game Edukasi Gatotkaca', 'Membuat game HTML5 berbasis canvas yang mengangkat tokoh pewayangan Gatotkaca sebagai karakter utama, lengkap dengan animasi dan kontrol interaktif.', '2025-01-15');
