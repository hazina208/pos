<?php
session_start();
require '../../config/db.php';

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? null;

/* ADD ITEM */
if($action == 'add' && $id){

    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}

/* REMOVE ITEM */
if($action == 'remove' && $id){

    unset($_SESSION['cart'][$id]);
}

/* LOAD / DISPLAY CART */
$total = 0;

if(!empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $pid => $qty){

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$pid]);
        $p = $stmt->fetch();

        if($p){

            $subtotal = $p['price'] * $qty;
            $total += $subtotal;

            echo '
            <div class="mb-2 border-bottom pb-2">
                <strong>'.$p['name'].'</strong><br>
                Qty: '.$qty.' × Ksh '.$p['price'].' = 
                <span class="text-success">Ksh '.$subtotal.'</span>

                <button onclick="removeItem('.$pid.')" 
                class="btn btn-danger btn-sm float-right">
                <i class="fas fa-trash"></i>
                </button>
            </div>
            ';
        }
    }

    echo '
    <hr>
    <h5>Total: <span class="text-primary">Ksh '.$total.'</span></h5>
    ';
}else{

    echo '
    <div class="text-center text-muted mt-5">
        <i class="fas fa-shopping-cart fa-3x"></i>
        <p>No items in cart</p>
    </div>
    ';
}
?>