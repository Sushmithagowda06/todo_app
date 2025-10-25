<?php
include 'db.php';

if(isset($_POST['text'])){
    $text = $_POST['text'];
    $stmt = $conn->prepare("INSERT INTO tasks (text, updated_at) VALUES (?, NOW())");
    $stmt->bind_param("s", $text);
    $stmt->execute();
}
?>
