-- ============================================================
-- File: database.sql
-- Project: uas_251011700378_asetbarang (SIMASET)
-- Mahasiswa: Samso Supriyatna | NIM: 251011700378
-- Kategori (digit akhir NIM = 8): Data Aset Barang
-- ============================================================

CREATE DATABASE IF NOT EXISTS uas_251011700378_asetbarang
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE uas_251011700378_asetbarang;

-- Tabel pengguna aplikasi (Login & Registrasi)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- disimpan dalam bentuk hash bcrypt
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabel data aset barang (entitas utama - CRUD)
-- id bertipe VARCHAR karena baris pertama WAJIB diisi NIM mahasiswa (251011700378)
CREATE TABLE IF NOT EXISTS aset_barang (
    id VARCHAR(20) PRIMARY KEY,
    kode_aset VARCHAR(30) NOT NULL,
    nama_aset VARCHAR(150) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
    jumlah INT NOT NULL DEFAULT 1,
    tanggal_perolehan DATE NOT NULL,
    nilai_aset DECIMAL(15,2) NOT NULL DEFAULT 0,
    foto VARCHAR(150) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- Data contoh (minimal 5 baris sesuai ketentuan soal).
-- Baris pertama (id) diisi dengan NIM mahasiswa: 251011700378
-- ---------------------------------------------------------------
INSERT INTO aset_barang
(id, kode_aset, nama_aset, kategori, lokasi, kondisi, jumlah, tanggal_perolehan, nilai_aset, foto)
VALUES
('251011700378', 'AST-001', 'Laptop Lenovo ThinkPad E14', 'Elektronik', 'Ruang IT Lt.2', 'Baik', 5, '2024-03-10', 8500000, NULL),
('AB0001', 'AST-002', 'Proyektor Epson EB-X05', 'Elektronik', 'Ruang Meeting A', 'Baik', 2, '2023-11-05', 4200000, NULL),
('AB0002', 'AST-003', 'Kursi Kantor Ergonomis', 'Furnitur', 'Ruang Staff Lt.1', 'Rusak Ringan', 15, '2022-06-20', 750000, NULL),
('AB0003', 'AST-004', 'AC Split 1 PK Daikin', 'Elektronik', 'Ruang Server', 'Baik', 3, '2023-01-15', 5200000, NULL),
('AB0004', 'AST-005', 'Printer HP LaserJet Pro', 'Elektronik', 'Ruang Admin', 'Rusak Berat', 1, '2021-09-01', 3100000, NULL);
