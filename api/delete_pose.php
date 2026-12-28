<?php
$id = $_GET['id'];
require __DIR__ . '/../includes/database.php';
$stmt = $conn->prepare("DELETE FROM poses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$conn->close();
?>
