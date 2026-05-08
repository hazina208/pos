<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* CHECK ORDER ID */
if(!isset($_GET['order_id'])){
    die("Invalid receipt request.");
}

$order_id = $_GET['order_id'];

/* FETCH ORDER */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if(!$order){
    die("Order not found.");
}

/* FETCH ORDER ITEMS */
$stmt2 = $pdo->prepare("
SELECT oi.*, p.name
FROM order_items oi
JOIN products p ON p.id = oi.product_id
WHERE oi.order_id=?
");
$stmt2->execute([$order_id]);
$items = $stmt2->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Receipt</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{
    background:#f4f6f9;
}

.receipt-box{
    max-width:420px;
    margin:auto;
    background:#fff;
    padding:25px;
    margin-top:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.center{
    text-align:center;
}

.line{
    border-top:1px dashed #999;
    margin:10px 0;
}

.small{
    font-size:13px;
}

.qr{
    display:block;
    margin:10px auto;
}

@media print{
    .no-print{
        display:none;
    }

    body{
        background:#fff;
    }

    .receipt-box{
        box-shadow:none;
        margin-top:0;
        border-radius:0;
    }
}
</style>

</head>
<body>

<div class="receipt-box">

<div class="center">
<h4>Restaurant POS</h4>
<p class="small">Official Receipt</p>
</div>

<div class="line"></div>

<p><strong>Order No:</strong> <?= $order['order_number']; ?></p>
<p><strong>Date:</strong> <?= date("d M Y H:i", strtotime($order['created_at'])); ?></p>
<p><strong>Order Type:</strong> <?= ucfirst($order['order_type']); ?></p>

<p>
<strong>Status:</strong>
<?php if($order['status'] == 'paid'): ?>
<span class="text-success">Paid</span>
<?php else: ?>
<span class="text-danger">Pending</span>
<?php endif; ?>
</p>

<div class="line"></div>

<table class="table table-sm">
<thead>
<tr>
<th>Item</th>
<th>Qty</th>
<th>Total</th>
</tr>
</thead>

<tbody>
<?php foreach($items as $row): ?>
<tr>
<td><?= $row['name']; ?></td>
<td><?= $row['quantity']; ?></td>
<td>Ksh <?= number_format($row['price'] * $row['quantity'],2); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<div class="line"></div>

<h5 class="text-end">
Total: Ksh <?= number_format($order['total_amount'],2); ?>
</h5>

<!-- ✅ eTIMS SECTION (UPDATED) -->
<?php if(!empty($order['etims_invoice_no'])): ?>
<p class="small text-center mt-2">
<strong>KRA Invoice:</strong><br>
<?= $order['etims_invoice_no']; ?>
</p>
<?php endif; ?>

<?php if(!empty($order['etims_qr'])): ?>
<div class="center">
<img src="<?= $order['etims_qr'] ?>" width="100" class="qr">
<p class="small">Scan to verify with KRA</p>
</div>
<?php endif; ?>

<div class="center mt-3">
<p class="small">Thank you for your order!</p>
</div>

<div class="mt-3 no-print">

<button onclick="window.print()" class="btn btn-primary w-100 mb-2">
Print Receipt
</button>

<a href="pos.php" class="btn btn-success w-100 mb-2">
New Order
</a>

<a href="../../dashboard/admin.php" class="btn btn-secondary w-100">
Dashboard
</a>

</div>

</div>

</body>
</html>