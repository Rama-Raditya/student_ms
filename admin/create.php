<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Validasi input
    $nim = trim($_POST['nim']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $major = trim($_POST['major']);
    $bio = trim($_POST['bio']);
    
    // Validasi data tidak boleh kosong
    if(empty($nim) || empty($full_name) || empty($email) || empty($major)) {
        header('Location: index.php?error=All fields are required!');
        exit();
    }
    
    // Handle upload foto
    $photo_path = 'uploads/default.jpg';
    
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['photo']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['photo']['size'];
        
        // Validasi tipe file
        if(!in_array($filetype, $allowed)) {
            header('Location: index.php?error=Only JPG, JPEG, PNG & GIF files are allowed!');
            exit();
        }
        
        // Validasi ukuran file (max 2MB)
        if($filesize > 2 * 1024 * 1024) {
            header('Location: index.php?error=File size exceeds 2MB!');
            exit();
        }
        
        // Generate nama file unik
        $newfilename = uniqid() . '_' . time() . '.' . $filetype;
        $upload_path = '../uploads/' . $newfilename;
        
        // Upload file
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
            $photo_path = 'uploads/' . $newfilename;
        }
    }
    
    // Insert ke database menggunakan Prepared Statement
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO students (nim, full_name, email, major, bio, photo_path) 
                  VALUES (:nim, :full_name, :email, :major, :bio, :photo_path)";
        
        $stmt = $db->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':major', $major);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':photo_path', $photo_path);
        
        if($stmt->execute()) {
            header('Location: index.php?success=Student added successfully!');
        } else {
            header('Location: index.php?error=Failed to add student!');
        }
        
    } catch(PDOException $e) {
        // Handle duplicate NIM error
        if($e->getCode() == 23000) {
            header('Location: index.php?error=NIM already exists!');
        } else {
            header('Location: index.php?error=Database error: ' . $e->getMessage());
        }
    }
    
} else {
    header('Location: index.php');
}
?>