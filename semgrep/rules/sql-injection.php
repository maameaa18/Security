<?php
$conn = mysqli_connect("localhost", "app", getenv("DB_PASS"), "shop");
$pdo = new PDO("mysql:host=localhost;dbname=shop", "app", getenv("DB_PASS"));

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = '$id'";
// ruleid: securescope.sql-injection
$result = mysqli_query($conn, $sql);

// ruleid: securescope.sql-injection
mysqli_query($conn, "DELETE FROM orders WHERE id = " . $_POST['order']);

// ruleid: securescope.sql-injection
$pdo->query("SELECT * FROM products WHERE name = '" . $_REQUEST['q'] . "'");

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $_GET['email']);
mysqli_stmt_execute($stmt);

$query = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$query->execute([$_GET['id']]);

$page = intval($_GET['page']);
// ok: securescope.sql-injection
mysqli_query($conn, "SELECT * FROM products LIMIT 10 OFFSET " . $page);

// ok: securescope.sql-injection
mysqli_query($conn, "SELECT * FROM products ORDER BY name");
