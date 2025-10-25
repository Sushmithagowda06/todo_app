<?php
include 'db.php';
$id = $_POST['id'] ?? null;

if(isset($_POST['completed'])){
  $completed = $_POST['completed'];
  $stmt = $conn->prepare("UPDATE tasks SET completed=? WHERE id=?");
  $stmt->bind_param("ii", $completed, $id);
  $stmt->execute();
} elseif(isset($_POST['text'])){
  $text = $_POST['text'];
  $stmt = $conn->prepare("UPDATE tasks SET text=? WHERE id=?");
  $stmt->bind_param("si", $text, $id);
  $stmt->execute();
  $stmt = $conn->prepare("UPDATE tasks SET text = ?, updated_at = NOW() WHERE id = ?");
$stmt->bind_param("si", $newText, $id);

}
?>
