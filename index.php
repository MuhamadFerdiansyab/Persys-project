<?php
// index.php
session_start();
require_once 'config/database.php';

checkLogin();

$db = new Database();
$conn = $db->connect();

// Hitung statistik
$total_users = $conn->query("SELECT COUNT(*) as total FROM users WHERE status='on'")->fetch_assoc()['total'];
$total_kategori = $conn->query("SELECT COUNT(*) as total FROM kategori_permit WHERE status='aktif'")->fetch_assoc()['total'];
$total_permit = $conn->query("SELECT COUNT(*) as total FROM permit")->fetch_assoc()['total'];
$my_permit = $conn->query("SELECT COUNT(*) as total FROM permit WHERE user_id=" . $_SESSION['user_id'])->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse-subtle {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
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
        
        .animate-slideInLeft {
            animation: slideInLeft 0.5s ease-out;
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-scaleIn {
            animation: scaleIn 0.4s ease-out;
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
        
        .animate-delay-400 {
            animation-delay: 0.4s;
            animation-fill-mode: both;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
        
        .sidebar-link {
            transition: all 0.2s ease;
        }
        
        .sidebar-link:hover {
            transform: translateX(5px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen">
    
    <!-- Navbar -->
    <nav class="gradient-animate bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl sticky top-0 z-50">
        <div class="max-w-full px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-4 animate-slideInLeft">
                    <div class="flex items-center justify-center h-10 w-10 rounded-lg bg-white/20 backdrop-blur-sm ring-2 ring-white/30">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-white text-xl font-bold tracking-tight">PERSYS</span>
                        <p class="text-xs text-blue-100">Sistem Perizinan</p>
                    </div>
                </div>
                
                <!-- User Info & Logout -->
                <div class="flex items-center space-x-3 animate-slideInLeft animate-delay-200">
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
                    <a href="auth/logout.php" 
                       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200 hover:scale-105 active:scale-95 shadow-lg hover:shadow-xl flex items-center space-x-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-72 bg-white shadow-2xl min-h-screen animate-slideInLeft">
            <div class="p-6">
                <!-- User Profile Card -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 p-5 rounded-2xl mb-6 border border-blue-200 shadow-sm">
                    <div class="flex items-center mb-4">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-semibold text-gray-700">Share ID</p>
                            <p class="text-lg font-bold text-blue-600"><?php echo $_SESSION['share_id']; ?></p>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-blue-200">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-building mr-1 text-blue-500"></i>
                                Plant ID
                            </span>
                            <span class="font-semibold text-gray-800"><?php echo $_SESSION['plant_id']; ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <a href="index.php" 
                       class="sidebar-link flex items-center px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl font-semibold shadow-lg group">
                        <div class="h-8 w-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-home"></i>
                        </div>
                        <span>Dashboard</span>
                    </a>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <a href="modules/user/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition-colors">
                            <i class="fas fa-users text-gray-600 group-hover:text-blue-600"></i>
                        </div>
                        <span>Data User</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <a href="modules/kategori/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-green-100 transition-colors">
                            <i class="fas fa-tags text-gray-600 group-hover:text-green-600"></i>
                        </div>
                        <span>Kategori Permit</span>
                    </a>
                    <?php endif; ?>
                    
                    <a href="modules/permit/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-purple-100 transition-colors">
                            <i class="fas fa-file-alt text-gray-600 group-hover:text-purple-600"></i>
                        </div>
                        <span>Permit</span>
                    </a>
                </nav>

                <!-- Quick Stats in Sidebar -->
                <div class="mt-8 p-4 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200">
                    <p class="text-xs font-semibold text-gray-600 mb-3">STATISTIK CEPAT</p>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-file-alt text-purple-500 mr-2"></i>
                                Total Permit
                            </span>
                            <span class="font-bold text-purple-600"><?php echo $total_permit; ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-clipboard-list text-orange-500 mr-2"></i>
                                Permit Saya
                            </span>
                            <span class="font-bold text-orange-600"><?php echo $my_permit; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8 animate-fadeInUp">
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-2">
                        Dashboard
                    </h1>
                    <p class="text-gray-600 flex items-center">
                        <i class="fas fa-home mr-2 text-blue-500"></i>
                        Selamat datang di Sistem Operasi Perizinan
                    </p>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <div class="card-hover animate-fadeInUp bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 h-24 w-24 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-4">
                                <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                                <div class="text-right">
                                    <p class="text-blue-100 text-xs font-medium">TOTAL</p>
                                </div>
                            </div>
                            <p class="text-4xl font-bold mb-1"><?php echo $total_users; ?></p>
                            <p class="text-blue-100 text-sm font-medium">Total User Aktif</p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <div class="card-hover animate-fadeInUp animate-delay-100 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 h-24 w-24 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-4">
                                <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <i class="fas fa-tags text-2xl"></i>
                                </div>
                                <div class="text-right">
                                    <p class="text-green-100 text-xs font-medium">KATEGORI</p>
                                </div>
                            </div>
                            <p class="text-4xl font-bold mb-1"><?php echo $total_kategori; ?></p>
                            <p class="text-green-100 text-sm font-medium">Total Kategori</p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="card-hover animate-fadeInUp animate-delay-200 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 h-24 w-24 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-4">
                                <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <i class="fas fa-file-alt text-2xl"></i>
                                </div>
                                <div class="text-right">
                                    <p class="text-purple-100 text-xs font-medium">DOKUMEN</p>
                                </div>
                            </div>
                            <p class="text-4xl font-bold mb-1"><?php echo $total_permit; ?></p>
                            <p class="text-purple-100 text-sm font-medium">Total Permit</p>
                        </div>
                    </div>

                    <div class="card-hover animate-fadeInUp animate-delay-300 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 h-24 w-24 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-4">
                                <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                    <i class="fas fa-clipboard-list text-2xl"></i>
                                </div>
                                <div class="text-right">
                                    <p class="text-orange-100 text-xs font-medium">PERSONAL</p>
                                </div>
                            </div>
                            <p class="text-4xl font-bold mb-1"><?php echo $my_permit; ?></p>
                            <p class="text-orange-100 text-sm font-medium">Permit Saya</p>
                        </div>
                    </div>
                </div>

                <!-- User Information Card -->
                <div class="animate-fadeInUp animate-delay-400">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                        <!-- Card Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-6 text-white">
                            <div class="flex items-center">
                                <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center mr-4">
                                    <i class="fas fa-user-circle text-2xl"></i>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-bold">Informasi Pengguna</h2>
                                    <p class="text-blue-100 text-sm">Detail profil dan akses sistem</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="p-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-5">
                                    <div class="group">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex items-center mb-2">
                                            <i class="fas fa-id-card text-blue-500 mr-2"></i>
                                            Share ID
                                        </label>
                                        <p class="text-lg font-bold text-gray-800 bg-blue-50 px-4 py-3 rounded-lg group-hover:bg-blue-100 transition-colors">
                                            <?php echo $_SESSION['share_id']; ?>
                                        </p>
                                    </div>
                                    <div class="group">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex items-center mb-2">
                                            <i class="fas fa-user text-indigo-500 mr-2"></i>
                                            Nama Lengkap
                                        </label>
                                        <p class="text-lg font-bold text-gray-800 bg-indigo-50 px-4 py-3 rounded-lg group-hover:bg-indigo-100 transition-colors">
                                            <?php echo $_SESSION['nama']; ?>
                                        </p>
                                    </div>
                                    <div class="group">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex items-center mb-2">
                                            <i class="fas fa-briefcase text-purple-500 mr-2"></i>
                                            Jabatan
                                        </label>
                                        <p class="text-lg font-bold text-gray-800 bg-purple-50 px-4 py-3 rounded-lg group-hover:bg-purple-100 transition-colors">
                                            <?php echo $_SESSION['jabatan']; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="space-y-5">
                                    <div class="group">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex items-center mb-2">
                                            <i class="fas fa-building text-green-500 mr-2"></i>
                                            Plant ID
                                        </label>
                                        <p class="text-lg font-bold text-gray-800 bg-green-50 px-4 py-3 rounded-lg group-hover:bg-green-100 transition-colors">
                                            <?php echo $_SESSION['plant_id']; ?>
                                        </p>
                                    </div>
                                    <div class="group">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide flex items-center mb-2">
                                            <i class="fas fa-user-tag text-orange-500 mr-2"></i>
                                            Level User
                                        </label>
                                        <div class="bg-orange-50 px-4 py-3 rounded-lg group-hover:bg-orange-100 transition-colors">
                                            <span class="inline-flex items-center bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg">
                                                <i class="fas fa-shield-alt mr-2"></i>
                                                <?php echo $_SESSION['level_user']; ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Quick Actions -->
                                    <div class="pt-4">
                                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3 block">
                                            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                                            Aksi Cepat
                                        </label>
                                        <div class="space-y-2">
                                            <a href="modules/permit/index.php" 
                                               class="flex items-center justify-between bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 px-4 py-3 rounded-lg transition-all group">
                                                <span class="text-sm font-semibold text-gray-700">
                                                    <i class="fas fa-file-alt text-blue-500 mr-2"></i>
                                                    Kelola Permit
                                                </span>
                                                <i class="fas fa-arrow-right text-gray-400 group-hover:text-blue-500 transition-colors"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="mt-8 text-center text-sm text-gray-500 animate-fadeInUp">
                    <p>© <?php echo date('Y'); ?> PERSYS - Sistem Operasi Perizinan v1.0</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $db->close(); ?>  