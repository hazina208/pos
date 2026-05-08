<?php
require '../../../config/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$resultCode = $data['Body']['stkCallback']['ResultCode'];

if($resultCode == 0){

    $callback = $data['Body']['stkCallback']['CallbackMetadata']['Item'];

    $amount = $callback[0]['Value'];
    $mpesa_code = $callback[1]['Value'];
    $phone = $callback[4]['Value'];

    // UPDATE PAYMENT
    $pdo->prepare("UPDATE payments SET status='paid', mpesa_code=? WHERE phone=? AND status='pending'")
        ->execute([$mpesa_code,$phone]);

    // GET ORDER
    $stmt = $pdo->prepare("SELECT order_id FROM payments WHERE phone=? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$phone]);
    $pay = $stmt->fetch();

    // UPDATE ORDER
    $pdo->prepare("UPDATE orders SET status='paid', payment_method='Mpesa' WHERE id=?")
        ->execute([$pay['order_id']]);
}