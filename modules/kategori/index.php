<?php
// modules/kategori/index.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA']);

$db = new Database();
$conn = $db->connect();

$query = "SELECT * FROM kategori_permit ORDER BY created_at DESC";
$result = $conn->query($query);

// Hitung statistik
$total_kategori = $result->num_rows;
$aktif = $nonaktif = 0;
mysqli_data_seek($result, 0);
while($row = $result->fetch_assoc()) {
    if($row['status'] == 'aktif') $aktif++;
    else $nonaktif++;
}
mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Permit - PERSYS</title>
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
        
        .animate-slideInLeft {
            animation: slideInLeft 0.5s ease-out;
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out;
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
        
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
        
        .shimmer {
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }
        
        .sidebar-link {
            transition: all 0.2s ease;
        }
        
        .sidebar-link:hover {
            transform: translateX(5px);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .btn-float {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-float:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
        }
        
        .btn-float:active {
            transform: translateY(0);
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
                        <p class="text-xs text-blue-100">Kategori Permit</p>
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
                    <a href="../../auth/logout.php" 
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
                    <div class="flex items-center mb-3">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                            <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-semibold text-gray-700">Share ID</p>
                            <p class="text-base font-bold text-blue-600"><?php echo $_SESSION['share_id']; ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <a href="../../index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition-colors">
                            <i class="fas fa-home text-gray-600 group-hover:text-blue-600"></i>
                        </div>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="../user/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition-colors">
                            <i class="fas fa-users text-gray-600 group-hover:text-blue-600"></i>
                        </div>
                        <span>Data User</span>
                    </a>
                    
                    <a href="index.php" 
                       class="sidebar-link flex items-center px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl font-semibold shadow-lg group">
                        <div class="h-8 w-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-tags"></i>
                        </div>
                        <span>Kategori Permit</span>
                    </a>
                    
                    <a href="../permit/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-purple-100 transition-colors">
                            <i class="fas fa-file-alt text-gray-600 group-hover:text-purple-600"></i>
                        </div>
                        <span>Permit</span>
                    </a>
                </nav>

                <!-- Quick Stats in Sidebar -->
                <div class="mt-8 p-4 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200">
                    <p class="text-xs font-semibold text-gray-600 mb-3">STATISTIK KATEGORI</p>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-circle text-green-500 mr-2 text-xs"></i>
                                Aktif
                            </span>
                            <span class="font-bold text-green-600"><?php echo $aktif; ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-circle text-gray-500 mr-2 text-xs"></i>
                                Nonaktif
                            </span>
                            <span class="font-bold text-gray-600"><?php echo $nonaktif; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                
                <!-- Page Header -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8 animate-fadeInUp">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-2">
                            Kategori Permit
                        </h1>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-tags mr-2 text-blue-500"></i>
                            Kelola kategori dan jenis perizinan
                        </p>
                    </div>
                    
                    <a href="add.php" 
                       class="btn-float shimmer inline-flex items-center justify-center bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/60 transition-all">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Kategori
                    </a>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="animate-fadeInUp bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Total Kategori</p>
                                <p class="text-3xl font-bold text-blue-600"><?php echo $total_kategori; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-tags text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="animate-fadeInUp animate-delay-100 bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Kategori Aktif</p>
                                <p class="text-3xl font-bold text-green-600"><?php echo $aktif; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="animate-fadeInUp animate-delay-200 bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Kategori Nonaktif</p>
                                <p class="text-3xl font-bold text-gray-600"><?php echo $nonaktif; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-gray-400 to-gray-500 flex items-center justify-center shadow-lg">
                                <i class="fas fa-times-circle text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fadeInUp animate-delay-300">
                    <?php 
                    $no = 0;
                    while($row = $result->fetch_assoc()): 
                        $no++;
                    ?>
                    <div class="card-hover bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 animate-scaleIn" style="animation-delay: <?php echo ($no * 0.1); ?>s;">
                        <!-- Card Header -->
                        <div class="relative bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 p-6 overflow-hidden">
                            <div class="absolute top-0 right-0 -mt-4 -mr-4 h-24 w-24 rounded-full bg-white/10 blur-2xl"></div>
                            <div class="relative z-10">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="h-12 w-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center ring-2 ring-white/30">
                                        <i class="fas fa-tag text-white text-xl"></i>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm
                                        <?php echo $row['status'] == 'aktif' ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-700'; ?>">
                                        <i class="fas <?php echo $row['status'] == 'aktif' ? 'fa-check-circle' : 'fa-times-circle'; ?> mr-1"></i>
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </div>
                                <h3 class="text-white font-bold text-2xl mb-1"><?php echo $row['kode_kategori']; ?></h3>
                                <p class="text-blue-100 text-sm font-medium"><?php echo $row['nama_kategori']; ?></p>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="p-6">
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Deskripsi</p>
                                <p class="text-gray-700 text-sm leading-relaxed line-clamp-3">
                                    <?php echo $row['deskripsi'] ? $row['deskripsi'] : '<span class="text-gray-400 italic">Tidak ada deskripsi</span>'; ?>
                                </p>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex gap-2 pt-4 border-t border-gray-100">
                                <a href="detail.php?id=<?php echo $row['id']; ?>" 
                                   class="flex-1 inline-flex items-center justify-center bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-md hover:shadow-lg hover:scale-105 active:scale-95">
                                    <i class="fas fa-eye mr-2"></i>
                                    Detail
                                </a>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                   class="flex-1 inline-flex items-center justify-center bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-md hover:shadow-lg hover:scale-105 active:scale-95">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit
                                </a>
                                <a href="toggle_status.php?id=<?php echo $row['id']; ?>" 
                                   class="inline-flex items-center justify-center bg-gradient-to-r from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-md hover:shadow-lg hover:scale-105 active:scale-95"
                                   onclick="return confirm('Ubah status kategori ini?')"
                                   title="Toggle Status">
                                    <i class="fas fa-power-off"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <!-- Empty State -->
                <?php if($total_kategori == 0): ?>
                <div class="text-center py-16 animate-fadeInUp">
                    <div class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 mb-4">
                        <i class="fas fa-tags text-4xl text-blue-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Kategori</h3>
                    <p class="text-gray-600 mb-6">Mulai dengan menambahkan kategori permit pertama Anda</p>
                    <a href="add.php" 
                       class="inline-flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Kategori
                    </a>
                </div>
                <?php endif; ?>

                <!-- Footer Info -->
                <div class="mt-8 text-center text-sm text-gray-500 animate-fadeIn">
                    <p>© <?php echo date('Y'); ?> PERSYS - Sistem Operasi Perizinan</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $db->close(); ?>