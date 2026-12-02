<?php

include 'connect1.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $query = "DELETE FROM tbl_brand WHERE bid = $id";

    $res = mysqli_query($con, $query);

    if ($res) {

        header("Location: admin_show_brand.php");
        exit();
    } else {

        echo "Product Delete Failed!";
        exit();
    }
} else {

    echo "Invalid Product ID!";
    exit();
}
