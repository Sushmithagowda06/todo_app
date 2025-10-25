<?php
include 'db.php';
$text = $_POST['text'] ?? '';
if($text != ''){
    $stmt = $conn->prepare("INSERT INTO tasks (text) VALUES (?)");
    $stmt->bind_param("s", $text);
    $stmt->execute();
}
?>
