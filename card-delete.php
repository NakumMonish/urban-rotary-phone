<?php

require_once "conn.php";

$id=$_GET['id'];

$sql="DELETE FROM `card-update` WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){

    echo " data delete successfully";
    header ("location:card-list.php");
}else{

    echo "not data delete in database";
}

?>