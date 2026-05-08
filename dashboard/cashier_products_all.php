<?php
require '../includes/auth_check.php';
require '../config/db.php';

$search = $_GET['search'] ?? '';

if($search != ''){
    $stmt = $pdo->prepare("
        SELECT p.*, c.name category
        FROM products p
        LEFT JOIN categories c ON c.id=p.category_id
        WHERE p.name LIKE ?
        ORDER BY p.id DESC
    ");
    $stmt->execute(["%$search%"]);
}else{
    $stmt = $pdo->query("
        SELECT p.*, c.name category
        FROM products p
        LEFT JOIN categories c ON c.id=p.category_id
        ORDER BY p.id DESC
    ");
}

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>All Products</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="p-4 bg-light">

<div class="card">
<div class="card-header bg-warning">
<h3>All Products</h3>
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
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
</tr>

<?php foreach($data as $r): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['category'] ?></td>
<td><?= number_format($r['price'],2) ?></td>
<td><?= $r['stock_qty'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>
