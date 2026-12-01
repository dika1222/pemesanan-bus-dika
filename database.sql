CREATE DATABASE db_pemesanan_bus;

USE db_pemesanan_bus;

CREATE TABLE pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_tiket VARCHAR(30) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    kota_asal VARCHAR(50) NOT NULL,
    kota_tujuan VARCHAR(50) NOT NULL,
    tanggal_berangkat DATE NOT NULL,
    jumlah_tiket INT NOT NULL,
    harga_tiket INT NOT NULL,
    total_pembayaran INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);