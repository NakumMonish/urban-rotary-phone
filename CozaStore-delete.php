<?php
include "conn.php";
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM `cozastorehome_silder` WHERE `id` = '$id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record deleted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Delete failed! Error: ' . mysqli_error($conn)];
    }

    // header("Location: CozaStore-list.php");
    // exit;
} else {
    $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Invalid request!'];
}
echo "<script>location.href='CozaStore-list.php';</script>";
exit;
