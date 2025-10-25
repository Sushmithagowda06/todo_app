<?php
include 'db.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];

    if(isset($_POST['text'])) {
        // Update text
        $text = $_POST['text'];
        $stmt = $conn->prepare("UPDATE tasks SET text=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("si", $text, $id);
        $stmt->execute();
        $stmt->close();
    }

    if(isset($_POST['completed'])) {
        // Update completion status
        $completed = $_POST['completed'];
        $stmt = $conn->prepare("UPDATE tasks SET completed=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("ii", $completed, $id);
        $stmt->execute();
        $stmt->close();
    }
}
?>
