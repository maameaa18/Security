<?php

$password = $_POST['password'];
// ruleid: securescope.weak-password-hashing
$hash = md5($password);

// ruleid: securescope.weak-password-hashing
$stored = sha1($_POST['pwd']);

// ruleid: securescope.weak-password-hashing
$hash = hash('md5', $password);

// ruleid: securescope.weak-password-hashing
$hash = hash('sha256', $password);

// ruleid: securescope.weak-password-hashing
$hash = hash('sha512', $password);

// ok: securescope.weak-password-hashing
$hash = password_hash($password, PASSWORD_DEFAULT);

// ok: securescope.weak-password-hashing
$checksum = md5(file_get_contents('report.pdf'));
