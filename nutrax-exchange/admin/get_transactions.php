<?php
// get_transactions.php
$mysqli = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$mysqli->set_charset("utf8mb4");

$sql = "SELECT t.id, t.user_id, u.first_name, u.last_name, t.type, t.amount, t.currency, t.status, t.created_at 
        FROM transactions t
        JOIN users u ON t.user_id = u.id";
$result = $mysqli->query($sql);
$transactions = [];

while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

header('Content-Type: application/json');
echo json_encode($transactions);
?>