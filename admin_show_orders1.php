<?php
include 'connect1.php';
/* =====================================================
   UPDATE ORDER STATUS
   IMPORTANT:
   This code MUST run before admin_header.php
===================================================== */
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_status'])
) {
    $order_id = isset($_POST['order_id'])
        ? (int) $_POST['order_id']
        : 0;
    $status = isset($_POST['status'])
        ? trim($_POST['status'])
        : '';
    /* ================================================
       ALLOWED ORDER STATUS
    ================================================= */
    $allowed_statuses = array(
        'Pending',
        'Confirmed',
        'Processing',
        'Shipped',
        'Delivered',
        'Cancelled'
    );
    /* ================================================
       UPDATE DATABASE
    ================================================= */
    if (
        $order_id > 0 &&
        in_array($status, $allowed_statuses, true)
    ) {
        $stmt = mysqli_prepare(
            $con,
            "UPDATE tbl_order
             SET status = ?
             WHERE order_id = ?"
        );
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $status,
                $order_id
            );
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }


    /* ================================================
       REDIRECT
       admin_header.php has NOT loaded yet
    ================================================= */
    header("Location: admin_show_orders1.php");
    exit();
}



//    GET ORDERS

$query = "
    SELECT
        o.order_id,
        o.userid,
        u.username,
        u.email,
        u.mobileno,
        u.address,
        o.payment_method,
        GROUP_CONCAT(
            CONCAT(
                p.pname,
                ' (',
                od.quantity,
                ')'
            )
            SEPARATOR ', '
        ) AS products,

        SUM(od.quantity) AS item_count,

        o.total_amount,
        o.status,
        o.order_date


    FROM tbl_order o


    INNER JOIN tbl_user u
        ON o.userid = u.user_id


    INNER JOIN tbl_order_detail od
        ON o.order_id = od.order_id


    INNER JOIN tbl_product p
        ON od.pid = p.pid


    GROUP BY

        o.order_id,
        o.userid,
        u.username,
        u.email,
        u.mobileno,
        u.address,
        o.payment_method,
        o.total_amount,
        o.status,
        o.order_date


    ORDER BY o.order_id DESC

";


$result = mysqli_query(
    $con,
    $query
);


/* =====================================================
   ADMIN HEADER
   Load AFTER PHP processing
===================================================== */

include 'admin_header.php';

?>


