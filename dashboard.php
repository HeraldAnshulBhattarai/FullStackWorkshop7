<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    background-color: <?= $theme === 'dark' ? '#222' : '#fff' ?>;
    color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
}
</style>
</head>
<body>

<h1>Welcome <?= $_SESSION['username'] ?></h1>

<nav>
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>
