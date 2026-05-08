<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

$order = null;
$msg = "";

/* SEARCH BY ORDER NUMBER */
if(isset($_POST['search'])){

    $number = trim($_POST['order_number']);

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number=?");
    $stmt->execute([$number]);
    $order = $stmt->fetch();

    if(!$order){
        $msg = "Order not found.";
    }
}

/* DIRECT OPEN FROM URL */
if(isset($_GET['order_id'])){

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->execute([$_GET['order_id']]);
    $order = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payments</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<div class="content-wrapper" style="margin-left:0px; min-height:100vh;">

<section class="content pt-4">
<div class="container">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card card-primary shadow">

<div class="card-header">
<h3 class="card-title">
<i class="fas fa-money-bill-wave"></i> Payment Module
</h3>
</div>

<div class="card-body">

<!-- SEARCH -->
<form method="POST">

<label>Search Order Number</label>

<div class="input-group mb-3">

<input type="text" name="order_number" class="form-control"
placeholder="Example: ORD-1745850000" required>

<div class="input-group-append">
<button class="btn btn-primary" name="search">
<i class="fas fa-search"></i> Search
</button>
</div>

</div>

</form>

<?php if($msg): ?>
<div class="alert alert-danger"><?= $msg ?></div>
<?php endif; ?>


<?php if($order): ?>

<hr>

<div class="row">

<div class="col-md-6">
<p><strong>Order No:</strong><br><?= $order['order_number'] ?></p>
</div>

<div class="col-md-6">
<p><strong>Status:</strong><br>

<?php if($order['status'] == 'paid'): ?>
<span class="badge badge-success">PAID</span>
<?php else: ?>
<span class="badge badge-warning">PENDING</span>
<?php endif; ?>

</p>
</div>

<div class="col-md-6">
<p><strong>Total Amount:</strong><br>
Ksh <?= number_format($order['total_amount'],2) ?>
</p>
</div>

<div class="col-md-6">
<p><strong>Order Type:</strong><br>
<?= ucfirst($order['order_type']) ?>
</p>
</div>

</div>

<?php if($order['status'] != 'paid'): ?>

<hr>

<h5 class="mb-3">Choose Payment Method</h5>

<!-- CASH PAYMENT -->
<form method="POST" action="cashier_cash_pay.php">

<input type="hidden" name="order_id" value="<?= $order['id'] ?>">

<button class="btn btn-success btn-block mb-3" name="cash">
<i class="fas fa-money-bill"></i> Pay by Cash
</button>

</form>

<!-- MPESA -->
<form method="POST" action="mpesa/stk_push.php">

<input type="hidden" name="order_id" value="<?= $order['id'] ?>">

<label>M-Pesa Phone Number</label>

<input type="text" name="phone"
class="form-control mb-3"
placeholder="2547XXXXXXXX"
required>

<button class="btn btn-primary btn-block">
<i class="fas fa-mobile-alt"></i> Send STK Push
</button>

</form>

<?php else: ?>

<div class="alert alert-success">
This order has already been paid.
</div>

<?php endif; ?>

<hr>

<a href="../orders/cashier_receipt.php?order_id=<?= $order['id'] ?>"
class="btn btn-dark btn-block mb-2">
<i class="fas fa-print"></i> View Receipt
</a>

<a href="../../dashboard/cashier.php"
class="btn btn-secondary btn-block">
<i class="fas fa-arrow-left"></i> Dashboard
</a>

<?php endif; ?>

</div>
</div>

</div>
</div>

</div>
</section>

</div>
</div>

</body>
</html>