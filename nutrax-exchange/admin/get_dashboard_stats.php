<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
  echo json_encode(['success' => false, 'message' => 'Unauthorized']);
  exit;
}

$conn = new mysqli("localhost", "tahara_nutrax_admin", "qaSs%gh01Agh", "tahara_nutrax");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'خطا در اتصال به پایگاه داده']);
    exit;
}

$stats = [
  'approvedUsers' => 0,
  'totalBuy' => 0,
  'totalSell' => 0,
  'pendingKyc' => 0,
  'totalTransactions' => 0,
  'totalDeposit' => 0,
  'totalWithdraw' => 0,
  'todayUsers' => 0
];

// تعداد کاربران تایید شده
$res = $conn->query("SELECT COUNT(*) AS count FROM kyc WHERE status = 'approved'");
$stats['approvedUsers'] = $res->fetch_assoc()['count'] ?? 0;

// مجموع خرید
$res = $conn->query("SELECT SUM(amount) AS sum FROM transactions WHERE type = 'buy'");
$stats['totalBuy'] = (int) $res->fetch_assoc()['sum'];

// مجموع فروش
$res = $conn->query("SELECT SUM(amount) AS sum FROM transactions WHERE type = 'sell'");
$stats['totalSell'] = (int) $res->fetch_assoc()['sum'];

// KYC در انتظار
$res = $conn->query("SELECT COUNT(*) AS count FROM kyc WHERE status = 'pending'");
$stats['pendingKyc'] = $res->fetch_assoc()['count'] ?? 0;

// کل تراکنش‌ها
$res = $conn->query("SELECT COUNT(*) AS count FROM transactions");
$stats['totalTransactions'] = $res->fetch_assoc()['count'] ?? 0;

// مجموع واریز
$res = $conn->query("SELECT SUM(amount) AS sum FROM transactions WHERE type = 'deposit'");
$stats['totalDeposit'] = (int) $res->fetch_assoc()['sum'];

// مجموع برداشت
$res = $conn->query("SELECT SUM(amount) AS sum FROM transactions WHERE type = 'withdraw'");
$stats['totalWithdraw'] = (int) $res->fetch_assoc()['sum'];

// کاربران امروز
$res = $conn->query("SELECT COUNT(*) AS count FROM users WHERE DATE(created_at) = CURDATE()");
$stats['todayUsers'] = $res->fetch_assoc()['count'] ?? 0;

//
// نمودار ۳۰ روز اخیر کاربران
//
$userChart = [
  'labels' => [],
  'values' => []
];

for ($i = 29; $i >= 0; $i--) {
  $date = date('Y-m-d', strtotime("-$i days"));
  $res = $conn->query("SELECT COUNT(*) AS count FROM users WHERE DATE(created_at) = '$date'");
  $count = $res->fetch_assoc()['count'] ?? 0;
  $userChart['labels'][] = date('d M', strtotime($date));
  $userChart['values'][] = $count;
}

//
// نمودار تراکنش‌ها
//
$transactionChart = [
  'buy' => 0,
  'sell' => 0,
  'deposit' => 0,
  'withdraw' => 0
];

$res = $conn->query("SELECT type, SUM(amount) AS sum FROM transactions GROUP BY type");
while ($row = $res->fetch_assoc()) {
  $type = $row['type'];
  $transactionChart[$type] = (int)$row['sum'];
}

//
// ۵ کاربر آخر
//
$recentUsers = [];
$res = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
  $recentUsers[] = $row;
}

//
// ۵ تراکنش آخر
//
$recentTransactions = [];
$res = $conn->query("SELECT * FROM transactions ORDER BY created_at DESC LIMIT 5");
while ($row = $res->fetch_assoc()) {
  $recentTransactions[] = $row;
}

echo json_encode([
  'success' => true,
  'stats' => $stats,
  'userChart' => $userChart,
  'transactionChart' => $transactionChart,
  'recentUsers' => $recentUsers,
  'recentTransactions' => $recentTransactions
]);

$conn->close();
?>