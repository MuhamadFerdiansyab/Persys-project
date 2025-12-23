<?php
// systemcheck.php - Basic environment and DB checks
require_once __DIR__ . '/config/database.php';

$checks = [];

// PHP version
$checks[] = ['label' => 'PHP Version >= 7.4', 'ok' => version_compare(PHP_VERSION, '7.4.0', '>=') , 'detail' => PHP_VERSION];

// mysqli extension
$checks[] = ['label' => 'Ekstensi mysqli terpasang', 'ok' => extension_loaded('mysqli'), 'detail' => extension_loaded('mysqli') ? 'OK' : 'Tidak ditemukan'];

// Database connectivity
$dbOk = false;$dbDetail = '';
if (extension_loaded('mysqli')) {
		$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS);
		if ($conn->connect_error) {
				$dbDetail = 'Gagal konek server MySQL: ' . $conn->connect_error;
		} else {
				$dbOk = true; $dbDetail = 'Terkoneksi ke server MySQL';
		}
		@$conn->close();
}
$checks[] = ['label' => 'Koneksi ke server MySQL', 'ok' => $dbOk, 'detail' => $dbDetail];

$db2Ok = false;$db2Detail = '';$tablesOk = false;$tablesDetail = '';
if ($dbOk) {
		$conn2 = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if ($conn2->connect_error) {
				$db2Detail = 'Database `' . DB_NAME . '` belum ada.';
		} else {
				$db2Ok = true; $db2Detail = 'Database `' . DB_NAME . '` ditemukan.';
				$need = ['users','kategori_permit','permit'];
				$have = [];
				$res = $conn2->query("SHOW TABLES");
				if ($res) {
						while ($r = $res->fetch_array()) { $have[] = $r[0]; }
				}
				$missing = array_diff($need, $have);
				if (empty($missing)) {
						$tablesOk = true; $tablesDetail = 'Semua tabel ditemukan.';
				} else {
						$tablesDetail = 'Tabel hilang: ' . implode(', ', $missing);
				}
				$conn2->close();
		}
}
$checks[] = ['label' => 'Database `' . DB_NAME . '` tersedia', 'ok' => $db2Ok, 'detail' => $db2Detail];
$checks[] = ['label' => 'Tabel inti tersedia', 'ok' => $tablesOk, 'detail' => $tablesDetail];

?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>System Check - PERSYS</title>
	<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-6">
	<div class="bg-white max-w-2xl w-full shadow-xl rounded-xl p-8">
		<h1 class="text-2xl font-bold mb-4 text-gray-800">System Check</h1>
		<ul class="space-y-2 mb-6">
			<?php foreach ($checks as $c): ?>
				<li class="p-3 rounded border <?php echo $c['ok'] ? 'border-green-300 bg-green-50 text-green-800' : 'border-red-300 bg-red-50 text-red-800'; ?>">
					<div class="font-semibold"><?php echo htmlspecialchars($c['label']); ?></div>
					<div class="text-sm opacity-80"><?php echo htmlspecialchars($c['detail']); ?></div>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="flex gap-3">
			<a href="setup.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Jalankan Setup</a>
			<a href="auth/login.php" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">Ke Login</a>
		</div>
	</div>
</body>
</html>

