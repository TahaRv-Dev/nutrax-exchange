<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin']) || $_SESSION['admin']['access'] !== 'owner') {
    echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$admin_id = intval($data['id']);

if ($_SESSION['admin']['id'] === $admin_id) {
    echo json_encode(['success' => false, 'message' => 'نمی‌توانید خودتان را حذف کنید!']);
    exit;
}

$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به پایگاه داده']);
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'ادمین حذف شد']);
?>