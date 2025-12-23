<?php
// setup.php - Initialize database and seed demo data
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

function out($msg) {
	echo '<li class="mb-1">' . $msg . '</li>';
}

$steps = [];

// 1) Connect to MySQL server (without DB) and ensure database exists
$server = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($server->connect_error) {
	$fatal = 'Gagal konek ke MySQL: ' . $server->connect_error . '<br>Periksa user/password MySQL di config/database.php';
	$steps[] = ['type' => 'error', 'text' => $fatal];
} else {
	$server->set_charset('utf8mb4');
	if ($server->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;")) {
		$steps[] = ['type' => 'ok', 'text' => 'Database `' . DB_NAME . '` siap.'];
	} else {
		$steps[] = ['type' => 'error', 'text' => 'Gagal membuat database: ' . $server->error];
	}
}
@$server->close();

// 2) Connect to target database
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
	$steps[] = ['type' => 'error', 'text' => 'Gagal konek ke database `' . DB_NAME . '`: ' . $conn->connect_error];
} else {
	$conn->set_charset('utf8mb4');

	// 3) Create tables if missing
	$createUsers = "
		CREATE TABLE IF NOT EXISTS `users` (
		  `id` INT AUTO_INCREMENT PRIMARY KEY,
		  `share_id` VARCHAR(50) NOT NULL UNIQUE,
		  `nama` VARCHAR(100) NOT NULL,
		  `password` VARCHAR(255) NOT NULL,
		  `jabatan` VARCHAR(100) DEFAULT NULL,
		  `bagian` VARCHAR(100) DEFAULT NULL,
		  `departemen` VARCHAR(100) DEFAULT NULL,
		  `plant_id` VARCHAR(50) DEFAULT NULL,
		  `level_user` ENUM('User','GA','ER','Admin') NOT NULL DEFAULT 'User',
		  `status` ENUM('on','off') NOT NULL DEFAULT 'on',
		  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
		  INDEX `idx_nama` (`nama`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
	";

	$createKategori = "
		CREATE TABLE IF NOT EXISTS `kategori_permit` (
		  `id` INT AUTO_INCREMENT PRIMARY KEY,
		  `nama_kategori` VARCHAR(100) NOT NULL,
		  `kode_kategori` VARCHAR(20) NOT NULL UNIQUE,
		  `deskripsi` TEXT,
		  `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
		  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
	";

	$createPermit = "
		CREATE TABLE IF NOT EXISTS `permit` (
		  `id` INT AUTO_INCREMENT PRIMARY KEY,
		  `nomor_permit` VARCHAR(50) NOT NULL UNIQUE,
		  `judul_permit` VARCHAR(255) NOT NULL,
		  `kategori_id` INT NOT NULL,
		  `tipe_permit` VARCHAR(100) NOT NULL,
		  `plant_id` VARCHAR(50) NOT NULL,
		  `file_pdf` VARCHAR(255) DEFAULT NULL,
		  `status_permit` ENUM('draft','pending','approved','rejected') NOT NULL DEFAULT 'draft',
		  `user_id` INT NOT NULL,
		  `tanggal_permit` DATE NOT NULL,
		  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
		  CONSTRAINT `fk_permit_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_permit`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
		  CONSTRAINT `fk_permit_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
	";

	if ($conn->query($createUsers)) {
		$steps[] = ['type' => 'ok', 'text' => 'Tabel `users` siap.'];
	} else {
		$steps[] = ['type' => 'error', 'text' => 'Gagal membuat tabel users: ' . $conn->error];
	}
	if ($conn->query($createKategori)) {
		$steps[] = ['type' => 'ok', 'text' => 'Tabel `kategori_permit` siap.'];
	} else {
		$steps[] = ['type' => 'error', 'text' => 'Gagal membuat tabel kategori_permit: ' . $conn->error];
	}
	if ($conn->query($createPermit)) {
		$steps[] = ['type' => 'ok', 'text' => 'Tabel `permit` siap.'];
	} else {
		$steps[] = ['type' => 'error', 'text' => 'Gagal membuat tabel permit: ' . $conn->error];
	}

	// 4) Seed sample categories (idempotent)
	$cats = [
		['IKU', 'Izin Kerja Umum', 'Izin kerja untuk aktivitas umum'],
		['IKT', 'Izin Kerja Tinggi', 'Aktivitas di ketinggian'],
		['IKP', 'Izin Kerja Panas', 'Pekerjaan panas / pengelasan']
	];
	$insCat = $conn->prepare("INSERT IGNORE INTO kategori_permit (kode_kategori, nama_kategori, deskripsi, status) VALUES (?, ?, ?, 'aktif')");
	foreach ($cats as $c) {
		$insCat->bind_param('sss', $c[0], $c[1], $c[2]);
		$insCat->execute();
	}
	$insCat->close();
	$steps[] = ['type' => 'ok', 'text' => 'Kategori sample tersedia.'];

	// 5) Seed demo users (if missing), password: password123
	$demoUsers = [
		['ADM001', 'Administrator', 'Admin', 'on', 'Head of System', 'IT', 'IT', 'PL01'],
		['USR001', 'User Demo', 'User', 'on', 'Staff', 'Operasional', 'Produksi', 'PL01'],
		['GA001',  'GA Demo',  'GA',   'on', 'GA Officer', 'GA', 'Umum', 'PL01'],
		['ER001',  'ER Demo',  'ER',   'on', 'ER Officer', 'ER', 'Emergency', 'PL01'],
	];

	$checkUser = $conn->prepare('SELECT id FROM users WHERE nama = ? LIMIT 1');
	$insertUser = $conn->prepare('INSERT INTO users (share_id, nama, password, jabatan, bagian, departemen, plant_id, level_user, status) VALUES (?,?,?,?,?,?,?,?,?)');

	foreach ($demoUsers as $u) {
		[$share, $nama, $level, $status, $jabatan, $bagian, $departemen, $plant] = $u;
		$checkUser->bind_param('s', $nama);
		$checkUser->execute();
		$res = $checkUser->get_result();
		if ($res && $res->num_rows === 0) {
			$hash = password_hash('password123', PASSWORD_DEFAULT);
			$insertUser->bind_param('sssssssss', $share, $nama, $hash, $jabatan, $bagian, $departemen, $plant, $level, $status);
			$insertUser->execute();
		}
	}
	$checkUser->close();
	$insertUser->close();
	$steps[] = ['type' => 'ok', 'text' => 'User demo siap (password: password123).'];

	$conn->close();
}

// Output simple UI
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup PERSYS</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
  <div class="bg-white max-w-2xl w-full shadow-xl rounded-xl p-8">
	<h1 class="text-2xl font-bold mb-4 text-gray-800">Setup PERSYS</h1>
	<p class="text-gray-600 mb-6">Menyiapkan database dan data awal.</p>
	<ul class="list-disc pl-5 text-gray-800 mb-6">
	  <?php foreach ($steps as $s): ?>
		<li class="mb-1 <?php echo $s['type']==='ok' ? 'text-green-700' : 'text-red-700'; ?>">• <?php echo $s['text']; ?></li>
	  <?php endforeach; ?>
	</ul>
	<div class="flex gap-3">
	  <a href="systemcheck.php" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Cek Sistem</a>
	  <a href="auth/login.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Ke Halaman Login</a>
	</div>
  </div>
  </body>
  </html>

