<?php

include "connect1.php";

/* =====================================================
   START SESSION
===================================================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_ajax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
    || isset($_GET['ajax']) 
    || isset($_POST['ajax']) 
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

/* =====================================================
   CHECK LOGIN
===================================================== */
if (!isset($_SESSION['userid'])) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'code' => 'not_logged_in',
            'message' => 'Please login.',
            'redirect' => 'login2.php'
        ]);
        exit();
    }
    header("Location: login2.php");
    exit();
}

$userid = (int) $_SESSION['userid'];

/* =====================================================
   CHECK CART ID
===================================================== */
$cart_id = isset($_REQUEST['cart_id']) && is_numeric($_REQUEST['cart_id']) ? (int) $_REQUEST['cart_id'] : 0;

if ($cart_id <= 0) {
    if ($is_ajax) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid cart item.'
        ]);
        exit();
    }
    header("Location: cart1.php");
    exit();
}

/* =====================================================
   DELETE ONLY USER'S CART ITEM
===================================================== */
$stmt = mysqli_prepare(
    $con,
    "DELETE FROM tbl_cart
     WHERE cart_id = ?
     AND userid = ?"
);

if ($stmt) {
    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $cart_id,
        $userid
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* =====================================================
   AJAX RESPONSE / REDIRECT
===================================================== */
if ($is_ajax) {
    // Recalculate remaining total and item counts
    $summary_res = mysqli_query(
        $con,
        "SELECT 
            IFNULL(SUM(c.quantity * p.pprice), 0) AS grand_total,
            IFNULL(SUM(c.quantity), 0) AS total_count,
            COUNT(c.cart_id) AS item_count
         FROM tbl_cart c
         INNER JOIN tbl_product p ON c.pid = p.pid
         WHERE c.userid = $userid"
    );

    $summary_data = mysqli_fetch_assoc($summary_res);
    $grand_total = (float) $summary_data['grand_total'];
    $total_count = (int) $summary_data['total_count'];
    $item_count = (int) $summary_data['item_count'];

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => 'Item removed from cart.',
        'cart_id' => $cart_id,
        'grand_total' => $grand_total,
        'grand_total_formatted' => number_format($grand_total, 2),
        'cart_count' => $total_count,
        'item_count' => $item_count
    ]);
    exit();
}

/* =====================================================
   BACK TO CART
===================================================== */
header("Location: cart1.php");
exit();
