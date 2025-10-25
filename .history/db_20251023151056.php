<?php
$servername = getenv('CLEARDB_DATABASE_HOST') ?? 'localhost';
$username   = getenv('CLEARDB_DATABASE_USER') ?? 'todo_user';
$password   = getenv('CLEARDB_DATABASE_PASS') ?? 'password123';
$database   = getenv('CLEARDB_DATABASE_NAME') ?? 'todo_app';

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
