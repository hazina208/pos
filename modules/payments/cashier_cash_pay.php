<?php
session_start();
//require '../../includes/auth_check.php';
require '../../config/db.php';

/* CHECK ORDER ID */
if (!isset($_POST['order_id']) || empty($_POST['order_id'])) {
    $_SESSION['flash_error'] = "Invalid payment request.";
    header("Location: ../../dashboard/cashier.php");
    exit;
}

$order_id = (int) $_POST['order_id'];

/* FETCH ORDER */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['flash_error'] = "Order not found.";
    header("Location: ../../dashboard/cashier.php");
    exit;
}

/* ALREADY PAID */
if ($order['status'] == 'paid') {
    $_SESSION['flash_success'] = "This order was already paid.";
    header("Location: ../../dashboard/cashier.php");
    exit;
}

/* UPDATE PAYMENT */
$update = $pdo->prepare("
UPDATE orders
SET status='paid',
    payment_method='cash',
    created_at=NOW()
WHERE id=?
");

$update->execute([$order_id]);

/* SUCCESS MESSAGE */
$_SESSION['flash_success'] = "Cash Payment Successful";

/* REDIRECT */
header("Location: ../../dashboard/cashier.php");
exit;
?>