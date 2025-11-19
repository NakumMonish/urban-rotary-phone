<?php
require_once "conn.php";

$id = $_POST['id'] ?? '';

if ($id) {
  $query = "DELETE FROM admin_users WHERE id='$id'";
  $result = mysqli_query($conn, $query);
  if ($result) {
    echo json_encode(['status'=>'success','message'=>'User deleted successfully']);
  } else {
    echo json_encode(['status'=>'error','message'=>'Delete failed']);
  }
} else {
  echo json_encode(['status'=>'error','message'=>'Invalid user ID']);
}
?>
