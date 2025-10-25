<?php
include 'db.php';

// Fetch tasks in order of insertion
$result = $conn->query("SELECT id, text, completed, updated_at FROM tasks ORDER BY id ASC");

$tasks = [];
$display_id = 1;
while($row = $result->fetch_assoc()) {
    $row['display_id'] = $display_id++; // continuous numbering for display
    $tasks[] = $row;
}

header('Content-Type: application/json');
echo json_encode($tasks);
?>
