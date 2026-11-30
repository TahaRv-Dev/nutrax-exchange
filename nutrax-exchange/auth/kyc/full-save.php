<?php
session_start();
$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");

if ($conn->connect_error) {
    $_SESSION['error'] = "خطا در اتصال به دیتابیس.";
    header("Location: kyc-full.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "ابتدا وارد حساب خود شوید.";   
    header("Location: ../welcome.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$uploadDir = __DIR__ . "/uploads/";

// اطمینان از وجود فایل‌ها
if (!isset($_FILES['card_image']) || !isset($_FILES['selfie_image'])) {
    $_SESSION['error'] = "لطفاً هر دو تصویر را انتخاب کنید.";
    header("Location: kyc-full.php");
    exit;
}

// ایجاد نام یکتا
$time = time();
$nationalCardName = "national_" . $user_id . "_" . $time . "_" . basename($_FILES['card_image']['name']);
$selfieName = "selfie_" . $user_id . "_" . $time . "_" . basename($_FILES['selfie_image']['name']);

$nationalCardPath = $uploadDir . $nationalCardName;
$selfiePath = $uploadDir . $selfieName;

// مسیر برای ذخیره در دیتابیس
$uploadDir = "../auth/kyc/uploads/";
$nationalCardDBPath = $uploadDir . basename($nationalCardPath);
$selfieDBPath = $uploadDir . basename($selfiePath);

if ($_FILES['card_image']['error'] !== 0 || $_FILES['selfie_image']['error'] !== 0) {
    $_SESSION['error'] = "در ارسال فایل‌ها خطایی رخ داده است. کد خطا: " . $_FILES['card_image']['error'] . ", " . $_FILES['selfie_image']['error'];
    header("Location: kyc-full.php");
    exit;
}

// آپلود فایل‌ها
if (!move_uploaded_file($_FILES['card_image']['tmp_name'], $nationalCardPath) ||
    !move_uploaded_file($_FILES['selfie_image']['tmp_name'], $selfiePath)) {
    $_SESSION['error'] = "آپلود تصاویر با مشکل مواجه شد.";  
    header("Location: kyc-full.php");
    exit;
}

// آپدیت دیتابیس
$stmt = $conn->prepare("UPDATE kyc SET national_card_image = ?, selfie_image = ?, status = 'pending' WHERE user_id = ?");
if (!$stmt) {
    $_SESSION['error'] = "خطا در آماده‌سازی کوئری: " . $conn->error;
    header("Location: kyc-full.php");
    exit;
}

$stmt->bind_param("ssi", $nationalCardDBPath, $selfieDBPath, $user_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "اطلاعات کامل با موفقیت ثبت شد. منتظر بررسی باشید.";
    header("Location: ../../index.php");
} else {
    $_SESSION['error'] = "خطا در ذخیره اطلاعات: " . $stmt->error;
    header("Location: kyc-full.php");
}

error_log("KYC Error: " . print_r($_FILES, true));

$conn->close();
exit;
?>