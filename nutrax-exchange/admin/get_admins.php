<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز']);
    exit;
}

$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به پایگاه داده']);
    exit;
}

$result = $mysqli->query("SELECT id, username, access, last_login_at, last_login_ip FROM admins ORDER BY id DESC");
$admins = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['success' => true, 'admins' => $admins]);
?>
