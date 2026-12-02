<?php
$id = $_GET['id'];
include 'connect1.php';
$query = "DELETE FROM `tbl_category` WHERE `tbl_category`.`cid` = $id";

$res = mysqli_query($con,$query);
if ($res > 0) 
    {
    header("location:admin_show_category.php");
    }
?>
