<?php
// ruleid: securescope.insecure-deserialization
$cart = unserialize($_COOKIE['cart']);

$prefs = base64_decode($_POST['prefs']);
// ruleid: securescope.insecure-deserialization
$settings = unserialize($prefs);

// ok: securescope.insecure-deserialization
$cart = json_decode($_COOKIE['cart'], true);

// ok: securescope.insecure-deserialization
$cart = unserialize($_COOKIE['cart'], ['allowed_classes' => false]);
