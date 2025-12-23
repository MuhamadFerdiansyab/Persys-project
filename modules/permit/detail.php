<?php
// modules/permit/detail.php
session_start();
require_once '../../config/database.php';

checkLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = new Database();
$conn = $db->connect();

$query = "SELECT p.*, k.nama_kategori, k.kode_kategori, k.deskripsi as kategori_desc, 
          u.nama as nama_user, u.share_id, u.jabatan, u.bagian, u.departemen 
          FROM permit p 
          JOIN kategori_permit k ON p.kategori_id = k.id 
          JOIN users u ON p.user_id = u.id 
          WHERE p.id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$permit = $result->fetch_assoc();
$stmt->close();

if (!$permit) {
    redirect('index.php');
}

// Cek akses
if ($_SESSION['level_user'] == 'User' && $permit['user_id'] != $_SESSION['user_id']) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permit - PERSYS</title>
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

    <div class="max-w-5xl mx-auto p-8">
        <div class="mb-6">
            <a href="index.php" class="text-blue-600 hover:text-blue-800 font-semibold">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold mb-2"><?php echo $permit['judul_permit']; ?></h1>
                        <p class="text-purple-100">Nomor: <?php echo $permit['nomor_permit']; ?></p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        <?php 
                        echo $permit['status_permit'] == 'approved' ? 'bg-green-500' : 
                             ($permit['status_permit'] == 'pending' ? 'bg-yellow-500' : 
                             ($permit['status_permit'] == 'rejected' ? 'bg-red-500' : 
                             'bg-gray-500')); 
                        ?>">
                        <?php echo ucfirst($permit['status_permit']); ?>
                    </span>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg text-center">
                        <i class="fas fa-calendar text-blue-600 text-2xl mb-2"></i>
                        <p class="text-sm text-blue-600 mb-1">Tanggal Permit</p>
                        <p class="font-bold text-gray-800"><?php echo date('d/m/Y', strtotime($permit['tanggal_permit'])); ?></p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg text-center">
                        <i class="fas fa-tag text-green-600 text-2xl mb-2"></i>
                        <p class="text-sm text-green-600 mb-1">Kategori</p>
                        <p class="font-bold text-gray-800"><?php echo $permit['kode_kategori']; ?></p>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg text-center">
                        <i class="fas fa-building text-orange-600 text-2xl mb-2"></i>
                        <p class="text-sm text-orange-600 mb-1">Plant ID</p>
                        <p class="font-bold text-gray-800"><?php echo $permit['plant_id']; ?></p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-file-alt text-purple-600 mr-2"></i>Informasi Permit
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Nomor Permit</label>
                                <p class="text-gray-800 font-mono"><?php echo $permit['nomor_permit']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Tipe Permit</label>
                                <p class="text-gray-800"><?php echo $permit['tipe_permit']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Judul Permit</label>
                                <p class="text-gray-800"><?php echo $permit['judul_permit']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Kategori Detail</label>
                                <p class="text-gray-800 font-semibold"><?php echo $permit['nama_kategori']; ?> (<?php echo $permit['kode_kategori']; ?>)</p>
                                <p class="text-gray-600 text-sm mt-1"><?php echo $permit['kategori_desc']; ?></p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-user text-purple-600 mr-2"></i>Informasi Pembuat
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Nama</label>
                                <p class="text-gray-800"><?php echo $permit['nama_user']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Share ID</label>
                                <p class="text-gray-800"><?php echo $permit['share_id']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Jabatan</label>
                                <p class="text-gray-800"><?php echo $permit['jabatan']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Bagian</label>
                                <p class="text-gray-800"><?php echo $permit['bagian']; ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Departemen</label>
                                <p class="text-gray-800"><?php echo $permit['departemen']; ?></p>
                            </div>
                        </div>
                    </div>

                    <?php if ($permit['file_pdf']): ?>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-paperclip text-purple-600 mr-2"></i>Dokumen Terlampir
                        </h2>
                        <div class="bg-red-50 p-6 rounded-lg border-2 border-red-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-file-pdf text-red-600 text-4xl mr-4"></i>
                                    <div>
                                        <p class="font-semibold text-gray-800"><?php echo $permit['file_pdf']; ?></p>
                                        <p class="text-sm text-gray-600">Dokumen PDF</p>
                                    </div>
                                </div>
                                <a href="../../uploads/<?php echo $permit['file_pdf']; ?>" target="_blank"
                                   class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                                    <i class="fas fa-download mr-2"></i>Unduh
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-4">
                            <i class="fas fa-clock text-purple-600 mr-2"></i>Riwayat
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Dibuat Pada</label>
                                <p class="text-gray-800"><?php echo date('d F Y H:i', strtotime($permit['created_at'])); ?></p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Terakhir Diupdate</label>
                                <p class="text-gray-800"><?php echo date('d F Y H:i', strtotime($permit['updated_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <?php if ($permit['user_id'] == $_SESSION['user_id'] || $_SESSION['level_user'] == 'Admin'): ?>
                    <a href="edit.php?id=<?php echo $permit['id']; ?>"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <?php endif; ?>
                    <?php if ($permit['file_pdf']): ?>
                    <a href="../../uploads/<?php echo $permit['file_pdf']; ?>" target="_blank"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-file-pdf mr-2"></i>Lihat PDF
                    </a>
                    <?php endif; ?>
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