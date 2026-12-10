<?php
// TEMPORARY file: creates 3 test accounts (prof, student, admin) to test login.
// Run it once: http://localhost/attendance/create_test_users.php
// Then DELETE this file.
$conn = new mysqli("localhost", "root", "", "attendance");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$users = [
    ["prof1",    "1234", "prof1@test.com",    "prof"],
    ["student1", "1234", "student1@test.com", "student"],
    ["admin1",   "1234", "admin1@test.com",   "admin"],
];

$stmt = $conn->prepare("INSERT IGNORE INTO user_account (username, password, email, role) VALUES (?, ?, ?, ?)");
foreach ($users as [$u, $p, $e, $r]) {
    $hash = password_hash($p, PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $u, $hash, $e, $r);
    $stmt->execute();
    echo $stmt->affected_rows ? "Created: $u ($r)<br>" : "Already exists: $u<br>";
}
echo "<br>Password for all: 1234. Now delete this file.";
