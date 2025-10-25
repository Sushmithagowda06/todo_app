<?php
$servername = "localhost";
$username = "root";
$password = "password";  // your MySQL password
$dbname = "todo_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM tasks ORDER BY id ASC");

$tasks = [];
$displayNumber = 1; // start numbering from 1
while($row = $result->fetch_assoc()) {
    $row['display_id'] = $displayNumber++; // assign continuous numbering
    $tasks[] = $row;
}

echo json_encode($tasks);

$conn->close();
?>
