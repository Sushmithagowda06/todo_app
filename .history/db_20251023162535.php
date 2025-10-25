<?php
$servername = "localhost";
$username = "todo_user"; // your MySQL username
$password = "password123"; // your MySQL password
$database = "todo_app";

$conn = new mysqli($servername, $username, $password, $database);
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>
