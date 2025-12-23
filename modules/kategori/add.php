<?php
// modules/kategori/add.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = sanitize($_POST['nama_kategori']);
    $kode_kategori = sanitize($_POST['kode_kategori']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $status = sanitize($_POST['status']);
    
    $db = new Database();
    $conn = $db->connect();
    
    $check = $conn->prepare("SELECT id FROM kategori_permit WHERE kode_kategori = ?");
    $check->bind_param("s", $kode_kategori);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $error = 'Kode kategori sudah digunakan!';
    } else {
        $stmt = $conn->prepare("INSERT INTO kategori_permit (nama_kategori, kode_kategori, deskripsi, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama_kategori, $kode_kategori, $deskripsi, $status);
        
        if ($stmt->execute()) {
            $message = 'Kategori berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan kategori!';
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
    <title>Tambah Kategori - PERSYS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-blue-600 to-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-white text-2xl mr-3"></i>
                    <span class="text-white text-xl font-bold">PERSYS</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto p-8">
        <div class="mb-6">
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                <i class="fas fa-tag text-green-600 mr-2"></i>Tambah Kategori Permit
            </h1>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Kategori *</label>
                        <input type="text" name="nama_kategori" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Contoh: Izin Kerja Umum">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Kode Kategori *</label>
                        <input type="text" name="kode_kategori" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Contoh: IKU">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Deskripsi kategori permit..."></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Status *</label>
                        <select name="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <button type="submit"
                        class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <a href="index.php"
                        class="bg-gray-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-600 transition">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>