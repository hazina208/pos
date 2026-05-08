<?php
require '../../config/db.php';
require 'config.php';

function sendToEtims($order_id){

    global $pdo;

    // GET ORDER
    $order = $pdo->prepare("SELECT * FROM orders WHERE id=?");
    $order->execute([$order_id]);
    $order = $order->fetch();

    // GET ITEMS
    $items = $pdo->prepare("
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE order_id=?
    ");
    $items->execute([$order_id]);

    $item_list = [];

    foreach($items as $i){
        $item_list[] = [
            "itemName" => $i['name'],
            "qty" => $i['quantity'],
            "price" => $i['price'],
            "total" => $i['price'] * $i['quantity']
        ];
    }

    // BUILD PAYLOAD
    $payload = [
        "pin" => ETIMS_PIN,
        "serialNo" => ETIMS_SERIAL,
        "invoiceNo" => $order['order_number'],
        "totalAmount" => $order['total_amount'],
        "items" => $item_list
    ];

    $ch = curl_init(ETIMS_URL . "/invoice");

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer " . ETIMS_KEY
    ]);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $result = json_decode($response, true);

    if(isset($result['invoiceNo'])){

        // SUCCESS
        $pdo->prepare("
        UPDATE orders 
        SET etims_status='sent', 
            etims_invoice_no=?, 
            etims_qr=? 
        WHERE id=?
        ")->execute([
            $result['invoiceNo'],
            $result['qrCode'],
            $order_id
        ]);

    } else {

        // FAILED
        $pdo->prepare("
        UPDATE orders 
        SET etims_status='failed' 
        WHERE id=?
        ")->execute([$order_id]);
    }
}