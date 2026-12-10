<?php
/*
Group 2
Members:
1. Maamouli Balkis
2. Diabi Duaa
3. Bouriche Maroua
4. Djegham Meriem
5. Bourouis Mouna
*/

session_start();

// Check authentication
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Check user role
if ($_SESSION['role'] != 'prof') {

    if ($_SESSION['role'] == 'student') {
        header("Location: student.php");
    } elseif ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: login.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professor Session</title>
</head>
<body>

    <h2>Welcome Professor!</h2>
    <p>You are allowed to access this page.</p>

</body>
</html>