<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// Ambil semua data siswa
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM students ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll();

// Ambil data untuk edit jika ada parameter ID
$editStudent = null;
if(isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $query = "SELECT * FROM students WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $editId);
    $stmt->execute();
    $editStudent = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user-shield text-2xl"></i>
                    <h1 class="text-xl font-bold">Admin Dashboard</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span><i class="fas fa-user-circle mr-2"></i><?= $_SESSION['admin_username'] ?></span>
                    <a href="../index.php" class="hover:text-indigo-200">
                        <i class="fas fa-home mr-1"></i>Public View
                    </a>
                    <a href="../logout.php" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-8">
        
        <!-- Success/Error Messages -->
        <?php if(isset($_GET['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($_GET['success']) ?>
        </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($_GET['error']) ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Form Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-<?= $editStudent ? 'edit' : 'plus-circle' ?> mr-2"></i>
                        <?= $editStudent ? 'Edit Student' : 'Add New Student' ?>
                    </h2>

                    <form action="<?= $editStudent ? 'update.php' : 'create.php' ?>" method="POST" enctype="multipart/form-data">
                        
                        <?php if($editStudent): ?>
                        <input type="hidden" name="id" value="<?= $editStudent['id'] ?>">
                        <input type="hidden" name="old_photo" value="<?= $editStudent['photo_path'] ?>">
                        <?php endif; ?>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">NIM *</label>
                            <input type="text" name="nim" required
                                   value="<?= $editStudent['nim'] ?? '' ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                            <input type="text" name="full_name" required
                                   value="<?= $editStudent['full_name'] ?? '' ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                            <input type="email" name="email" required
                                   value="<?= $editStudent['email'] ?? '' ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Major *</label>
                            <input type="text" name="major" required
                                   value="<?= $editStudent['major'] ?? '' ?>"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Biography</label>
                            <textarea name="bio" rows="4"
                                      class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500"><?= $editStudent['bio'] ?? '' ?></textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-semibold mb-2">Photo</label>
                            <input type="file" name="photo" accept="image/*"
                                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Max 2MB, JPG/PNG only</p>
                            
                            <?php if($editStudent && $editStudent['photo_path'] !== 'uploads/default.jpg'): ?>
                            <div class="mt-2">
                                <img src="../<?= $editStudent['photo_path'] ?>" class="w-20 h-20 rounded-full object-cover">
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit" 
                                    class="flex-1 bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                                <i class="fas fa-save mr-2"></i><?= $editStudent ? 'Update' : 'Save' ?>
                            </button>
                            
                            <?php if($editStudent): ?>
                            <a href="index.php" 
                               class="flex-1 bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 transition text-center">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-users mr-2"></i>Students List
                        </h2>
                        <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-semibold">
                            <?= count($students) ?> Students
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Photo</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">NIM</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Major</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach($students as $student): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <?php if(file_exists('../' . $student['photo_path']) && $student['photo_path'] !== 'uploads/default.jpg'): ?>
                                            <img src="../<?= $student['photo_path'] ?>" class="w-12 h-12 rounded-full object-cover">
                                        <?php else: ?>
                                            <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <i class="fas fa-user text-indigo-600"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm"><?= htmlspecialchars($student['nim']) ?></td>
                                    <td class="px-4 py-3 text-sm font-semibold"><?= htmlspecialchars($student['full_name']) ?></td>
                                    <td class="px-4 py-3 text-sm"><?= htmlspecialchars($student['email']) ?></td>
                                    <td class="px-4 py-3 text-sm"><?= htmlspecialchars($student['major']) ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="?edit=<?= $student['id'] ?>" 
                                           class="text-blue-600 hover:text-blue-800 mx-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="#" 
                                           onclick="confirmDelete(<?= $student['id'] ?>, '<?= htmlspecialchars($student['full_name']) ?>')"
                                           class="text-red-600 hover:text-red-800 mx-1">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function confirmDelete(id, name) {
            if(confirm(`Are you sure you want to delete ${name}?`)) {
                window.location.href = `delete.php?id=${id}`;
            }
        }
    </script>

</body>
</html>