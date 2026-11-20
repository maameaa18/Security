<?php
$conn = mysqli_connect("localhost", "root", getenv("DB_PASSWORD"), "shop");
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
echo "Hello " . htmlspecialchars($_GET['name'], ENT_QUOTES, 'UTF-8');
$hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
