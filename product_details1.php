<?php

include "header.php";
include "connect1.php";


/* =====================================================
   CHECK PRODUCT ID
===================================================== */

if (
    !isset($_GET['pid']) ||
    !is_numeric($_GET['pid'])
) {

    header("Location: home.php");
    exit();
}

$pid = (int) $_GET['pid'];


/* =====================================================
   GET PRODUCT
===================================================== */

$query = "
    SELECT
        p.*,
        c.cname
    FROM tbl_product p
    LEFT JOIN tbl_category c
        ON p.cid = c.cid
    WHERE p.pid = $pid
    LIMIT 1
";

$result = mysqli_query($con, $query);


if (
    !$result ||
    mysqli_num_rows($result) == 0
) {

    header("Location: home.php");
    exit();
}


$product = mysqli_fetch_assoc($result);


/* =====================================================
   PRODUCT DATA
===================================================== */

$product_name = isset($product['pname'])
    ? $product['pname']
    : 'Product';


$price = isset($product['pprice'])
    ? (float)$product['pprice']
    : 0;


$mrp = isset($product['pmrp'])
    ? (float)$product['pmrp']
    : 0;


$discount = isset($product['discount'])
    ? (float)$product['discount']
    : 0;


$description = isset($product['description'])
    ? $product['description']
    : '';


$product_image = isset($product['pic'])
    ? trim((string)$product['pic'])
    : '';


$category = isset($product['cname'])
    ? trim((string)$product['cname'])
    : '';


$gender = isset($product['gender'])
    ? trim((string)$product['gender'])
    : '';


$material = isset($product['material'])
    ? trim((string)$product['material'])
    : '';


/* =====================================================
   BEST SELLER
===================================================== */

$bestseller = 0;

if (isset($product['best_seller'])) {

    $bestseller = $product['best_seller'];
} elseif (isset($product['bestseller'])) {

    $bestseller = $product['bestseller'];
}


$isBestSeller =
    $bestseller == 1 ||
    $bestseller === '1' ||
    strtolower((string)$bestseller) === 'yes';


/* =====================================================
   DISCOUNT CALCULATION
===================================================== */

if (
    $discount <= 0 &&
    $mrp > $price &&
    $mrp > 0
) {

    $discount = round(
        (($mrp - $price) / $mrp) * 100
    );
}


/* =====================================================
   SAVE AMOUNT
===================================================== */

$saveAmount = 0;

if (
    $mrp > $price &&
    $mrp > 0
) {

    $saveAmount = $mrp - $price;
}


/* =====================================================
   IMAGE PATH
===================================================== */

$imagePath = "";

if (!empty($product_image)) {

    $imagePath =
        "uploads/" .
        basename(
            str_replace(
                "\\",
                "/",
                $product_image
            )
        );
}

?>



