<?php
// modules/kategori/toggle_status.php
session_start();
require_once '../../config/database.php';

checkLogin();
checkRole(['Admin', 'GA']);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT status FROM kategori_permit WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$kategori = $result->fetch_assoc();
$stmt->close();

if ($kategori) {
    $new_status = $kategori['status'] == 'aktif' ? 'nonaktif' : 'aktif';
    
    $stmt = $conn->prepare("UPDATE kategori_permit SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $id);
    $stmt->execute();
    $stmt->close();
}

$db->close();
redirect('index.php');
?>