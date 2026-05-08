<?php
require '../includes/auth_check.php';
require '../config/db.php';

$today = date('Y-m-d');
$search = $_GET['search'] ?? '';

if($search != ''){
    $stmt = $pdo->prepare("
        SELECT * FROM orders
        WHERE DATE(created_at)=? AND order_number LIKE ?
        ORDER BY id DESC
    ");
    $stmt->execute([$today,"%$search%"]);
}else{
    $stmt = $pdo->prepare("
        SELECT * FROM orders
        WHERE DATE(created_at)=?
        ORDER BY id DESC
    ");
    $stmt->execute([$today]);
}

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders Today</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="p-4 bg-light">

<div class="card">
<div class="card-header bg-primary">
<h3>Orders Today</h3>
</div>

<div class="card-body">

<a href="cashier.php" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

<form method="GET" class="mb-3">
<div class="input-group">
<input type="text" name="search" class="form-control" placeholder="Search order number..." value="<?= $search ?>">
<button class="btn btn-dark">Search</button>
</div>
</form>

<table class="table table-bordered">
<tr>
<th>Order No</th>
<th>Total</th>
<th>Status</th>
<th>Type</th>
<th>Pay</th>
</tr>

<?php foreach($data as $r): ?>
<tr>
<td><?= $r['order_number'] ?></td>
<td><?= number_format($r['total_amount'],2) ?></td>
<td><?= $r['status'] ?></td>
<td><?= $r['order_type'] ?></td>
<td>
    <a href="../modules/payments/cashier_pay.php?order_id=<?= $r['id'] ?>"
    class="btn btn-success btn-sm">
    <i class="fas fa-money-bill-wave"></i> Pay
</td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>
