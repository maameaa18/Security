<?php
$conn = mysqli_connect("localhost", "root", "Sup3rS3cret!", "shop");
$id = $_GET['id'];
mysqli_query($conn, "SELECT * FROM users WHERE id = " . $id);
echo "Hello " . $_GET['name'];
system("ping -c 1 " . $_GET['host']);
include $_GET['page'];
readfile("downloads/" . $_GET['file']);
$cart = unserialize($_COOKIE['cart']);
$hash = md5($_POST['password']);
