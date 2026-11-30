<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'شما وارد نشده‌اید!']);
    exit;
}

$admin_id = $_SESSION['admin']['id'];

$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به پایگاه داده']);
    exit;
}

$query = "SELECT username, access, last_login_ip, last_login_at FROM admins WHERE id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if ($data) {
    echo json_encode([
        'success' => true,
        'username' => $data['username'],
        'access' => $data['access'],
        'last_login_ip' => $data['last_login_ip'],
        'last_login_at' => $data['last_login_at']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'ادمین یافت نشد']);
}
?>