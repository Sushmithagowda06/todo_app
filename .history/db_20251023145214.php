<?php
$servername = "localhost";
$username = "root";
$password = "YOUR_ROOT_PASSWORD_HERE"; // <-- put your root password
$database = "todo_app";

$conn = new mysqli($servername, $username, $password, $database);
if($conn->connect_error){ die("Connection failed: " . $conn->connect_error); }
?>
