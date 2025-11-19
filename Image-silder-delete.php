<?php

require_once "conn.php";

$id=$_GET['id'];

$sql="DELETE FROM `image-silder` WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){

    echo " data delete successfully";
    header ("location:image silder-list.php");
}else{

    echo "not data delete in database";
}

?>