<?php
// update_kyc_status.php

header('Content-Type: application/json');

// اتصال به دیتابیس
$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
if ($mysqli->connect_error) {
    echo json_encode(["success" => false, "message" => "اتصال به دیتابیس ناموفق بود"]);
    exit;
}

// دریافت داده‌ها
$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;
$status = isset($data['status']) ? $data['status'] : '';

if ($id <= 0 || !in_array($status, ['approved', 'rejected'])) {
    echo json_encode(["success" => false, "message" => "درخواست نامعتبر است"]);
    exit;
}

// به‌روزرسانی وضعیت
$stmt = $mysqli->prepare("UPDATE kyc SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "وضعیت با موفقیت به‌روزرسانی شد"]);
} else {
    echo json_encode(["success" => false, "message" => "خطا در به‌روزرسانی وضعیت"]);
}
$stmt->close();
$mysqli->close();
?>