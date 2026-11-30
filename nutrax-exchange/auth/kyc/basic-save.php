<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "لطفاً ابتدا وارد حساب کاربری شوید.";
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    $_SESSION['error'] = "خطا در اتصال به دیتابیس.";
    header("Location: kyc-basic.php");
    exit;
}

$user_id      = $_SESSION['user_id'];
$national_code = trim($_POST['national_code'] ?? '');
$birth_date    = $_POST['birth_date'] ?? '';

if (!$national_code || !$birth_date) {
    $_SESSION['error'] = "لطفاً تمام فیلدها را تکمیل کنید.";
    header("Location: kyc-basic.php");
    exit;
}

// بررسی وجود رکورد قبلی
$check = $conn->prepare("SELECT id FROM kyc WHERE user_id = ? LIMIT 1");

if (!$check) {
    $_SESSION['error'] = "خطا در آماده‌سازی کوئری.";
    header("Location: kyc-basic.php");
    exit;
}

$check->bind_param("i", $user_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {

    $check->close();
    $conn->close();

    $_SESSION['error'] = "شما قبلاً اطلاعات احراز هویت ثبت کرده‌اید.";
    header("Location: kyc-basic.php");
    exit;
}

$check->close();

// درج اطلاعات جدید
$stmt = $conn->prepare("
    INSERT INTO kyc (user_id, national_code, birth_date)
    VALUES (?, ?, ?)
");

if (!$stmt) {
    $_SESSION['error'] = "خطا در آماده‌سازی کوئری درج.";
    header("Location: kyc-basic.php");
    exit;
}

$stmt->bind_param("iss", $user_id, $national_code, $birth_date);

if ($stmt->execute()) {

    $_SESSION['success'] = "اطلاعات پایه با موفقیت ثبت شد. لطفاً مرحله بعد را تکمیل کنید.";
    $stmt->close();
    $conn->close();

    header("Location: kyc-full.php");
    exit;

} else {

    $_SESSION['error'] = "خطا در ثبت اطلاعات: " . $stmt->error;
    $stmt->close();
    $conn->close();

    header("Location: kyc-basic.php");
    exit;
}
?>
