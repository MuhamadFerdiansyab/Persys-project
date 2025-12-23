<?php
// test_connection.php - Test database connection
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

echo "=== DATABASE CONNECTION TEST ===\n\n";

echo "Configuration:\n";
echo "DB_HOST: " . DB_HOST . "\n";
echo "DB_USER: " . DB_USER . "\n";
echo "DB_PASS: " . (DB_PASS ? '***' : '(empty)') . "\n";
echo "DB_NAME: " . DB_NAME . "\n\n";

// Test 1: Connection to server
echo "Test 1: Connecting to MySQL server...\n";
$server = @new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($server->connect_error) {
    echo "❌ FAILED: " . $server->connect_error . "\n\n";
    exit(1);
} else {
    echo "✅ OK: Connected to MySQL server\n\n";
}
@$server->close();

// Test 2: Database exists
echo "Test 2: Checking if database exists...\n";
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    echo "❌ FAILED: " . $conn->connect_error . "\n";
    echo "Database might not exist. Need to create it.\n\n";
    
    // Try to create database
    echo "Test 3: Creating database...\n";
    $server = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($server->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;")) {
        echo "✅ OK: Database created/ready\n\n";
    } else {
        echo "❌ FAILED: " . $server->error . "\n\n";
        exit(1);
    }
    @$server->close();
    exit(0);
} else {
    echo "✅ OK: Database exists\n\n";
}

// Test 3: Check tables
echo "Test 3: Checking tables...\n";
$tables = ['users', 'kategori_permit', 'permit'];
$result = $conn->query("SHOW TABLES");
$have = [];
while ($r = $result->fetch_array()) {
    $have[] = $r[0];
}

$missing = array_diff($tables, $have);
if (empty($missing)) {
    echo "✅ OK: All tables exist\n";
    echo "   - users\n";
    echo "   - kategori_permit\n";
    echo "   - permit\n\n";
} else {
    echo "❌ FAILED: Missing tables: " . implode(', ', $missing) . "\n\n";
    exit(1);
}

// Test 4: Check demo users
echo "Test 4: Checking demo users...\n";
$userCount = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
echo "   Total users: $userCount\n";
if ($userCount > 0) {
    $users = $conn->query("SELECT id, nama, level_user, status FROM users LIMIT 5");
    while ($u = $users->fetch_assoc()) {
        echo "   - {$u['nama']} ({$u['level_user']}) - {$u['status']}\n";
    }
    echo "\n✅ OK: Demo users exist\n\n";
} else {
    echo "❌ FAILED: No users found\n\n";
    exit(1);
}

$conn->close();

echo "=== ALL TESTS PASSED ===\n";
echo "Database is ready! Login should work.\n";
?>
