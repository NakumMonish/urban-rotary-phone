<?php

require_once "conn.php";

$id=$_GET['id'];

$sql="DELETE FROM `admin_users` WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){

    echo " data delete successfully";
    header ("location:user.php");
}else{

    echo "not data delete in database";
}

?>