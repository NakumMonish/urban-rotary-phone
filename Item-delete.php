<?php

require_once "conn.php";

session_start();
$id = $_GET['id'];

$sql = "DELETE FROM `category1` WHERE id='$id'";

$result = mysqli_query($conn, $sql);
if (mysqli_query($conn, $sql)) {
    $_SESSION['toastr'] = ['type' => 'warning', 'message' => 'Record delete successfully!'];
} else {
    $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
}

echo "<script>location.href='item-list.php';</script>";
exit;
