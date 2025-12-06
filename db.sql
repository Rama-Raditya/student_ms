-- Buat database
CREATE DATABASE IF NOT EXISTS student_biodata_db;
USE student_biodata_db;

-- Tabel students
CREATE TABLE IF NOT EXISTS students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    major VARCHAR(100) NOT NULL,
    bio TEXT,
    photo_path VARCHAR(255) DEFAULT 'uploads/default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Data (5 siswa dummy)
INSERT INTO students (nim, full_name, email, major, bio, photo_path) VALUES
('2021001', 'Ahmad Fauzan', 'ahmad.fauzan@student.ac.id', 'Teknik Informatika', 'Mahasiswa aktif yang tertarik di bidang Web Development dan AI. Aktif di organisasi kampus dan sering menjuarai lomba programming.', 'uploads/default.jpg'),
('2021002', 'Siti Nurhaliza', 'siti.nurhaliza@student.ac.id', 'Sistem Informasi', 'Passionate dalam data analytics dan business intelligence. Memiliki pengalaman magang di perusahaan startup teknologi.', 'uploads/default.jpg'),
('2021003', 'Budi Santoso', 'budi.santoso@student.ac.id', 'Teknik Komputer', 'Enthusiast di bidang IoT dan Embedded Systems. Aktif dalam penelitian dan pengembangan smart home automation.', 'uploads/default.jpg'),
('2021004', 'Dewi Lestari', 'dewi.lestari@student.ac.id', 'Desain Komunikasi Visual', 'Creative designer dengan fokus pada UI/UX Design. Berpengalaman dalam membuat desain aplikasi mobile dan web.', 'uploads/default.jpg'),
('2021005', 'Rizky Pratama', 'rizky.pratama@student.ac.id', 'Teknik Informatika', 'Full-stack developer dengan pengalaman di berbagai teknologi modern. Aktif berkontribusi di open source projects.', 'uploads/default.jpg');

-- Tabel admin (untuk login sederhana)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert admin default (username: admin, password: admin123)
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');