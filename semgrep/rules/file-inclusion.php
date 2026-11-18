<?php
$page = $_GET['page'];
// ruleid: securescope.file-inclusion
include "pages/" . $page . ".php";

// ruleid: securescope.file-inclusion
require_once $_POST['module'];

$file = match ($_GET['section']) {
    'about' => 'pages/about.php',
    'contact' => 'pages/contact.php',
    default => 'pages/home.php',
};
// ok: securescope.file-inclusion
include $file;

// ok: securescope.file-inclusion
require_once __DIR__ . '/config.php';
