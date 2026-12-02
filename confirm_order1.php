<?php

include "header.php";
include "connect1.php";


/* =====================================================
   CHECK LOGIN
===================================================== */

if (!isset($_SESSION['userid'])) {

    header("Location: login2.php");
    exit();
}


$userid = (int) $_SESSION['userid'];


/* =====================================================
   GET CUSTOMER DETAILS
===================================================== */

$user_info = null;

$user_query = "
    SELECT
        username,
        email,
        mobileno,
        address
    FROM tbl_user
    WHERE user_id = $userid
    LIMIT 1
";

$user_result = mysqli_query($con, $user_query);

if ($user_result && mysqli_num_rows($user_result) > 0) {
    $user_info = mysqli_fetch_assoc($user_result);
}


/* =====================================================
   GET CART ITEMS
===================================================== */

$cart_query = "
    SELECT
        c.cart_id,
        c.pid,
        c.quantity,
        p.pname,
        p.pprice,
        p.pic

    FROM tbl_cart c

    INNER JOIN tbl_product p
        ON c.pid = p.pid

    WHERE c.userid = $userid

    ORDER BY c.cart_id ASC
";


$cart_result = mysqli_query(
    $con,
    $cart_query
);


/* =====================================================
   CHECK CART
===================================================== */

if (
    !$cart_result ||
    mysqli_num_rows($cart_result) == 0
) {

    header("Location: cart1.php");
    exit();
}


/* =====================================================
   STORE CART ITEMS
===================================================== */

$cart_items = [];

$total_amount = 0;


while (
    $item = mysqli_fetch_assoc($cart_result)
) {

    $pid = (int) $item['pid'];

    $quantity = (int) $item['quantity'];

    $price = (float) $item['pprice'];


    $subtotal =
        $price *
        $quantity;


    $total_amount +=
        $subtotal;


    $cart_items[] = [

        'cart_id'  =>
        (int) $item['cart_id'],

        'pid' =>
        $pid,

        'quantity' =>
        $quantity,

        'price' =>
        $price,

        'pname' =>
        $item['pname'],

        'pic' =>
        $item['pic']

    ];
}


/* =====================================================
   PLACE ORDER
===================================================== */

$order_success = false;

$order_id = 0;

$saved_payment_method = 'Cash on Delivery';

$error_message = '';


if (
    isset($_POST['place_order'])
) {

    mysqli_begin_transaction($con);


    try {


        /* =============================================
           ORDER VALIDATION
        ============================================== */

        if (!$user_info) {
            throw new Exception(
                "Customer account information could not be verified. Please log in again."
            );
        }

        $address = trim($user_info['address'] ?? '');
        if (empty($address)) {
            throw new Exception(
                "Delivery address is required before placing an order. Please update your address in Account Settings."
            );
        }

        $payment_method = isset($_POST['payment_method'])
            ? trim($_POST['payment_method'])
            : '';

        if (empty($payment_method)) {
            throw new Exception(
                "Please select a payment method."
            );
        }

        if (!in_array($payment_method, ['Cash on Delivery', 'UPI'], true)) {
            throw new Exception(
                "Invalid payment method selected. Please choose Cash on Delivery or UPI."
            );
        }

        if (empty($cart_items) || $total_amount <= 0) {
            throw new Exception(
                "Your cart is empty or has invalid items."
            );
        }

        $saved_payment_method = $payment_method;
        $status = "Pending";


        /* =============================================
           CREATE ORDER
        ============================================== */

        $order_stmt = mysqli_prepare(
            $con,

            "INSERT INTO tbl_order
            (
                userid,
                total_amount,
                payment_method,
                status,
                order_date
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?,
                NOW()
            )"
        );


        if (!$order_stmt) {

            throw new Exception(
                "Unable to prepare order query."
            );
        }


        mysqli_stmt_bind_param(
            $order_stmt,
            "idss",
            $userid,
            $total_amount,
            $saved_payment_method,
            $status
        );


        if (
            !mysqli_stmt_execute(
                $order_stmt
            )
        ) {

            throw new Exception(
                "Order could not be created."
            );
        }


        $order_id =
            mysqli_insert_id($con);


        mysqli_stmt_close(
            $order_stmt
        );



        /* =============================================
           INSERT ORDER DETAILS
        ============================================== */

        $detail_stmt = mysqli_prepare(
            $con,

            "INSERT INTO tbl_order_detail
            (
                order_id,
                pid,
                quantity,
                price
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?
            )"
        );


        if (!$detail_stmt) {

            throw new Exception(
                "Unable to prepare order detail query."
            );
        }


        foreach (
            $cart_items as $item
        ) {


            $pid =
                (int) $item['pid'];


            $quantity =
                (int) $item['quantity'];


            $price =
                (float) $item['price'];


            mysqli_stmt_bind_param(
                $detail_stmt,
                "iiid",
                $order_id,
                $pid,
                $quantity,
                $price
            );


            if (
                !mysqli_stmt_execute(
                    $detail_stmt
                )
            ) {

                throw new Exception(
                    "Order product could not be saved."
                );
            }
        }


        mysqli_stmt_close(
            $detail_stmt
        );



        /* =============================================
           CLEAR CART
        ============================================== */

        $clear_stmt = mysqli_prepare(
            $con,

            "DELETE FROM tbl_cart
             WHERE userid = ?"
        );


        if (!$clear_stmt) {

            throw new Exception(
                "Unable to clear cart."
            );
        }


        mysqli_stmt_bind_param(
            $clear_stmt,
            "i",
            $userid
        );


        if (
            !mysqli_stmt_execute(
                $clear_stmt
            )
        ) {

            throw new Exception(
                "Cart could not be cleared."
            );
        }


        mysqli_stmt_close(
            $clear_stmt
        );



        /* =============================================
           COMMIT
        ============================================== */

        mysqli_commit($con);


        $order_success = true;
    } catch (
        Throwable $e
    ) {


        mysqli_rollback($con);


        $error_message =
            $e->getMessage();
    }
}


