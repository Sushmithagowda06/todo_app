<?php
include 'db.php';

$id = $_POST['id'] ?? 0;
$text = $_POST['text'] ?? '';
$completed = $_POST['completed'] ?? 0;

$sql = "UPDATE tasks SET text='$text', completed=$completed WHERE id=$id";
$conn->query($sql);

echo "Task updated successfully";
?><?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $id = $_POST['id'];
  $text = $_POST['text'] ?? '';
  $completed = $_POST['completed'] ?? null;

  if($completed !== null){
    $conn->query("UPDATE tasks SET completed=$completed WHERE id=$id");
  } else if($text !== ''){
    $conn->query("UPDATE tasks SET text='$text' WHERE id=$id");
  }
}
?>

