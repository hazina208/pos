<?php
require '../../config/db.php';

if(isset($_POST['update'])){
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];
    $type = $_POST['type'];
    $note = $_POST['note'];

    if($type == 'in'){
        $pdo->prepare("UPDATE products SET stock_qty = stock_qty + ? WHERE id=?")
            ->execute([$qty,$product_id]);
    } else {
        $pdo->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE id=?")
            ->execute([$qty,$product_id]);
    }

    $pdo->prepare("INSERT INTO inventory_logs(product_id,change_qty,type,note) VALUES(?,?,?,?)")
        ->execute([$product_id,$qty,$type,$note]);

    echo "Stock Updated";
}