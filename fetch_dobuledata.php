<?php

include 'conn.php';

$id = $_POST['id'] ?? '';

$stmt = $conn->prepare("SELECT * FROM `admin_users` WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {

    echo json_encode($row);
}
?>



