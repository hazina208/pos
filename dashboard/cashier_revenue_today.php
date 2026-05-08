<?php
require '../includes/auth_check.php';
require '../config/db.php';

$today = date('Y-m-d');

$stmt = $pdo->prepare("
SELECT * FROM orders
WHERE status='paid' AND DATE(created_at)=?
ORDER BY id DESC
");
$stmt->execute([$today]);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Revenue Today</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="p-4 bg-light">

<div class="card">
<div class="card-header bg-success">
<h3>Revenue Today</h3>
</div>

<div class="card-body">

<a href="cashier.php" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

<table class="table table-bordered">
<tr>
<th>Order No</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php foreach($data as $r): ?>
<tr>
<td><?= $r['order_number'] ?></td>
<td><?= number_format($r['total_amount'],2) ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>
