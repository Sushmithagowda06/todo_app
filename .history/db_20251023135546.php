<?php
$servername = "localhost";
$username = "root";
$password = ""; // if you set a root password in MySQL, enter it here
$dbname = "todo_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
