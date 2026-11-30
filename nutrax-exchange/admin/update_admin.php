<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'دسترسی غیرمجاز. لطفاً وارد شوید!']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['username']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'داده‌های نامعتبر دریافت شد!']);
    exit;
}

$newUsername = trim($data['username']);
$newPassword = trim($data['password']);
$adminId = $_SESSION['admin']['id'];

if (empty($newUsername) || empty($newPassword)) {
    echo json_encode(['success' => false, 'message' => 'لطفاً نام کاربری و رمز عبور جدید را وارد کنید!']);
    exit;
}

$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به دیتابیس!']);
    exit;
}

// گرفتن اطلاعات فعلی ادمین از دیتابیس
$stmt = $mysqli->prepare("SELECT username, password FROM admins WHERE id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$currentAdmin = $result->fetch_assoc();
$stmt->close();

// چک کردن تکراری بودن نام کاربری
$stmt = $mysqli->prepare("SELECT id FROM admins WHERE username = ? AND id != ?");
$stmt->bind_param("si", $newUsername, $adminId);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'این نام کاربری قبلاً ثبت شده است. لطفاً نام دیگری انتخاب کنید!']);
    exit;
}
$stmt->close();

if (password_verify($newPassword, $currentAdmin['password'])) {
    echo json_encode(['success' => false, 'message' => 'رمز عبور وارد شده با رمز عبور فعلی یکسان است. لطفاً رمز دیگری انتخاب کنید!']);
    exit;
}

// هش کردن رمز عبور جدید (حتی اگر مشابه رمز قبلی باشد)
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// آپدیت کردن نام کاربری و رمز عبور
$query = "UPDATE admins SET username = ?, password = ? WHERE id = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("ssi", $newUsername, $hashedPassword, $adminId);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $_SESSION['admin']['username'] = $newUsername;
    echo json_encode(['success' => true, 'message' => 'اطلاعات با موفقیت بروزرسانی شد!']);
} else {
    echo json_encode(['success' => false, 'message' => 'مشکلی در بروزرسانی اطلاعات به وجود آمد!']);
}
$stmt->close();
$mysqli->close();
?>