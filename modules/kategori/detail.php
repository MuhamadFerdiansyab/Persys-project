<?php
// modules/kategori/detail.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA']);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT * FROM kategori_permit WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kategori = $result->fetch_assoc();
$stmt->close();

if (!$kategori) {
    redirect('index.php');
}

// Hitung jumlah permit dengan kategori ini
$count_query = $conn->prepare("SELECT COUNT(*) as total FROM permit WHERE kategori_id = ?");
$count_query->bind_param("i", $id);
$count_query->execute();
$count_result = $count_query->get_result();
$permit_count = $count_result->fetch_assoc()['total'];
$count_query->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori - PERSYS</title>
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

    <div class="max-w-4xl mx-auto p-8">
        <div class="mb-6">
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 text-white">
                <h1 class="text-3xl font-bold mb-2"><?php echo $kategori['nama_kategori']; ?></h1>
                <p class="text-green-100">Kode: <?php echo $kategori['kode_kategori']; ?></p>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-600 text-sm mb-1">Total Permit</p>
                                <p class="text-2xl font-bold text-blue-800"><?php echo $permit_count; ?></p>
                            </div>
                            <div class="bg-blue-500 p-3 rounded-full">
                                <i class="fas fa-file-alt text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-600 text-sm mb-1">Status</p>
                                <span class="px-4 py-2 rounded-full text-sm font-semibold inline-block
                                    <?php echo $kategori['status'] == 'aktif' ? 'bg-green-500 text-white' : 'bg-gray-500 text-white'; ?>">
                                    <?php echo ucfirst($kategori['status']); ?>
                                </span>
                            </div>
                            <div class="bg-green-500 p-3 rounded-full">
                                <i class="fas fa-check-circle text-white text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 mb-2">
                            <i class="fas fa-info-circle text-green-600 mr-2"></i>Informasi Detail
                        </h2>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Kode Kategori</label>
                        <p class="text-gray-800"><?php echo $kategori['kode_kategori']; ?></p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Nama Kategori</label>
                        <p class="text-gray-800"><?php echo $kategori['nama_kategori']; ?></p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Deskripsi</label>
                        <p class="text-gray-800"><?php echo $kategori['deskripsi'] ? $kategori['deskripsi'] : '-'; ?></p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Tanggal Dibuat</label>
                        <p class="text-gray-800"><?php echo date('d F Y H:i', strtotime($kategori['created_at'])); ?></p>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Terakhir Diupdate</label>
                        <p class="text-gray-800"><?php echo date('d F Y H:i', strtotime($kategori['updated_at'])); ?></p>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <a href="edit.php?id=<?php echo $kategori['id']; ?>"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="index.php"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php $db->close(); ?>