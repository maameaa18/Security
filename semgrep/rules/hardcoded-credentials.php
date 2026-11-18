<?php
// ruleid: securescope.hardcoded-credentials
$conn = mysqli_connect("localhost", "root", "Sup3rS3cret!", "shop");

// ruleid: securescope.hardcoded-credentials
$pdo = new PDO("mysql:host=localhost;dbname=shop", "admin", "admin123");

// ruleid: securescope.hardcoded-credentials
define('DB_PASSWORD', 'hunter2');

// ruleid: securescope.hardcoded-credentials
$apiKey = "sk_live_51Hx9";

// ok: securescope.hardcoded-credentials
$conn = mysqli_connect("localhost", "root", getenv("DB_PASSWORD"), "shop");

// ok: securescope.hardcoded-credentials
$password = $_POST['password'];

// ok: securescope.hardcoded-credentials
define('APP_NAME', 'Shop');
