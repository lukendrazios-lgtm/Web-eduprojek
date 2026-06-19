-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS db_eduprojex;
USE db_eduprojex;

-- 2. Buat Tabel Proyek (CRUD & TTD)
CREATE TABLE IF NOT EXISTS proyek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_nim VARCHAR(25) NOT NULL,
    project_name VARCHAR(150) NOT NULL,
    project_category VARCHAR(100) NOT NULL,
    project_cost DECIMAL(15,2) NOT NULL,
    project_date DATE NOT NULL,
    signature LONGTEXT NULL, -- Menyimpan gambar tanda tangan dalam bentuk Base64 Data URL
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Buat Tabel Lampiran (Untuk menampung Multiple Files Upload)
CREATE TABLE IF NOT EXISTS lampiran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proyek_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100) NOT NULL,
    file_size INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proyek_id) REFERENCES proyek(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;