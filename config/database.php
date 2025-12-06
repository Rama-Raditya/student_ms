<?php
/**
 * Database Configuration
 * Menggunakan PDO dengan Prepared Statements untuk keamanan
 */

class Database {
    private $host = "localhost";
    private $db_name = "student_biodata_db";
    private $username = "root";
    private $password = "";
    public $conn;

    // Koneksi database menggunakan PDO
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("set names utf8mb4");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>