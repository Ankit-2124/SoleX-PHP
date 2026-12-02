<?php

include "connect1.php";

// START SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// CHECK LOGIN
if (!isset($_SESSION['userid'])) {
    echo json_encode([
        'status' => 'error',
        'code' => 'not_logged_in',
        'message' => 'Please login to manage your cart.',
        'redirect' => 'login2.php'
    ]);
    exit();
}
$userid = (int) $_SESSION['userid'];

// VALIDATE PARAMS
$cart_id = isset($_REQUEST['cart_id']) && is_numeric($_REQUEST['cart_id']) ? (int) $_REQUEST['cart_id'] : 0;
$action = isset($_REQUEST['action']) ? strtolower(trim($_REQUEST['action'])) : '';

if ($cart_id <= 0 || !in_array($action, ['plus', 'minus', 'increase', 'decrease'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request parameters.'
    ]);
    exit();
}

// FETCH EXISTING CART ITEM WITH TRUSTED PRODUCT PRICE FROM DATABASE
$stmt = mysqli_prepare(
    $con,
    "SELECT c.cart_id, c.quantity, p.pprice, p.pname
     FROM tbl_cart c
     INNER JOIN tbl_product p ON c.pid = p.pid
     WHERE c.cart_id = ? AND c.userid = ?
     LIMIT 1"
);

if (!$stmt) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error.'
    ]);
    exit();
}

mysqli_stmt_bind_param($stmt, "ii", $cart_id, $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    mysqli_stmt_close($stmt);
    echo json_encode([
        'status' => 'error',
        'message' => 'Cart item not found.'
    ]);
    exit();
}

$cart_item = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$current_quantity = (int) $cart_item['quantity'];
$unit_price = (float) $cart_item['pprice'];

// CALCULATE NEW QUANTITY WITH MINIMUM = 1 CONSTRAINT
if ($action === 'plus' || $action === 'increase') {
    $new_quantity = $current_quantity + 1;
} else {
    // Minus / decrease
    if ($current_quantity <= 1) {
        $new_quantity = 1;
    } else {
        $new_quantity = $current_quantity - 1;
    }
}

// UPDATE DATABASE
$update_stmt = mysqli_prepare($con, "UPDATE tbl_cart SET quantity = ? WHERE cart_id = ? AND userid = ?");
if ($update_stmt) {
    mysqli_stmt_bind_param($update_stmt, "iii", $new_quantity, $cart_id, $userid);
    mysqli_stmt_execute($update_stmt);
    mysqli_stmt_close($update_stmt);
}

// RECALCULATE SUBTOTAL
$item_subtotal = $unit_price * $new_quantity;

// RECALCULATE GRAND TOTAL & CART COUNT USING TRUSTED DATABASE PRICES
$summary_query = mysqli_query(
    $con,
    "SELECT 
        IFNULL(SUM(c.quantity * p.pprice), 0) AS grand_total,
        IFNULL(SUM(c.quantity), 0) AS total_count
     FROM tbl_cart c
     INNER JOIN tbl_product p ON c.pid = p.pid
     WHERE c.userid = $userid"
);

$summary_data = mysqli_fetch_assoc($summary_query);
$grand_total = (float) $summary_data['grand_total'];
$total_count = (int) $summary_data['total_count'];

// RETURN JSON
echo json_encode([
    'status' => 'success',
    'cart_id' => $cart_id,
    'quantity' => $new_quantity,
    'unit_price' => $unit_price,
    'unit_price_formatted' => number_format($unit_price, 2),
    'subtotal' => $item_subtotal,
    'subtotal_formatted' => number_format($item_subtotal, 2),
    'grand_total' => $grand_total,
    'grand_total_formatted' => number_format($grand_total, 2),
    'cart_count' => $total_count
]);
exit();
