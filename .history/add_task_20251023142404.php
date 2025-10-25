<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $text = $_POST['text'];
  $conn->query("INSERT INTO tasks (text) VALUES ('$text')");
}
?>
