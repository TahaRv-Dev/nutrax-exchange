<?php
// get_kyc.php
$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$mysqli->set_charset("utf8mb4");

$sql = "SELECT k.id, k.user_id, u.first_name, u.last_name, u.phone, k.national_code, k.birth_date, k.national_card_image, k.selfie_image, k.status, k.created_at 
        FROM kyc k
        JOIN users u ON k.user_id = u.id WHERE status = 'pending' ORDER BY created_at ASC";

$result = $mysqli->query($sql);
$kycData = [];

while ($row = $result->fetch_assoc()) {
    $kycData[] = $row;
}

header('Content-Type: application/json');
echo json_encode($kycData);
?>