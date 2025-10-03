CREATE DATABASE db_tugas_form;
USE db_tugas_form;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    deskripsi TEXT,
    kategori VARCHAR(50),
    status ENUM('aktif','tidak'),
    promo VARCHAR(255)
);
