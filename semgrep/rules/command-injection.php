<?php
$host = $_GET['host'];
// ruleid: securescope.command-injection
$output = shell_exec("ping -c 1 " . $host);

// ruleid: securescope.command-injection
system("convert " . $_POST['file'] . " output.png");

// ruleid: securescope.command-injection
exec("nslookup {$_REQUEST['domain']}", $lines);

// ok: securescope.command-injection
$output = shell_exec("ping -c 1 " . escapeshellarg($host));

// ok: securescope.command-injection
exec("uptime", $lines);
