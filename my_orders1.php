<?php

include 'header.php';
include 'connect1.php';


/* =========================================
   CHECK LOGIN
========================================= */

if (!isset($_SESSION['userid'])) {

    header("Location: login2.php");
    exit();
}


$userid = $_SESSION['userid'];


/* =========================================
   GET USER ORDERS
========================================= */

$query = "
    SELECT *
    FROM tbl_order
    WHERE userid='$userid'
    ORDER BY order_id DESC
";


$result = mysqli_query(
    $con,
    $query
);

?>


<style>
    /* =========================================
   MY ORDERS PAGE
========================================= */

    .orders-page {

        padding: 55px 0;

    }


    .orders-title {

        font-size: 36px;

        font-weight: 800;

        color: #181818;

        letter-spacing: -.7px;

    }


    .orders-subtitle {

        color: #777;

        font-size: 14px;

    }


    /* =========================================
   ORDER CARD
========================================= */

    .order-card {

        border: 1px solid #eeeeee !important;

        border-radius: 18px !important;

        overflow: hidden;

        background: #fff;

        box-shadow:
            0 8px 28px rgba(0, 0, 0, .06) !important;

    }


    /* =========================================
   ORDER HEADER
========================================= */

    .order-header {

        background: #181818;

        color: #fff;

        padding: 18px 22px;

    }


    .order-number {

        font-size: 18px;

        font-weight: 800;

    }


    .order-date {

        font-size: 13px;

        color: rgba(255, 255, 255, .7);

    }


    /* =========================================
   STATUS
========================================= */

    .order-status {

        font-size: 12px;

        font-weight: 700;

        padding: 7px 12px;

        border-radius: 50px;

    }


    /* =========================================
   PRODUCT TABLE
========================================= */

    .order-card .table {

        margin-bottom: 0;

    }


    .product-image-wrap {

        width: 72px;

        height: 72px;

        flex-shrink: 0;

        overflow: hidden;

        border-radius: 12px;

        background: #f5f5f5;

    }


    .product-order-image {

        width: 100%;

        height: 100%;

        object-fit: cover;

        display: block;

    }


    .product-name {

        font-size: 14px;

        font-weight: 700;

        color: #222;

    }


    /* =========================================
   PRICE
========================================= */

    .order-price {

        font-weight: 700;

        color: #333;

    }


    .order-subtotal {

        font-weight: 800;

        color: #111;

    }


    /* =========================================
   TOTAL
========================================= */

    .order-total-box {

        border-top: 1px solid #eeeeee;

        padding: 18px 22px;

        background: #fafafa;

    }


    .total-label {

        color: #777;

        font-size: 13px;

    }


    .total-price {

        color: #198754;

        font-size: 25px;

        font-weight: 900;

    }


    /* =========================================
   EMPTY STATE
========================================= */

    .empty-orders {

        text-align: center;

        padding: 70px 20px;

    }


    .empty-orders-icon {

        width: 75px;

        height: 75px;

        margin: 0 auto 20px;

        border-radius: 50%;

        background: #f5f5f5;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 30px;

        color: #777;

    }


    /* =========================================
   MOBILE
========================================= */

    @media(max-width:575px) {

        .orders-page {

            padding: 35px 0;

        }


        .orders-title {

            font-size: 28px;

        }


        .order-header {

            padding: 15px;

        }


        .order-card .table {

            font-size: 13px;

        }


        .product-image-wrap {

            width: 58px;

            height: 58px;

        }


        .order-total-box {

            padding: 16px;

        }

    }
</style>



<!-- =========================================
     MAIN PAGE
========================================= -->

