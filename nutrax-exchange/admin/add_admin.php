<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin']) || $_SESSION['admin']['access'] !== 'owner') {
  echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data['username'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$email || !$password) {
  echo json_encode(['success' => false, 'message' => 'همه فیلدها الزامی است']);
  exit;
}

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به پایگاه داده']);
    exit;
}

$hashed = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO admins (username, email, password, access) VALUES (?, ?, ?, 'admin')");
$stmt->bind_param("sss", $username, $email, $hashed);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'ادمین جدید با موفقیت افزوده شد']);
} else {
  echo json_encode(['success' => false, 'message' => 'خطا در افزودن ادمین']);
}
?>