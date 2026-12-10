<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html><html><head><title>Admin</title></head>
<body><h2>Admin page</h2><p>Welcome <?= htmlspecialchars($_SESSION['username']) ?>.</p></body></html>
