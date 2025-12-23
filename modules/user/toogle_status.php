<?php
// modules/user/toggle_status.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin']);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = new Database();
$conn = $db->connect();

// Get current status
$stmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user) {
    $new_status = $user['status'] == 'on' ? 'off' : 'on';
    
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);
    $stmt->execute();
    $stmt->close();
}

$db->close();
redirect('index.php');
?>