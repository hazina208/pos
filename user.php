<?php
require 'config/db.php';

$name = "Admin";
$username = "admin";
$password = password_hash("123456", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name, username, password, role) VALUES (?,?,?,?)");
$stmt->execute([$name, $username, $password, 'admin']);

echo "Admin created";
