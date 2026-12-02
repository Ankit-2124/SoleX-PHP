<?php

include "connect1.php";

// START SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CHECK IF AJAX REQUEST
$is_ajax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
    || isset($_GET['ajax']) 
    || isset($_POST['ajax']) 
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

// CHECK LOGIN
if (!isset($_SESSION['userid'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'code' => 'not_logged_in',
            'message' => 'Please login to add products to your cart.',
            'redirect' => 'login2.php'
        ]);
        exit();
    }
    header("Location: login2.php");
    exit();
}
$userid = (int) $_SESSION['userid'];

// CHECK PRODUCT ID
$pid = isset($_REQUEST['pid']) && is_numeric($_REQUEST['pid']) ? (int) $_REQUEST['pid'] : 0;
if ($pid <= 0) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'code' => 'invalid_pid',
            'message' => 'Invalid product selected.'
        ]);
        exit();
    }
    header("Location: product1.php");
    exit();
}

// CHECK PRODUCT EXISTS
$product_stmt = mysqli_prepare(
    $con,
    "SELECT pid, pname, pprice FROM tbl_product WHERE pid = ? LIMIT 1"
);

if (!$product_stmt) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error.'
        ]);
        exit();
    }
    header("Location: product1.php");
    exit();
}

mysqli_stmt_bind_param($product_stmt, "i", $pid);
mysqli_stmt_execute($product_stmt);
$product_result = mysqli_stmt_get_result($product_stmt);

if (!$product_result || mysqli_num_rows($product_result) == 0) {
    mysqli_stmt_close($product_stmt);
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'code' => 'not_found',
            'message' => 'Selected product was not found.'
        ]);
        exit();
    }
    header("Location: product1.php");
    exit();
}

$product_data = mysqli_fetch_assoc($product_result);
$product_name = $product_data['pname'];
mysqli_stmt_close($product_stmt);


// CHECK ALREADY IN CART
$check_stmt = mysqli_prepare(
    $con,
    "SELECT cart_id, quantity
     FROM tbl_cart
     WHERE userid = ?
     AND pid = ?
     LIMIT 1"
);

if (!$check_stmt) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error.'
        ]);
        exit();
    }
    header("Location: product1.php");
    exit();
}

mysqli_stmt_bind_param($check_stmt, "ii", $userid, $pid);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);

// ALREADY IN CART -> UPDATE QUANTITY (NO DUPLICATES)
if ($check_result && mysqli_num_rows($check_result) > 0) {
    $cart_row = mysqli_fetch_assoc($check_result);
    $cart_id = (int) $cart_row['cart_id'];
    $new_quantity = (int) $cart_row['quantity'] + 1;
    mysqli_stmt_close($check_stmt);

    $update_stmt = mysqli_prepare($con, "UPDATE tbl_cart SET quantity = ? WHERE cart_id = ? AND userid = ?");
    if ($update_stmt) {
        mysqli_stmt_bind_param($update_stmt, "iii", $new_quantity, $cart_id, $userid);
        mysqli_stmt_execute($update_stmt);
        mysqli_stmt_close($update_stmt);
    }
} else {
    // NEW CART ITEM -> INSERT
    mysqli_stmt_close($check_stmt);
    $quantity = 1;
    $insert_stmt = mysqli_prepare($con, "INSERT INTO tbl_cart (userid, pid, quantity) VALUES (?, ?, ?)");
    if ($insert_stmt) {
        mysqli_stmt_bind_param($insert_stmt, "iii", $userid, $pid, $quantity);
        mysqli_stmt_execute($insert_stmt);
        mysqli_stmt_close($insert_stmt);
    }
}

// GET UPDATED CART TOTAL ITEM COUNT
$count_query = mysqli_query($con, "SELECT IFNULL(SUM(quantity), 0) AS total_count FROM tbl_cart WHERE userid = $userid");
$count_row = mysqli_fetch_assoc($count_query);
$total_count = (int) $count_row['total_count'];

// IF AJAX: RETURN JSON (DO NOT REDIRECT)
if ($is_ajax) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'Product added to cart successfully!',
        'product_name' => $product_name,
        'cart_count' => $total_count
    ]);
    exit();
}

// FALLBACK FOR DIRECT BROWSER REQUESTS
header("Location: cart1.php");
exit();
