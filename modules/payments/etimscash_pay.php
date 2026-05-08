<?php
session_start();
require '../../config/db.php';

/* CHECK ORDER ID */
if (!isset($_POST['order_id']) || empty($_POST['order_id'])) {
    $_SESSION['flash_error'] = "Invalid payment request.";
    header("Location: ../../dashboard/admin.php");
    exit;
}

$order_id = (int) $_POST['order_id'];

/* FETCH ORDER */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['flash_error'] = "Order not found.";
    header("Location: ../../dashboard/admin.php");
    exit;
}

/* PREVENT DOUBLE PAYMENT */
if ($order['status'] == 'paid') {
    $_SESSION['flash_success'] = "This order was already paid.";
    header("Location: ../../dashboard/admin.php");
    exit;
}

/* UPDATE ORDER (DO NOT TOUCH created_at) */
$update = $pdo->prepare("
UPDATE orders
SET status='paid',
    payment_method='cash'
WHERE id=?
");

$update->execute([$order_id]);

/* OPTIONAL: SAVE PAYMENT RECORD */
$pdo->prepare("
INSERT INTO payments(order_id,amount,method,status)
VALUES(?,?,?,?)
")->execute([
    $order_id,
    $order['total_amount'],
    'cash',
    'paid'
]);

/* SET MESSAGE BEFORE eTIMS */
$_SESSION['flash_success'] = "Cash Payment Successful";

/* REDIRECT TO eTIMS */
header("Location: ../etims/send_invoice.php?order_id=".$order_id);
//exit;

header("Location: ../../dashboard/admin.php");
exit;
?>