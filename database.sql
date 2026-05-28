CREATE DATABASE IF NOT EXISTS korektor_db;
USE korektor_db;

-- Tabel Instansi (Sekolah)
CREATE TABLE IF NOT EXISTS instansi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sekolah VARCHAR(255) NOT NULL,
    npsn VARCHAR(20),
    nss VARCHAR(20),
    alamat TEXT,
    desa_kelurahan VARCHAR(100),
    kecamatan VARCHAR(100),
    kabupaten_kota VARCHAR(100),
    provinsi VARCHAR(100),
    kode_pos VARCHAR(10),
    telepon VARCHAR(20),
    email VARCHAR(100),
    website VARCHAR(100),
    logo VARCHAR(255),
    kepala_sekolah VARCHAR(100),
    nip_kepala_sekolah VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Jadwal Ujian
CREATE TABLE IF NOT EXISTS jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mapel VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    ruang VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    mapel VARCHAR(100) DEFAULT NULL
);

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nisn VARCHAR(20) DEFAULT NULL,
    nis VARCHAR(20) DEFAULT NULL,
    no_ujian VARCHAR(50) NOT NULL UNIQUE,
    kelas VARCHAR(50) NOT NULL,
    agama VARCHAR(50) DEFAULT NULL
);

-- Tabel nilai
CREATE TABLE IF NOT EXISTS nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_ujian VARCHAR(50) NOT NULL,
    benar INT DEFAULT 0,
    salah INT DEFAULT 0,
    nilai_akhir DECIMAL(5, 2) DEFAULT 0.00,
    mapel VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (no_ujian) REFERENCES siswa(no_ujian) ON DELETE CASCADE
);

-- Default users (password: password123)
INSERT INTO users (nama, username, password, role) VALUES 
('Administrator', 'admin', '$2y$10$r4owvSy3az9X49OFj8XsjOVV5YgWNxxuJ8FzIjNManJezqY/nG2gK', 'admin'),
('Guru Mapel', 'guru', '$2y$10$r4owvSy3az9X49OFj8XsjOVV5YgWNxxuJ8FzIjNManJezqY/nG2gK', 'guru');
