<?php
// modules/permit/index.php
session_start();
require_once '../../config/database.php';

checkLogin();

$db = new Database();
$conn = $db->connect();

// Query berdasarkan level user
if ($_SESSION['level_user'] == 'User') {
    $query = "SELECT p.*, k.nama_kategori, k.kode_kategori, u.nama as nama_user 
              FROM permit p 
              JOIN kategori_permit k ON p.kategori_id = k.id 
              JOIN users u ON p.user_id = u.id 
              WHERE p.user_id = " . $_SESSION['user_id'] . " 
              ORDER BY p.created_at DESC";
} else {
    $query = "SELECT p.*, k.nama_kategori, k.kode_kategori, u.nama as nama_user 
              FROM permit p 
              JOIN kategori_permit k ON p.kategori_id = k.id 
              JOIN users u ON p.user_id = u.id 
              ORDER BY p.created_at DESC";
}

$result = $conn->query($query);

// Hitung statistik
$total_permits = $result->num_rows;
$pending = $approved = $rejected = 0;
mysqli_data_seek($result, 0);
while($row = $result->fetch_assoc()) {
    if($row['status_permit'] == 'pending') $pending++;
    if($row['status_permit'] == 'approved') $approved++;
    if($row['status_permit'] == 'rejected') $rejected++;
}
mysqli_data_seek($result, 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permit - PERSYS</title>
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
        
        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(168, 85, 247, 0.4);
            }
            50% {
                box-shadow: 0 0 30px rgba(168, 85, 247, 0.6);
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
        
        .table-row-hover {
            transition: all 0.2s ease;
        }
        
        .table-row-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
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
        
        .status-badge {
            transition: all 0.2s ease;
        }
        
        .status-badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-purple-50 to-pink-50 min-h-screen">
    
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
                        <p class="text-xs text-blue-100">Data Permit</p>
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
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA', 'ER'])): ?>
                    <a href="../user/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-blue-100 transition-colors">
                            <i class="fas fa-users text-gray-600 group-hover:text-blue-600"></i>
                        </div>
                        <span>Data User</span>
                    </a>
                    <?php endif; ?>
                    
                    <?php if (in_array($_SESSION['level_user'], ['Admin', 'GA'])): ?>
                    <a href="../kategori/index.php" 
                       class="sidebar-link flex items-center px-4 py-3 text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-xl transition-all group">
                        <div class="h-8 w-8 rounded-lg bg-gray-100 flex items-center justify-center mr-3 group-hover:bg-green-100 transition-colors">
                            <i class="fas fa-tags text-gray-600 group-hover:text-green-600"></i>
                        </div>
                        <span>Kategori Permit</span>
                    </a>
                    <?php endif; ?>
                    
                    <a href="index.php" 
                       class="sidebar-link flex items-center px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-xl font-semibold shadow-lg group">
                        <div class="h-8 w-8 rounded-lg bg-white/20 flex items-center justify-center mr-3 group-hover:bg-white/30 transition-colors">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <span>Permit</span>
                    </a>
                </nav>

                <!-- Quick Stats in Sidebar -->
                <div class="mt-8 p-4 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200">
                    <p class="text-xs font-semibold text-gray-600 mb-3">STATISTIK PERMIT</p>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-circle text-yellow-500 mr-2 text-xs"></i>
                                Pending
                            </span>
                            <span class="font-bold text-yellow-600"><?php echo $pending; ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-circle text-green-500 mr-2 text-xs"></i>
                                Approved
                            </span>
                            <span class="font-bold text-green-600"><?php echo $approved; ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">
                                <i class="fas fa-circle text-red-500 mr-2 text-xs"></i>
                                Rejected
                            </span>
                            <span class="font-bold text-red-600"><?php echo $rejected; ?></span>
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
                            Data Permit
                        </h1>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-file-alt mr-2 text-blue-500"></i>
                            Kelola perizinan dan dokumentasi kerja
                        </p>
                    </div>
                    
                    <a href="add.php" 
                       class="btn-float shimmer inline-flex items-center justify-center bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-blue-500/50 hover:shadow-xl hover:shadow-blue-500/60 transition-all">
                        <i class="fas fa-plus mr-2"></i>
                        Buat Permit
                    </a>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="animate-fadeInUp bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Total Permit</p>
                                <p class="text-3xl font-bold text-purple-600"><?php echo $total_permits; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-file-alt text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="animate-fadeInUp animate-delay-100 bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600"><?php echo $pending; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-yellow-500 to-yellow-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-clock text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="animate-fadeInUp animate-delay-200 bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Approved</p>
                                <p class="text-3xl font-bold text-green-600"><?php echo $approved; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="animate-fadeInUp animate-delay-300 bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-600 mb-1">Rejected</p>
                                <p class="text-3xl font-bold text-red-600"><?php echo $rejected; ?></p>
                            </div>
                            <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shadow-lg">
                                <i class="fas fa-times-circle text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 animate-fadeInUp animate-delay-400">
                    <!-- Table Header -->
                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-list text-blue-600"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-800">Daftar Permit</h2>
                                    <p class="text-sm text-gray-600">Semua perizinan yang terdaftar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-hashtag mr-2"></i>Nomor Permit
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-heading mr-2"></i>Judul
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-tag mr-2"></i>Kategori
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-shapes mr-2"></i>Tipe
                                    </th>
                                    <?php if ($_SESSION['level_user'] != 'User'): ?>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-user mr-2"></i>Pembuat
                                    </th>
                                    <?php endif; ?>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-industry mr-2"></i>Plant ID
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-info-circle mr-2"></i>Status
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Tanggal
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php 
                                $no = 0;
                                while($row = $result->fetch_assoc()): 
                                    $no++;
                                ?>
                                <tr class="table-row-hover animate-fadeIn" style="animation-delay: <?php echo ($no * 0.05); ?>s;">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                                <i class="fas fa-file-alt text-blue-600"></i>
                                            </div>
                                            <span class="text-sm font-semibold text-gray-900"><?php echo $row['nomor_permit']; ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 max-w-xs truncate">
                                            <?php echo $row['judul_permit']; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow-sm">
                                            <i class="fas fa-tag mr-1"></i>
                                            <?php echo $row['kode_kategori']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-gray-700 font-medium">
                                            <?php echo $row['tipe_permit']; ?>
                                        </span>
                                    </td>
                                    <?php if ($_SESSION['level_user'] != 'User'): ?>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-xs font-bold mr-2">
                                                <?php echo strtoupper(substr($row['nama_user'], 0, 1)); ?>
                                            </div>
                                            <span class="text-sm text-gray-700"><?php echo $row['nama_user']; ?></span>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-700">
                                            <i class="fas fa-industry mr-1"></i>
                                            <?php echo $row['plant_id']; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="status-badge inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm
                                            <?php 
                                            echo $row['status_permit'] == 'approved' ? 'bg-gradient-to-r from-green-500 to-emerald-500 text-white' : 
                                                 ($row['status_permit'] == 'pending' ? 'bg-gradient-to-r from-yellow-500 to-amber-500 text-white' : 
                                                 ($row['status_permit'] == 'rejected' ? 'bg-gradient-to-r from-red-500 to-rose-500 text-white' : 
                                                 'bg-gray-200 text-gray-700')); 
                                            ?>">
                                            <i class="fas <?php 
                                                echo $row['status_permit'] == 'approved' ? 'fa-check-circle' : 
                                                     ($row['status_permit'] == 'pending' ? 'fa-clock' : 
                                                     'fa-times-circle'); 
                                            ?> mr-1"></i>
                                            <?php echo ucfirst($row['status_permit']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700">
                                            <i class="fas fa-calendar-day text-blue-500 mr-1"></i>
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_permit'])); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-2">
                                            <a href="detail.php?id=<?php echo $row['id']; ?>" 
                                               class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gradient-to-r from-blue-500 to-cyan-500 text-white hover:from-blue-600 hover:to-cyan-600 transition-all shadow-md hover:shadow-lg hover:scale-110 active:scale-95"
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($row['user_id'] == $_SESSION['user_id'] || $_SESSION['level_user'] == 'Admin'): ?>
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                               class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gradient-to-r from-amber-500 to-orange-500 text-white hover:from-amber-600 hover:to-orange-600 transition-all shadow-md hover:shadow-lg hover:scale-110 active:scale-95"
                                               title="Edit Permit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
                                            <?php if ($row['file_pdf']): ?>
                                            <a href="../../uploads/<?php echo $row['file_pdf']; ?>" target="_blank"
                                               class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gradient-to-r from-green-500 to-emerald-500 text-white hover:from-green-600 hover:to-emerald-600 transition-all shadow-md hover:shadow-lg hover:scale-110 active:scale-95"
                                               title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Table Footer -->
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <p class