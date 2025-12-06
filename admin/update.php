<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari form
    $id = $_POST['id'];
    $nim = trim($_POST['nim']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $major = trim($_POST['major']);
    $bio = trim($_POST['bio']);
    $old_photo = $_POST['old_photo'];
    
    // Validasi data tidak boleh kosong
    if(empty($nim) || empty($full_name) || empty($email) || empty($major)) {
        header('Location: index.php?error=All fields are required!');
        exit();
    }
    
    // Handle upload foto baru
    $photo_path = $old_photo;
    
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
        
        // Upload file baru
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
            // Hapus foto lama jika bukan default
            if($old_photo !== 'uploads/default.jpg' && file_exists('../' . $old_photo)) {
                unlink('../' . $old_photo);
            }
            $photo_path = 'uploads/' . $newfilename;
        }
    }
    
    // Update database menggunakan Prepared Statement
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "UPDATE students 
                  SET nim = :nim, 
                      full_name = :full_name, 
                      email = :email, 
                      major = :major, 
                      bio = :bio, 
                      photo_path = :photo_path 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        
        // Bind parameters
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':major', $major);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':photo_path', $photo_path);
        $stmt->bindParam(':id', $id);
        
        if($stmt->execute()) {
            header('Location: index.php?success=Student updated successfully!');
        } else {
            header('Location: index.php?error=Failed to update student!');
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