<?php
require '../../includes/auth_check.php';
require '../../config/db.php';

/* FETCH CATEGORIES */
$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY name ASC
")->fetchAll();

$message = "";
$error = "";

/* SAVE PRODUCT */
if(isset($_POST['save'])){

    $name        = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $price       = $_POST['price'];
    $stock_qty   = $_POST['stock_qty'];

    $imageName = "";

    /* IMAGE UPLOAD */
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = time().'_'.rand(1000,9999).'.'.$ext;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../../assets/images/'.$imageName
        );
    }

    /* INSERT */
    $stmt = $pdo->prepare("
        INSERT INTO products(name, category_id, price, stock_qty, image)
        VALUES(?,?,?,?,?)
    ");

    $stmt->execute([
        $name,
        $category_id,
        $price,
        $stock_qty,
        $imageName
    ]);

    $message = "Product created successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Create Product</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content-wrapper{
    margin-left:250px !important;
    min-height:100vh;
}

.card-title{
    font-weight:600;
}

.preview-box{
    width:120px;
    height:120px;
    border:1px dashed #ccc;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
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

<!-- Navbar -->
<?php require '../../dashboard/navbar.php'; ?>

<!-- Sidebar -->
<?php require '../../dashboard/sidebar.php'; ?>

<!-- Main Content -->
<div class="content-wrapper">

<section class="content pt-4">

<div class="container-fluid">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-primary">

<h3 class="card-title">
<i class="fas fa-plus-circle"></i> Create Product
</h3>

</div>

<div class="card-body">

<?php if($message): ?>
<div class="alert alert-success">
<?= $message ?>
</div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger">
<?= $error ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-8">

<div class="form-group">
<label>Product Name</label>
<input type="text"
name="name"
class="form-control"
placeholder="Enter product name"
required>
</div>

<div class="form-group">
<label>Category</label>
<select name="category_id" class="form-control" required>

<option value="">Select Category</option>

<?php foreach($categories as $c): ?>
<option value="<?= $c['id'] ?>">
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
placeholder="0.00"
required>
</div>

<div class="form-group">
<label>Opening Stock</label>
<input type="number"
name="stock_qty"
class="form-control"
placeholder="0"
required>
</div>

</div>

<div class="col-md-4">

<label>Product Image</label>

<div class="preview-box mb-2" id="previewArea">
<span class="text-muted">
<i class="fas fa-image fa-2x"></i>
</span>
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

<button type="submit" name="save" class="btn btn-primary">
<i class="fas fa-save"></i> Save Product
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