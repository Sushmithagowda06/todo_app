<?php
$servername = "localhost";
$username = "root";  // or your MySQL user
$password = "password";  // your MySQL password
$dbname = "todo_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['id'])){
    $id = (int)$_POST['id'];

    // Delete the task
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Reorder IDs to be continuous
    $conn->query("SET @count = 0");
    $conn->query("UPDATE tasks SET id = (@count := @count + 1) ORDER BY id ASC");
    $conn->query("ALTER TABLE tasks AUTO_INCREMENT = 1");

    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "No ID provided"]);
}

$conn->close();
?>
