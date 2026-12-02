<?php
include 'admin_header.php';
include 'connect1.php';
?>

<style>
    .product-card {
        height: 100%;
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .product-image-box {
        height: 230px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.06);
    }

    .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-size: 14px;
        background: #f1f1f1;
    }

    .product-body {
        padding: 20px;
    }

    .product-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #171717;
    }

    .product-description {
        color: #777;
        font-size: 14px;
        line-height: 1.5;
        min-height: 42px;
        margin-bottom: 15px;
    }

    .product-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-bottom: 15px;
    }

    .info-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 13px;
    }

    .info-label {
        color: #888;
        display: block;
        font-size: 11px;
        margin-bottom: 2px;
    }

    .info-value {
        font-weight: 600;
        color: #333;
    }

    .price-section {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .selling-price {
        font-size: 23px;
        font-weight: 800;
        color: #111;
    }

    .mrp-price {
        font-size: 14px;
        color: #999;
        text-decoration: line-through;
    }

    .product-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 15px;
    }

    .product-badges .badge {
        font-size: 11px;
        padding: 6px 8px;
        border-radius: 6px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .action-buttons .btn {
        flex: 1;
        border-radius: 9px;
        font-weight: 600;
    }

    .product-id {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        background: rgba(0, 0, 0, 0.75);
        color: white;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
    }

    .discount-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        background: #dc3545;
        color: white;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
    }

    .empty-card {
        border-radius: 18px;
        padding: 60px 20px;
        text-align: center;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-card i {
        font-size: 55px;
        color: #bbb;
        margin-bottom: 15px;
    }
</style>


<div class="container-fluid mt-4 mb-5">

    <!-- Page Header -->
    <div class="card border-0 shadow-sm mb-4"
        style="border-radius: 16px;">

        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h3 class="mb-1 fw-bold">
                    <i class="fa-solid fa-box-open me-2"></i>
                    Product List
                </h3>

                <p class="text-muted mb-0">
                    Manage all your products from here
                </p>
            </div>

            <a href="admin_add_product.php"
                class="btn btn-primary px-4 py-2"
                style="border-radius: 10px;">

                <i class="fa-solid fa-plus me-2"></i>
                Add Product

            </a>

        </div>

    </div>


    <!-- Product Grid -->

    <div class="row g-4">

        <?php

        $qry = "SELECT
                    tbl_product.*,
                    tbl_category.cname
                FROM tbl_product
                LEFT JOIN tbl_category
                ON tbl_product.cid = tbl_category.cid
                ORDER BY tbl_product.pid DESC";

        $result = mysqli_query($con, $qry);


        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

        ?>

                <!-- Product Card -->

                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">

                    <div class="product-card">

                        <!-- Product Image -->

                        <div class="product-image-box">

                            <div class="product-id">
                                ID: <?php echo htmlspecialchars($row['pid']); ?>
                            </div>


                            <?php if (!empty($row['pic'])) { ?>

                                <img
                                    src="uploads/<?php echo htmlspecialchars($row['pic']); ?>"
                                    alt="Product Image"
                                    class="product-image">

                            <?php } else { ?>

                                <div class="no-image">

                                    <i class="fa-solid fa-image me-2"></i>
                                    No Image

                                </div>

                            <?php } ?>


                            <!-- Discount -->

                            <?php if (!empty($row['discount']) && $row['discount'] > 0) { ?>

                                <div class="discount-badge">

                                    <?php echo htmlspecialchars($row['discount']); ?>% OFF

                                </div>

                            <?php } ?>

                        </div>


                        <!-- Product Body -->

                        <div class="product-body">

                            <!-- Product Name -->

                            <div class="product-name">

                                <?php
                                echo htmlspecialchars($row['pname']);
                                ?>

                            </div>


                            <!-- Description -->

                            <div class="product-description">

                                <?php
                                echo htmlspecialchars($row['description']);
                                ?>

                            </div>


                            <!-- Badges -->

                            <div class="product-badges">


                                <!-- Best Seller -->

                                <?php
                                if (
                                    $row['best_seller'] == "Yes" ||
                                    $row['best_seller'] == "1"
                                ) {
                                ?>

                                    <span class="badge bg-success">
                                        <i class="fa-solid fa-star me-1"></i>
                                        Best Seller
                                    </span>

                                <?php } ?>


                                <!-- New Arrival -->

                                <?php
                                if (
                                    $row['new_arrival'] == "Yes" ||
                                    $row['new_arrival'] == "1"
                                ) {
                                ?>

                                    <span class="badge bg-primary">
                                        <i class="fa-solid fa-bolt me-1"></i>
                                        New Arrival
                                    </span>

                                <?php } ?>


                                <!-- Limited Edition -->

                                <?php
                                if (
                                    $row['limted_edition'] == "Yes" ||
                                    $row['limted_edition'] == "1"
                                ) {
                                ?>

                                    <span class="badge bg-warning text-dark">
                                        <i class="fa-solid fa-crown me-1"></i>
                                        Limited
                                    </span>

                                <?php } ?>


                            </div>


                            <!-- Product Information -->

                            <div class="product-info">


                                <!-- Category -->

                                <div class="info-item">

                                    <span class="info-label">
                                        Category
                                    </span>

                                    <span class="info-value">

                                        <?php

                                        if (!empty($row['cname'])) {

                                            echo htmlspecialchars($row['cname']);
                                        } else {

                                            echo "No Category";
                                        }

                                        ?>

                                    </span>

                                </div>


                                <!-- Gender -->

                                <div class="info-item">

                                    <span class="info-label">
                                        Gender
                                    </span>

                                    <span class="info-value">

                                        <?php
                                        echo htmlspecialchars($row['gender']);
                                        ?>

                                    </span>

                                </div>


                                <!-- Material -->

                                <div class="info-item">

                                    <span class="info-label">
                                        Size
                                    </span>

                                    <span class="info-value">

                                        <?php
                                        echo htmlspecialchars($row['material']);
                                        ?>

                                    </span>

                                </div>


                                <!-- Brand -->

                                <div class="info-item">

                                    <span class="info-label">
                                        Brand
                                    </span>

                                    <span class="info-value">

                                        <?php
                                        echo htmlspecialchars($row['brand_name']);
                                        ?>

                                    </span>

                                </div>


                            </div>


                            <!-- Price -->

                            <div class="price-section">

                                <span class="selling-price">

                                    ₹<?php
                                        echo htmlspecialchars($row['pprice']);
                                        ?>

                                </span>


                                <span class="mrp-price">

                                    ₹<?php
                                        echo htmlspecialchars($row['pmrp']);
                                        ?>

                                </span>

                            </div>


                            <!-- Actions -->

                            <div class="action-buttons">


                                <!-- Edit -->

                                <a
                                    href="admin_update_product.php?id=<?php echo urlencode($row['pid']); ?>"
                                    class="btn btn-warning"
                                    title="Edit Product">

                                    <i class="fa-solid fa-pen-to-square me-1"></i>
                                    Edit

                                </a>


                                <!-- Delete -->

                                <a
                                    href="admin_delete_product.php?id=<?php echo urlencode($row['pid']); ?>"
                                    class="btn btn-danger"
                                    title="Delete Product"
                                    onclick="return confirm('Are you sure you want to delete this product?');">

                                    <i class="fa-solid fa-trash me-1"></i>
                                    Delete

                                </a>


                            </div>

                        </div>

                    </div>

                </div>


            <?php

            }
        } else {

            ?>


            <!-- No Products -->

            <div class="col-12">

                <div class="empty-card">

                    <i class="fa-solid fa-box-open"></i>

                    <h4 class="fw-bold">
                        No Products Found
                    </h4>

                    <p class="text-muted">
                        You haven't added any products yet.
                    </p>

                    <a
                        href="admin_add_product.php"
                        class="btn btn-primary">

                        <i class="fa-solid fa-plus me-2"></i>
                        Add Your First Product

                    </a>

                </div>

            </div>


        <?php

        }

        ?>

    </div>

</div>


<?php
include 'admin_footer.php';
?>