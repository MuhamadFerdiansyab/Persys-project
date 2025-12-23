<?php
// auth/login.php
session_start();

$error = '';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../config/database.php';
    
    $nama = sanitize($_POST['nama']);
    $share_id = sanitize($_POST['share_id']);
    
    if (empty($nama) || empty($share_id)) {
        $error = 'Nama dan Share ID harus diisi!';
    } else {
        try {
            $db = new Database();
            $conn = $db->connect();
            
            if (!$conn) {
                throw new Exception("Koneksi database gagal");
            }
            
            $stmt = $conn->prepare("SELECT * FROM users WHERE nama = ? AND share_id = ? AND status = 'on'");
            $stmt->bind_param("ss", $nama, $share_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['share_id'] = $user['share_id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['level_user'] = $user['level_user'];
                $_SESSION['plant_id'] = $user['plant_id'];
                $_SESSION['jabatan'] = $user['jabatan'];
                
                header("Location: ../index.php");
                exit();
            } else {
                $error = 'Nama atau Share ID tidak cocok, atau akun nonaktif!';
            }
            
            $stmt->close();
            $db->close();
        } catch (Exception $e) {
            $error = 'Koneksi database gagal. Pastikan database sudah dibuat!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -50px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.9); }
            75% { transform: translate(50px, 50px) scale(1.05); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-blob {
            animation: blob 7s ease-in-out infinite;
        }
        
        .animate-blob-slow {
            animation: blob 10s ease-in-out infinite reverse;
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1),
                        0 0 20px rgba(59, 130, 246, 0.2);
        }
    </style>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    
    <!-- Animated Background Blobs -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="animate-blob absolute -top-24 -left-24 h-96 w-96 rounded-full bg-gradient-to-br from-blue-400/30 to-indigo-400/30 blur-3xl"></div>
        <div class="animate-blob-slow absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-gradient-to-tr from-purple-400/30 to-pink-400/30 blur-3xl"></div>
        <div class="animate-blob absolute top-1/2 left-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-gradient-to-r from-cyan-400/20 to-blue-400/20 blur-3xl"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md animate-fadeInUp">
            
            <!-- Login Card -->
            <div class="glass-effect overflow-hidden rounded-3xl shadow-2xl shadow-blue-500/20 ring-1 ring-white/40">
                
                <!-- Logo & Header -->
                <div class="relative bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 px-8 py-12 text-center">
                    <!-- Floating Logo -->
                    <div class="animate-float mx-auto mb-6 inline-flex h-24 w-24 items-center justify-center rounded-2xl bg-white/20 shadow-xl shadow-black/20 ring-4 ring-white/30 backdrop-blur-sm">
                        <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    
                    <h1 class="mb-2 text-4xl font-bold tracking-tight text-white">
                        PERSYS
                    </h1>
                    <p class="text-blue-100/90">Sistem Operasi Perizinan</p>
                    
                    <!-- Decorative Wave -->
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 translate-y-px">
                        <svg class="w-full text-white" viewBox="0 0 1200 120" preserveAspectRatio="none">
                            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="p-8">
                    
                    <!-- Welcome Text -->
                    <div class="mb-6 text-center">
                        <h2 class="mb-1 text-2xl font-bold text-gray-800">Selamat Datang!</h2>
                        <p class="text-sm text-gray-600">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <!-- Error Alert -->
                    <?php if ($error): ?>
                        <div class="animate-shake mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 shadow-sm">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                                <i class="fas fa-exclamation-triangle text-sm text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-red-800"><?php echo $error; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="POST" action="" class="space-y-5">
                        
                        <!-- Nama Field -->
                        <div class="group">
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                <i class="fas fa-user mr-1 text-blue-500"></i>
                                Nama
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                    <i class="fas fa-user text-gray-400 transition-colors group-focus-within:text-blue-500"></i>
                                </div>
                                <input type="text" 
                                       name="nama" 
                                       required
                                       class="input-glow w-full rounded-xl border-2 border-gray-200 bg-white py-3 pl-11 pr-4 text-gray-800 outline-none transition-all duration-200 placeholder:text-gray-400 focus:border-blue-500 focus:bg-blue-50/30"
                                       placeholder="Masukkan nama Anda">
                            </div>
                        </div>

                        <!-- Share ID Field -->
                        <div class="group">
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                <i class="fas fa-id-card mr-1 text-blue-500"></i>
                                Share ID
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                    <i class="fas fa-key text-gray-400 transition-colors group-focus-within:text-blue-500"></i>
                                </div>
                                <input type="password" 
                                       name="share_id" 
                                       required
                                       class="input-glow w-full rounded-xl border-2 border-gray-200 bg-white py-3 pl-11 pr-4 text-gray-800 outline-none transition-all duration-200 placeholder:text-gray-400 focus:border-blue-500 focus:bg-blue-50/30"
                                       placeholder="Masukkan Share ID Anda">
                            </div>
                            <p class="mt-2 flex items-center gap-1 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                Gunakan Share ID sebagai password
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-500/50 transition-all duration-300 hover:scale-[1.02] hover:shadow-xl hover:shadow-blue-500/60 active:scale-[0.98]">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                <i class="fas fa-sign-in-alt"></i>
                                Masuk ke PERSYS
                            </span>
                            <div class="absolute inset-0 -z-0 bg-gradient-to-r from-blue-700 via-indigo-700 to-purple-700 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
                        </button>
                    </form>

                    <!-- Additional Info -->
                    <div class="mt-6 rounded-xl bg-blue-50 p-4 text-center">
                        <p class="text-xs text-gray-600">
                            <i class="fas fa-shield-alt mr-1 text-blue-500"></i>
                            Login Anda dilindungi dengan enkripsi tingkat tinggi
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <p class="text-xs text-gray-500">
                    © <?php echo date('Y'); ?> PERSYS. All rights reserved.
                </p>
                <p class="mt-1 text-xs text-gray-400">
                    Sistem Operasi Perizinan v1.0
                </p>
            </div>
        </div>
    </div>
</body>
</html>