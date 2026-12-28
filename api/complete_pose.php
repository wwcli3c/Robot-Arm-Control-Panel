<?php
$id = $_GET['id'];
require __DIR__ . '/../includes/database.php';
$stmt = $conn->prepare("UPDATE poses SET status = 0 WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$conn->close();
?>
