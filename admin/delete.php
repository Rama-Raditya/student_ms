<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Ambil data foto untuk dihapus
        $query = "SELECT photo_path FROM students WHERE id = :id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $student = $stmt->fetch();
            
            // Hapus data dari database
            $deleteQuery = "DELETE FROM students WHERE id = :id";
            $deleteStmt = $db->prepare($deleteQuery);
            $deleteStmt->bindParam(':id', $id);
            
            if($deleteStmt->execute()) {
                // Hapus foto jika bukan default
                if($student['photo_path'] !== 'uploads/default.jpg' && file_exists('../' . $student['photo_path'])) {
                    unlink('../' . $student['photo_path']);
                }
                
                header('Location: index.php?success=Student deleted successfully!');
            } else {
                header('Location: index.php?error=Failed to delete student!');
            }
        } else {
            header('Location: index.php?error=Student not found!');
        }
        
    } catch(PDOException $e) {
        header('Location: index.php?error=Database error: ' . $e->getMessage());
    }
    
} else {
    header('Location: index.php');
}
?>