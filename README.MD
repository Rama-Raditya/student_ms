# 🎓 Student Biodata Management System - Complete Guide

## 📁 Struktur Folder Lengkap

```
student-biodata-system/
│
├── config/
│   └── database.php              # ✅ Konfigurasi koneksi database
│
├── uploads/                      # 📁 Folder untuk menyimpan foto siswa
│   └── .htaccess                # ✅ Keamanan folder uploads
│
├── assets/
│   ├── css/
│   │   └── style.css            # ✅ Custom styling & animations
│   └── js/
│       └── script.js            # ✅ JavaScript untuk Live Search & Modal
│
├── admin/
│   ├── index.php                # ✅ Dashboard admin (CRUD)
│   ├── create.php               # ✅ Proses tambah data siswa
│   ├── update.php               # ✅ Proses update data siswa
│   ├── delete.php               # ✅ Proses hapus data siswa
│   └── login.php                # ✅ Halaman login admin
│
├── index.php                    # ✅ Halaman publik (Grid Card View)
├── logout.php                   # ✅ Proses logout
└── database.sql                 # ✅ Script SQL & Seed Data
```

---

## 🚀 Cara Instalasi & Menjalankan

### **1. Persiapan Environment**

Pastikan sudah terinstall:
- ✅ **XAMPP / WAMP / MAMP** (Apache + MySQL + PHP)
- ✅ **PHP 7.4+** (support PDO)
- ✅ **MySQL 5.7+**

---

### **2. Setup Database**

#### **A. Buka phpMyAdmin**
- Akses: `http://localhost/phpmyadmin`

#### **B. Import Database**
1. Klik tab **"SQL"**
2. Copy paste isi file **`database.sql`** yang sudah disediakan
3. Klik **"Go"** atau **"Jalankan"**

✅ Database `student_biodata_db` akan terbuat otomatis dengan 5 data dummy siswa

---

### **3. Setup Proyek**

#### **A. Extract/Copy Folder**
```
Letakkan folder proyek di:
- XAMPP: C:/xampp/htdocs/student-biodata-system/
- WAMP: C:/wamp64/www/student-biodata-system/
- MAMP: /Applications/MAMP/htdocs/student-biodata-system/
```

#### **B. Buat Folder Uploads**
```
Buat folder: uploads/
Letakkan file .htaccess di dalamnya
Set permission: 755 (Linux/Mac) atau Full Control (Windows)
```

#### **C. Konfigurasi Database (Jika Berbeda)**
Edit file `config/database.php`:
```php
private $host = "localhost";        // Host database
private $db_name = "student_biodata_db"; // Nama database
private $username = "root";         // Username MySQL
private $password = "";             // Password MySQL (kosong default)
```

---

### **4. Jalankan Aplikasi**

#### **A. Start Server**
- Jalankan **Apache** dan **MySQL** di XAMPP/WAMP

#### **B. Akses Halaman Publik**
```
http://localhost/student-biodata-system/
```

#### **C. Login ke Admin Panel**
```
URL: http://localhost/student-biodata-system/admin/login.php

Credentials Default:
Username: admin
Password: admin123
```

---

## 🎯 Fitur-Fitur yang Sudah Diimplementasikan

### **✅ Halaman Public (index.php)**
- 🎨 **Grid Card Layout** yang modern dan responsif
- 🔍 **Live Search** - Filter siswa tanpa reload halaman
- 📱 **Responsive Design** - Mobile, Tablet, Desktop friendly
- 🎭 **Modal Detail** - Pop-up informasi lengkap siswa
- ⚡ **Smooth Animations** - Fade-in dan hover effects
- 🎨 **Gradient Backgrounds** - Desain modern dengan Tailwind

### **✅ Halaman Admin (admin/index.php)**
- 🔐 **Login System** dengan session management
- ➕ **Create** - Tambah data siswa baru dengan upload foto
- ✏️ **Update** - Edit data siswa (auto-fill form)
- 🗑️ **Delete** - Hapus data dengan konfirmasi alert
- 📊 **Data Table** - Tampilan rapi semua data siswa
- 🖼️ **Image Upload** - Validasi file & ukuran (max 2MB)
- ⚠️ **Error Handling** - Pesan sukses/error yang jelas

