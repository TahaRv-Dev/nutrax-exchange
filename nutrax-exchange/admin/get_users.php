<?php
// get_users.php
$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$mysqli->set_charset("utf8mb4");

$result = $mysqli->query("SELECT u.* FROM users u JOIN kyc k ON u.id = k.user_id WHERE k.status = 'approved' ORDER BY u.created_at DESC");
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

header('Content-Type: application/json');
echo json_encode($users);
?>