<?php
$servername = getenv('CLEARDB_DATABASE_HOST');
$username   = getenv('CLEARDB_DATABASE_USER');
$password   = getenv('CLEARDB_DATABASE_PASS');
$database   = getenv('CLEARDB_DATABASE_NAME');

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
