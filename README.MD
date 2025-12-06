# 🎓 Student Biodata Management System

> **Modern & Secure CRUD Application** built with PHP Native, MySQL, and Tailwind CSS

![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Usage](#-usage)
- [Project Structure](#-project-structure)
- [Security](#-security)
- [Troubleshooting](#-troubleshooting)
- [License](#-license)

---

## 🌟 Overview

**Student Biodata Management System** adalah aplikasi web full-stack untuk mengelola data biodata mahasiswa dengan antarmuka yang modern dan responsif. Sistem ini dilengkapi dengan fitur CRUD lengkap, live search, upload foto, dan admin panel yang aman.

### Key Highlights:
- ✨ Modern UI dengan **Tailwind CSS**
- 🔒 Secure authentication dengan **session management**
- 🔍 **Live Search** tanpa reload halaman
- 📸 **Image Upload** dengan validasi
- 📱 **Fully Responsive** design
- 🛡️ **SQL Injection** protection dengan Prepared Statements
- ⚡ Smooth animations dan transitions

---

## ✨ Features

### 🌐 Public Features (Frontend)
- **Grid Card Layout** - Tampilan card yang modern untuk setiap mahasiswa
- **Live Search** - Filter mahasiswa berdasarkan nama atau jurusan secara real-time
- **Modal Detail** - Pop-up informasi lengkap mahasiswa dengan animasi smooth
- **Responsive Design** - Optimal di semua device (Mobile, Tablet, Desktop)
- **Smooth Animations** - Fade-in effects dan hover transitions

### 🔐 Admin Features (Backend)
- **Secure Login** - Session-based authentication system
- **Create Student** - Tambah data mahasiswa baru dengan form validation
- **Read/View** - Lihat semua data dalam tabel yang rapi
- **Update Student** - Edit data dengan auto-fill form
- **Delete Student** - Hapus data dengan konfirmasi alert
- **Image Upload** - Upload foto mahasiswa (max 2MB, JPG/PNG/GIF)
- **Success/Error Messages** - Feedback yang jelas untuk setiap aksi

---

## 🛠 Tech Stack

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom animations
- **Tailwind CSS 3.x** - Utility-first CSS framework
- **JavaScript ES6+** - Vanilla JS untuk interaktivitas
- **Font Awesome 6.x** - Icon library

### Backend
- **PHP 7.4+** - Server-side scripting
- **PDO** - PHP Data Objects untuk database operations
- **Sessions** - User authentication management

### Database
- **MySQL 5.7+** / MariaDB
- **InnoDB Engine**
- **UTF8MB4 Charset**

---

## 🚀 Installation

### Prerequisites

Pastikan sudah terinstall:
- ✅ **XAMPP** / WAMP / MAMP (Apache + MySQL + PHP)
- ✅ **PHP 7.4+** dengan extension PDO
- ✅ **MySQL 5.7+** atau MariaDB
- ✅ **Web Browser** modern (Chrome, Firefox, Edge)

---

### Step-by-Step Installation

#### 1️⃣ Clone atau Download Project

```bash
# Clone via Git (jika menggunakan Git)
git clone https://github.com/Rama-Raditya/student_ms.git

# Atau download ZIP dan extract
```

#### 2️⃣ Pindahkan ke Folder Web Server

```bash
# XAMPP (Windows)
C:/xampp/htdocs/student-biodata-system/

# XAMPP (Linux)
/opt/lampp/htdocs/student-biodata-system/

# WAMP
C:/wamp64/www/student-biodata-system/

# MAMP (Mac)
/Applications/MAMP/htdocs/student-biodata-system/
```

#### 3️⃣ Buat Folder Uploads

Buat folder `uploads/` di root project dan pastikan writable:

```bash
# Linux/Mac
mkdir uploads
chmod 755 uploads

# Windows
# Klik kanan folder > Properties > Security > Full Control
```

Letakkan file `.htaccess` di dalam folder `uploads/`

#### 4️⃣ Import Database

1. Buka **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Klik tab **"SQL"**
3. Copy-paste isi file **`database.sql`**
4. Klik **"Go"** atau **"Jalankan"**

✅ Database `student_biodata_db` akan terbuat dengan 5 data dummy mahasiswa

#### 5️⃣ Konfigurasi Database (Optional)

Jika menggunakan username/password MySQL berbeda, edit file `config/database.php`:

```php
private $host = "localhost";           // Host MySQL
private $db_name = "student_biodata_db"; // Nama database
private $username = "root";            // Username MySQL
private $password = "";                // Password MySQL
```

#### 6️⃣ Fix Admin Password (Penting!)

Jalankan file `quick_fix.php` untuk generate password hash yang kompatibel:

```
http://localhost/student_ms/quick_fix.php
```

Setelah sukses, **hapus file** `quick_fix.php` dan `debug_login.php` untuk keamanan.

#### 7️⃣ Start Server

1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
2. Akses aplikasi di browser:

```
http://localhost/student_ms
```

---

## 📖 Usage

### Akses Halaman Public

```
URL: http://localhost/student_ms
```

Fitur yang tersedia:
- Melihat semua data mahasiswa dalam grid card
- Search mahasiswa berdasarkan nama/jurusan
- Klik "View Details" untuk melihat biodata lengkap

### Login ke Admin Panel

```
URL: http://localhost/student_ms/admin/login.php

Default Credentials:
Username: admin
Password: admin123
```

### Mengelola Data Mahasiswa (Admin)

1. **Tambah Data Baru**
   - Isi form di sidebar kiri
   - Upload foto (optional, max 2MB)
   - Klik tombol "Save"

2. **Edit Data**
   - Klik icon ✏️ (Edit) di tabel
   - Form akan terisi otomatis dengan data lama
   - Ubah data yang diperlukan
   - Klik "Update"

3. **Hapus Data**
   - Klik icon 🗑️ (Delete) di tabel
   - Konfirmasi penghapusan
   - Data akan terhapus beserta fotonya

4. **Logout**
   - Klik tombol "Logout" di navbar

---

## 📁 Project Structure

```
student-biodata-system/
│
├── config/
│   └── database.php              # Konfigurasi koneksi database
│
├── uploads/                      # Folder untuk menyimpan foto
│   └── .htaccess                 # Security untuk folder uploads
│
├── assets/
│   ├── css/
│   │   └── style.css             # Custom CSS & animations
│   └── js/
│       └── script.js             # JavaScript interactivity
│
├── admin/
│   ├── index.php                 # Admin dashboard (CRUD)
│   ├── login.php                 # Halaman login
│   ├── create.php                # Proses tambah data
│   ├── update.php                # Proses update data
│   └── delete.php                # Proses hapus data
│
├── index.php                     # Halaman public (Grid Card)
├── logout.php                    # Proses logout
├── database.sql                  # Database schema & seed data
├── debug_login.php               # Debug tool (hapus setelah digunakan)
└── README.md                     # Dokumentasi
```

---

## 🔒 Security

### Implemented Security Features:

1. **SQL Injection Prevention**
   - Menggunakan PDO Prepared Statements untuk semua query
   - Parameter binding untuk semua input user

2. **XSS Protection**
   - `htmlspecialchars()` pada semua output data
   - Escape HTML di JavaScript dengan fungsi `escapeHtml()`

3. **Password Security**
   - Password di-hash menggunakan `password_hash()` dengan bcrypt
   - Verifikasi dengan `password_verify()`
   - Tidak ada plain text password di database

4. **Session Management**
   - Session-based authentication untuk admin
   - Redirect otomatis jika belum login
   - Session destroy pada logout

5. **File Upload Security**
   - Validasi tipe file (hanya JPG, PNG, GIF)
   - Validasi ukuran file (max 2MB)
   - Random filename untuk mencegah overwrite
   - `.htaccess` di folder uploads untuk block script execution

6. **CSRF Protection**
   - Form hanya bisa disubmit via POST method
   - Validasi HTTP method di setiap endpoint

---

## 🐛 Troubleshooting

### Problem: Connection Failed

**Solusi:**
- Pastikan MySQL sudah running di XAMPP
- Cek username/password di `config/database.php`
- Pastikan database sudah di-import

```bash
# Cek MySQL status
# Windows: XAMPP Control Panel
# Linux: sudo systemctl status mysql
```

### Problem: Invalid Password saat Login

**Solusi:**
1. Jalankan `quick_fix.php` untuk generate hash yang benar
2. Atau jalankan query manual di phpMyAdmin:

```sql
UPDATE admin_users 
SET password = '$2y$10$[hash_dari_quick_fix]' 
WHERE username = 'admin';
```

### Problem: Upload File Gagal

**Solusi:**
- Cek folder `uploads/` ada dan writable
- Cek permission folder (755 di Linux/Mac)
- Cek `php.ini`:
  ```ini
  upload_max_filesize = 2M
  post_max_size = 8M
  ```
- Restart Apache setelah edit `php.ini`

### Problem: Foto Tidak Muncul

**Solusi:**
- Cek path foto di database (`uploads/filename.jpg`)
- Cek file fisik ada di folder `uploads/`
- Cek permission folder `uploads/` (readable)

### Problem: Session Tidak Tersimpan

**Solusi:**
- Pastikan `session_start()` ada di awal setiap file admin
- Cek folder session PHP writable
- Clear browser cookies dan cache

### Problem: Live Search Tidak Berfungsi

**Solusi:**
- Buka browser console (F12) untuk cek error JavaScript
- Pastikan file `assets/js/script.js` ter-load dengan benar
- Clear browser cache

---

## 🔧 Configuration

### Mengganti Password Admin

1. Generate hash baru:
```php
<?php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
?>
```

2. Update di database:
```sql
UPDATE admin_users 
SET password = 'hasil_hash_di_atas' 
WHERE username = 'admin';
```

### Menambah Admin Baru

```sql
INSERT INTO admin_users (username, password) 
VALUES ('admin2', '$2y$10$[password_hash]');
```

### Mengubah Max Upload Size

Edit `php.ini`:
```ini
upload_max_filesize = 5M
post_max_size = 10M
```

Restart Apache setelah perubahan.

---

## 🎨 Customization

### Mengganti Warna Theme

Edit file `index.php` dan `admin/index.php`, ganti class Tailwind:

```html
<!-- Dari Indigo ke Blue -->
from-indigo-500  →  from-blue-500
bg-indigo-600    →  bg-blue-600
text-indigo-600  →  text-blue-600
```

### Menambah Field Baru

1. Alter table di database:
```sql
ALTER TABLE students ADD COLUMN phone VARCHAR(20);
```

2. Update form di `admin/index.php`
3. Update `create.php` dan `update.php`

---

## 📝 Database Schema

### Table: `students`

| Column      | Type         | Description                |
|-------------|--------------|----------------------------|
| id          | INT(11)      | Primary Key, Auto Increment|
| nim         | VARCHAR(20)  | Nomor Induk (Unique)       |
| full_name   | VARCHAR(100) | Nama Lengkap               |
| email       | VARCHAR(100) | Email Mahasiswa            |
| major       | VARCHAR(100) | Jurusan                    |
| bio         | TEXT         | Biografi/Deskripsi         |
| photo_path  | VARCHAR(255) | Path foto                  |
| created_at  | TIMESTAMP    | Waktu dibuat               |

### Table: `admin_users`

| Column      | Type         | Description                |
|-------------|--------------|----------------------------|
| id          | INT(11)      | Primary Key, Auto Increment|
| username    | VARCHAR(50)  | Username (Unique)          |
| password    | VARCHAR(255) | Password Hash (bcrypt)     |
| created_at  | TIMESTAMP    | Waktu dibuat               |

---

## 🤝 Contributing

Contributions are welcome! Jika ingin berkontribusi:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

** Name**
- @Rama-Raditya
- Email: ramaraditya4371@gmail.com

---

## 🙏 Acknowledgments

- [Tailwind CSS](https://tailwindcss.com/) - CSS Framework
- [Font Awesome](https://fontawesome.com/) - Icon Library
- [PHP](https://www.php.net/) - Server-side Language
- [MySQL](https://www.mysql.com/) - Database

---

## 📞 Support

Jika menemukan bug atau memiliki saran:
- Buka [Issues](https://github.com/Rama-Raditya/student_ms/issues)
- Email: ramaraditya4371@gmail.com

---

**⭐ Jika project ini membantu, berikan star di GitHub! ⭐**

**Happy Coding! 💻✨**
