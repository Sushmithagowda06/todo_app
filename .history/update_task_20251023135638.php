<?php
include 'db.php';

$id = $_POST['id'] ?? 0;
$text = $_POST['text'] ?? '';
$completed = $_POST['completed'] ?? 0;

$sql = "UPDATE tasks SET text='$text', completed=$completed WHERE id=$id";
$conn->query($sql);

echo "Task updated successfully";
?>
