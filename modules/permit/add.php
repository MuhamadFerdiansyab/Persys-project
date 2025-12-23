<?php
// modules/permit/add.php
session_start();
require_once '../../config/database.php';

checkLogin();

$message = '';
$error = '';

$db = new Database();
$conn = $db->connect();

// Ambil kategori aktif
$kategori_query = "SELECT * FROM kategori_permit WHERE status = 'aktif' ORDER BY nama_kategori";
$kategori_result = $conn->query($kategori_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_permit = sanitize($_POST['judul_permit']);
    $kategori_id = intval($_POST['kategori_id']);
    $tipe_permit = sanitize($_POST['tipe_permit']);
    $status_permit = sanitize($_POST['status_permit']);
    $plant_id = $_SESSION['plant_id'];
    $user_id = $_SESSION['user_id'];
    $tanggal_permit = date('Y-m-d');
    
    // Generate nomor permit
    $nomor_permit = generateNomorPermit($conn);
    
    // Handle file upload
    $file_pdf = '';
    if (isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] == 0) {
        $allowed = ['pdf'];
        $filename = $_FILES['file_pdf']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $upload_dir = '../../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $new_filename = 'permit_' . time() . '_' . uniqid() . '.pdf';
            $file_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['file_pdf']['tmp_name'], $file_path)) {
                $file_pdf = $new_filename;
            } else {
                $error = 'Gagal mengupload file!';
            }
        } else {
            $error = 'Hanya file PDF yang diperbolehkan!';
        }
    }
    
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO permit (nomor_permit, judul_permit, kategori_id, tipe_permit, plant_id, file_pdf, status_permit, user_id, tanggal_permit) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissssis", $nomor_permit, $judul_permit, $kategori_id, $tipe_permit, $plant_id, $file_pdf, $status_permit, $user_id, $tanggal_permit);
        
        if ($stmt->execute()) {
            $message = 'Permit berhasil dibuat dengan nomor: ' . $nomor_permit;
        } else {
            $error = 'Gagal membuat permit!';
        }
        
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Permit - PERSYS</title>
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

        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                <i class="fas fa-file-alt text-purple-600 mr-2"></i>Buat Permit Baru
            </h1>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="space-y-6">
                    <!-- Info Otomatis -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 text-xl mr-3 mt-1"></i>
                            <div class="flex-1">
                                <p class="font-semibold text-blue-800 mb-2">Informasi Otomatis</p>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-blue-600">Nomor Permit:</span>
                                        <span class="font-semibold ml-2">Akan digenerate otomatis</span>
                                    </div>
                                    <div>
                                        <span class="text-blue-600">Plant ID:</span>
                                        <span class="font-semibold ml-2"><?php echo $_SESSION['plant_id']; ?></span>
                                    </div>
                                    <div>
                                        <span class="text-blue-600">Tanggal:</span>
                                        <span class="font-semibold ml-2"><?php echo date('d/m/Y'); ?></span>
                                    </div>
                                    <div>
                                        <span class="text-blue-600">Pembuat:</span>
                                        <span class="font-semibold ml-2"><?php echo $_SESSION['nama']; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-heading mr-2 text-purple-600"></i>Judul Permit *
                        </label>
                        <input type="text" name="judul_permit" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="Masukkan judul permit">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-tag mr-2 text-purple-600"></i>Kategori Permit *
                        </label>
                        <select name="kategori_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">-- Pilih Kategori --</option>
                            <?php 
                            $kategori_result->data_seek(0);
                            while($kat = $kategori_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $kat['id']; ?>">
                                    <?php echo $kat['kode_kategori']; ?> - <?php echo $kat['nama_kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-list mr-2 text-purple-600"></i>Tipe Permit *
                        </label>
                        <input type="text" name="tipe_permit" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="Contoh: Perbaikan, Pemasangan, Inspeksi">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-file-pdf mr-2 text-purple-600"></i>Upload File PDF
                        </label>
                        <input type="file" name="file_pdf" accept=".pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>Maksimal ukuran file: 10MB. Format: PDF
                        </p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-flag mr-2 text-purple-600"></i>Status Permit *
                        </label>
                        <select name="status_permit" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="draft">Draft</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <button type="submit"
                        class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-purple-800 transition shadow-lg">
                        <i class="fas fa-save mr-2"></i>Simpan Permit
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
<?php $db->close(); ?>