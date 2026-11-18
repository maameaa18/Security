<?php
$name = $_GET['file'];
// ruleid: securescope.path-traversal
readfile("downloads/" . $name);

// ruleid: securescope.path-traversal
unlink("uploads/" . $_POST['photo']);

// ruleid: securescope.path-traversal
$notes = file_get_contents($_REQUEST['path']);

// ok: securescope.path-traversal
readfile("downloads/" . basename($name));

// ok: securescope.path-traversal
$config = file_get_contents(__DIR__ . "/settings.json");