<style>
    /* =====================================================
   SOLEX PRODUCT DETAILS PAGE
===================================================== */

    .solex-details-page {

        background: #f5f6f7;

        padding: 45px 15px 70px;

        min-height: 100vh;

    }


    /* =====================================================
   MAIN WRAPPER
===================================================== */

    .solex-details-wrap {

        width: 100%;

        max-width: 1580px;

        margin: 0 auto;

    }


    /* =====================================================
   MAIN CARD
===================================================== */

    .solex-details-card {

        background: #ffffff;

        border-radius: 28px;

        overflow: hidden;

        border: 1px solid #eceeef;

        box-shadow:
            0 12px 35px rgba(0, 0, 0, .07);

    }


    /* =====================================================
   IMAGE SIDE
===================================================== */

    .solex-image-side {

        position: relative;

        width: 100%;

        height: 675px;

        background: #f4f4f4;

        overflow: hidden;

    }


    .solex-product-image {

        width: 100%;

        height: 100%;

        object-fit: cover;

        object-position: center;

        display: block;

    }


    /* =====================================================
   IMAGE FALLBACK
===================================================== */

    .solex-image-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #a3a7aa;

        background: #f3f4f4;

    }


    .solex-image-placeholder i {

        font-size: 70px;

    }


    /* =====================================================
   BADGES
===================================================== */

    .solex-image-badges {

        position: absolute;

        top: 22px;

        left: 22px;

        right: 22px;

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

        pointer-events: none;

    }


    .solex-badge {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 8px 14px;

        border-radius: 50px;

        font-size: 12px;

        font-weight: 800;

        box-shadow:
            0 5px 15px rgba(0, 0, 0, .10);

    }


    .solex-best-badge {

        background: #fff6cf;

        border: 1px solid #efd780;

        color: #735600;

    }


    .solex-discount-badge {

        background: #16a34a;

        color: #fff;

    }


    /* =====================================================
   RIGHT SIDE
===================================================== */

    .solex-right-side {

        padding: 35px 42px 32px;

        height: 100%;

    }


    /* =====================================================
   BRAND / CATEGORY
===================================================== */

    .solex-category-top {

        color: #92989c;

        font-size: 13px;

        font-weight: 600;

        text-transform: uppercase;

        letter-spacing: 1px;

        margin-bottom: 10px;

    }


    /* =====================================================
   PRODUCT TITLE
===================================================== */

    .solex-product-title {

        color: #111827;

        font-size:
            clamp(30px, 3vw, 47px);

        font-weight: 800;

        line-height: 1.12;

        letter-spacing: -.8px;

        margin-bottom: 22px;

    }


    /* =====================================================
   PRICE
===================================================== */

    .solex-price-row {

        display: flex;

        align-items: center;

        gap: 14px;

        flex-wrap: wrap;

        margin-bottom: 24px;

    }


    .solex-old-price {

        color: #a0a4a7;

        font-size: 18px;

    }


    .solex-current-price {

        color: #087f3e;

        font-size: 38px;

        line-height: 1;

        font-weight: 900;

    }


    /* =====================================================
   SAVE
===================================================== */

    .solex-save-box {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        background: #edfaf2;

        color: #087c3b;

        border: 1px solid #c8f0d6;

        padding: 9px 15px;

        border-radius: 50px;

        font-size: 13px;

        font-weight: 800;

        margin-bottom: 28px;

    }


    /* =====================================================
   INFORMATION GRID
===================================================== */

    .solex-info-grid {

        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 14px;

        margin-bottom: 28px;

    }


    .solex-info-card {

        background: #fafafa;

        border: 1px solid #f0f1f2;

        border-radius: 15px;

        padding: 19px 17px;

        min-height: 94px;

    }


    .solex-info-label {

        color: #a0a5a8;

        font-size: 12px;

        font-weight: 500;

        text-transform: uppercase;

        letter-spacing: .7px;

        margin-bottom: 10px;

    }


    .solex-info-value {

        color: #111827;

        font-size: 16px;

        font-weight: 800;

        line-height: 1.3;

        word-break: break-word;

    }


    /* =====================================================
   DIVIDER
===================================================== */

    .solex-content-divider {

        border-top: 1px solid #eeeeee;

        margin: 0 0 28px;

    }


    /* =====================================================
   DESCRIPTION
===================================================== */

    .solex-description-title {

        color: #4c555b;

        font-size: 23px;

        font-weight: 800;

        margin-bottom: 17px;

    }


    .solex-description {

        color: #737a7e;

        font-size: 14px;

        line-height: 1.9;

        margin-bottom: 28px;

    }


    /* =====================================================
   ACTIONS
===================================================== */

    .solex-action-row {

        display: flex;

        gap: 18px;

        align-items: stretch;

        margin-bottom: 28px;

    }


    .solex-action-row .btn {

        min-height: 60px;

        border-radius: 14px;

        font-size: 15px;

        font-weight: 800;

        display: flex;

        align-items: center;

        justify-content: center;

        transition:
            transform .2s ease,
            box-shadow .2s ease;

    }


    .solex-add-cart {

        flex: 1;

        background: #20252b !important;

        border-color: #20252b !important;

        color: #ffffff !important;

    }


    .solex-add-cart:hover {

        background: #111518 !important;

        border-color: #111518 !important;

        color: #fff !important;

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(0, 0, 0, .14);

    }


    .solex-continue {

        min-width: 225px;

        background: #fff !important;

        color: #20252b !important;

        border: 1px solid #343a40 !important;

    }


    .solex-continue:hover {

        background: #f7f7f7 !important;

        color: #20252b !important;

        transform: translateY(-2px);

    }


    /* =====================================================
   BACK BUTTON
===================================================== */

    .solex-back-products {

        color: #4f575c;

        text-decoration: none;

        font-size: 15px;

        font-weight: 700;

        display: inline-flex;

        align-items: center;

        gap: 8px;

        transition: .2s ease;

    }


    .solex-back-products:hover {

        color: #111827;

        gap: 12px;

    }


    /* =====================================================
   BOTTOM FEATURES
===================================================== */

    .solex-features {

        border-top: 1px solid #eeeeee;

        margin-top: 28px;

        padding-top: 25px;

        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 18px;

    }


    .solex-feature {

        display: flex;

        align-items: center;

        gap: 10px;

    }


    .solex-feature-icon {

        width: 40px;

        height: 40px;

        border-radius: 11px;

        background: #f0f8f4;

        color: #198754;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 16px;

        flex-shrink: 0;

    }


    .solex-feature-text {

        color: #697176;

        font-size: 12px;

        line-height: 1.4;

    }


    .solex-feature-text strong {

        color: #252a2d;

        display: block;

        font-size: 13px;

        margin-bottom: 2px;

    }


    /* =====================================================
   RESPONSIVE
===================================================== */

    @media (max-width: 1199px) {

        .solex-image-side {

            height: 610px;

        }

        .solex-right-side {

            padding: 32px;

        }

    }


    @media (max-width: 991px) {

        .solex-image-side {

            height: 480px;

        }

        .solex-product-image {

            height: 480px;

        }

        .solex-right-side {

            padding: 30px;

        }

    }


    @media (max-width: 575px) {

        .solex-details-page {

            padding:
                20px 10px 40px;

        }


        .solex-details-card {

            border-radius: 18px;

        }


        .solex-image-side {

            height: 340px;

        }


        .solex-product-image {

            height: 340px;

        }


        .solex-image-badges {

            top: 13px;

            left: 13px;

            right: 13px;

        }


        .solex-badge {

            padding:
                7px 10px;

            font-size: 10px;

        }


        .solex-right-side {

            padding:
                25px 18px 25px;

        }


        .solex-product-title {

            font-size: 31px;

        }


        .solex-current-price {

            font-size: 29px;

        }


        .solex-old-price {

            font-size: 14px;

        }


        .solex-info-grid {

            grid-template-columns: 1fr;

            gap: 10px;

        }


        .solex-action-row {

            flex-direction: column;

            gap: 10px;

        }


        .solex-continue {

            min-width: 0;

        }


        .solex-features {

            grid-template-columns: 1fr;

            gap: 12px;

        }

    }
