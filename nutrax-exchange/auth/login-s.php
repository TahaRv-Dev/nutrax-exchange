<?php
session_start();

// اتصال به دیتابیس
$servername = "localhost";
$username = "tahara_nutrax_admin";
$password = "qaSs%gh01Agh";
$dbname = "tahara_nutrax";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// بررسی درخواست POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $emailOrPhone = $_POST['email_or_phone'];
    $password = $_POST['password'];

    // گرفتن فقط ستون‌های لازم (ترتیب رو اگر فرق داشت خودت تنظیم کن)
    $checkQuery = "SELECT id, phone, email, password, created_at 
                   FROM users 
                   WHERE phone = ? OR email = ? 
                   LIMIT 1";

    $stmt = $conn->prepare($checkQuery);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $emailOrPhone, $emailOrPhone);
    $stmt->execute();

    // استفاده از روش جایگزین get_result()
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        // ترتیب دقیقاً مطابق SELECT بالا باشه
        $stmt->bind_result($id, $phone, $email, $hashedPassword, $createdAt);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {

            $_SESSION['user_id'] = $id;
            $_SESSION['success2'] = 'به حساب خود خوش آمدید.';

            header("Location: ../index.php");
            exit();

        } else {

            $_SESSION['error'] = 'رمز عبور اشتباه است.';
            header("Location: login.php");
            exit();
        }

    } else {

        $_SESSION['error'] = 'کاربری با این ایمیل یا شماره موبایل پیدا نشد.';
        header("Location: login.php");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>