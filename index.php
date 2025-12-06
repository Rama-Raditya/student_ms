<?php
require_once 'config/database.php';

// Ambil semua data siswa
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM students ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Biodata - Public Dashboard</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-graduation-cap text-3xl text-indigo-600"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Student Portal</h1>
                </div>
                <a href="admin/login.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i class="fas fa-lock mr-2"></i>Admin Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <div class="container mx-auto px-6 py-8">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-800 mb-3">Our Students</h2>
            <p class="text-gray-600">Discover talented students from various majors</p>
        </div>

        <!-- Live Search -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="relative">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search by name or major..." 
                    class="w-full px-6 py-4 rounded-full border-2 border-gray-300 focus:border-indigo-500 focus:outline-none shadow-lg"
                >
                <i class="fas fa-search absolute right-6 top-5 text-gray-400"></i>
            </div>
        </div>

        <!-- Grid Card Layout -->
        <div id="studentGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach($students as $student): ?>
            <div class="student-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2" 
                 data-name="<?= strtolower($student['full_name']) ?>" 
                 data-major="<?= strtolower($student['major']) ?>">
                
                <!-- Photo -->
                <div class="relative h-48 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                    <?php if(file_exists($student['photo_path']) && $student['photo_path'] !== 'uploads/default.jpg'): ?>
                        <img src="<?= $student['photo_path'] ?>" alt="<?= htmlspecialchars($student['full_name']) ?>" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-full bg-white flex items-center justify-center border-4 border-white shadow-lg">
                            <i class="fas fa-user text-5xl text-indigo-400"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h3 class="text-xl font-bold text-gray-800 mb-1"><?= htmlspecialchars($student['full_name']) ?></h3>
                    <p class="text-sm text-gray-500 mb-3">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        <?= htmlspecialchars($student['major']) ?>
                    </p>
                    <p class="text-xs text-gray-400 mb-4">
                        <i class="fas fa-id-card mr-1"></i>
                        NIM: <?= htmlspecialchars($student['nim']) ?>
                    </p>
                    
                    <button onclick='openModal(<?= json_encode($student) ?>)' 
                            class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-eye mr-2"></i>View Details
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="hidden text-center py-16">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <p class="text-xl text-gray-500">No students found</p>
        </div>
    </div>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal-overlay hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl transform transition-all">
            <div class="sticky top-0 bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-6 flex justify-between items-center">
                <h3 class="text-2xl font-bold">Student Details</h3>
                <button onclick="closeModal()" class="text-white hover:text-gray-200 text-2xl">&times;</button>
            </div>
            
            <div id="modalContent" class="p-6">
                <!-- Content will be injected by JavaScript -->
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>