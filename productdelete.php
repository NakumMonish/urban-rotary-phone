<?php

require_once "conn.php";

$id=$_GET['id'];

$sql="DELETE FROM `product` WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){

    echo " data delete successfully";
    header ("location:product list.php");
}else{

    echo "not data delete in database";
}

?>