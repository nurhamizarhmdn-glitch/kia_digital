-- Database Monitoring KIA
CREATE DATABASE IF NOT EXISTS monitoring_kia;
USE monitoring_kia;

CREATE TABLE IF NOT EXISTS pasien_kia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ibu VARCHAR(100) NOT NULL,
    nama_anak VARCHAR(100) NOT NULL,
    tgl_lahir_anak DATE NOT NULL,
    berat_badan FLOAT NOT NULL,
    tinggi_badan FLOAT NOT NULL,
    tgl_periksa TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
