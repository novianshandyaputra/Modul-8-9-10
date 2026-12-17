CREATE DATABASE IF NOT EXISTS praktikum_php;
USE praktikum_php;

CREATE TABLE IF NOT EXISTS perpus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    judul_buku VARCHAR(150) NOT NULL,
    tgl_pinjam DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS service_motor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemilik VARCHAR(100) NOT NULL,
    jenis_motor VARCHAR(50) NOT NULL,
    keluhan TEXT
);

CREATE TABLE IF NOT EXISTS klinik_pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pasien VARCHAR(100) NOT NULL,
    umur INT NOT NULL,
    jenis_kelamin VARCHAR(10) NOT NULL,
    poli VARCHAR(50) NOT NULL,
    keluhan TEXT,
);