<!-- MAIN CONTAINER -->
<div class="container my-4">
    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="bi bi-bag-check"></i>
                Orders Management
            </h2>
            <p class="text-muted mb-0">
                Manage customer orders and update order status.
            </p>
        </div>
    </div>
    <?php
    //    CHECK ORDERS

    if ($result && mysqli_num_rows($result) > 0) {
        while (
            $row = mysqli_fetch_assoc($result)
        ) {
            //    CURRENT STATUS
            $status = strtolower(
                trim($row['status'])
            );
            //    STATUS BADGE
            if ($status == 'pending') {
                $status_badge = '
                    <span class="badge bg-warning text-dark">
                        <i class="bi bi-clock"></i>
                        Pending
                    </span>
                ';
            } elseif ($status == 'confirmed') {
                $status_badge = '
                    <span class="badge bg-primary">
                        <i class="bi bi-check-circle"></i>
                        Confirmed
                    </span>
                ';
            } elseif ($status == 'processing') {
                $status_badge = '
                    <span class="badge bg-primary">
                        <i class="bi bi-gear"></i>
                        Processing
                    </span>
                ';
            } elseif ($status == 'shipped') {
                $status_badge = '
                    <span class="badge bg-info text-dark">
                        <i class="bi bi-truck"></i>
                        Shipped
                    </span>
                ';
            } elseif ($status == 'delivered') {
                $status_badge = '
                    <span class="badge bg-success">
                        <i class="bi bi-box-seam"></i>
                        Delivered
                    </span>

                ';
            } elseif ($status == 'cancelled') {


                $status_badge = '

                    <span class="badge bg-danger">

                        <i class="bi bi-x-circle"></i>

                        Cancelled

                    </span>

                ';
            } else {


                $status_badge = '

                    <span class="badge bg-secondary">

                        ' .
                    htmlspecialchars(
                        $row['status']
                    )
                    . '

                    </span>

                ';
            }

    ?>


            <!-- ORDER CARD -->
            <div class="card shadow-sm mb-4">
                <!-- CARD HEADER -->

                <div class="card-header bg-dark text-white">
                    <div class="row align-items-center">
                        <!-- ORDER ID -->
                        <div class="col-md-4 mb-2 mb-md-0">
                            <div class="small text-white-50">
                                Order ID
                            </div>
                            <h5 class="mb-0">
                                <i class="bi bi-receipt"></i>
                                #
                                <?php
                                echo $row['order_id'];
                                ?>
                            </h5>
                        </div>

                        <!-- DATE -->
                        <div class="col-md-4 mb-2 mb-md-0">
                            <div class="small text-white-50">
                                Order Date
                            </div>
                            <div>
                                <i class="bi bi-calendar3"></i>
                                <?php
                                echo date(
                                    "d-m-Y h:i A",
                                    strtotime(
                                        $row['order_date']
                                    )
                                );
                                ?>
                            </div>
                        </div>
                        <!-- STATUS -->
                        <div class="col-md-4 text-md-end">
                            <div class="small text-white-50 mb-1">
                                Current Status
                            </div>
                            <?php
                            echo $status_badge;
                            ?>
                        </div>
                    </div>
                </div>

                <!-- CARD BODY -->
                <div class="card-body">
                    <div class="row g-4">
                        <!-- CUSTOMER -->
                        <div class="col-lg-4">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-person"></i>
                                        Customer
                                    </h6>
                                    <h5 class="mb-1">
                                        <?php
                                        echo htmlspecialchars(
                                            $row['username']
                                        );
                                        ?>
                                    </h5>
                                    <div class="text-muted">
                                        <i class="bi bi-envelope"></i>
                                        <?php
                                        echo htmlspecialchars(
                                            $row['email']
                                        );
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- PRODUCTS -->
                        <div class="col-lg-5">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-box-seam"></i>
                                        Products
                                    </h6>
                                    <div class="mb-3">
                                        <?php
                                        echo htmlspecialchars(
                                            $row['products']
                                        );
                                        ?>
                                    </div>
                                    <span
                                        class="badge bg-secondary">
                                        <i class="bi bi-basket"></i>
                                        <?php
                                        echo $row['item_count'];
                                        ?>
                                        Items
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- TOTAL + ACTION -->
                        <div class="col-lg-3">
                            <div
                                class="card h-100 border text-center">
                                <div
                                    class="card-body d-flex flex-column justify-content-center">
                                    <div class="text-muted mb-1">
                                        Total Amount
                                    </div>
                                    <h3 class="text-success mb-3">
                                        ₹<?php
                                            echo number_format(
                                                $row['total_amount'],
                                                2
                                            );
                                            ?>
                                    </h3>
                                    <!-- ACTION BUTTONS -->
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-primary flex-grow-1" data-bs-toggle="modal" data-bs-target="#viewOrderModal<?php echo $row['order_id']; ?>">
                                            <i class="bi bi-eye me-1"></i> View
                                        </button>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li>
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#viewOrderModal<?php echo $row['order_id']; ?>">
                                                        <i class="bi bi-eye me-2 text-primary"></i>
                                                        View Details
                                                    </button>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="admin_view_order.php?order_id=<?php echo $row['order_id']; ?>">
                                                        <i class="bi bi-box-arrow-up-right me-2 text-info"></i>
                                                        Full Page View
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['order_id']; ?>">
                                                        <i class="bi bi-pencil-square me-2 text-warning"></i>
                                                        Update Status
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- UPDATE STATUS MODAL -->
            <div
                class="modal fade"
                id="statusModal<?php echo $row['order_id']; ?>"
                tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <!-- MODAL HEADER -->
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-pencil-square"></i>
                                Update Order Status
                                <span class="text-primary">
                                    #
                                    <?php
                                    echo $row['order_id'];
                                    ?>
                                </span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <!-- STATUS FORM -->
                        <form method="POST">
                            <div class="modal-body">
                                <!-- ORDER ID -->
                                <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                                <!-- STATUS -->
                                <label
                                    class="form-label fw-semibold">
                                    Order Status
                                </label>
                                <select
                                    name="status"
                                    class="form-select"
                                    required>
                                    <!-- PENDING -->
                                    <option
                                        value="Pending"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'pending'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>
                                        Pending
                                    </option>

                                    <!-- CONFIRMED -->
                                    <option
                                        value="Confirmed"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'confirmed'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>
                                        Confirmed
                                    </option>
                                    <!-- PROCESSING -->
                                    <option
                                        value="Processing"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'processing'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>
                                        Processing
                                    </option>

                                    <!-- SHIPPED -->
                                    <option
                                        value="Shipped"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'shipped'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>

                                        Shipped

                                    </option>
                                    <!-- DELIVERED -->
                                    <option
                                        value="Delivered"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'delivered'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>
                                        Delivered
                                    </option>

                                    <!-- CANCELLED -->
                                    <option
                                        value="Cancelled"
                                        <?php
                                        if (
                                            strtolower(
                                                $row['status']
                                            ) == 'cancelled'
                                        ) {

                                            echo 'selected';
                                        }

                                        ?>>
                                        Cancelled
                                    </option>
                                </select>
                                <!-- CURRENT STATUS -->
                                <div class="mt-3">
                                    <span class="text-muted">
                                        Current Status:
                                    </span>
                                    <?php
                                    echo $status_badge;
                                    ?>
                                </div>
                            </div>
                            <!-- MODAL FOOTER -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>
                                <button type="submit" name="update_status" class="btn btn-primary">
                                    <i
                                        class="bi bi-check-lg">
                                    </i>
                                    Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- VIEW ORDER DETAILS MODAL -->
            <div class="modal fade" id="viewOrderModal<?php echo $row['order_id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow">
                        <!-- MODAL HEADER -->
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-receipt me-2"></i>
                                Order Details <span class="text-white-50">#<?php echo $row['order_id']; ?></span>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4">
                            <!-- ORDER META -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom gap-2">
                                <div>
                                    <div class="small text-muted mb-1">Order Date</div>
                                    <div class="fw-semibold text-dark">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?php echo date("d-m-Y h:i A", strtotime($row['order_date'])); ?>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-muted mb-1">Payment Method</div>
                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        <?php if (($row['payment_method'] ?? '') === 'UPI') { ?>
                                            <i class="bi bi-phone text-primary me-1"></i> UPI
                                        <?php } else { ?>
                                            <i class="bi bi-cash-stack text-success me-1"></i> Cash on Delivery
                                        <?php } ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="small text-muted mb-1">Order Status</div>
                                    <?php echo $status_badge; ?>
                                </div>
                            </div>

                            <!-- CUSTOMER DETAILS -->
                            <div class="card border rounded-3 bg-light mb-4">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-3">
                                        <i class="bi bi-person-circle text-primary me-2"></i>
                                        Customer Details
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-sm-6 col-md-3">
                                            <div class="small text-muted mb-1">Customer Name</div>
                                            <div class="fw-semibold text-dark">
                                                <?php echo htmlspecialchars($row['username']); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-3">
                                            <div class="small text-muted mb-1">Email Address</div>
                                            <div class="fw-semibold text-dark text-break">
                                                <?php echo htmlspecialchars($row['email']); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-3">
                                            <div class="small text-muted mb-1">Mobile Number</div>
                                            <div class="fw-semibold text-dark">
                                                <?php echo htmlspecialchars(!empty($row['mobileno']) ? $row['mobileno'] : 'N/A'); ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-3">
                                            <div class="small text-muted mb-1">Delivery Address</div>
                                            <div class="fw-semibold text-dark">
                                                <?php echo htmlspecialchars(!empty($row['address']) ? $row['address'] : 'No address provided'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ORDERED PRODUCTS -->
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="bi bi-box-seam text-primary me-2"></i>
                                Ordered Products
                            </h6>
                            <?php
                            $modal_order_id = (int) $row['order_id'];
                            $modal_items_query = "
                                SELECT od.*, p.pname, p.pic
                                FROM tbl_order_detail od
                                INNER JOIN tbl_product p ON od.pid = p.pid
                                WHERE od.order_id = $modal_order_id
                            ";
                            $modal_items_res = mysqli_query($con, $modal_items_query);
                            ?>
                            <div class="table-responsive border rounded-3 mb-3">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Unit Price</th>
                                            <th>Quantity</th>
                                            <th class="text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($modal_items_res && mysqli_num_rows($modal_items_res) > 0) {
                                            while ($item = mysqli_fetch_assoc($modal_items_res)) {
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
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden; background: #f5f5f5; flex-shrink: 0;" class="me-3 border">
                                                        <img src="<?php echo htmlspecialchars($item_img_path); ?>" 
                                                             alt="<?php echo htmlspecialchars($item['pname']); ?>" 
                                                             style="width: 100%; height: 100%; object-fit: cover;"
                                                             onerror="this.onerror=null; this.src='uploads/no-image.jpg';">
                                                    </div>
                                                    <div class="fw-semibold text-dark">
                                                        <?php echo htmlspecialchars($item['pname']); ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo $item['quantity']; ?></span></td>
                                            <td class="text-end fw-bold">₹<?php echo number_format($item_subtotal, 2); ?></td>
                                        </tr>
                                        <?php
                                            }
                                        } else {
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">No items found for this order.</td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="3" class="fw-bold text-end">Total Amount:</td>
                                            <td class="text-end text-success fs-5 fw-bold">
                                                ₹<?php echo number_format($row['total_amount'], 2); ?>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- MODAL FOOTER -->
                        <div class="modal-footer bg-light">
                            <a href="admin_view_order.php?order_id=<?php echo $row['order_id']; ?>" class="btn btn-outline-secondary me-auto">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Open Full Page
                            </a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['order_id']; ?>">
                                <i class="bi bi-pencil-square me-1"></i> Update Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
    } else {
        ?>
        <!-- NO ORDERS -->
        <div class="card shadow-sm">
            <div
                class="card-body text-center py-5">
                <i
                    class="bi bi-cart-x text-muted"
                    style="font-size:60px;">
                </i>
                <h4 class="mt-3">
                    No Orders Found
                </h4>
                <p class="text-muted mb-0">
                    There are no customer orders yet.
                </p>
            </div>
        </div>
    <?php
    }
    ?>

</div>

<?php
//    ADMIN FOOTER
include 'admin_footer.php';
?>