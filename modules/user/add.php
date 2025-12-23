<?php
// modules/user/add.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $share_id = sanitize($_POST['share_id']);
    $nama = sanitize($_POST['nama']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jabatan = sanitize($_POST['jabatan']);
    $bagian = sanitize($_POST['bagian']);
    $departemen = sanitize($_POST['departemen']);
    $plant_id = sanitize($_POST['plant_id']);
    $level_user = sanitize($_POST['level_user']);
    $status = sanitize($_POST['status']);
    
    $db = new Database();
    $conn = $db->connect();
    
    // Cek share_id duplikat
    $check = $conn->prepare("SELECT id FROM users WHERE share_id = ?");
    $check->bind_param("s", $share_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $error = 'Share ID sudah digunakan!';
    } else {
        $stmt = $conn->prepare("INSERT INTO users (share_id, nama, password, jabatan, bagian, departemen, plant_id, level_user, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $share_id, $nama, $password, $jabatan, $bagian, $departemen, $plant_id, $level_user, $status);
        
        if ($stmt->execute()) {
            $message = 'User berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan user!';
        }
        
        $stmt->close();
    }
    
    $check->close();
    $db->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }
        
        @keyframes gradient-shift {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .animate-slideInDown {
            animation: slideInDown 0.5s ease-out;
        }
        
        .animate-slideInLeft {
            animation: slideInLeft 0.5s ease-out;
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out;
        }
        
        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }
        
        .animate-delay-100 {
            animation-delay: 0.1s;
            animation-fill-mode: both;
        }
        
        .animate-delay-200 {
            animation-delay: 0.2s;
            animation-fill-mode: both;
        }
        
        .animate-delay-300 {
            animation-delay: 0.3s;
            animation-fill-mode: both;
        }
        
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
        
        .shimmer {
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }
        
        .input-field {
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen">
    
    <!-- Navbar -->
    <nav class="gradient-animate bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl sticky top-0 z-50 animate-slideInDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-4">
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white/20 backdrop-blur-sm ring-2 ring-white/30">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-white text-xl font-bold tracking-tight">PERSYS</span>
                        <p class="text-xs text-blue-100">Tambah User</p>
                    </div>
                </div>
                
                <!-- User Info -->
                <div class="flex items-center space-x-3">
                    <div class="hidden md:block text-right">
                        <p class="text-white font-semibold text-sm"><?php echo $_SESSION['nama']; ?></p>
                        <p class="text-blue-100 text-xs">
                            <i class="fas fa-user-tag mr-1"></i>
                            <?php echo $_SESSION['level_user']; ?>
                        </p>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center ring-2 ring-white/30">
                        <i class="fas fa-user text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto p-8">
        
        <!-- Back Button -->
        <div class="mb-6 animate-fadeInUp">
            <a href="index.php" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold bg-white px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-all hover:scale-105">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Data User
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 animate-fadeInUp animate-delay-100">
            
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 p-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-4 -mr-4 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>
                <div class="relative z-10 flex items-center">
                    <div class="h-14 w-14 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center mr-4 ring-2 ring-white/30">
                        <i class="fas fa-user-plus text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold mb-1">Tambah User Baru</h1>
                        <p class="text-blue-100">Lengkapi formulir untuk menambahkan user baru</p>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="p-8">
                <?php if ($message): ?>
                    <div class="animate-fadeIn mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-gradient-to-r from-green-50 to-emerald-50 p-4 shadow-sm">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-green-100">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-green-800"><?php echo $message; ?></p>
                            <a href="index.php" class="text-xs text-green-600 hover:text-green-800 font-medium mt-1 inline-block">
                                Lihat daftar user →
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="animate-shake mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-gradient-to-r from-red-50 to-rose-50 p-4 shadow-sm">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-red-800"><?php echo $error; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="" class="space-y-6">
                    
                    <!-- Info Box -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
                        <div class="h-8 w-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-blue-900 mb-1">Informasi</p>
                            <p class="text-xs text-blue-700">Field dengan tanda (*) wajib diisi. Share ID harus unik dan akan digunakan untuk login.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Share ID -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-id-card text-blue-500 mr-2"></i>
                                Share ID
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="share_id" 
                                       required
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all"
                                       placeholder="Masukkan Share ID">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-hashtag text-gray-400 group-focus-within:text-blue-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-user text-indigo-500 mr-2"></i>
                                Nama Lengkap
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="nama" 
                                       required
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all"
                                       placeholder="Masukkan nama lengkap">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-user text-gray-400 group-focus-within:text-indigo-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-key text-purple-500 mr-2"></i>
                                Password
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       required
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all"
                                       placeholder="Masukkan password">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 group-focus-within:text-purple-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Jabatan -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-briefcase text-green-500 mr-2"></i>
                                Jabatan
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="jabatan"
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all"
                                       placeholder="Masukkan jabatan">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-briefcase text-gray-400 group-focus-within:text-green-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-layer-group text-orange-500 mr-2"></i>
                                Bagian
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="bagian"
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-orange-500 focus:ring-4 focus:ring-orange-100 transition-all"
                                       placeholder="Masukkan bagian">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-layer-group text-gray-400 group-focus-within:text-orange-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Departemen -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-building text-cyan-500 mr-2"></i>
                                Departemen
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="departemen"
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100 transition-all"
                                       placeholder="Masukkan departemen">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-building text-gray-400 group-focus-within:text-cyan-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Plant ID -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-industry text-teal-500 mr-2"></i>
                                Plant ID
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="plant_id"
                                       class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all"
                                       placeholder="Masukkan Plant ID">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-industry text-gray-400 group-focus-within:text-teal-500 transition-colors"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Level User -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-user-tag text-pink-500 mr-2"></i>
                                Level User
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <select name="level_user" 
                                        required
                                        class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-pink-500 focus:ring-4 focus:ring-pink-100 transition-all appearance-none">
                                    <option value="">Pilih Level User</option>
                                    <option value="User">User</option>
                                    <option value="GA">GA</option>
                                    <option value="ER">ER</option>
                                    <option value="Admin">Admin</option>
                                </select>
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-shield-alt text-gray-400 group-focus-within:text-pink-500 transition-colors"></i>
                                </div>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="group">
                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-toggle-on text-emerald-500 mr-2"></i>
                                Status
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <select name="status" 
                                        required
                                        class="input-field w-full px-4 py-3 pl-11 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 transition-all appearance-none">
                                    <option value="">Pilih Status</option>
                                    <option value="on">Aktif</option>
                                    <option value="off">Nonaktif</option>
                                </select>
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <i class="fas fa-power-off text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                                </div>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-6 border-t border-gray-200 flex flex-col sm:flex-row gap-4">
                        <button type="submit"
                                class="flex-1 shimmer inline-flex items-center justify-center bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white px-6 py-3.5 rounded-xl font-bold shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/60 transition-all hover:scale-105 active:scale-95">
                            <i class="fas fa-save mr-2"></i>
                            Simpan User
                        </button>
                        <a href="index.php"
                           class="flex-1 inline-flex items-center justify-center bg-gradient-to-r from-gray-500 to-gray-600 text-white px-6 py-3.5 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all hover:scale-105 active:scale-95">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-sm text-gray-500 animate-fadeIn">
            <p>© <?php echo date('Y'); ?> PERSYS - Sistem Operasi Perizinan</p>
        </div>
    </div>
</body>
</html>