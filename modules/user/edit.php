<?php
// modules/user/edit.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin']);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = '';
$error = '';

$db = new Database();
$conn = $db->connect();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $jabatan = sanitize($_POST['jabatan']);
    $bagian = sanitize($_POST['bagian']);
    $departemen = sanitize($_POST['departemen']);
    $plant_id = sanitize($_POST['plant_id']);
    $level_user = sanitize($_POST['level_user']);
    $status = sanitize($_POST['status']);
    
    // Update password jika diisi
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET nama=?, password=?, jabatan=?, bagian=?, departemen=?, plant_id=?, level_user=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $nama, $password, $jabatan, $bagian, $departemen, $plant_id, $level_user, $status, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama=?, jabatan=?, bagian=?, departemen=?, plant_id=?, level_user=?, status=? WHERE id=?");
        $stmt->bind_param("sssssssi", $nama, $jabatan, $bagian, $departemen, $plant_id, $level_user, $status, $id);
    }
    
    if ($stmt->execute()) {
        $message = 'Data user berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate data user!';
    }
    $stmt->close();
}

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - PERSYS</title>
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
                <i class="fas fa-user-edit text-blue-600 mr-2"></i>Edit User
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
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Share ID</label>
                        <input type="text" value="<?php echo $user['share_id']; ?>" disabled
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap *</label>
                        <input type="text" name="nama" value="<?php echo $user['nama']; ?>" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Password Baru</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Jabatan</label>
                        <input type="text" name="jabatan" value="<?php echo $user['jabatan']; ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Bagian</label>
                        <input type="text" name="bagian" value="<?php echo $user['bagian']; ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Departemen</label>
                        <input type="text" name="departemen" value="<?php echo $user['departemen']; ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Plant ID</label>
                        <input type="text" name="plant_id" value="<?php echo $user['plant_id']; ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Level User *</label>
                        <select name="level_user" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="User" <?php echo $user['level_user'] == 'User' ? 'selected' : ''; ?>>User</option>
                            <option value="GA" <?php echo $user['level_user'] == 'GA' ? 'selected' : ''; ?>>GA</option>
                            <option value="ER" <?php echo $user['level_user'] == 'ER' ? 'selected' : ''; ?>>ER</option>
                            <option value="Admin" <?php echo $user['level_user'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Status *</label>
                        <select name="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="on" <?php echo $user['status'] == 'on' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="off" <?php echo $user['status'] == 'off' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex space-x-4">
                    <button type="submit"
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-indigo-700 transition">
                        <i class="fas fa-save mr-2"></i>Update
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