<?php
include 'header.php';

/* =========================================
   GET ORDER ID SAFELY
========================================= */

$order_id = isset($_GET['order_id'])
    ? intval($_GET['order_id'])
    : 0;
?>

<div class="container text-center mt-5 mb-5">

    <?php if ($order_id > 0) { ?>

        <div class="alert alert-success">

            <h1>Order Confirmed!</h1>

            <p class="fs-5">
                Thank you for your order.
            </p>

            <p>
                Your Order ID is:
                <strong>#<?php echo $order_id; ?></strong>
            </p>

            <div class="mt-4">

                <a href="home.php" class="btn btn-primary me-2">
                    Continue Shopping
                </a>

                <a href="my_orders.php" class="btn btn-success">
                    My Orders
                </a>

            </div>

        </div>

    <?php } else { ?>

        <div class="alert alert-warning">

            <h3>Order Information Not Found</h3>

            <p>
                We could not find your order ID.
            </p>

            <div class="mt-3">

                <a href="home.php" class="btn btn-primary me-2">
                    Continue Shopping
                </a>

                <a href="my_orders.php" class="btn btn-success">
                    My Orders
                </a>

            </div>

        </div>

    <?php } ?>

</div>

<?php
include 'footer.php';
?>