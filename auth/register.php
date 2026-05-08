<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $show_p = $_POST['password'];

    $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role, show_p) VALUES (?,?,?,?,?)");
    $stmt->execute([$name, $username, $password, $role, $show_p]);

    $success = "User created successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="col-md-5 offset-md-3 bg-white p-4 rounded">

<h3>Create User</h3>

<?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

<form method="POST">
<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<select name="role" class="form-control mb-3">
<option value="cashier">Cashier</option>
<option value="admin">Admin</option>
</select>

<button name="register" class="btn btn-success w-100">Create User</button>
</form>

</div>
</div>

</body>
</html>