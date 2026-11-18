<?php
$name = $_GET['name'];
// ruleid: securescope.xss
echo "Welcome back, " . $name;

// ruleid: securescope.xss
print("Search results for: " . $_POST['q']);

// ok: securescope.xss
echo "Welcome back, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

// ok: securescope.xss
echo "Page " . intval($_GET['page']);

// ok: securescope.xss
echo "Static text is always safe";
?>
<?php
// ruleid: securescope.xss
?><p>Hello <?= $_GET['user'] ?></p>
<?php
// ok: securescope.xss
?><p>Hello <?= htmlspecialchars($_GET['user']) ?></p>
