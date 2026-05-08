<?php
require '../../config/db.php';

$order_id = $_GET['order_id'];

/* FETCH ORDER */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

/* FETCH ITEMS */
$items = $pdo->prepare("
SELECT p.name, oi.quantity, oi.price
FROM order_items oi
JOIN products p ON p.id = oi.product_id
WHERE oi.order_id=?
");
$items->execute([$order_id]);
$items = $items->fetchAll();

/* PREPARE DATA FOR KRA */
$data = [
    "invoiceNo" => $order['order_number'],
    "totalAmount" => $order['total_amount'],
    "items" => $items,
    "date" => date("Y-m-d H:i:s")
];

/* SIMULATION (REPLACE WITH REAL KRA API) */
$response = [
    "invoice_number" => "KRA-" . rand(100000,999999),
    "qr_code" => "https://dummy_qr_code_link"
];

/* SAVE */
$pdo->prepare("
UPDATE orders
SET etims_invoice_no=?,
    etims_qr=?,
    etims_status='submitted'
WHERE id=?
")->execute([
    $response['invoice_number'],
    $response['qr_code'],
    $order_id
]);

echo "eTIMS Sent";