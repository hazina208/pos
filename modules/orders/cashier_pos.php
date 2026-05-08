<?php
session_start();
//require '../../includes/auth_check.php';
require '../../config/db.php';

/* FETCH PRODUCTS */
$stmt = $pdo->query("
SELECT *
FROM products
WHERE stock_qty > 0
ORDER BY name ASC
");

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>POS System</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>

.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
    background:#f4f6f9;
}

.product-card{
    border-radius:12px;
    background:#fff;
    padding:15px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
    transition:0.3s;
    margin-bottom:15px;
    height:100%;
}

.product-card:hover{
    transform:translateY(-5px);
}

.product-img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:10px;
}

.cart-box{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
    min-height:650px;
}

.cart-scroll{
    max-height:380px;
    overflow-y:auto;
}

.title-area{
    font-weight:700;
    font-size:20px;
}

.search-box{
    border-radius:10px;
}

</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<!-- Navbar -->
<?php require '../../dashboard/cashier_navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/cashier_sidebar.php'; ?>

<!-- Main Content -->
<div class="content-wrapper">

<section class="content pt-4">

<div class="container-fluid">

<div class="row">

<!-- PRODUCTS SIDE -->
<div class="col-md-8">

<div class="card shadow-sm">

<div class="card-header bg-primary">

<div class="d-flex justify-content-between align-items-center flex-wrap">

<span class="title-area text-white">
<i class="fas fa-cash-register"></i> POS Products
</span>

<input type="text"
id="searchProduct"
class="form-control w-50 search-box"
placeholder="Search product...">

</div>

</div>

<div class="card-body">

<div class="row" id="productArea">

<?php foreach($products as $p): ?>

<div class="col-md-3 product-item">

<div class="product-card">

<?php if($p['image']): ?>

<img src="../../assets/images/<?= $p['image'] ?>" class="product-img">

<?php else: ?>

<img src="https://via.placeholder.com/90" class="product-img">

<?php endif; ?>

<h6><?= $p['name'] ?></h6>

<p class="text-success mb-1">
Ksh <?= number_format($p['price'],2) ?>
</p>

<small class="text-muted">
Stock: <?= $p['stock_qty'] ?>
</small>

<button
class="btn btn-primary btn-sm btn-block mt-2 add-to-cart"
data-id="<?= $p['id'] ?>">

<i class="fas fa-plus"></i> Add

</button>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</div>

</div>


<!-- CART SIDE -->
<div class="col-md-4">

<div class="cart-box">

<h4>
<i class="fas fa-shopping-cart text-primary"></i>
Current Cart
</h4>

<hr>

<div id="cart-area" class="cart-scroll"></div>

<hr>

<label>Order Type</label>

<select id="order_type" class="form-control mb-3">
<option value="takeaway">Takeaway</option>
<option value="dine-in">Dine-In</option>
<option value="delivery">Delivery</option>
</select>

<button id="placeOrder" class="btn btn-success btn-block btn-lg">
<i class="fas fa-check-circle"></i> Place Order
</button>

<a href="../../dashboard/cashier.php"
class="btn btn-secondary btn-block mt-2">
<i class="fas fa-arrow-left"></i> Dashboard
</a>

</div>

</div>

</div>

</div>

</section>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>

/* LOAD CART */
function loadCart(){

    $.post("cart_action.php",{action:'load'},function(data){
        $("#cart-area").html(data);
    });

}

/* ADD TO CART */
$(".add-to-cart").click(function(){

    let id = $(this).data("id");

    $.post("cart_action.php",{action:'add',id:id},function(data){
        $("#cart-area").html(data);
    });

});

/* REMOVE */
function removeItem(id){

    $.post("cart_action.php",{action:'remove',id:id},function(data){
        $("#cart-area").html(data);
    });

}

/* PLACE ORDER */
$("#placeOrder").click(function(){

    let type = $("#order_type").val();

    $.post("cashier_place_order.php",{order_type:type},function(res){

        window.location.href = res;

    });

});

/* SEARCH */
$("#searchProduct").keyup(function(){

    let value = $(this).val().toLowerCase();

    $(".product-item").filter(function(){

        $(this).toggle(
            $(this).text().toLowerCase().indexOf(value) > -1
        );

    });

});

/* INIT */
loadCart();

</script>

</body>
</html>