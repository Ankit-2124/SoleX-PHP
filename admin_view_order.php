<?php
include 'admin_header.php';
include 'connect1.php';

/* =====================================================
   GET ORDER ID SAFELY
===================================================== */
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    echo '
    <div class="container my-5">
        <div class="alert alert-warning text-center">
            <h4><i class="bi bi-exclamation-triangle me-2"></i>Invalid Order ID</h4>
            <p class="mb-3">No order ID specified.</p>
            <a href="admin_show_orders1.php" class="btn btn-primary">Back to Orders</a>
        </div>
    </div>';
    include 'admin_footer.php';
    exit();
}

/* =====================================================
   FETCH ORDER & CUSTOMER DETAILS
===================================================== */
$order_stmt = mysqli_prepare(
    $con,
    "SELECT 
        o.order_id,
        o.userid,
        o.total_amount,
        o.payment_method,
        o.status,
        o.order_date,
        u.username,
        u.email,
        u.mobileno,
        u.address
    FROM tbl_order o
    INNER JOIN tbl_user u ON o.userid = u.user_id
    WHERE o.order_id = ?
    LIMIT 1"
);

mysqli_stmt_bind_param($order_stmt, "i", $order_id);
mysqli_stmt_execute($order_stmt);
$order_res = mysqli_stmt_get_result($order_stmt);
$order = mysqli_fetch_assoc($order_res);
mysqli_stmt_close($order_stmt);

if (!$order) {
    echo '
    <div class="container my-5">
        <div class="alert alert-danger text-center">
            <h4><i class="bi bi-x-circle me-2"></i>Order Not Found</h4>
            <p class="mb-3">The requested order does not exist.</p>
            <a href="admin_show_orders1.php" class="btn btn-primary">Back to Orders</a>
        </div>
    </div>';
    include 'admin_footer.php';
    exit();
}

/* =====================================================
   FETCH ORDERED PRODUCTS
===================================================== */
$items_stmt = mysqli_prepare(
    $con,
    "SELECT 
        od.detail_id,
        od.pid,
        od.quantity,
        od.price,
        p.pname,
        p.pic
    FROM tbl_order_detail od
    INNER JOIN tbl_product p ON od.pid = p.pid
    WHERE od.order_id = ?"
);

mysqli_stmt_bind_param($items_stmt, "i", $order_id);
mysqli_stmt_execute($items_stmt);
$items_res = mysqli_stmt_get_result($items_stmt);
$items = [];
while ($row = mysqli_fetch_assoc($items_res)) {
    $items[] = $row;
}
mysqli_stmt_close($items_stmt);

/* =====================================================
   STATUS BADGE
===================================================== */
$status_lower = strtolower(trim($order['status']));
if ($status_lower == 'pending') {
    $status_badge = '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> Pending</span>';
} elseif ($status_lower == 'confirmed') {
    $status_badge = '<span class="badge bg-primary"><i class="bi bi-check-circle me-1"></i> Confirmed</span>';
} elseif ($status_lower == 'processing') {
    $status_badge = '<span class="badge bg-primary"><i class="bi bi-gear me-1"></i> Processing</span>';
} elseif ($status_lower == 'shipped') {
    $status_badge = '<span class="badge bg-info text-dark"><i class="bi bi-truck me-1"></i> Shipped</span>';
} elseif ($status_lower == 'delivered') {
    $status_badge = '<span class="badge bg-success"><i class="bi bi-box-seam me-1"></i> Delivered</span>';
} elseif ($status_lower == 'cancelled') {
    $status_badge = '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Cancelled</span>';
} else {
    $status_badge = '<span class="badge bg-secondary">' . htmlspecialchars($order['status']) . '</span>';
}
?>

