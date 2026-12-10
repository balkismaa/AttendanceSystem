<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html><html><head><title>Student</title></head>
<body><h2>Student page</h2><p>Welcome <?= htmlspecialchars($_SESSION['username']) ?>.</p></body></html>
