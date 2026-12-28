<?php
require __DIR__ . '/../includes/database.php';
$result = $conn->query("SELECT * FROM poses");
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
echo json_encode($rows);
$conn->close();
?>
