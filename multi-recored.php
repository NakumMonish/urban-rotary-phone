<?php
session_start();
require_once "conn.php";

if (isset($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = array_map('intval', $_POST['ids']);
    if (count($ids) > 0) {
        $idList = implode(',', $ids);
        $sql = "DELETE FROM category1 WHERE id IN ($idList)";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['toastr'] = [
                'type' => 'success',
                'message' => 'Selected records deleted successfully!'
            ];
        } else {
            $_SESSION['toastr'] = [
                'type' => 'error',
                'message' => 'Error deleting records!'
            ];
        }
    }
}
header("Location: item-list.php");
exit;