### **✅ Keamanan**
- 🛡️ **Prepared Statements** - Mencegah SQL Injection
- 🔒 **Password Hashing** - Menggunakan bcrypt
- 📝 **XSS Prevention** - htmlspecialchars() pada output
- 🚫 **File Upload Validation** - Cek tipe & ukuran file
- 🔐 **Session Protection** - Login required untuk admin
- 🛡️ **.htaccess** - Block akses script di folder uploads

---

## 📝 Catatan Penting

### **1. Upload Foto**
- Format: **JPG, JPEG, PNG, GIF**
- Max Size: **2 MB**
- Foto disimpan di folder: `uploads/`
- Nama file di-generate unik untuk menghindari duplicate

### **2. Default Admin Credentials**
```
Username: admin
Password: admin123
```

**⚠️ PENTING:** Ganti password default di production!

Cara generate password baru:
```php
<?php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
?>
```
Copy hasil hash, lalu update di database:
```sql
UPDATE admin_users SET password = 'hasil_hash_disini' WHERE username = 'admin';
```

### **3. Validasi Data**
- ✅ NIM harus **unique** (tidak boleh duplikat)
- ✅ Email harus format valid
- ✅ Semua field required wajib diisi
- ✅ Foto optional (gunakan default jika tidak upload)

---

## 🔧 Troubleshooting

### **Error: Connection failed**
```
✅ Cek MySQL sudah running
✅ Cek username/password di config/database.php
✅ Pastikan database sudah di-import
```

### **Error: Upload failed**
```
✅ Cek folder uploads/ ada dan writable
✅ Cek php.ini: upload_max_filesize = 2M
✅ Cek php.ini: post_max_size = 8M
```

### **Error: Session tidak tersimpan**
```
✅ Cek session_start() ada di setiap halaman admin
✅ Cek folder session PHP writable
```

### **Foto tidak muncul**
```
✅ Cek path foto di database (uploads/filename.jpg)
✅ Cek file ada di folder uploads/
✅ Cek permission folder uploads (755)
```

---

## 🎨 Customization Tips

### **Ganti Warna Theme**
Edit di `index.php` dan `admin/index.php`:
```html
<!-- Ganti dari indigo ke warna lain -->
from-indigo-500  →  from-blue-500
bg-indigo-600    →  bg-blue-600
text-indigo-600  →  text-blue-600
```

### **Tambah Field Baru**
1. Alter table di database:
```sql
ALTER TABLE students ADD phone VARCHAR(20);
```

2. Tambah input di form `admin/index.php`
3. Update `create.php` dan `update.php`

### **Ganti Logo/Branding**
Edit di navbar:
```html
<i class="fas fa-graduation-cap"></i>
<h1>Student Portal</h1>
```

---

## 📚 Teknologi yang Digunakan

- **Frontend:**
  - HTML5 (Semantic markup)
  - CSS3 (Custom animations)
  - Tailwind CSS 3.x (Utility-first framework)
  - JavaScript ES6+ (Vanilla JS)
  - Font Awesome 6.x (Icons)

- **Backend:**
  - PHP 7.4+ (Native, no framework)
  - PDO (PHP Data Objects)
  - Session Management

- **Database:**
  - MySQL 5.7+ / MariaDB
  - InnoDB Engine
  - UTF8MB4 Charset

---

## 🎓 Kesimpulan

Sistem ini sudah **production-ready** dengan fitur lengkap:
- ✅ CRUD lengkap dengan validasi
- ✅ Keamanan terjamin (Prepared Statements, XSS Protection)
- ✅ UI/UX Modern & Responsif
- ✅ Live Search tanpa reload
- ✅ Upload & manage foto
- ✅ Login system dengan session
- ✅ Error handling yang baik

**Selamat mencoba! 🚀**

---

## 📞 Support

Jika ada pertanyaan atau issue:
1. Cek kembali panduan instalasi
2. Pastikan semua file sudah di-copy dengan benar
3. Cek error log di browser console (F12)
4. Cek error log PHP di `php_error.log`

**Happy Coding! 💻✨**