<?php
include 'db.php';

$sql = "SELECT id, text, completed, updated_at FROM tasks ORDER BY id ASC";
$result = $conn->query($sql);

$tasks = [];
while($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

echo json_encode($tasks);
?>