</style>



<!-- =====================================================
     SOLEX PRODUCT DETAILS
===================================================== -->

<section class="solex-details-page">


    <div class="container-fluid">


        <div class="solex-details-wrap">


            <div class="solex-details-card">


                <div class="row g-0">


                    <!-- =========================================
                         LEFT PRODUCT IMAGE
                    ========================================== -->

                    <div class="col-lg-6">


                        <div
                            class="solex-image-side">


                            <?php if (
                                !empty($imagePath)
                            ) { ?>


                                <img
                                    src="<?php
                                            echo htmlspecialchars(
                                                $imagePath
                                            );
                                            ?>"
                                    class="solex-product-image"
                                    alt="<?php
                                            echo htmlspecialchars(
                                                $product_name
                                            );
                                            ?>"
                                    onerror="
                                        this.onerror=null;
                                        this.style.display='none';
                                        this.parentElement.innerHTML +=
                                        '<div class=\'solex-image-placeholder\'><i class=\'bi bi-image\'></i></div>';
                                    ">


                            <?php } else { ?>


                                <div
                                    class="solex-image-placeholder">


                                    <i
                                        class="bi bi-image">
                                    </i>


                                </div>


                            <?php } ?>



                            <!-- BADGES -->

                            <div
                                class="solex-image-badges">


                                <div>


                                    <?php if (
                                        $isBestSeller
                                    ) { ?>


                                        <span
                                            class="solex-badge solex-best-badge">


                                            <i
                                                class="bi bi-star-fill">
                                            </i>


                                            Best Seller


                                        </span>


                                    <?php } ?>


                                </div>



                                <div>


                                    <?php if (
                                        $discount > 0
                                    ) { ?>


                                        <span
                                            class="solex-badge solex-discount-badge">


                                            <?php

                                            echo number_format(
                                                $discount,
                                                0
                                            );

                                            ?>% OFF


                                        </span>


                                    <?php } ?>


                                </div>


                            </div>


                        </div>


                    </div>



                    <!-- =========================================
                         RIGHT PRODUCT DETAILS
                    ========================================== -->

                    <div class="col-lg-6">


                        <div
                            class="solex-right-side">


                            <!-- CATEGORY -->

                            <div
                                class="solex-category-top">


                                <?php

                                echo !empty($category)

                                    ? htmlspecialchars($category)

                                    : "SoleX Footwear";

                                ?>


                            </div>



                            <!-- TITLE -->

                            <h1
                                class="solex-product-title">


                                <?php

                                echo htmlspecialchars(
                                    $product_name
                                );

                                ?>


                            </h1>



                            <!-- PRICE -->

                            <div
                                class="solex-price-row">


                                <?php if (
                                    $mrp > $price
                                ) { ?>


                                    <span
                                        class="solex-old-price text-decoration-line-through">


                                        ₹<?php

                                            echo number_format(
                                                $mrp,
                                                0
                                            );

                                            ?>


                                    </span>


                                <?php } ?>


                                <span
                                    class="solex-current-price">


                                    ₹<?php

                                        echo number_format(
                                            $price,
                                            0
                                        );

                                        ?>


                                </span>


                            </div>



                            <!-- SAVE -->

                            <?php if (
                                $saveAmount > 0
                            ) { ?>


                                <div>


                                    <span
                                        class="solex-save-box">


                                        <i
                                            class="bi bi-tag-fill">
                                        </i>


                                        Save ₹<?php

                                                echo number_format(
                                                    $saveAmount,
                                                    0
                                                );

                                                ?>


                                    </span>


                                </div>


                            <?php } ?>



                            <!-- =================================
                                 INFORMATION CARDS
                            ================================== -->

                            <div
                                class="solex-info-grid">


                                <!-- GENDER -->

                                <div
                                    class="solex-info-card">


                                    <div
                                        class="solex-info-label">

                                        Gender

                                    </div>


                                    <div
                                        class="solex-info-value">


                                        <?php

                                        echo !empty($gender)

                                            ? htmlspecialchars(
                                                $gender
                                            )

                                            : "-";

                                        ?>


                                    </div>


                                </div>



                                <!-- SIZE / MATERIAL -->

                                <div
                                    class="solex-info-card">


                                    <div
                                        class="solex-info-label">

                                        Size

                                    </div>


                                    <div
                                        class="solex-info-value">


                                        <?php

                                        echo !empty($material)

                                            ? htmlspecialchars(
                                                $material
                                            )

                                            : "-";

                                        ?>


                                    </div>


                                </div>



                                <!-- CATEGORY -->

                                <div
                                    class="solex-info-card">


                                    <div
                                        class="solex-info-label">

                                        Category

                                    </div>


                                    <div
                                        class="solex-info-value">


                                        <?php

                                        echo !empty($category)

                                            ? htmlspecialchars(
                                                $category
                                            )

                                            : "Footwear";

                                        ?>


                                    </div>


                                </div>



                                <!-- PRODUCT ID -->

                                <div
                                    class="solex-info-card">


                                    <div
                                        class="solex-info-label">

                                        Product ID

                                    </div>


                                    <div
                                        class="solex-info-value">


                                        #<?php

                                            echo $pid;

                                            ?>


                                    </div>


                                </div>


                            </div>



                            <!-- DIVIDER -->

                            <div
                                class="solex-content-divider">
                            </div>



                            <!-- =================================
                                 DESCRIPTION
                            ================================== -->

                            <h2
                                class="solex-description-title">


                                Product Description


                            </h2>


                            <div
                                class="solex-description">


                                <?php

                                if (
                                    !empty(trim(
                                            $description
                                        ))
                                ) {

                                    echo nl2br(
                                        htmlspecialchars(
                                            $description
                                        )
                                    );
                                } else {

                                    echo "Designed for everyday movement, comfort and style. Discover the perfect pair from the SoleX footwear collection.";
                                }

                                ?>


                            </div>



                            <!-- =================================
                                 ACTION BUTTONS
                            ================================== -->

                            <div
                                class="solex-action-row">


                                <a
                                    href="add_to_cart1.php?pid=<?php echo $pid; ?>"
                                    class="btn solex-add-cart">


                                    <i
                                        class="bi bi-cart3 me-2">
                                    </i>


                                    Add to Cart


                                </a>



                                <a
                                    href="product1.php"
                                    class="btn solex-continue">


                                    Continue Shopping


                                </a>


                            </div>



                            <!-- BACK -->

                            <a
                                href="product1.php"
                                class="solex-back-products">


                                <i
                                    class="bi bi-arrow-left">
                                </i>


                                Back to Products


                            </a>



                            <!-- =================================
                                 FEATURES
                            ================================== -->

                            <div
                                class="solex-features">


                                <div
                                    class="solex-feature">


                                    <div
                                        class="solex-feature-icon">


                                        <i
                                            class="bi bi-shield-check">
                                        </i>


                                    </div>


                                    <div
                                        class="solex-feature-text">


                                        <strong>
                                            Trusted Quality
                                        </strong>


                                        Quality footwear
                                        from SoleX.


                                    </div>


                                </div>



                                <div
                                    class="solex-feature">


                                    <div
                                        class="solex-feature-icon">


                                        <i
                                            class="bi bi-arrow-repeat">
                                        </i>


                                    </div>


                                    <div
                                        class="solex-feature-text">


                                        <strong>
                                            Easy Exchange
                                        </strong>


                                        Simple exchange
                                        support.


                                    </div>


                                </div>



                                <div
                                    class="solex-feature">


                                    <div
                                        class="solex-feature-icon">


                                        <i
                                            class="bi bi-headset">
                                        </i>


                                    </div>


                                    <div
                                        class="solex-feature-text">


                                        <strong>
                                            Customer Support
                                        </strong>


                                        We're here to
                                        help.


                                    </div>


                                </div>


                            </div>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>



<?php

include "footer.php";

?>