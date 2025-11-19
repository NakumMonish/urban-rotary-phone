<?php
require_once "conn.php";

if (isset($_POST['category'])) {
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $sql = "SELECT * FROM subcategory WHERE CategoryName = '$category'";
    $result = mysqli_query($conn, $sql);

    $subcategories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $subcategories[] = $row;
    }

    echo json_encode($subcategories);
}
?>
