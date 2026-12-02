<?php

include "header.php";
include "connect1.php";


/* =====================================================
   FILTER VALUES
===================================================== */

$cid = (
    isset($_GET['cid']) &&
    is_numeric($_GET['cid'])
)
    ? (int)$_GET['cid']
    : 0;

$bid = (
    isset($_GET['bid']) &&
    is_numeric($_GET['bid'])
)
    ? (int)$_GET['bid']
    : 0;

$search = isset(
    $_GET['search']
)
    ? trim($_GET['search'])
    : '';


/* =====================================================
   GET CATEGORIES
===================================================== */

$categories = [];

$category_query = "
    SELECT *
    FROM tbl_category
    ORDER BY cid ASC
";

$category_result = mysqli_query(
    $con,
    $category_query
);

if ($category_result) {
    while (
        $row =
        mysqli_fetch_assoc(
            $category_result
        )
    ) {
        $categories[] = $row;
    }
}


/* =====================================================
   CURRENT CATEGORY
===================================================== */

$currentCategory = "";

if ($cid > 0) {
    foreach (
        $categories as $cat
    ) {
        if (
            (int)$cat['cid']
            ===
            $cid
        ) {
            $currentCategory =
                $cat['cname'];
            break;
        }
    }
    if ($currentCategory === '') {
        $cid = 0;
    }
}


/* =====================================================
   CURRENT BRAND
===================================================== */

$currentBrand = "";
$brandData = null;

if ($bid > 0) {
    $stmt_brand = mysqli_prepare(
        $con,
        "SELECT bid, bname, bpic FROM tbl_brand WHERE bid = ? LIMIT 1"
    );
    if ($stmt_brand) {
        mysqli_stmt_bind_param($stmt_brand, "i", $bid);
        mysqli_stmt_execute($stmt_brand);
        $res_brand = mysqli_stmt_get_result($stmt_brand);
        if ($res_brand && mysqli_num_rows($res_brand) > 0) {
            $brandData = mysqli_fetch_assoc($res_brand);
            $currentBrand = trim($brandData['bname']);
        } else {
            // Invalid brand ID -> reset to 0
            $bid = 0;
        }
        mysqli_stmt_close($stmt_brand);
    }
}


/* =====================================================
   GET PRODUCTS
===================================================== */

$product_query = "
    SELECT
        p.*,
        c.cname,
        b.bname
    FROM tbl_product p
    LEFT JOIN tbl_category c
        ON p.cid = c.cid
    LEFT JOIN tbl_brand b
        ON (p.brand_name = b.bid OR p.brand_name = b.bname)
";

$conditions = [];


/* =====================================================
   BRAND FILTER
===================================================== */

if ($bid > 0 && $currentBrand !== '') {
    $safeBrand = mysqli_real_escape_string($con, $currentBrand);
    // Matches numeric bid or text brand name in tbl_product.brand_name
    $conditions[] = "(p.brand_name = '$bid' OR p.brand_name = '$safeBrand')";
}


/* =====================================================
   CATEGORY FILTER
===================================================== */

if ($cid > 0) {
    $conditions[] =
        "p.cid = $cid";
}


/* =====================================================
   SEARCH FILTER
===================================================== */

if (
    $search !== ''
) {
    $safeSearch =
        mysqli_real_escape_string(
            $con,
            $search
        );

    $conditions[] =
        "(
            p.pname LIKE '%$safeSearch%'
            OR
            p.description LIKE '%$safeSearch%'
        )";
}


/* =====================================================
   WHERE
===================================================== */

if (
    !empty($conditions)
) {
    $product_query .=
        " WHERE "
        .
        implode(
            " AND ",
            $conditions
        );
}


/* =====================================================
   ORDER
===================================================== */

$product_query .=
    " ORDER BY p.pid DESC";

$product_result =
    mysqli_query(
        $con,
        $product_query
    );

$products = [];

