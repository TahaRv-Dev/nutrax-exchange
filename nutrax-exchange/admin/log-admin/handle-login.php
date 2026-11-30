<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
    if ($mysqli->connect_error) {
        die('DB connection failed');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $stmt = $mysqli->prepare('SELECT id, username, access, `password` FROM admins WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    if ($admin) {
        if (password_verify($password, $admin['password'])) {
            // ست کردن اطلاعات سشن
            $_SESSION['admin'] = [
                'id' => $admin['id'],
                'username' => $admin['username'],
                'access' => $admin['access']
            ];

            // ثبت تاریخ و آی‌پی آخرین ورود
            $ip = $_SERVER['REMOTE_ADDR'];
            $now = date('Y-m-d H:i:s');

            $update = $mysqli->prepare("UPDATE admins SET last_login_at = ?, last_login_ip = ? WHERE id = ?");
            $update->bind_param("ssi", $now, $ip, $admin['id']);
            $update->execute();

            // هدایت به داشبورد
            header('Location: ../admin.php');
            exit;
        } else {
            echo 'رمز عبور اشتباه است';
        }
    } else {
        echo 'نام کاربری یافت نشد';
    }
}
?>