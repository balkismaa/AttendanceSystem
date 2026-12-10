
<?php

$name = $_GET["name"];

$conn = mysqli_connect("localhost", "root", "", "attendance_db1");

if (!$conn) {
    die("Database connection failed");
}

$name = mysqli_real_escape_string($conn, $name);

$sql = "SELECT * FROM students
        WHERE first_name LIKE '%$name%'
        OR last_name LIKE '%$name%'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    echo "<table>";
    echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
        echo "</tr>";

    }

    echo "</table>";

}
else {
    echo "<p>No students found.</p>";
}

mysqli_close($conn);

?>
