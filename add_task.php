<?php
include 'db.php';

if(isset($_POST['text'])){
    $text = $_POST['text'];
    $stmt = $conn->prepare("INSERT INTO tasks (text, completed, updated_at) VALUES (?, 0, NOW())");
    $stmt->bind_param("s", $text);
    $stmt->execute();
    $stmt->close();
}
?>
