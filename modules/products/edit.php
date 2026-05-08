<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* CHECK PRODUCT ID */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/* FETCH PRODUCT */
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit;
}

/* FETCH CATEGORIES */
$categories = $pdo->query("
SELECT * FROM categories
ORDER BY name ASC
")->fetchAll();

$message = "";
$error = "";

/* UPDATE PRODUCT */
if (isset($_POST['update'])) {

    $name        = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $price       = $_POST['price'];
    $stock_qty   = $_POST['stock_qty'];

    $imageName = $product['image'];

    if ($name == '') {
        $error = "Product name is required.";
    } else {

        /* IMAGE UPDATE */
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = time().'_'.rand(1000,9999).'.'.$ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../../assets/images/'.$imageName
            );
        }

        $update = $pdo->prepare("
            UPDATE products
            SET name=?,
                category_id=?,
                price=?,
                stock_qty=?,
                image=?
            WHERE id=?
        ");

        $update->execute([
            $name,
            $category_id,
            $price,
            $stock_qty,
            $imageName,
            $id
        ]);

        $message = "Product updated successfully.";

        /* REFRESH PRODUCT DATA */
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Product</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}

.preview-box{
    width:130px;
    height:130px;
    border:1px dashed #ccc;
    border-radius:12px;
    overflow:hidden;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f8f9fa;
}

.preview-box img{
    width:100%;
    height:100%;
    object-fit:cover;
}
</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

<!-- NAVBAR -->
<?php require '../../dashboard/navbar.php'; ?>

<!-- SIDEBAR -->
<?php require '../../dashboard/sidebar.php'; ?>

<!-- CONTENT -->
<div class="content-wrapper">

<section class="content pt-4">
<div class="container-fluid">

<div class="row justify-content-center">
<div class="col-md-9">

<div class="card shadow">

<div class="card-header bg-info">
<h3 class="card-title">
<i class="fas fa-edit"></i> Edit Product
</h3>
</div>

<div class="card-body">

<?php if($message): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-8">

<div class="form-group">
<label>Product Name</label>
<input type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($product['name']) ?>"
required>
</div>

<div class="form-group">
<label>Category</label>

<select name="category_id" class="form-control" required>

<?php foreach($categories as $c): ?>

<option value="<?= $c['id'] ?>"
<?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>>

<?= $c['name'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="form-group">
<label>Price (Ksh)</label>
<input type="number"
step="0.01"
name="price"
class="form-control"
value="<?= $product['price'] ?>"
required>
</div>

<div class="form-group">
<label>Stock Quantity</label>
<input type="number"
name="stock_qty"
class="form-control"
value="<?= $product['stock_qty'] ?>"
required>
</div>

</div>

<div class="col-md-4">

<label>Product Image</label>

<div class="preview-box mb-2" id="previewArea">

<?php if($product['image']): ?>

<img src="../../assets/images/<?= $product['image'] ?>">

<?php else: ?>

<span class="text-muted">
<i class="fas fa-image fa-2x"></i>
</span>

<?php endif; ?>

</div>

<input type="file"
name="image"
class="form-control"
accept="image/*"
onchange="previewImage(event)">

</div>

</div>

<hr>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i> Back
</a>

<button type="submit" name="update" class="btn btn-info">
<i class="fas fa-save"></i> Update Product
</button>

</div>

</form>

</div>

</div>

</div>
</div>

</div>
</section>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
function previewImage(event){

    let file = event.target.files[0];

    if(file){

        let reader = new FileReader();

        reader.onload = function(e){
            document.getElementById("previewArea").innerHTML =
            '<img src="'+e.target.result+'">';
        }

        reader.readAsDataURL(file);
    }
}
</script>

</body>
</html>