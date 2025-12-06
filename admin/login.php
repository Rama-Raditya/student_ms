<?php
session_start();
require_once '../config/database.php';

// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$debug_info = ''; // Variable untuk debug info

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if(!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        // Prepared statement untuk keamanan
        $query = "SELECT * FROM admin_users WHERE username = :username LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        // DEBUG: Tampilkan info
        $debug_info .= "Username entered: " . $username . "<br>";
        $debug_info .= "Password entered: " . $password . "<br>";
        $debug_info .= "Rows found: " . $stmt->rowCount() . "<br>";
        
        if($stmt->rowCount() > 0) {
            $admin = $stmt->fetch();
            
            // DEBUG: Tampilkan hash info
            $debug_info .= "Hash from DB: " . substr($admin['password'], 0, 20) . "...<br>";
            $debug_info .= "Hash length: " . strlen($admin['password']) . "<br>";
            
            // Verifikasi password (gunakan password_verify untuk hash)
            $verify_result = password_verify($password, $admin['password']);
            
            $debug_info .= "Verify result: " . ($verify_result ? 'TRUE' : 'FALSE') . "<br>";
            
            if($verify_result) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: index.php');
                exit();
            } else {
                $error = 'Invalid password!';
            }
        } else {
            $error = 'Username not found!';
        }
    } else {
        $error = 'Please fill all fields!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Student Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center p-4">
    
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <i class="fas fa-shield-alt text-6xl text-indigo-600 mb-4"></i>
            <h2 class="text-3xl font-bold text-gray-800">Admin Login</h2>
            <p class="text-gray-600 mt-2">Enter your credentials to continue</p>
        </div>

        <?php if($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i><?= $error ?>
        </div>
        <?php endif; ?>

        <?php if($debug_info && $error): ?>
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-4 text-xs">
            <strong>🔍 DEBUG INFO:</strong><br>
            <?= $debug_info ?>
            <br>
            <strong>➡️ Jalankan file debug_login.php untuk solusi!</strong>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input type="text" name="username" required value="admin"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input type="password" name="password" required value="admin123"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
            </div>

            <button type="submit" 
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                <i class="fas fa-sign-in-alt mr-2"></i>Login
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="../index.php" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>

        <div class="mt-6 text-center">
            <a href="../debug_login.php" class="text-sm text-gray-600 hover:text-gray-800">
                <i class="fas fa-bug mr-2"></i>Having trouble? Run Debug Tool
            </a>
        </div>

        <div class="mt-8 p-4 bg-gray-100 rounded-lg">
            <p class="text-sm text-gray-600 text-center">
                <strong>Default Credentials:</strong><br>
                Username: admin<br>
                Password: admin123
            </p>
        </div>
    </div>

</body>
</html>