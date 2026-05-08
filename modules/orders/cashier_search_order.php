<?php
require '../../config/db.php';

if(isset($_POST['search'])){
    $number = $_POST['order_number'];

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number=?");
    $stmt->execute([$number]);
    $order = $stmt->fetch();
}
?>

<form method="POST">
<input type="text" name="order_number" placeholder="Enter Order Number">
<button name="search">Search</button>
</form>

<?php if(isset($order)): ?>
<p>Total: <?= $order['total_amount'] ?></p>
<p>Status: <?= $order['status'] ?></p>

<a href="../payments/cashier_pay.php?order_id=<?= $order['id'] ?>">Proceed to Pay</a>
<?php endif; ?>