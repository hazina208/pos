/* =======================================================
FILE 5: dashboard/expenses_today.php
======================================================= */

<?php
require '../includes/auth_check.php';
require '../config/db.php';

$today = date('Y-m-d');
$search = $_GET['search'] ?? '';

if($search != ''){
    $stmt = $pdo->prepare("
        SELECT * FROM expenses
        WHERE DATE(created_at)=? AND title LIKE ?
        ORDER BY id DESC
    ");
    $stmt->execute([$today,"%$search%"]);
}else{
    $stmt = $pdo->prepare("
        SELECT * FROM expenses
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
<title>Expenses Today</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>
<body class="p-4 bg-light">

<div class="card">
<div class="card-header bg-secondary">
<h3>Expenses Today</h3>
</div>

<div class="card-body">

<a href="admin.php" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

<form method="GET" class="mb-3">
<div class="input-group">
<input type="text" name="search" class="form-control" placeholder="Search expense..." value="<?= $search ?>">
<button class="btn btn-dark">Search</button>
</div>
</form>

<table class="table table-bordered">
<tr>
<th>Expense</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php foreach($data as $r): ?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= number_format($r['amount'],2) ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>