if ($product_result) {
    while (
        $row =
        mysqli_fetch_assoc(
            $product_result
        )
    ) {
        $products[] =
            $row;
    }
}

?>

<style>
    /* =====================================================
   SOLEX PRODUCT PAGE
===================================================== */

    .products-page {

        background: #f7f8f9;

        min-height: 75vh;

        padding: 45px 0 70px;

    }


    .products-container {

        width: 100%;

        max-width: 1550px;

        margin: 0 auto;

        padding: 0 16px;

    }


    /* =====================================================
   HEADING
===================================================== */

    .products-heading {

        text-align: center;

        margin-bottom: 30px;

    }


    .products-eyebrow {

        color: #198754;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 2px;

        text-transform: uppercase;

        margin-bottom: 8px;

    }


    .products-title {

        color: #181818;

        font-family:
            Georgia,
            "Times New Roman",
            serif;

        font-size:
            clamp(30px, 4vw, 45px);

        font-weight: 700;

        line-height: 1.15;

        margin: 0 0 8px;

    }


    .products-title span {

        color: #198754;

    }


    .products-subtitle {

        color: #777;

        font-size: 14px;

        max-width: 650px;

        margin: 0 auto;

    }


    /* =====================================================
   SEARCH
===================================================== */

    .product-search {

        max-width: 900px;

        margin: 0 auto 25px;

    }


    .product-search-box {

        background: #fff;

        border: 1px solid #e4e8ea;

        border-radius: 16px;

        padding: 8px;

        display: flex;

        align-items: center;

        gap: 8px;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, .05);

    }


    .product-search-box .form-control {

        border: 0;

        box-shadow: none !important;

        padding:
            11px 14px;

        font-size: 13px;

    }


    .product-search-box .btn {

        border-radius: 11px;

        padding:
            11px 22px;

        font-size: 12px;

        font-weight: 800;

    }


    /* =====================================================
   CATEGORY FILTER
===================================================== */

    .category-filter {

        display: flex;

        justify-content: center;

        align-items: center;

        flex-wrap: wrap;

        gap: 8px;

        margin-bottom: 28px;

    }


    .category-filter a {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        text-decoration: none;

        color: #4d5559;

        background: #fff;

        border: 1px solid #dfe4e6;

        border-radius: 50px;

        padding:
            8px 14px;

        font-size: 11px;

        font-weight: 800;

        transition: .25s ease;

    }


    .category-filter a:hover {

        transform: translateY(-2px);

        border-color: #198754;

        color: #198754;

    }


    .category-filter a.active {
        background: #198754;
        border-color: #198754;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(25, 135, 84, 0.28);
    }


    /* =====================================================
       ACTIVE FILTER CHIPS & RESET
    ===================================================== */

    .active-filter-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 25px;
    }

    .active-filter-label {
        color: #777777;
        font-size: 13px;
        font-weight: 700;
        margin-right: 4px;
    }

    .active-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f0fdf4;
        border: 1.5px solid #198754;
        color: #198754;
        font-size: 13px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 50px;
        box-shadow: 0 2px 6px rgba(25, 135, 84, 0.12);
        transition: all 0.2s ease;
    }

    .active-filter-chip i {
        font-size: 14px;
        color: #198754;
    }

    .active-filter-chip .chip-name {
        color: #181818;
        font-weight: 800;
    }

    .active-filter-chip .chip-remove {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 19px;
        height: 19px;
        border-radius: 50%;
        background: #198754;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        line-height: 1;
        transition: all 0.2s ease;
        margin-left: 4px;
    }

    .active-filter-chip .chip-remove:hover {
        background: #dc3545;
        color: #ffffff;
        transform: scale(1.15);
    }

    .btn-reset-filters {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        color: #198754;
        border: 1.5px solid #198754;
        font-size: 12px;
        font-weight: 800;
        padding: 7px 16px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .btn-reset-filters:hover {
        background: #198754;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(25, 135, 84, 0.25);
    }


    /* =====================================================
   RESULT COUNT
===================================================== */

    .products-result-bar {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 12px;

        flex-wrap: wrap;

        margin-bottom: 17px;

        color: #777;

        font-size: 13px;

    }


    .products-result-bar strong {

        color: #198754;

    }


    .clear-filter {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        text-decoration: none;

        color: #30363a;

        border: 1px solid #bfc5c7;

        background: #fff;

        border-radius: 50px;

        padding:
            7px 13px;

        font-size: 11px;

        font-weight: 700;

    }


    .clear-filter:hover {

        color: #198754;

        border-color: #198754;

    }


    /* =====================================================
   PRODUCTS GRID
===================================================== */

    .products-grid {

        display: grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 15px;

    }


    /* =====================================================
   PRODUCT CARD
===================================================== */

    .solex-product-card {

        background: #fff;

        border: 1px solid #e6e9ea;

        border-radius: 20px;

        overflow: hidden;

        height: 100%;

        display: flex;

        flex-direction: column;

        box-shadow:
            0 8px 28px rgba(0, 0, 0, .055);

        transition:
            transform .3s ease,
            box-shadow .3s ease;

    }


    .solex-product-card:hover {

        transform: translateY(-6px);

        box-shadow:
            0 18px 38px rgba(0, 0, 0, .11);

    }


    /* =====================================================
   IMAGE
===================================================== */

    .product-image-box {

        position: relative;

        width: 100%;

        height: 260px;

        background: #f2f3f4;

        overflow: hidden;

    }


    .product-image {

        width: 100%;

        height: 100%;

        object-fit: cover;

        display: block;

        transition:
            transform .45s ease;

    }


    .solex-product-card:hover .product-image {

        transform: scale(1.045);

    }


    /* =====================================================
   BADGES
===================================================== */

    .product-badges {

        position: absolute;

        top: 12px;

        left: 12px;

        right: 12px;

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

    }


    .product-badge {

        border-radius: 50px;

        padding:
            7px 10px;

        font-size: 10px;

        font-weight: 800;

    }


    .badge-discount {

        background: #198754;

        color: #fff;

    }


    .badge-best {

        background: #fff4c7;

        color: #705300;

        border: 1px solid #eed77c;

    }


    /* =====================================================
   EMPTY IMAGE
===================================================== */

    .image-placeholder {

        width: 100%;

        height: 100%;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #9ca3a7;

    }


    .image-placeholder i {

        font-size: 52px;

    }


    /* =====================================================
   PRODUCT BODY
===================================================== */

    .product-card-body {

        padding:
            17px 18px 18px;

        display: flex;

        flex-direction: column;

        flex: 1;

    }


    /* =====================================================
   CATEGORY
===================================================== */

    .product-category {

        color: #8d9498;

        font-size: 10px;

        font-weight: 800;

        letter-spacing: .8px;

        text-transform: uppercase;

        margin-bottom: 5px;

    }


    .product-category i {

        color: #198754;

    }


    /* =====================================================
   NAME
===================================================== */

    .product-name {

        color: #20252b;

        font-family:
            Georgia,
            "Times New Roman",
            serif;

        font-size: 19px;

        font-weight: 700;

        line-height: 1.3;

        min-height: 49px;

        margin-bottom: 11px;

    }


    /* =====================================================
   INFO
===================================================== */

    .product-info {

        display: flex;

        align-items: center;

        flex-wrap: wrap;

        gap: 10px;

        color: #838a8e;

        font-size: 11px;

        margin-bottom: 13px;

    }


    .product-info span {

        display: inline-flex;

        align-items: center;

        gap: 4px;

    }


    /* =====================================================
   PRICE
===================================================== */

    .price-area {

        display: flex;

        align-items: baseline;

        gap: 9px;

        flex-wrap: wrap;

        margin-bottom: 10px;

    }


    .old-price {

        color: #999;

        font-size: 13px;

    }


    .current-price {

        color: #198754;

        font-size: 24px;

        font-weight: 900;

    }


    /* =====================================================
   SAVE
===================================================== */

    .save-price {

        width: fit-content;

        display: inline-flex;

        align-items: center;

        gap: 5px;

        color: #18713d;

        background: #edf9f1;

        border: 1px solid #c9efd5;

        border-radius: 50px;

        padding:
            6px 10px;

        font-size: 10px;

        font-weight: 800;

        margin-bottom: 12px;

    }


    /* =====================================================
   DESCRIPTION
===================================================== */

    .product-description {

        color: #777f83;

        font-size: 11px;

        line-height: 1.6;

        margin-bottom: 15px;

        display: -webkit-box;

        /* -webkit-line-clamp: 2; */

        -webkit-box-orient: vertical;

        overflow: hidden;

        min-height: 35px;

    }


    /* =====================================================
   BUTTONS
===================================================== */

    .product-buttons {

        display: flex;

        gap: 8px;

        margin-top: auto;

    }


    .product-buttons .btn {

        flex: 1;

        border-radius: 10px;

        padding:
            10px 8px;

        font-size: 11px;

        font-weight: 800;

    }


    .btn-cart {

        background: #20252b !important;

        border-color: #20252b !important;

        color: #fff !important;

    }


    .btn-cart:hover {

        background: #000 !important;

        border-color: #000 !important;

    }


    .btn-view {

        background: #fff !important;

        border: 1px solid #343a40 !important;

        color: #20252b !important;

    }


    .btn-view:hover {

        background: #f5f6f6 !important;

    }


    /* =====================================================
   EMPTY PRODUCTS
===================================================== */

    .empty-products {

        background: #fff;

        border: 1px solid #e6e9ea;

        border-radius: 22px;

        min-height: 350px;

        display: flex;

        flex-direction: column;

        justify-content: center;

        align-items: center;

        text-align: center;

        padding: 40px 20px;

        box-shadow:
            0 8px 28px rgba(0, 0, 0, .04);

    }


    .empty-products-icon {

        width: 72px;

        height: 72px;

        border-radius: 50%;

        background: #f1f3f4;

        color: #92999d;

        display: flex;

        justify-content: center;

        align-items: center;

        font-size: 28px;

        margin-bottom: 15px;

    }


    .empty-products h3 {

        color: #20252b;

        font-family:
            Georgia,
            "Times New Roman",
            serif;

        font-weight: 800;

        margin-bottom: 8px;

    }


    .empty-products p {

        color: #858b8f;

        font-size: 13px;

        margin-bottom: 18px;

    }


    /* =====================================================
   RESPONSIVE
===================================================== */

    @media(max-width:1200px) {

        .products-grid {

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

        }

    }


    @media(max-width:900px) {

        .products-grid {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

        }


        .product-image-box {

            height: 230px;

        }

    }


    @media(max-width:575px) {

        .products-page {

            padding:
                30px 0 45px;

        }


        .products-container {

            padding:
                0 10px;

        }


        .products-title {

            font-size: 29px;

        }


        .product-search-box {

            flex-direction: column;

            align-items: stretch;

        }


        .product-search-box .btn {

            width: 100%;

        }


        .products-grid {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 10px;

        }


        .product-image-box {

            height: 165px;

        }


        .product-card-body {

            padding:
                13px 11px;

        }


        .product-name {

            font-size: 15px;

            min-height: 39px;

        }


        .current-price {

            font-size: 19px;

        }


        .old-price {

            font-size: 11px;

        }


        .product-buttons {

            gap: 5px;

        }


        .product-buttons .btn {

            font-size: 9px;

            padding:
                9px 4px;

        }


        .product-buttons i {

            display: none;

        }

    }
</style>



<div class="products-page">


    <div class="products-container">


        <!-- =================================================
             HEADING
        ================================================== -->

        <div class="products-heading">

            <div class="products-eyebrow">
                <i class="bi bi-stars me-1"></i>
                <?php if ($bid > 0 && $currentBrand !== '') { ?>
                    Brand Collection
                <?php } else { ?>
                    Latest Collection
                <?php } ?>
            </div>

            <h1 class="products-title">
                <?php if ($currentBrand !== '' && $currentCategory !== '') { ?>
                    <span><?php echo htmlspecialchars($currentBrand); ?></span> <?php echo htmlspecialchars($currentCategory); ?>
                <?php } elseif ($currentBrand !== '') { ?>
                    <span><?php echo htmlspecialchars($currentBrand); ?></span> Products
                <?php } elseif ($currentCategory !== '') { ?>
                    <span><?php echo htmlspecialchars($currentCategory); ?></span> Products
                <?php } else { ?>
                    Explore <span>Our Products</span>
                <?php } ?>
            </h1>

            <p class="products-subtitle">
                <?php if ($currentBrand !== '' && $currentCategory !== '') { ?>
                    Showing <?php echo htmlspecialchars($currentBrand); ?> products in <?php echo htmlspecialchars($currentCategory); ?>.
                <?php } elseif ($currentBrand !== '') { ?>
                    Discover genuine <?php echo htmlspecialchars($currentBrand); ?> footwear selected for quality, performance, and style.
                <?php } elseif ($currentCategory !== '') { ?>
                    Explore all products available in this category.
                <?php } else { ?>
                    Find your next favourite from the SoleX footwear collection.
                <?php } ?>
            </p>

        </div>


        <!-- =================================================
             SEARCH
        ================================================== -->

        <form
            method="GET"
            action="product1.php"
            class="product-search">

            <?php if ($bid > 0) { ?>
                <input
                    type="hidden"
                    name="bid"
                    value="<?php echo $bid; ?>">
            <?php } ?>

            <?php if ($cid > 0) { ?>
                <input
                    type="hidden"
                    name="cid"
                    value="<?php echo $cid; ?>">
            <?php } ?>

            <div class="product-search-box">

                <input
                    type="search"
                    name="search"
                    value="<?php echo htmlspecialchars($search); ?>"
                    class="form-control"
                    placeholder="<?php echo ($bid > 0) ? 'Search in ' . htmlspecialchars($currentBrand) . '...' : 'Search products...'; ?>">

                <button
                    type="submit"
                    class="btn btn-dark">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

            </div>

        </form>


        <!-- =================================================
             CATEGORY FILTER
        ================================================== -->

        <?php if (!empty($categories)) { ?>

            <div class="category-filter">

                <a
                    href="product1.php<?php echo ($bid > 0) ? '?bid=' . $bid : ''; ?>"
                    class="<?php echo ($cid === 0) ? 'active' : ''; ?>">
                    <i class="bi bi-grid-fill"></i>
                    All <?php echo ($bid > 0) ? htmlspecialchars($currentBrand) : 'Products'; ?>
                </a>

                <?php foreach ($categories as $cat) { ?>
                    <a
                        href="product1.php?<?php echo ($bid > 0) ? 'bid=' . $bid . '&' : ''; ?>cid=<?php echo (int)$cat['cid']; ?>"
                        class="<?php echo ($cid === (int)$cat['cid']) ? 'active' : ''; ?>">
                        <i class="bi bi-tag-fill"></i>
                        <?php echo htmlspecialchars($cat['cname']); ?>
                    </a>
                <?php } ?>

            </div>

        <?php } ?>


        <!-- =================================================
             ACTIVE FILTERS & VIEW ALL PRODUCTS
        ================================================== -->

        <?php if ($bid > 0 || $cid > 0 || $search !== '') { ?>
            <div class="active-filter-bar">
                <span class="active-filter-label">Active Filter:</span>

                <?php if ($bid > 0 && $currentBrand !== '') { ?>
                    <span class="active-filter-chip">
                        <i class="bi bi-tags-fill"></i>
                        <span>Brand: <span class="chip-name"><?php echo htmlspecialchars($currentBrand); ?></span></span>
                        <a href="product1.php<?php echo ($cid > 0) ? '?cid=' . $cid : ''; ?><?php echo ($search !== '') ? ($cid > 0 ? '&' : '?') . 'search=' . urlencode($search) : ''; ?>" class="chip-remove" title="Remove brand filter">&times;</a>
                    </span>
                <?php } ?>

                <?php if ($cid > 0 && $currentCategory !== '') { ?>
                    <span class="active-filter-chip">
                        <i class="bi bi-layers-fill"></i>
                        <span>Category: <span class="chip-name"><?php echo htmlspecialchars($currentCategory); ?></span></span>
                        <a href="product1.php<?php echo ($bid > 0) ? '?bid=' . $bid : ''; ?><?php echo ($search !== '') ? ($bid > 0 ? '&' : '?') . 'search=' . urlencode($search) : ''; ?>" class="chip-remove" title="Remove category filter">&times;</a>
                    </span>
                <?php } ?>

                <?php if ($search !== '') { ?>
                    <span class="active-filter-chip" style="background: #ffffff; border-color: #dfe4e6; color: #555;">
                        <i class="bi bi-search text-success"></i>
                        <span>Search: <span class="chip-name">"<?php echo htmlspecialchars($search); ?>"</span></span>
                        <a href="product1.php?<?php echo ($bid > 0) ? 'bid=' . $bid : ''; ?><?php echo ($bid > 0 && $cid > 0) ? '&' : ''; ?><?php echo ($cid > 0) ? 'cid=' . $cid : ''; ?>" class="chip-remove" style="background: #6c757d;" title="Clear search">&times;</a>
                    </span>
                <?php } ?>

                <a href="product1.php" class="btn-reset-filters">
                    <i class="bi bi-arrow-counterclockwise"></i> View All Products
                </a>
            </div>
        <?php } ?>

        


        <!-- =================================================
             RESULT BAR
        ================================================== -->

        <div
            class="products-result-bar">


            <div>


                Showing


                <strong>

                    <?php

                    echo count(
                        $products
                    );

                    ?>

                </strong>


                product(s)


                <?php if (
                    $currentCategory !== ''
                ) { ?>


                    in


                    <strong>

                        <?php

                        echo htmlspecialchars(
                            $currentCategory
                        );

                        ?>

                    </strong>


                <?php } ?>


            </div>



            <?php if (
                $cid > 0 ||
                $search !== ''
            ) { ?>


                <a
                    href="product1.php"
                    class="clear-filter">


                    <i
                        class="bi bi-x-circle">
                    </i>


                    Clear Filter


                </a>


            <?php } ?>


        </div>



        <!-- =================================================
             PRODUCTS
        ================================================== -->

        <?php if (
            count($products) > 0
        ) { ?>


            <div
                class="products-grid">


                <?php foreach (
                    $products as $p
                ) { ?>


                    <?php

                    /* PRODUCT ID */

                    $pid =
                        isset($p['pid'])
                        ? (int)$p['pid']
                        : 0;


                    /* PRODUCT NAME */

                    $name =
                        isset($p['pname'])
                        ? $p['pname']
                        : 'Product';


                    /* PRICE */

                    $price =
                        isset($p['pprice'])
                        ? (float)$p['pprice']
                        : 0;


                    /* MRP */

                    $mrp =
                        isset($p['pmrp'])
                        ? (float)$p['pmrp']
                        : 0;


                    /* DISCOUNT */

                    $discount =
                        isset($p['discount'])
                        ? (float)$p['discount']
                        : 0;


                    if (
                        $discount <= 0 &&
                        $mrp > $price &&
                        $mrp > 0
                    ) {

                        $discount =
                            round(
                                (
                                    (
                                        $mrp -
                                        $price
                                    )
                                    /
                                    $mrp
                                ) * 100
                            );
                    }


                    /* SAVE */

                    $saveAmount =
                        (
                            $mrp >
                            $price
                        )
                        ? (
                            $mrp -
                            $price
                        )
                        : 0;


                    /* IMAGE */

                    $productImage =
                        isset(
                            $p['pic']
                        )
                        ? trim(
                            (string)
                            $p['pic']
                        )
                        : "";


                    $productImagePath =
                        "";


                    if (
                        !empty($productImage)
                    ) {

                        $cleanImage =
                            str_replace(
                                "\\",
                                "/",
                                $productImage
                            );


                        if (
                            strpos(
                                $cleanImage,
                                "uploads/"
                            ) === 0
                        ) {

                            $productImagePath =
                                $cleanImage;
                        } else {

                            $productImagePath =
                                "uploads/" .
                                basename(
                                    $cleanImage
                                );
                        }
                    }


                    /* BEST SELLER */

                    $bestSeller = false;


                    if (
                        isset(
                            $p['best_seller']
                        )
                    ) {

                        $bestSeller =
                            (
                                $p['best_seller']
                                == 1 ||
                                strtolower(
                                    (string)
                                    $p['best_seller']
                                ) === 'yes'
                            );
                    } elseif (
                        isset(
                            $p['bestseller']
                        )
                    ) {

                        $bestSeller =
                            (
                                $p['bestseller']
                                == 1 ||
                                strtolower(
                                    (string)
                                    $p['bestseller']
                                ) === 'yes'
                            );
                    }


                    /* GENDER */

                    $productGender =
                        isset(
                            $p['gender']
                        )
                        ? trim(
                            (string)
                            $p['gender']
                        )
                        : "";


                    /* MATERIAL */

                    $productMaterial =
                        isset(
                            $p['material']
                        )
                        ? trim(
                            (string)
                            $p['material']
                        )
                        : "";


                    /* DESCRIPTION */

                    $productDescription =
                        isset(
                            $p['description']
                        )
                        ? $p['description']
                        : "";


                    ?>



                    <!-- PRODUCT CARD -->

                    <article
                        class="card solex-product-card">


                        <!-- IMAGE -->

                        <div
                            class="product-image-box">


                            <?php if (
                                !empty($productImagePath)
                            ) { ?>


                                <img
                                    src="<?php

                                            echo htmlspecialchars(
                                                $productImagePath
                                            );

                                            ?>"
                                    class="product-image"
                                    alt="<?php

                                            echo htmlspecialchars(
                                                $name
                                            );

                                            ?>"
                                    loading="lazy"
                                    onerror="
                                        this.onerror=null;
                                        this.style.display='none';
                                        this.parentElement.innerHTML=
                                        '<div class=\'image-placeholder\'><i class=\'bi bi-image\'></i></div>';
                                    ">


                            <?php } else { ?>


                                <div
                                    class="image-placeholder">


                                    <i
                                        class="bi bi-image">
                                    </i>


                                </div>


                            <?php } ?>



                            <!-- BADGES -->

                            <div
                                class="product-badges">


                                <div>


                                    <?php if (
                                        $bestSeller
                                    ) { ?>


                                        <span
                                            class="product-badge badge-best">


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
                                            class="product-badge badge-discount">


                                            <?php

                                            echo $discount;

                                            ?>% OFF


                                        </span>


                                    <?php } ?>


                                </div>


                            </div>


                        </div>



                        <!-- BODY -->

                        <div
                            class="product-card-body">


                            <!-- CATEGORY & BRAND -->

                            <div
                                class="product-category d-flex align-items-center justify-content-between flex-wrap gap-1">

                                <span>
                                    <i
                                        class="bi bi-layers-fill">
                                    </i>

                                    <?php
                                    echo !empty($p['cname'])
                                        ? htmlspecialchars($p['cname'])
                                        : "SoleX Footwear";
                                    ?>
                                </span>

                                <?php if (!empty($p['bname'])) { ?>
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        <i class="bi bi-tag-fill text-success me-1"></i><?php echo htmlspecialchars($p['bname']); ?>
                                    </span>
                                <?php } ?>

                            </div>



                            <!-- NAME -->

                            <h2
                                class="product-name">


                                <?php

                                echo htmlspecialchars(
                                    $name
                                );

                                ?>


                            </h2>



                            <!-- INFO -->

                            <div
                                class="product-info">


                                <?php if (
                                    $productGender !== ''
                                ) { ?>


                                    <span>


                                        <i
                                            class="bi bi-person">
                                        </i>


                                        <?php

                                        echo htmlspecialchars(
                                            $productGender
                                        );

                                        ?>


                                    </span>


                                <?php } ?>


                                <?php if (
                                    $productMaterial !== ''
                                ) { ?>


                                    <span>


                                        <i
                                            class="bi bi-rulers">
                                        </i>


                                        <?php

                                        echo htmlspecialchars(
                                            $productMaterial
                                        );

                                        ?>


                                    </span>


                                <?php } ?>


                            </div>



                            <!-- PRICE -->

                            <div
                                class="price-area">


                                <?php if (
                                    $mrp > $price
                                ) { ?>


                                    <span
                                        class="old-price text-decoration-line-through">


                                        ₹<?php

                                            echo number_format(
                                                $mrp,
                                                0
                                            );

                                            ?>


                                    </span>


                                <?php } ?>


                                <span
                                    class="current-price">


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


                                <span
                                    class="save-price">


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


                            <?php } ?>



                            <!-- DESCRIPTION -->

                            <?php if (
                                trim(
                                    $productDescription
                                ) !== ''
                            ) { ?>


                                <p
                                    class="product-description">


                                    <?php

                                    echo htmlspecialchars(
                                        $productDescription
                                    );

                                    ?>


                                </p>


                            <?php } ?>



                            <!-- BUTTONS -->

                            <div
                                class="product-buttons">


                                <!-- ADD CART -->

                                <a
                                    href="add_to_cart1.php?pid=<?php echo $pid; ?>"
                                    class="btn btn-cart">


                                    <i
                                        class="bi bi-cart3 me-1">
                                    </i>


                                    Add to Cart


                                </a>



                                <!-- VIEW -->

                                <a
                                    href="product_details1.php?pid=<?php echo $pid; ?>"
                                    class="btn btn-view">


                                    <i
                                        class="bi bi-eye me-1">
                                    </i>


                                    View Product


                                </a>


                            </div>


                        </div>


                    </article>


                <?php } ?>


            </div>


        <?php } else { ?>


            <!-- =================================================
                 NO PRODUCTS
            ================================================== -->

            <div
                class="empty-products">


                <div
                    class="empty-products-icon">


                    <i
                        class="bi bi-box-seam">
                    </i>


                </div>


                <h3>
                    <?php if ($bid > 0 && $currentBrand !== '') { ?>
                        No products available for this brand.
                    <?php } else { ?>
                        No Products Found
                    <?php } ?>
                </h3>

                <p>
                    <?php if ($bid > 0 && $currentBrand !== '') { ?>
                        We couldn't find any products under <?php echo htmlspecialchars($currentBrand); ?> matching your selection.
                    <?php } else { ?>
                        We couldn't find any product matching your current filter.
                    <?php } ?>
                </p>

                <a
                    href="product1.php"
                    class="btn btn-dark rounded-pill px-4">


                    <i
                        class="bi bi-grid-fill me-1">
                    </i>


                    View All Products


                </a>


            </div>


        <?php } ?>


    </div>

</div>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
</script>


<?php

include "footer.php";

?>