/* =====================================================
   AFTER SUCCESS
===================================================== */

if ($order_success) {

?>


    <div
        class="container py-5">


        <div
            class="row justify-content-center">


            <div
                class="col-lg-7 col-md-9">


                <div
                    class="card border-0 shadow-lg rounded-4 text-center overflow-hidden">


                    <!-- SUCCESS HEADER -->

                    <div
                        class="card-body p-5">


                        <div
                            class="mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle"
                            style="
                                width:90px;
                                height:90px;
                                font-size:42px;
                            ">


                            <i
                                class="bi bi-check-circle-fill text-success">
                            </i>


                        </div>



                        <div
                            class="text-uppercase text-success fw-bold"
                            style="
                                font-size:11px;
                                letter-spacing:2px;
                            ">

                            Order Confirmed

                        </div>


                        <h1
                            class="fw-bold mt-2 mb-3">


                            Thank You!


                        </h1>


                        <p
                            class="text-muted">


                            Your order has been placed
                            successfully.


                        </p>



                        <!-- ORDER ID & PAYMENT METHOD -->

                        <div
                            class="bg-light rounded-4 p-3 my-4">

                            <div class="row g-2 text-start">
                                <div class="col-sm-6 text-center text-sm-start">
                                    <div class="small text-muted mb-1">
                                        Order ID
                                    </div>
                                    <div class="fs-4 fw-bold text-dark">
                                        #<?php echo $order_id; ?>
                                    </div>
                                </div>
                                <div class="col-sm-6 text-center text-sm-end">
                                    <div class="small text-muted mb-1">
                                        Payment Method
                                    </div>
                                    <div class="fs-5 fw-bold text-dark">
                                        <?php if ($saved_payment_method === 'UPI') { ?>
                                            <i class="bi bi-phone text-primary me-1"></i> UPI
                                        <?php } else { ?>
                                            <i class="bi bi-cash-stack text-success me-1"></i> Cash on Delivery
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                        </div>



                        <!-- TOTAL -->

                        <div
                            class="mb-4">


                            <div
                                class="text-muted">

                                Total Amount

                            </div>


                            <div
                                class="text-success fs-3 fw-bold">


                                ₹<?php

                                    echo number_format(
                                        $total_amount,
                                        2
                                    );

                                    ?>


                            </div>


                        </div>



                        <!-- BUTTONS -->

                        <div
                            class="d-flex justify-content-center gap-2 flex-wrap">


                            <a
                                href="my_orders1.php"
                                class="btn btn-dark px-4 py-2 rounded-3">


                                <i
                                    class="bi bi-box-seam me-2">
                                </i>


                                My Orders


                            </a>


                            <a
                                href="product1.php"
                                class="btn btn-outline-dark px-4 py-2 rounded-3">


                                <i
                                    class="bi bi-bag me-2">
                                </i>


                                Continue Shopping


                            </a>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


<?php

} else {

?>


    <!-- =================================================
         CONFIRMATION PAGE
    ================================================== -->

    <div
        class="container py-5">


        <div
            class="row justify-content-center">


            <div
                class="col-xl-10">


                <div
                    class="card border-0 shadow-sm rounded-4 overflow-hidden">


                    <!-- HEADER -->

                    <div
                        class="card-header bg-dark text-white p-4">


                        <div
                            class="d-flex align-items-center">


                            <div
                                class="me-3">


                                <i
                                    class="bi bi-shield-check fs-2">
                                </i>


                            </div>


                            <div>


                                <h3
                                    class="mb-1 fw-bold">

                                    Confirm Your Order

                                </h3>


                                <p
                                    class="mb-0 text-white-50">

                                    Please review your items
                                    before placing the order.

                                </p>


                            </div>


                        </div>


                    </div>



                    <!-- BODY -->

                    <div
                        class="card-body p-4">


                        <?php if (
                            !empty($error_message)
                        ) { ?>


                            <div
                                class="alert alert-danger">


                                <i
                                    class="bi bi-exclamation-triangle-fill me-2">
                                </i>


                                <?php

                                echo htmlspecialchars(
                                    $error_message
                                );

                                ?>


                            </div>


                        <?php } ?>



                        <!-- CUSTOMER DETAILS -->

                        <div class="card border mb-4 rounded-3 bg-light">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="bi bi-person-circle fs-5 text-dark me-2"></i>
                                    <h5 class="mb-0 fw-bold">Customer Details</h5>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6 col-lg-3">
                                        <div class="small text-muted mb-1">Customer Name</div>
                                        <div class="fw-semibold text-dark">
                                            <i class="bi bi-person me-1 text-secondary"></i>
                                            <?php echo htmlspecialchars($user_info['username'] ?? 'N/A'); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="small text-muted mb-1">Email Address</div>
                                        <div class="fw-semibold text-dark">
                                            <i class="bi bi-envelope me-1 text-secondary"></i>
                                            <?php echo htmlspecialchars($user_info['email'] ?? 'N/A'); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="small text-muted mb-1">Mobile Number</div>
                                        <div class="fw-semibold text-dark">
                                            <i class="bi bi-telephone me-1 text-secondary"></i>
                                            <?php echo htmlspecialchars($user_info['mobileno'] ?? 'N/A'); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="small text-muted mb-1">Delivery Address</div>
                                        <div class="fw-semibold text-dark">
                                            <i class="bi bi-geo-alt me-1 text-secondary"></i>
                                            <?php echo htmlspecialchars(!empty($user_info['address']) ? $user_info['address'] : 'No address provided'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- PRODUCTS -->

                        <div
                            class="table-responsive">


                            <table
                                class="table align-middle">


                                <thead
                                    class="table-light">


                                    <tr>

                                        <th>
                                            Product
                                        </th>

                                        <th>
                                            Price
                                        </th>

                                        <th>
                                            Quantity
                                        </th>

                                        <th
                                            class="text-end">
                                            Subtotal
                                        </th>

                                    </tr>


                                </thead>


                                <tbody>


                                    <?php foreach (
                                        $cart_items as $item
                                    ) { ?>


                                        <?php

                                        $image =
                                            trim(
                                                $item['pic']
                                            );


                                        if (
                                            !empty($image)
                                        ) {

                                            $image_path =
                                                'uploads/' .
                                                basename(
                                                    str_replace(
                                                        "\\",
                                                        "/",
                                                        $image
                                                    )
                                                );
                                        } else {

                                            $image_path =
                                                'uploads/no-image.jpg';
                                        }


                                        $subtotal =
                                            $item['price']
                                            *
                                            $item['quantity'];

                                        ?>


                                        <tr>


                                            <!-- PRODUCT -->

                                            <td>


                                                <div
                                                    class="d-flex align-items-center">


                                                    <div
                                                        style="
                                                        width:65px;
                                                        height:65px;
                                                        overflow:hidden;
                                                        border-radius:12px;
                                                        background:#f5f5f5;
                                                        flex-shrink:0;
                                                    ">


                                                        <img
                                                            src="<?php

                                                                    echo htmlspecialchars(
                                                                        $image_path
                                                                    );

                                                                    ?>"
                                                            alt="<?php

                                                                    echo htmlspecialchars(
                                                                        $item['pname']
                                                                    );

                                                                    ?>"
                                                            style="
                                                            width:100%;
                                                            height:100%;
                                                            object-fit:cover;
                                                            display:block;
                                                        "
                                                            onerror="
                                                            this.onerror=null;
                                                            this.src='uploads/no-image.jpg';
                                                        ">


                                                    </div>


                                                    <div
                                                        class="ms-3 fw-semibold">


                                                        <?php

                                                        echo htmlspecialchars(
                                                            $item['pname']
                                                        );

                                                        ?>


                                                    </div>


                                                </div>


                                            </td>



                                            <!-- PRICE -->

                                            <td>

                                                ₹<?php

                                                    echo number_format(
                                                        $item['price'],
                                                        2
                                                    );

                                                    ?>

                                            </td>



                                            <!-- QUANTITY -->

                                            <td>


                                                <span
                                                    class="badge bg-secondary">


                                                    <?php

                                                    echo $item['quantity'];

                                                    ?>


                                                </span>


                                            </td>



                                            <!-- SUBTOTAL -->

                                            <td
                                                class="text-end fw-bold">


                                                ₹<?php

                                                    echo number_format(
                                                        $subtotal,
                                                        2
                                                    );

                                                    ?>


                                            </td>


                                        </tr>


                                    <?php } ?>


                                </tbody>


                            </table>


                        </div>



                        <!-- TOTAL -->

                        <div
                            class="border-top pt-4 mt-3">


                            <div
                                class="row justify-content-end">


                                <div
                                    class="col-md-5 col-lg-4">


                                    <div
                                        class="d-flex justify-content-between mb-2">


                                        <span
                                            class="text-muted">


                                            Items


                                        </span>


                                        <strong>


                                            <?php

                                            echo count(
                                                $cart_items
                                            );

                                            ?>


                                        </strong>


                                    </div>



                                    <div
                                        class="d-flex justify-content-between align-items-center">


                                        <span
                                            class="fw-semibold">


                                            Grand Total


                                        </span>


                                        <span
                                            class="text-success fs-4 fw-bold">


                                            ₹<?php

                                                echo number_format(
                                                    $total_amount,
                                                    2
                                                );

                                                ?>


                                        </span>


                                    </div>


                                </div>


                            </div>


                        </div>



                        <!-- FORM -->
                        <form method="POST">

                            <!-- PAYMENT METHOD -->
                            <div class="card border my-4 rounded-3 bg-light">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="bi bi-wallet2 fs-5 text-dark me-2"></i>
                                        <h5 class="mb-0 fw-bold">Payment Method</h5>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="d-block border rounded-3 p-3 bg-white h-100" style="cursor: pointer;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_cod" value="Cash on Delivery" checked>
                                                    <label class="form-check-label fw-bold text-dark ms-1" for="pay_cod" style="cursor: pointer;">
                                                        <i class="bi bi-cash-stack text-success fs-5 me-1"></i> Cash on Delivery
                                                    </label>
                                                </div>
                                                <div class="small text-muted mt-2 ps-4">
                                                    Pay with cash when your package arrives at your delivery address.
                                                </div>
                                            </label>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="d-block border rounded-3 p-3 bg-white h-100" style="cursor: pointer;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_upi" value="UPI">
                                                    <label class="form-check-label fw-bold text-dark ms-1" for="pay_upi" style="cursor: pointer;">
                                                        <i class="bi bi-phone text-primary fs-5 me-1"></i> UPI
                                                    </label>
                                                </div>
                                                <div class="small text-muted mt-2 ps-4">
                                                    Pay using UPI (Google Pay, PhonePe, Paytm, BHIM, etc.).
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ACTIONS -->
                            <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
                                <a href="cart1.php" class="btn btn-outline-secondary px-4 rounded-3">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Back to Cart
                                </a>

                                <button type="submit" name="place_order" class="btn btn-dark px-4 py-2 rounded-3">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Place Order
                                </button>
                            </div>

                        </form>


                    </div>


                </div>


            </div>


        </div>


    </div>


<?php

}

?>


<?php

include "footer.php";

?>