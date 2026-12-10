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

$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS attendance";
$conn->query($sql);

$conn->select_db("attendance");

$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";

if ($conn->query($sql)) {
    echo "Database and table created successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>