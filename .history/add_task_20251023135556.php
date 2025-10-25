<?php
include 'db.php';
$text = $_POST['text'] ?? '';

if (!empty($text)) {
  $sql = "INSERT INTO tasks (text) VALUES ('$text')";
  $conn->query($sql);
}

echo "Task added successfully";
?>
