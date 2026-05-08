<?php
require '../includes/auth_check.php';
require '../config/db.php';

$search = $_GET['search'] ?? '';

if($search != ''){
    $stmt = $pdo->prepare("
        SELECT * FROM products
        WHERE stock_qty < 5 AND name LIKE ?
    ");
    $stmt->execute(["%$search%"]);
}else{
    $stmt = $pdo->query("
        SELECT * FROM products
        WHERE stock_qty < 5
    ");
}

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Low Stock</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="p-4 bg-light">

<div class="card">
<div class="card-header bg-danger">
<h3>Low Stock Alert</h3>
</div>

<div class="card-body">

<a href="cashier.php" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>


<form method="GET" class="mb-3">
<div class="input-group">
<input type="text" name="search" class="form-control" placeholder="Search product..." value="<?= $search ?>">
<button class="btn btn-dark">Search</button>
</div>
</form>

<table class="table table-bordered">
<tr>
<th>Product</th>
<th>Current Qty</th>
<th>Alert Qty</th>
</tr>

<?php foreach($data as $r): ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['stock_qty'] ?></td>
<td>5</td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>
