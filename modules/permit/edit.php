<?php
// modules/permit/edit.php
session_start();
require_once '../../config/database.php';

checkLogin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = '';
$error = '';

$db = new Database();
$conn = $db->connect();

// Cek kepemilikan
$check = $conn->prepare("SELECT user_id FROM permit WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$check_result = $check->get_result();
$owner = $check_result->fetch_assoc();
$check->close();

if (!$owner || ($owner['user_id'] != $_SESSION['user_id'] && $_SESSION['level_user'] != 'Admin')) {
    redirect('index.php');
}

// Ambil kategori aktif
$kategori_query = "SELECT * FROM kategori_permit WHERE status = 'aktif' ORDER BY nama_kategori";
$kategori_result = $conn->query($kategori_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_permit = sanitize($_POST['judul_permit']);
    $kategori_id = intval($_POST['kategori_id']);
    $tipe_permit = sanitize($_POST['tipe_permit']);
    $status_permit = sanitize($_POST['status_permit']);
    
    // Handle file upload jika ada
    $file_update = '';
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
                // Hapus file lama jika ada
                $old_file_query = $conn->prepare("SELECT file_pdf FROM permit WHERE id = ?");
                $old_file_query->bind_param("i", $id);
                $old_file_query->execute();
                $old_file_result = $old_file_query->get_result();
                $old_file_data = $old_file_result->fetch_assoc();
                
                if ($old_file_data['file_pdf'] && file_exists($upload_dir . $old_file_data['file_pdf'])) {
                    unlink($upload_dir . $old_file_data['file_pdf']);
                }
                
                $file_update = ", file_pdf = '$new_filename'";
                $old_file_query->close();
            }
        } else {
            $error = 'Hanya file PDF yang diperbolehkan!';
        }
    }
    
    if (empty($error)) {
        $query = "UPDATE permit SET judul_permit=?, kategori_id=?, tipe_permit=?, status_permit=? $file_update WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sissi", $judul_permit, $kategori_id, $tipe_permit, $status_permit, $id);
        
        if ($stmt->execute()) {
            $message = 'Permit berhasil diupdate!';
        } else {
            $error = 'Gagal mengupdate permit!';
        }
        $stmt->close();
    }
}

// Ambil data permit
$stmt = $conn->prepare("SELECT * FROM permit WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$permit = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Permit - PERSYS</title>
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
                <i class="fas fa-edit text-purple-600 mr-2"></i>Edit Permit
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
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 text-xl mr-3 mt-1"></i>
                            <div class="flex-1">
                                <p class="font-semibold text-blue-800 mb-2">Informasi Permit</p>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-blue-600">Nomor Permit:</span>
                                        <span class="font-semibold ml-2"><?php echo $permit['nomor_permit']; ?></span>
                                    </div>
                                    <div>
                                        <span class="text-blue-600">Tanggal:</span>
                                        <span class="font-semibold ml-2"><?php echo date('d/m/Y', strtotime($permit['tanggal_permit'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-heading mr-2 text-purple-600"></i>Judul Permit *
                        </label>
                        <input type="text" name="judul_permit" value="<?php echo $permit['judul_permit']; ?>" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-tag mr-2 text-purple-600"></i>Kategori Permit *
                        </label>
                        <select name="kategori_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <?php 
                            $kategori_result->data_seek(0);
                            while($kat = $kategori_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $kat['id']; ?>" <?php echo $permit['kategori_id'] == $kat['id'] ? 'selected' : ''; ?>>
                                    <?php echo $kat['kode_kategori']; ?> - <?php echo $kat['nama_kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-list mr-2 text-purple-600"></i>Tipe Permit *
                        </label>
                        <input type="text" name="tipe_permit" value="<?php echo $permit['tipe_permit']; ?>" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-file-pdf mr-2 text-purple-600"></i>Upload File PDF Baru (Opsional)
                        </label>
                        <?php if ($permit['file_pdf']): ?>
                        <div class="mb-2 text-sm text-gray-600">
                            File saat ini: <span class="font-semibold"><?php echo $permit['file_pdf']; ?></span>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="file_pdf" accept=".pdf"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>Kosongkan jika tidak ingin mengubah file
                        </p>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-flag mr-2 text-purple-600"></i>Status Permit *
                        </label>
                        <select name="status_permit" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="draft" <?php echo $permit['status_permit'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="pending" <?php echo $permit['status_permit'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $permit['status_permit'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="rejected" <?php echo $permit['status_permit'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <button type="submit"
                        class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-purple-800 transition shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Permit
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