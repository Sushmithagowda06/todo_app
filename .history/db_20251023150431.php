<?php
$servername = "localhost";
$username = "todo_user";      // the user you just created
$password = "password123";     // the password you set
$database = "todo_app";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
