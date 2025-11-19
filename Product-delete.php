<?php
session_start();
require_once "conn.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM `product_update` WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['toast'] = ['type' => 'success', 'message' => "DATA DELETE SUCCESSFULLY"];
    } else {
        $_SESSION['toast'] = ['type' => 'error', 'message' => 'DATA DELETE SUCCESSFULLY: ' . mysqli_error($conn)];
    }
} else {
    $_SESSION['toast'] = ['type' => 'error', 'message' => 'અમાન્ય ID'];
}

header("Location: Product-list.php");
exit;
?>
