<?php
session_start();

// اتصال به دیتابیس
$servername = "localhost";
$username   = "tahara_nutrax_admin";
$password   = "qaSs%gh01Agh";
$dbname     = "tahara_nutrax";

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST['firstName'];
    $lastName  = $_POST['lastName'];
    $phone     = $_POST['phone'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // بررسی تکراری بودن شماره یا ایمیل
    $checkQuery = "SELECT id FROM users WHERE phone = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($checkQuery);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $phone, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $_SESSION['error'] = 'شماره موبایل یا ایمیل قبلاً ثبت شده است.';
        $stmt->close();
        header('Location: register.php');
        exit();

    } else {

        $stmt->close();

        // ثبت‌نام کاربر جدید
        $insertQuery = "
            INSERT INTO users
            (first_name, last_name, phone, email, password)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($insertQuery);

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssss", $firstName, $lastName, $phone, $email, $hashedPassword);

        if ($stmt->execute()) {

            $userId = $stmt->insert_id;

            $_SESSION['user_id'] = $userId;
            $_SESSION['success'] = 'ثبت‌نام با موفقیت انجام شد. به حساب خود وارد شوید.';

            $stmt->close();
            header('Location: login.php');
            exit();

        } else {

            $_SESSION['error'] = 'خطا در ثبت‌نام، لطفاً دوباره تلاش کنید.';
            $stmt->close();
            header('Location: register.php');
            exit();
        }
    }
}

$conn->close();
?>