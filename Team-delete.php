<?php

require_once "conn.php";

$id=$_GET['id'];

$sql="DELETE FROM `teamworkname` WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if($result){

    echo " data delete successfully";
    header ("location:Product-list.php");
}else{

    echo "not data delete in database";
}

?>