<div class="orders-page">


    <div class="container">


        <!-- =====================================
             PAGE HEADING
        ====================================== -->

        <div class="text-center mb-5">

            <div
                class="text-uppercase text-muted fw-bold"
                style="
                    font-size:11px;
                    letter-spacing:2px;
                ">

                Your Shopping Journey

            </div>


            <h1 class="orders-title mb-2">

                My Orders

            </h1>


            <p class="orders-subtitle mb-0">

                Track your purchases and view
                your complete order history.

            </p>

        </div>



        <?php

        if (
            $result &&
            mysqli_num_rows($result) > 0
        ) {

            while (
                $order =
                mysqli_fetch_assoc($result)
            ) {

        ?>


                <!-- =================================
                 ORDER CARD
            ================================== -->

                <div
                    class="card order-card mb-4">


                    <!-- =================================
                     ORDER HEADER
                ================================== -->

                    <div class="order-header">


                        <div
                            class="row align-items-center">


                            <!-- ORDER -->

                            <div
                                class="col-md-4 mb-2 mb-md-0">


                                <div
                                    class="small text-white-50">

                                    Order

                                </div>


                                <div
                                    class="order-number">

                                    #<?php

                                        echo $order['order_id'];

                                        ?>

                                </div>


                            </div>



                            <!-- DATE -->

                            <div
                                class="col-md-4 mb-2 mb-md-0">


                                <div
                                    class="small text-white-50">

                                    Order Date

                                </div>


                                <div
                                    class="order-date">


                                    <i
                                        class="fa-regular fa-calendar me-1">
                                    </i>


                                    <?php

                                    echo date(
                                        "d-m-Y",
                                        strtotime(
                                            $order['order_date']
                                        )
                                    );

                                    ?>


                                </div>


                            </div>



                            <!-- STATUS -->

                            <div
                                class="col-md-4 text-md-end">


                                <div
                                    class="small text-white-50 mb-1">

                                    Status

                                </div>


                                <?php

                                if (
                                    $order['status'] ==
                                    "Pending"
                                ) {

                                    echo '
                                <span class="badge bg-warning text-dark order-status">
                                    <i class="fa-solid fa-clock me-1"></i>
                                    Pending
                                </span>';
                                } elseif (
                                    $order['status'] ==
                                    "Confirmed"
                                ) {

                                    echo '
                                <span class="badge bg-primary order-status">
                                    <i class="fa-solid fa-circle-check me-1"></i>
                                    Confirmed
                                </span>';
                                } elseif (
                                    $order['status'] ==
                                    "Processing"
                                ) {

                                    echo '
                                <span class="badge bg-primary order-status">
                                    <i class="fa-solid fa-gear me-1"></i>
                                    Processing
                                </span>';
                                } elseif (
                                    $order['status'] ==
                                    "Shipped"
                                ) {

                                    echo '
                                <span class="badge bg-info text-dark order-status">
                                    <i class="fa-solid fa-truck me-1"></i>
                                    Shipped
                                </span>';
                                } elseif (
                                    $order['status'] ==
                                    "Delivered"
                                ) {

                                    echo '
                                <span class="badge bg-success order-status">
                                    <i class="fa-solid fa-box-open me-1"></i>
                                    Delivered
                                </span>';
                                } elseif (
                                    $order['status'] ==
                                    "Cancelled"
                                ) {

                                    echo '
                                <span class="badge bg-danger order-status">
                                    <i class="fa-solid fa-xmark me-1"></i>
                                    Cancelled
                                </span>';
                                } else {

                                    echo '
                                <span class="badge bg-secondary order-status">
                                    ' .
                                        htmlspecialchars(
                                            $order['status']
                                        )
                                        .
                                        '</span>';
                                }

                                ?>


                            </div>


                        </div>


                    </div>



                    <!-- =================================
                     ORDER BODY
                ================================== -->

                    <div class="card-body p-0">


                        <?php

                        $order_id =
                            $order['order_id'];


                        /*
                     * Product image is loaded
                     * from uploads/
                     *
                     * Product price uses
                     * tbl_product.pprice
                     */

                        $detail_query = "
                        SELECT
                            od.*,
                            p.pname,
                            p.pic,
                            p.pprice

                        FROM tbl_order_detail od

                        INNER JOIN tbl_product p
                        ON od.pid = p.pid

                        WHERE od.order_id='$order_id'
                    ";


                        $detail_result =
                            mysqli_query(
                                $con,
                                $detail_query
                            );

                        ?>


                        <div class="table-responsive">


                            <table
                                class="table table-hover align-middle mb-0">


                                <thead
                                    class="table-light">


                                    <tr>


                                        <th
                                            class="px-4">

                                            Product

                                        </th>


                                        <th>

                                            Price

                                        </th>


                                        <th>

                                            Quantity

                                        </th>


                                        <th>

                                            Subtotal

                                        </th>


                                    </tr>


                                </thead>


                                <tbody>


                                    <?php

                                    if (
                                        $detail_result &&
                                        mysqli_num_rows(
                                            $detail_result
                                        ) > 0
                                    ) {


                                        while (
                                            $product =
                                            mysqli_fetch_assoc(
                                                $detail_result
                                            )
                                        ) {


                                    ?>


                                            <tr>


                                                <!-- PRODUCT -->

                                                <td
                                                    class="px-4">


                                                    <div
                                                        class="d-flex align-items-center">


                                                        <?php

                                                        $image =
                                                            trim(
                                                                $product['pic']
                                                            );


                                                        if (
                                                            !empty($image)
                                                        ) {


                                                            if (
                                                                strpos(
                                                                    $image,
                                                                    'uploads/'
                                                                ) === 0
                                                            ) {

                                                                $image_path =
                                                                    $image;
                                                            } else {

                                                                $image_path =
                                                                    'uploads/' .
                                                                    basename(
                                                                        $image
                                                                    );
                                                            }
                                                        } else {

                                                            $image_path =
                                                                'uploads/no-image.jpg';
                                                        }

                                                        ?>


                                                        <div
                                                            class="product-image-wrap me-3">


                                                            <img
                                                                src="<?php

                                                                        echo htmlspecialchars(
                                                                            $image_path
                                                                        );

                                                                        ?>"
                                                                class="product-order-image"
                                                                alt="<?php

                                                                        echo htmlspecialchars(
                                                                            $product['pname']
                                                                        );

                                                                        ?>"
                                                                onerror="
                                                        this.onerror=null;
                                                        this.src='uploads/no-image.jpg';
                                                    ">


                                                        </div>


                                                        <div
                                                            class="product-name">


                                                            <?php

                                                            echo htmlspecialchars(
                                                                $product['pname']
                                                            );

                                                            ?>


                                                        </div>


                                                    </div>


                                                </td>



                                                <!-- PRICE -->

                                                <td
                                                    class="order-price">


                                                    ₹<?php

                                                        echo number_format(
                                                            $product['pprice'],
                                                            2
                                                        );

                                                        ?>


                                                </td>



                                                <!-- QUANTITY -->

                                                <td>


                                                    <span
                                                        class="badge bg-secondary">

                                                        <?php

                                                        echo $product['quantity'];

                                                        ?>

                                                    </span>


                                                </td>



                                                <!-- SUBTOTAL -->

                                                <td
                                                    class="order-subtotal">


                                                    ₹<?php

                                                        $subtotal =
                                                            $product['pprice']
                                                            *
                                                            $product['quantity'];


                                                        echo number_format(
                                                            $subtotal,
                                                            2
                                                        );

                                                        ?>


                                                </td>


                                            </tr>


                                        <?php

                                        }
                                    } else {

                                        ?>


                                        <tr>


                                            <td
                                                colspan="4"
                                                class="text-center py-4 text-muted">


                                                No products found.


                                            </td>


                                        </tr>


                                    <?php

                                    }

                                    ?>


                                </tbody>


                            </table>


                        </div>


                    </div>



                    <!-- =================================
                     TOTAL
                ================================== -->

                    <div
                        class="order-total-box">


                        <div
                            class="d-flex justify-content-between align-items-center">


                            <div>


                                <div class="total-label">

                                    Order Total

                                </div>


                                <small
                                    class="text-muted d-block">

                                    Payment: <strong class="text-dark"><?php echo htmlspecialchars($order['payment_method'] ?? 'Cash on Delivery'); ?></strong>

                                </small>


                            </div>


                            <div
                                class="text-end">


                                <div
                                    class="total-price">


                                    ₹<?php

                                        echo number_format(
                                            $order['total_amount'],
                                            2
                                        );

                                        ?>


                                </div>


                            </div>


                        </div>


                    </div>


                </div>


            <?php

            }
        } else {

            ?>


            <!-- =================================
                 EMPTY ORDERS
            ================================== -->

            <div
                class="empty-orders">


                <div
                    class="empty-orders-icon">

                    <i
                        class="fa-solid fa-box-open">
                    </i>

                </div>


                <h3 class="fw-bold">

                    No Orders Yet

                </h3>


                <p
                    class="text-muted mb-4">

                    You haven't placed any orders yet.
                    Start shopping and your orders will
                    appear here.

                </p>


                <a
                    href="home.php"
                    class="btn btn-dark px-4 py-2 rounded-3">


                    <i
                        class="fa-solid fa-bag-shopping me-2">
                    </i>


                    Start Shopping


                </a>


            </div>


        <?php

        }

        ?>


    </div>


</div>



<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>


<?php

include 'footer.php';

?>