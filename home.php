<?php

include("header.php");
include("connect1.php");


/* =========================================
   GET ALL CATEGORIES
========================================= */

$query = "SELECT * FROM tbl_category";

$res = mysqli_query($con, $query);

$categories = array();

if ($res && mysqli_num_rows($res) > 0) {

    while ($row = mysqli_fetch_assoc($res)) {

        $categories[] = $row;
    }
}


/* =========================================
   GET ALL BRANDS
========================================= */

$brand_query = "SELECT * FROM tbl_brand";

$brand_res = mysqli_query($con, $brand_query);

$brands = array();

if ($brand_res && mysqli_num_rows($brand_res) > 0) {

    while ($row = mysqli_fetch_assoc($brand_res)) {

        $brands[] = $row;
    }
}


/* =========================================
   GET ALL PRODUCTS
========================================= */

$qry = "SELECT
            tbl_product.*,
            tbl_category.cname
        FROM tbl_product
        LEFT JOIN tbl_category
        ON tbl_product.cid = tbl_category.cid
        ORDER BY tbl_product.pid DESC";

$result = mysqli_query($con, $qry);

$products = array();

if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $products[] = $row;
    }
}

?>


<style>
    /* =====================================================
       PREMIUM SECTION HEADINGS
    ===================================================== */

    .shop-heading {
        text-align: center;
        max-width: 760px;
        margin: 0 auto 30px !important;
        padding: 0 10px;
    }

    .shop-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        color: #198754;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .shop-eyebrow::before,
    .shop-eyebrow::after {
        content: "";
        width: 28px;
        height: 1px;
        background: #198754;
        opacity: .55;
    }

    .section-heading {
        position: relative;
        display: inline-block;
        font-size: clamp(28px, 3vw, 40px);
        font-weight: 800;
        line-height: 1.12;
        color: #181818;
        letter-spacing: -.8px;
        margin: 0 0 10px !important;
    }

    .section-heading .heading-highlight {
        color: #198754;
    }

    .section-heading::after {
        content: "";
        display: block;
        width: 48px;
        height: 3px;
        border-radius: 20px;
        background: #198754;
        margin: 13px auto 0;
    }

    .section-subheading {
        max-width: 620px;
        margin: 0 auto !important;
        color: #7a7a7a;
        font-size: 14px;
        line-height: 1.7;
    }


    /* =====================================================
   CATEGORY SLIDER
===================================================== */

    .category-slider {

        overflow: hidden;

        cursor: grab;

        user-select: none;

        touch-action: pan-y;

    }


    .category-slider.dragging {

        cursor: grabbing;

    }


    .category-track {

        display: flex;

        gap: 12px;

        will-change: transform;

    }


    .category-item {

        flex: 0 0 calc(25% - 9px);

    }


    /* =====================================================
   CATEGORY CARD
===================================================== */

    .category-card {

        border: 0 !important;

        border-radius: 20px !important;

        overflow: hidden;

        background: #fff;

        box-shadow:
            0 6px 22px rgba(0, 0, 0, .08) !important;

        transition: all .35s ease;

    }


    .category-card:hover {

        transform: translateY(-8px);

        box-shadow:
            0 16px 35px rgba(0, 0, 0, .14) !important;

    }


    .category-image {

        width: 100%;

        height: 220px;

        object-fit: cover;

        transition: transform .45s ease;

    }


    .category-card:hover .category-image {

        transform: scale(1.05);

    }


    .category-card .card-body {

        padding: 20px;

    }


    .category-card .card-title {

        font-size: 19px;

        font-weight: 700;

        color: #222;

    }


    .category-card .btn {

        border-radius: 11px;

        padding: 10px;

        font-weight: 600;

    }


    /* =====================================================
   BRAND
   SAME STYLE AS CATEGORY
===================================================== */

    .brand-slider {

        overflow: hidden;

        cursor: grab;

        user-select: none;

        touch-action: pan-y;

    }


    .brand-slider.dragging {

        cursor: grabbing;

    }


    .brand-track {

        display: flex;

        gap: 12px;

        will-change: transform;

    }


    .brand-item {

        flex: 0 0 calc(25% - 9px);

    }


    /* =====================================================
   BRAND CARD
   SAME AS CATEGORY CARD
===================================================== */

    .brand-card {

        border: 0 !important;

        border-radius: 20px !important;

        overflow: hidden;

        background: #fff;

        box-shadow:
            0 6px 22px rgba(0, 0, 0, .08) !important;

        transition: all .35s ease;

    }


    .brand-card:hover {

        transform: translateY(-8px);

        box-shadow:
            0 16px 35px rgba(0, 0, 0, .14) !important;

    }


    .brand-image {

        width: 100%;

        height: 220px;

        object-fit: contain;

        object-position: center;

        padding: 20px;

        background: #fff;

        transition: transform .45s ease;

    }


    .brand-card:hover .brand-image {

        transform: scale(1.05);

    }


    .brand-card .card-body {

        padding: 20px;

    }


    .brand-card .card-title {

        font-size: 19px;

        font-weight: 700;

        color: #222;

    }


    .brand-card .btn {

        border-radius: 11px;

        padding: 10px;

        font-weight: 600;

    }


    /* =====================================================
   PRODUCT CARD
===================================================== */

    .product-card {

        border: 0 !important;

        border-radius: 22px !important;

        overflow: hidden;

        background: #fff;

        box-shadow:
            0 8px 30px rgba(0, 0, 0, .08) !important;

        transition: all .35s ease;

    }


    .product-card:hover {

        transform: translateY(-8px);

        box-shadow:
            0 18px 42px rgba(0, 0, 0, .14) !important;

    }


    /* =====================================================
   PRODUCT IMAGE AREA
===================================================== */

    .product-image-box {

        position: relative;

        height: 220px;

        background: #f7f7f7;

        overflow: hidden;

    }


    .product-image {

        width: 100%;

        height: 100%;

        object-fit: cover;

        transition: transform .5s ease;

    }


    .product-card:hover .product-image {

        transform: scale(1.06);

    }


    /* =====================================================
   LEFT BADGES
===================================================== */

    .product-badges {

        position: absolute;

        top: 14px;

        left: 14px;

        z-index: 5;

        display: flex;

        flex-direction: column;

        align-items: flex-start;

        gap: 7px;

    }


    .product-badge {

        padding: 6px 11px;

        border-radius: 50px;

        font-size: 11px;

        font-weight: 700;

        letter-spacing: .2px;

        box-shadow:
            0 3px 8px rgba(0, 0, 0, .12);

    }


    /* =====================================================
   DISCOUNT BADGE
===================================================== */

    .discount-badge {

        position: absolute;

        top: 14px;

        right: 14px;

        z-index: 5;

        background: #16a34a;

        color: #fff;

        padding: 7px 13px;

        border-radius: 50px;

        font-size: 12px;

        font-weight: 800;

        box-shadow:
            0 4px 12px rgba(22, 163, 74, .25);

    }


    /* =====================================================
   CARD BODY
===================================================== */

    .product-card .card-body {

        padding: 20px;

    }


    /* =====================================================
   CATEGORY
===================================================== */

    .product-category {

        font-size: 12px;

        color: #888 !important;

        font-weight: 600;

        text-transform: uppercase;

        letter-spacing: .5px;

    }


    /* =====================================================
   BRAND
===================================================== */

    .product-brand {

        font-size: 13px;

        font-weight: 700;

        color: #2563eb;

    }


    /* =====================================================
   PRODUCT NAME
===================================================== */

    .product-card .card-title {

        font-size: 19px;

        font-weight: 750;

        color: #171717;

        line-height: 1.3;

        min-height: 48px;

        margin-top: 5px;

        margin-bottom: 10px;

    }


    /* =====================================================
   DETAILS
===================================================== */

    .product-details {

        font-size: 12px;

        color: #777;

        margin-bottom: 12px;

    }


    .product-details span {

        margin-right: 12px;

    }


    /* =====================================================
   PRICE
===================================================== */

    .price-area {

        display: flex;

        align-items: center;

        flex-wrap: wrap;

        gap: 8px;

        margin-bottom: 7px;

    }


    .product-mrp {

        color: #999;

        font-size: 14px;

    }


    .product-price {

        color: #07883d;

        font-size: 23px;

        font-weight: 800;

    }


    /* =====================================================
   SAVE PRICE
===================================================== */

    .save-price {

        display: inline-block;

        background: #ecfdf3;

        color: #15803d;

        border: 1px solid #bbf7d0;

        border-radius: 50px;

        padding: 5px 10px;

        font-size: 12px;

        font-weight: 700;

    }


    /* =====================================================
   BUTTONS
===================================================== */

    .product-buttons {

        margin-top: 15px;

    }


    .product-buttons .btn {

        border-radius: 11px;

        padding: 10px 14px;

        font-size: 14px;

        font-weight: 700;

        transition: all .25s ease;

    }


    .product-buttons .btn-dark {

        background: #20252b;

        border-color: #20252b;

    }


    .product-buttons .btn-dark:hover {

        background: #000;

        border-color: #000;

        transform: translateY(-2px);

    }


    .product-buttons .btn-outline-dark:hover {

        transform: translateY(-2px);

    }


    /* =====================================================
   RESPONSIVE
===================================================== */

    @media (max-width: 991px) {

        .category-item {

            flex: 0 0 calc(33.333% - 8px);

        }


        .brand-item {

            flex: 0 0 calc(33.333% - 8px);

        }

    }


    @media (max-width: 575px) {

        .section-heading {

            font-size: 26px;

        }


        .category-item {

            flex: 0 0 calc(50% - 6px);

        }


        .brand-item {

            flex: 0 0 calc(50% - 6px);

        }


        .category-image,
        .brand-image {

            height: 170px;

        }


        .product-image-box {

            height: 220px;

        }


        .category-card .card-body,
        .brand-card .card-body,
        .product-card .card-body {

            padding: 16px;

        }


        .product-card .card-title {

            font-size: 17px;

        }


        .product-price {

            font-size: 20px;

        }

    }

    /* =====================================================
       SHOP SECTION SPACING / FULL-SCREEN WIDTH
    ===================================================== */

    /* =====================================================
       COMMON SHOP LAYOUT
       Wide on desktop + compact gaps
    ===================================================== */

    .shop-section {
        width: 100%;
        padding: 32px 0;
    }

    .shop-wide-container {
        width: 100%;
        max-width: 1550px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 12px;
        padding-right: 12px;
    }

    /* Keep the 4 cards close together on full screen */
    .category-track,
    .brand-track {
        gap: 12px;
    }

    .category-item,
    .brand-item {
        flex: 0 0 calc(25% - 9px);
    }

    /* Product grid gap */
    /* =====================================================
       PRODUCT GRID - COMPACT + EQUAL HEIGHT
    ===================================================== */

    .product-grid {
        --bs-gutter-x: 12px;
        --bs-gutter-y: 12px;
        align-items: stretch;
    }

    .product-grid>.col,
    .product-grid>[class*="col-"] {
        display: flex;
        min-width: 0;
    }

    .product-grid .product-card {
        width: 100%;
        display: flex !important;
        flex-direction: column !important;
        min-width: 0;
        margin: 0 !important;
    }

    .product-grid .product-image-box {
        position: relative;
        flex: 0 0 220px;
        height: 220px;
        min-height: 220px;
        max-height: 220px;
        width: 100%;
        overflow: hidden !important;
        background: #f7f7f7;
    }

    .product-grid .product-image {
        display: block;
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        object-position: center;
    }

    .product-grid .product-card .card-body {
        flex: 1 1 auto;
        min-height: 0;
    }

    .product-grid .product-card .card-title {
        margin-bottom: 8px;
    }

    .product-grid .product-details {
        margin-bottom: 8px;
    }

    .product-grid .product-buttons {
        margin-top: 12px;
    }

    /* Prevent Bootstrap container from making the shop look narrow */
    @media (min-width: 1200px) {
        .shop-wide-container {
            max-width: 1550px;
        }
    }

    @media (min-width: 1600px) {
        .shop-wide-container {
            max-width: 1650px;
        }
    }

    @media (max-width: 991px) {

        .category-item,
        .brand-item {
            flex: 0 0 calc(33.333% - 8px);
        }
    }

    @media (max-width: 575px) {
        .shop-section {
            padding: 26px 0;
        }

        .shop-wide-container {
            padding-left: 10px;
            padding-right: 10px;
        }

        .shop-heading {
            margin-bottom: 24px !important;
        }

        .shop-eyebrow {
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .section-heading {
            font-size: 27px;
        }

        .section-subheading {
            font-size: 13px;
        }

        .category-item,
        .brand-item {
            flex: 0 0 calc(50% - 6px);
        }

        .product-grid {
            --bs-gutter-x: 12px;
            --bs-gutter-y: 16px;
        }
    }
</style>



<!-- =====================================================
     CATEGORY SECTION
===================================================== -->
<aside id="colorlib-hero">
    <div class="flexslider">
        <ul class="slides">
            <li style="background-image: url(images/NIKE-AVA.mov.gif2_1.jpg);">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">Men's</h1>
                                    <h2 class="head-2">Shoes</h2>
                                    <h2 class="head-3">Collection</h2>
                                    <p class="category"><span>New trending shoes</span></p>
                                    <p><a href="#" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li style="background-image: url(images/anki.jpg);">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">Huge</h1>
                                    <h2 class="head-2">Sale</h2>
                                    <h2 class="head-3"><strong class="font-weight-bold">50%</strong> Off</h2>
                                    <p class="category"><span>Big sale sandals</span></p>
                                    <p><a href="#" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li style="background-image: url(images/DESKTOP_3_1.jpg);">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">New</h1>
                                    <h2 class="head-2">Arrival</h2>
                                    <h2 class="head-3">up to <strong class="font-weight-bold">30%</strong> off</h2>
                                    <p class="category"><span>New stylish shoes for men</span></p>
                                    <p><a href="#" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <li style="background-image: url(images/heroooo\ 1.jpg);">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">New</h1>
                                    <h2 class="head-2">Arrival</h2>
                                    <h2 class="head-3">up to <strong class="font-weight-bold">30%</strong> off</h2>
                                    <p class="category"><span>New stylish shoes for men</span></p>
                                    <p><a href="#" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</aside>
<section class="shop-section">

    <div class="container shop-wide-container">

        <div class="text-center shop-heading">

            <div class="shop-eyebrow">
                Discover
            </div>

            <h2 class="section-heading">

                Shop By <span class="heading-highlight">Category</span>

            </h2>

            <p class="section-subheading">

                Explore curated collections and discover the right style for every occasion.

            </p>

        </div>


        <?php if (count($categories) > 0) { ?>


            <div class="category-slider"
                id="categorySlider">


                <div class="category-track"
                    id="categoryTrack">


                    <?php foreach ($categories as $c) { ?>


                        <div class="category-item">


                            <div class="card category-card h-100">


                                <?php

                                $categoryImage =
                                    $c['cpic'];


                                if (!empty($categoryImage)) {

                                    $categoryImage =
                                        "uploads/" .
                                        basename(
                                            $categoryImage
                                        );
                                }

                                ?>


                                <?php if (!empty($categoryImage)) { ?>


                                    <img

                                        src="<?php
                                                echo htmlspecialchars(
                                                    $categoryImage
                                                );
                                                ?>"

                                        class="card-img-top
                                           category-image"

                                        alt="<?php
                                                echo htmlspecialchars(
                                                    $c['cname']
                                                );
                                                ?>">


                                <?php } else { ?>


                                    <div class="category-image
                                            bg-light
                                            d-flex
                                            justify-content-center
                                            align-items-center">

                                        <i class="fa-solid
                                              fa-image
                                              fa-3x
                                              text-secondary"></i>

                                    </div>


                                <?php } ?>


                                <div class="card-body
                                        text-center
                                        d-flex
                                        flex-column">


                                    <h5 class="card-title mb-3">

                                        <?php

                                        echo htmlspecialchars(
                                            $c['cname']
                                        );

                                        ?>

                                    </h5>


                                    <a

                                        href="product1.php?cid=<?php
                                                                echo $c['cid'];
                                                                ?>"

                                        class="btn btn-dark
                                           w-100
                                           mt-auto">

                                        <i class="fa-solid
                                              fa-bag-shopping
                                              me-2"></i>

                                        Explore Products

                                    </a>


                                </div>


                            </div>


                        </div>


                    <?php } ?>


                </div>


            </div>


        <?php } else { ?>


            <div class="alert alert-secondary text-center">

                No Categories Found

            </div>


        <?php } ?>


    </div>



    </div>

</section>


<!-- =====================================================
     BRAND SECTION
===================================================== -->

<section class="shop-section">

    <div class="container shop-wide-container">

        <div class="text-center shop-heading">

            <div class="shop-eyebrow">
                Trusted Names
            </div>

            <h2 class="section-heading">

                Shop By <span class="heading-highlight">Brand</span>

            </h2>

            <p class="section-subheading">

                Discover products from trusted brands, selected to bring quality and style together.

            </p>

        </div>


        <?php if (count($brands) > 0) { ?>


            <div class="brand-slider"
                id="brandSlider">


                <div class="brand-track"
                    id="brandTrack">


                    <?php foreach ($brands as $b) { ?>


                        <div class="brand-item">


                            <div class="card brand-card h-100">


                                <?php

                                /*
                             * SAME IMAGE LOCATION
                             * AS CATEGORY
                             */

                                $brandImage =
                                    $b['bpic'];


                                if (!empty($brandImage)) {

                                    $brandImage =
                                        "uploads/" .
                                        basename(
                                            $brandImage
                                        );
                                }

                                ?>


                                <?php if (!empty($brandImage)) { ?>


                                    <img

                                        src="<?php
                                                echo htmlspecialchars(
                                                    $brandImage
                                                );
                                                ?>"

                                        class="card-img-top
                                           brand-image"

                                        alt="<?php
                                                echo htmlspecialchars(
                                                    $b['bname']
                                                );
                                                ?>">


                                <?php } else { ?>


                                    <div class="brand-image
                                            bg-light
                                            d-flex
                                            justify-content-center
                                            align-items-center">

                                        <i class="fa-solid
                                              fa-tags
                                              fa-3x
                                              text-secondary"></i>

                                    </div>


                                <?php } ?>


                                <div class="card-body
                                        text-center
                                        d-flex
                                        flex-column">


                                    <h5 class="card-title mb-3">

                                        <?php

                                        echo htmlspecialchars(
                                            $b['bname']
                                        );

                                        ?>

                                    </h5>


                                    <a

                                        href="product1.php?bid=<?php echo $b['bid'];?>"

                                        class="btn btn-dark
                                           w-100
                                           mt-auto">

                                        <i class="fa-solid
                                              fa-tags
                                              me-2"></i>

                                        Explore Products

                                    </a>


                                </div>


                            </div>


                        </div>


                    <?php } ?>


                </div>


            </div>


        <?php } else { ?>


            <div class="alert alert-secondary text-center">

                No Brands Found

            </div>


        <?php } ?>


    </div>



    </div>

</section>


<!-- =====================================================
     PRODUCT SECTION
===================================================== -->

<section class="shop-section">

    <div class="container shop-wide-container">

        <div class="text-center shop-heading">

            <div class="shop-eyebrow">
                Latest Collection
            </div>

            <h2 class="section-heading">

                Explore <span class="heading-highlight">Our Products</span>

            </h2>

            <p class="section-subheading">

                Find your next favourite from our latest collection, with styles for every look.

            </p>

        </div>


        <div class="row product-grid row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-4 g-3">


            <?php if (count($products) > 0) { ?>


                <?php foreach ($products as $p) { ?>


                    <?php

                    /* PRODUCT IMAGE */

                    $productImage =
                        $p['pic'];


                    if (!empty($productImage)) {

                        $productImage =
                            "uploads/" .
                            basename(
                                $productImage
                            );
                    }


                    /* DISCOUNT */

                    $discount = 0;


                    if (
                        isset($p['discount']) &&
                        $p['discount'] > 0
                    ) {

                        $discount =
                            $p['discount'];
                    }


                    if (
                        $discount <= 0 &&
                        !empty($p['pmrp']) &&
                        $p['pmrp'] > $p['pprice']
                    ) {

                        $discount = round(

                            (
                                ($p['pmrp'] -
                                    $p['pprice']) /
                                $p['pmrp']
                            ) * 100

                        );
                    }


                    /* SAVE AMOUNT */

                    $saveAmount = 0;


                    if (
                        !empty($p['pmrp']) &&
                        $p['pmrp'] > $p['pprice']
                    ) {

                        $saveAmount =
                            $p['pmrp'] -
                            $p['pprice'];
                    }

                    ?>


                    <div class="col-xl-3
                            col-lg-4
                            col-md-6
                            col-sm-6">


                        <div class="card product-card h-100">


                            <!-- IMAGE AREA -->

                            <div class="product-image-box">


                                <?php if (!empty($productImage)) { ?>


                                    <img

                                        src="<?php
                                                echo htmlspecialchars(
                                                    $productImage
                                                );
                                                ?>"

                                        class="product-image"

                                        alt="<?php
                                                echo htmlspecialchars(
                                                    $p['pname']
                                                );
                                                ?>">


                                <?php } else { ?>


                                    <div class="h-100
                                            d-flex
                                            justify-content-center
                                            align-items-center">

                                        <i class="fa-solid
                                              fa-image
                                              fa-3x
                                              text-secondary"></i>

                                    </div>


                                <?php } ?>


                                <!-- LEFT BADGES -->

                                <div class="product-badges">


                                    <?php if (
                                        isset(
                                            $p['new_arrival']
                                        ) &&
                                        (
                                            $p['new_arrival'] == 1 ||
                                            $p['new_arrival'] == "Yes"
                                        )
                                    ) { ?>


                                        <span class="badge
                                                 bg-danger
                                                 product-badge">

                                            New Arrival

                                        </span>


                                    <?php } ?>


                                    <?php if (
                                        isset(
                                            $p['best_seller']
                                        ) &&
                                        (
                                            $p['best_seller'] == 1 ||
                                            $p['best_seller'] == "Yes"
                                        )
                                    ) { ?>


                                        <span class="badge
                                                 bg-warning
                                                 text-dark
                                                 product-badge">

                                            Best Seller

                                        </span>


                                    <?php } ?>


                                    <?php if (
                                        isset(
                                            $p['limted_edition']
                                        ) &&
                                        (
                                            $p['limted_edition'] == 1 ||
                                            $p['limted_edition'] == "Yes"
                                        )
                                    ) { ?>


                                        <span class="badge
                                                 bg-dark
                                                 product-badge">

                                            Limited Edition

                                        </span>


                                    <?php } ?>


                                </div>


                                <!-- DISCOUNT -->

                                <?php if ($discount > 0) { ?>


                                    <div class="discount-badge">

                                        <?php
                                        echo $discount;
                                        ?>% OFF

                                    </div>


                                <?php } ?>


                            </div>



                            <!-- CARD BODY -->

                            <div class="card-body
                                    d-flex
                                    flex-column">


                                <!-- CATEGORY -->

                                <div class="product-category mb-1">

                                    <i class="fa-solid
                                          fa-layer-group
                                          me-1"></i>


                                    <?php

                                    echo !empty($p['cname'])

                                        ? htmlspecialchars(
                                            $p['cname']
                                        )

                                        : "Product";

                                    ?>

                                </div>


                                <!-- BRAND -->

                                <?php if (
                                    !empty($p['brand'])
                                ) { ?>


                                    <div class="product-brand mb-1">

                                        <?php

                                        echo htmlspecialchars(
                                            $p['brand']
                                        );

                                        ?>

                                    </div>


                                <?php } ?>


                                <!-- PRODUCT NAME -->

                                <h5 class="card-title">

                                    <?php

                                    echo htmlspecialchars(
                                        $p['pname']
                                    );

                                    ?>

                                </h5>


                                <!-- DETAILS -->

                                <div class="product-details">


                                    <?php if (
                                        !empty($p['gender'])
                                    ) { ?>


                                        <span>

                                            <i class="fa-solid
                                                  fa-user
                                                  me-1"></i>

                                            <?php

                                            echo htmlspecialchars(
                                                $p['gender']
                                            );

                                            ?>

                                        </span>


                                    <?php } ?>


                                    <?php if (
                                        !empty($p['material'])
                                    ) { ?>


                                        <span>

                                            <i class="fa-solid
                                                  fa-shirt
                                                  me-1"></i>

                                            <?php

                                            echo htmlspecialchars(
                                                $p['material']
                                            );

                                            ?>

                                        </span>


                                    <?php } ?>


                                </div>


                                <!-- PRICE -->

                                <div class="price-area">


                                    <?php if (
                                        !empty($p['pmrp']) &&
                                        $p['pmrp'] >
                                        $p['pprice']
                                    ) { ?>


                                        <span class="product-mrp
                                                 text-decoration-line-through">

                                            ₹<?php

                                                echo number_format(
                                                    $p['pmrp']
                                                );

                                                ?>

                                        </span>


                                    <?php } ?>


                                    <span class="product-price">

                                        ₹<?php

                                            echo number_format(
                                                $p['pprice']
                                            );

                                            ?>

                                    </span>


                                </div>


                                <!-- SAVE -->

                                <?php if (
                                    $saveAmount > 0
                                ) { ?>


                                    <div>

                                        <span class="save-price">

                                            <i class="fa-solid
                                                  fa-tag
                                                  me-1"></i>

                                            Save ₹<?php

                                                    echo number_format(
                                                        $saveAmount
                                                    );

                                                    ?>

                                        </span>

                                    </div>


                                <?php } ?>


                                <!-- BUTTONS -->

                                <div class="product-buttons
                                        mt-auto">


                                    <div class="d-grid gap-2">


                                        <a

                                            href="add_to_cart1.php?pid=<?php
                                                                        echo $p['pid'];
                                                                        ?>"

                                            class="btn btn-dark">

                                            <i class="fa-solid
                                                  fa-cart-shopping
                                                  me-2"></i>

                                            Add to Cart

                                        </a>


                                        <a

                                            href="product_details1.php?pid=<?php
                                                                            echo $p['pid'];
                                                                            ?>"

                                            class="btn btn-outline-dark">

                                            <i class="fa-solid
                                                  fa-eye
                                                  me-2"></i>

                                            View Product

                                        </a>


                                    </div>


                                </div>


                            </div>


                        </div>


                    </div>


                <?php } ?>


            <?php } else { ?>


                <div class="col-12">

                    <div class="alert alert-secondary text-center">

                        No Products Found

                    </div>

                </div>


            <?php } ?>


        </div>


    </div>



    </div>

</section>


<!-- =====================================================
     CATEGORY SLIDER JAVASCRIPT
===================================================== -->

<script>
    document.addEventListener("DOMContentLoaded", function() {

        function initializeSlider(sliderId, trackId, itemClass) {

            const slider = document.getElementById(sliderId);
            const track = document.getElementById(trackId);

            if (!slider || !track) {
                return;
            }

            const original = Array.from(track.children);
            const total = original.length;

            let index = 0;
            let visible = 4;
            let itemWidth = 0;
            let autoTimer;
            let dragging = false;
            let startX = 0;
            let currentX = 0;
            let startPosition = 0;

            function getVisible() {

                if (window.innerWidth <= 575) {
                    return 2;
                }

                if (window.innerWidth <= 991) {
                    return 3;
                }

                return 4;
            }

            function getWidth() {

                const item = track.querySelector(itemClass);

                if (!item) {
                    return 0;
                }

                const gap = parseFloat(getComputedStyle(track).gap) || 0;

                return item.offsetWidth + gap;
            }

            function setPosition(animation = true) {

                track.style.transition = animation ?
                    "transform .5s ease" :
                    "none";

                track.style.transform =
                    `translateX(-${index * itemWidth}px)`;
            }

            function setup() {

                track.innerHTML = "";
                visible = getVisible();

                if (total === 0) {
                    return;
                }

                if (total <= visible) {

                    original.forEach(function(item) {
                        track.appendChild(item.cloneNode(true));
                    });

                    index = 0;
                    itemWidth = getWidth();
                    setPosition(false);

                    return;
                }

                for (let i = total - visible; i < total; i++) {
                    track.appendChild(original[i].cloneNode(true));
                }

                original.forEach(function(item) {
                    track.appendChild(item.cloneNode(true));
                });

                for (let i = 0; i < visible; i++) {
                    track.appendChild(original[i].cloneNode(true));
                }

                index = visible;
                itemWidth = getWidth();
                setPosition(false);
            }

            function next() {

                if (total <= visible || dragging) {
                    return;
                }

                index++;
                setPosition(true);
            }

            function previous() {

                if (total <= visible || dragging) {
                    return;
                }

                index--;
                setPosition(true);
            }

            track.addEventListener("transitionend", function() {

                if (total <= visible) {
                    return;
                }

                if (index >= total + visible) {
                    index = visible;
                    setPosition(false);
                }

                if (index < visible) {
                    index = total + visible - 1;
                    setPosition(false);
                }
            });

            function startAuto() {

                clearInterval(autoTimer);

                if (total > visible) {
                    autoTimer = setInterval(next, 2500);
                }
            }

            function stopAuto() {
                clearInterval(autoTimer);
            }

            slider.addEventListener("mousedown", function(e) {

                if (total <= visible) {
                    return;
                }

                dragging = true;
                startX = e.clientX;
                currentX = e.clientX;
                startPosition = index * itemWidth;

                stopAuto();

                track.style.transition = "none";
                slider.classList.add("dragging");

                e.preventDefault();
            });

            document.addEventListener("mousemove", function(e) {

                if (!dragging) {
                    return;
                }

                currentX = e.clientX;

                const diff = currentX - startX;

                track.style.transform =
                    `translateX(-${startPosition - diff}px)`;
            });

            document.addEventListener("mouseup", function() {

                if (!dragging) {
                    return;
                }

                dragging = false;
                slider.classList.remove("dragging");

                const diff = currentX - startX;

                if (diff < -50) {
                    index++;
                } else if (diff > 50) {
                    index--;
                }

                setPosition(true);
                startAuto();
            });

            slider.addEventListener("touchstart", function(e) {

                if (total <= visible) {
                    return;
                }

                dragging = true;
                startX = e.touches[0].clientX;
                currentX = startX;
                startPosition = index * itemWidth;

                stopAuto();

                track.style.transition = "none";
                slider.classList.add("dragging");

            }, {
                passive: true
            });

            slider.addEventListener("touchmove", function(e) {

                if (!dragging) {
                    return;
                }

                currentX = e.touches[0].clientX;

                const diff = currentX - startX;

                track.style.transform =
                    `translateX(-${startPosition - diff}px)`;

            }, {
                passive: true
            });

            slider.addEventListener("touchend", function() {

                if (!dragging) {
                    return;
                }

                dragging = false;
                slider.classList.remove("dragging");

                const diff = currentX - startX;

                if (diff < -50) {
                    index++;
                } else if (diff > 50) {
                    index--;
                }

                setPosition(true);
                startAuto();
            });

            slider.addEventListener("mouseenter", stopAuto);

            slider.addEventListener("mouseleave", function() {

                if (!dragging) {
                    startAuto();
                }
            });

            window.addEventListener("resize", function() {

                clearTimeout(slider.resizeTimer);

                slider.resizeTimer = setTimeout(function() {
                    setup();
                    startAuto();
                }, 200);
            });

            setup();
            startAuto();
        }

        initializeSlider(
            "categorySlider",
            "categoryTrack",
            ".category-item"
        );

        initializeSlider(
            "brandSlider",
            "brandTrack",
            ".brand-item"
        );

    });
</script>



<?php

include("footer.php");

?>