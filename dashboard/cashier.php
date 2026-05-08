<?php
require '../includes/auth_check.php';
require '../config/db.php';

// TODAY STATS
$today = date('Y-m-d');

$revenue = $pdo->query("SELECT SUM(total_amount) total FROM orders WHERE status='paid' AND DATE(created_at)='$today'")->fetch()['total'] ?? 0;

$orders = $pdo->query("SELECT COUNT(*) total FROM orders WHERE DATE(created_at)='$today'")->fetch()['total'];

$products = $pdo->query("SELECT COUNT(*) total FROM products")->fetch()['total'];

$low = $pdo->query("SELECT COUNT(*) total FROM products WHERE stock_qty < 5")->fetch()['total'];

$expenses = $pdo->query("SELECT SUM(amount) total FROM expenses WHERE DATE(created_at)='$today'")->fetch()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Cashier Dashboard</title>

<!-- AdminLTE -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">



<!-- start navbar -->
<?php require 'cashier_navbar.php'; ?>

<!-- end navbar -->


<!-- start sidebar -->
 <?php require 'cashier_sidebar.php'; ?>
<!-- end sidebar -->


<!-- Content -->
<div class="content-wrapper">

<section class="content-header">
<div class="container-fluid">
    <?php if(isset($_SESSION['flash_success'])): ?>

        <div class="alert alert-success alert-dismissible fade show">
        <strong>Success!</strong>
            <?= $_SESSION['flash_success']; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['flash_success']); endif; ?>

        <?php if(isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Error!</strong>
            <?= $_SESSION['flash_error']; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php unset($_SESSION['flash_error']); endif; ?>
<div class="row mb-2">
<div class="col-sm-6">
<h1>Cashier Dashboard</h1>
</div>
<div class="col-sm-6 text-right">
<h5>Welcome, <?= $_SESSION['user']['name']; ?></h5>
</div>
</div>
</div>
</section>

<section class="content">
<div class="container-fluid">

<!-- Small Boxes -->
<div class="row">

<div class="col-lg-3 col-6">
<a href="cashier_revenue_today.php">
<div class="small-box bg-success">
<div class="inner">
<h3>Ksh <?= number_format($revenue) ?></h3>
<p>Revenue Today</p>
</div>
<div class="icon"><i class="fas fa-coins"></i></div>
</div>
</a>
</div>

<div class="col-lg-3 col-6">
<a href="cashier_orders_today.php">
<div class="small-box bg-primary">
<div class="inner">
<h3><?= $orders ?></h3>
<p>Orders Today</p>
</div>
<div class="icon"><i class="fas fa-shopping-cart"></i></div>
</div>
</a>
</div>

<div class="col-lg-3 col-6">
<a href="cashier_products_all.php">
<div class="small-box bg-warning">
<div class="inner">
<h3><?= $products ?></h3>
<p>Total Products</p>
</div>
<div class="icon"><i class="fas fa-box"></i></div>
</div>
</a>
</div>

<div class="col-lg-3 col-6">
<a href="cashier_low_stock.php">
<div class="small-box bg-danger">
<div class="inner">
<h3><?= $low ?></h3>
<p>Low Stock</p>
</div>
<div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
</div>
</a>
</div>

<div class="col-lg-3 col-6">
<a href="cashier_expenses_today.php">
<div class="small-box bg-secondary">
<div class="inner">
<h3>Ksh <?= number_format($expenses) ?></h3>
<p>Expenses Today</p>
</div>
<div class="icon"><i class="fas fa-wallet"></i></div>
</div>
</a>
</div>

</div>

<!-- Chart -->
<div class="card">
<div class="card-header">
<h3 class="card-title">Today Analytics</h3>
</div>

<div class="card-body">
<canvas id="salesChart" height="100"></canvas>
</div>
</div>

</div>
</section>

</div>

<!-- Footer -->
<footer class="main-footer text-center">
<strong>Restaurant POS System</strong> | Powered by AdminLTE
</footer>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
const ctx = document.getElementById('salesChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Revenue', 'Expenses'],
        datasets: [{
            label: 'Today',
            data: [<?= $revenue ?>, <?= $expenses ?>],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true
    }
});
</script>

</body>
</html>