<div class="container my-4">
    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="admin_show_orders1.php" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="mb-0 fw-bold">Order Details #<?php echo $order['order_id']; ?></h2>
            </div>
            <p class="text-muted mb-0 ms-4 ps-2">
                Placed on <?php echo date("d F Y, h:i A", strtotime($order['order_date'])); ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Print
            </button>
            <a href="admin_show_orders1.php" class="btn btn-dark">
                <i class="bi bi-list me-1"></i> All Orders
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT: CUSTOMER & ORDER SUMMARY -->
        <div class="col-lg-4">
            <!-- CUSTOMER DETAILS CARD -->
            <div class="card shadow-sm border mb-4">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-person me-2"></i> Customer Details
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Customer Name</div>
                        <div class="fw-bold text-dark fs-6">
                            <?php echo htmlspecialchars($order['username']); ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Email Address</div>
                        <div class="fw-semibold text-dark text-break">
                            <i class="bi bi-envelope me-1 text-secondary"></i>
                            <?php echo htmlspecialchars($order['email']); ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Mobile Number</div>
                        <div class="fw-semibold text-dark">
                            <i class="bi bi-telephone me-1 text-secondary"></i>
                            <?php echo htmlspecialchars(!empty($order['mobileno']) ? $order['mobileno'] : 'N/A'); ?>
                        </div>
                    </div>
                    <div>
                        <div class="small text-muted mb-1">Delivery Address</div>
                        <div class="fw-semibold text-dark">
                            <i class="bi bi-geo-alt me-1 text-secondary"></i>
                            <?php echo htmlspecialchars(!empty($order['address']) ? $order['address'] : 'No address provided'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PAYMENT & ORDER SUMMARY CARD -->
            <div class="card shadow-sm border">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-credit-card me-2"></i> Order Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Order ID:</span>
                        <strong class="text-dark">#<?php echo $order['order_id']; ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Order Date:</span>
                        <span class="text-dark fw-semibold"><?php echo date("d-m-Y h:i A", strtotime($order['order_date'])); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Payment Method:</span>
                        <span class="badge bg-light text-dark border">
                            <?php if (($order['payment_method'] ?? '') === 'UPI') { ?>
                                <i class="bi bi-phone text-primary me-1"></i> UPI
                            <?php } else { ?>
                                <i class="bi bi-cash-stack text-success me-1"></i> Cash on Delivery
                            <?php } ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Order Status:</span>
                        <?php echo $status_badge; ?>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <span class="fs-6 fw-bold">Total Amount:</span>
                        <span class="fs-4 fw-bold text-success">
                            ₹<?php echo number_format($order['total_amount'], 2); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: ORDERED PRODUCTS -->
        <div class="col-lg-8">
            <div class="card shadow-sm border">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-box-seam me-2"></i> Ordered Products (<?php echo count($items); ?> items)
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($items)) {
                                    foreach ($items as $item) {
                                        $item_img = trim($item['pic']);
                                        if (!empty($item_img)) {
                                            if (strpos($item_img, 'uploads/') === 0) {
                                                $item_img_path = $item_img;
                                            } else {
                                                $item_img_path = 'uploads/' . basename(str_replace("\\", "/", $item_img));
                                            }
                                        } else {
                                            $item_img_path = 'uploads/no-image.jpg';
                                        }
                                        $item_subtotal = (float)$item['price'] * (int)$item['quantity'];
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div style="width: 60px; height: 60px; border-radius: 8px; overflow: hidden; background: #f5f5f5; flex-shrink: 0;" class="me-3 border">
                                                <img src="<?php echo htmlspecialchars($item_img_path); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['pname']); ?>" 
                                                     style="width: 100%; height: 100%; object-fit: cover;"
                                                     onerror="this.onerror=null; this.src='uploads/no-image.jpg';">
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">
                                                    <?php echo htmlspecialchars($item['pname']); ?>
                                                </div>
                                                <small class="text-muted">Product ID: #<?php echo $item['pid']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $item['quantity']; ?></span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold">
                                        ₹<?php echo number_format($item_subtotal, 2); ?>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No product items found for this order.
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold ps-4">Grand Total:</td>
                                    <td class="text-end pe-4 text-success fs-5 fw-bold">
                                        ₹<?php echo number_format($order['total_amount'], 2); ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'admin_footer.php';
?>

