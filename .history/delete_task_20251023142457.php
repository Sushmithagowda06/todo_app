<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $id = $_POST['id'];
  $conn->query("DELETE FROM tasks WHERE id=$id");
}
?>
