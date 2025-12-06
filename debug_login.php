<?php
/**
 * DEBUG LOGIN - File untuk mengecek masalah login
 * Letakkan di folder root, lalu akses: http://localhost/student-biodata-system/debug_login.php
 */

require_once 'config/database.php';

echo "<h1>🔍 DEBUG LOGIN SYSTEM</h1>";
echo "<hr>";

// TEST 1: Cek koneksi database
echo "<h2>TEST 1: Database Connection</h2>";
try {
    $database = new Database();
    $db = $database->getConnection();
    
    if($db) {
        echo "✅ <strong style='color:green;'>Database Connected Successfully!</strong><br>";
    } else {
        echo "❌ <strong style='color:red;'>Database Connection Failed!</strong><br>";
        die();
    }
} catch(Exception $e) {
    echo "❌ <strong style='color:red;'>Error: " . $e->getMessage() . "</strong><br>";
    die();
}

echo "<hr>";

// TEST 2: Cek apakah tabel admin_users ada
echo "<h2>TEST 2: Check Table Exists</h2>";
try {
    $query = "SHOW TABLES LIKE 'admin_users'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        echo "✅ <strong style='color:green;'>Table 'admin_users' EXISTS</strong><br>";
    } else {
        echo "❌ <strong style='color:red;'>Table 'admin_users' NOT FOUND!</strong><br>";
        echo "➡️ Jalankan script database.sql terlebih dahulu!<br>";
        die();
    }
} catch(Exception $e) {
    echo "❌ <strong style='color:red;'>Error: " . $e->getMessage() . "</strong><br>";
    die();
}

echo "<hr>";

// TEST 3: Cek data admin di database
echo "<h2>TEST 3: Check Admin Data</h2>";
try {
    $query = "SELECT * FROM admin_users WHERE username = 'admin'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $admin = $stmt->fetch();
        echo "✅ <strong style='color:green;'>Admin user found!</strong><br><br>";
        echo "<strong>Data Admin:</strong><br>";
        echo "ID: " . $admin['id'] . "<br>";
        echo "Username: " . $admin['username'] . "<br>";
        echo "Password Hash: " . $admin['password'] . "<br>";
        echo "Password Length: " . strlen($admin['password']) . " characters<br>";
    } else {
        echo "❌ <strong style='color:red;'>Admin user NOT FOUND!</strong><br>";
        echo "➡️ Insert admin user dengan query SQL!<br>";
        die();
    }
} catch(Exception $e) {
    echo "❌ <strong style='color:red;'>Error: " . $e->getMessage() . "</strong><br>";
    die();
}

echo "<hr>";

// TEST 4: Generate password hash baru
echo "<h2>TEST 4: Generate New Password Hash</h2>";
$new_password = "admin123";
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

echo "Password Plain Text: <strong>" . $new_password . "</strong><br>";
echo "New Generated Hash: <strong>" . $new_hash . "</strong><br><br>";

echo "<div style='background:#f0f0f0; padding:15px; border-radius:5px;'>";
echo "<strong>📋 Copy Query SQL Ini:</strong><br><br>";
echo "<code>UPDATE admin_users SET password = '$new_hash' WHERE username = 'admin';</code>";
echo "</div>";

echo "<hr>";

// TEST 5: Verify password dengan hash yang ada di database
echo "<h2>TEST 5: Test Password Verification</h2>";

$test_password = "admin123";
$db_hash = $admin['password'];

echo "Testing password: <strong>" . $test_password . "</strong><br>";
echo "Against hash: <strong>" . $db_hash . "</strong><br><br>";

if(password_verify($test_password, $db_hash)) {
    echo "✅ <strong style='color:green;'>PASSWORD MATCH! Login should work!</strong><br>";
} else {
    echo "❌ <strong style='color:red;'>PASSWORD DOES NOT MATCH!</strong><br>";
    echo "➡️ Hash di database salah! Update dengan query di TEST 4<br>";
}

echo "<hr>";

// TEST 6: Test dengan hash baru
echo "<h2>TEST 6: Test with NEW Hash</h2>";
if(password_verify($test_password, $new_hash)) {
    echo "✅ <strong style='color:green;'>New hash works correctly!</strong><br>";
    echo "➡️ Gunakan hash baru dari TEST 4 untuk update database<br>";
} else {
    echo "❌ <strong style='color:red;'>PHP password functions might be broken!</strong><br>";
}

echo "<hr>";
echo "<h2>✅ NEXT STEPS:</h2>";
echo "<ol>";
echo "<li>Jika TEST 5 menunjukkan ❌, copy query SQL dari TEST 4</li>";
echo "<li>Jalankan query tersebut di phpMyAdmin</li>";
echo "<li>Coba login lagi dengan username: <strong>admin</strong> dan password: <strong>admin123</strong></li>";
echo "<li>Jika sudah berhasil, hapus file debug_login.php ini</li>";
echo "</ol>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1 {
        color: #333;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
    }
    h2 {
        color: #667eea;
        margin-top: 20px;
    }
    hr {
        border: none;
        border-top: 2px solid #ddd;
        margin: 20px 0;
    }
    code {
        background: #fff;
        padding: 5px 10px;
        border-radius: 3px;
        border: 1px solid #ddd;
        display: inline-block;
        margin: 10px 0;
    }
</style>