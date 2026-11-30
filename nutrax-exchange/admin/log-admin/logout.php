<?php
session_start();

// پاک کردن تمامی متغیرهای سشن
$_SESSION = [];

// اگر سشن کوکی دارد، آن را پاک کن
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// نابود کردن کامل سشن
session_destroy();

// شروع دوباره سشن برای ارسال پیام موفقیت
session_start();
$_SESSION['success'] = "با موفقیت از حساب کاربری خارج شدید.";

// هدایت به صفحه لاگین
header("Location: admin-login.php");
exit;
?>