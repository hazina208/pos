<?php
session_start();
require '../../config/db.php';

if(empty($_SESSION['cart'])){
    exit("Cart is empty");
}

$order_number = "ORD-" . time();
$order_type = $_POST['order_type'];

$total = 0;

/* CALCULATE TOTAL */
foreach($_SESSION['cart'] as $id => $qty){

    $stmt = $pdo->prepare("SELECT price, stock_qty, name FROM products WHERE id=?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();

    if(!$p){
        exit("Product missing");
    }

    if($p['stock_qty'] < $qty){
        exit("Low stock for ".$p['name']);
    }

    $total += $p['price'] * $qty;
}

/* INSERT ORDER */
$stmt = $pdo->prepare("
INSERT INTO orders(order_number,total_amount,order_type)
VALUES(?,?,?)
");

$stmt->execute([$order_number,$total,$order_type]);

$order_id = $pdo->lastInsertId();

/* INSERT ITEMS */
foreach($_SESSION['cart'] as $id => $qty){

    $stmt = $pdo->prepare("SELECT price FROM products WHERE id=?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();

    $pdo->prepare("
    INSERT INTO order_items(order_id,product_id,quantity,price)
    VALUES(?,?,?,?)
    ")->execute([$order_id,$id,$qty,$p['price']]);

    $pdo->prepare("
    UPDATE products
    SET stock_qty = stock_qty - ?
    WHERE id=?
    ")->execute([$qty,$id]);
}

unset($_SESSION['cart']);

/* RETURN URL */
echo "cashier_receipt.php?order_id=".$order_id;