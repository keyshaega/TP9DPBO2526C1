CREATE DATABASE IF NOT EXISTS mvp_kandidat_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvp_kandidat_db;

DROP TABLE IF EXISTS lowongan;
DROP TABLE IF EXISTS kandidat;

CREATE TABLE kandidat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    posisi VARCHAR(100) NOT NULL,
    domisili VARCHAR(100) NOT NULL,
    skorTes INT NOT NULL CHECK (skorTes BETWEEN 0 AND 100),
    pengalamanTahun INT NOT NULL CHECK (pengalamanTahun >= 0)
);

CREATE TABLE lowongan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    namaPosisi VARCHAR(100) NOT NULL,
    departemen VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('Dibuka','Ditutup') NOT NULL DEFAULT 'Dibuka'
);

INSERT INTO kandidat (nama, posisi, domisili, skorTes, pengalamanTahun) VALUES
('Raka Pratama','Backend Developer','Bandung',92,3),
('Nadia Kusuma','Frontend Developer','Surabaya',90,2),
('Sinta Maharani','UI/UX Designer','Jakarta',88,2),
('Dimas Nugroho','Data Analyst','Yogyakarta',85,1),
('Bagas Setiawan','QA Engineer','Bandung',81,1);

INSERT INTO lowongan (namaPosisi, departemen, deskripsi, status) VALUES
('Backend Developer','Engineering','Mengembangkan dan memelihara layanan backend serta API aplikasi.','Dibuka'),
('UI/UX Designer','Product & Design','Merancang pengalaman pengguna, wireframe, dan prototype antarmuka.','Dibuka'),
('Data Analyst','Business Intelligence','Mengolah data dan menyusun insight untuk mendukung keputusan bisnis.','Ditutup');
