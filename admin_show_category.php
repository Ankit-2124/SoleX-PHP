<?php

include 'admin_header.php';
include 'connect1.php';

//    GET CATEGORY
$query = "SELECT * FROM `tbl_category`";
$res = mysqli_query($con, $query);

//    COUNT CATEGORY
$count = 0;
$count = mysqli_num_rows($res);

//    STORE CATEGORY
$user = array();
if ($count > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $user[] = $row;
    }
}
?>

<style>
    /* CATEGORY CARD */

    .category-card {
        height: 100%;
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;

    }


    .category-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    /* CATEGORY IMAGE */
    .category-image {
        height: 220px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;

    }

    .category-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;

    }

    .category-card:hover .category-image img {
        transform: scale(1.08);
    }

    /* NO IMAGE */
    .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #999;
        background: #f1f1f1;

    }


    .no-image i {
        font-size: 50px;
        margin-bottom: 10px;

    }


    .no-image span {
        font-size: 14px;
    }


    /* CATEGORY ID */

    .category-id {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        background: rgba(0, 0, 0, 0.75);
        color: white;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;

    }


    /* CATEGORY BODY */
    .category-body {
        padding: 20px;
    }

    .category-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #171717;
        text-transform: capitalize;
    }


    /* ACTION BUTTONS */

    .category-actions {
        display: flex;
        gap: 10px;
    }

    .category-actions .btn {
        flex: 1;
        border-radius: 9px;
        font-weight: 600;
        padding: 9px 10px;
    }

    /* EMPTY CARD */
    .empty-card {
        border-radius: 18px;
        padding: 60px 20px;
        text-align: center;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

    }


    .empty-card i {
        font-size: 55px;
        color: #bbb;
        margin-bottom: 15px;
    }

    .empty-card h4 {
        font-weight: 700;
        color: #333;
    }

    /* PAGE HEADER */
    .category-header {
        border-radius: 16px;
        border: none;
    }

    .category-header h3 {
        font-weight: 700;
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .category-image {
            height: 200px;
        }

        .category-name {
            font-size: 18px;
        }
    }
</style>


<!-- MAIN CONTAINER -->
<div class="container-fluid mt-4">
    <!-- PAGE HEADER -->
    <div class="card category-header shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <!-- TITLE -->
            <div>
                <h3 class="mb-1">
                    <i class="fa-solid fa-box-open me-2"></i>Category List
                </h3>
                <p class="text-muted mb-0">
                    Manage all your Category from here
                </p>
            </div>
            <!-- ADD BUTTON -->
            <a href="admin_add_category.php" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
                <i class="fa-solid fa-plus me-2"></i>
                Add Category
            </a>
        </div>
    </div>



    <!-- CATEGORY CARDS -->
    <div class="row g-4">
        <?php
        //    CHECK CATEGORY

        if ($count > 0) {
            //    DISPLAY CATEGORY
            foreach ($user as $u) {
        ?>
                <!-- CATEGORY COLUMN -->
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <!-- CATEGORY CARD -->
                    <div class="category-card">
                        <!-- CATEGORY IMAGE -->
                        <div class="category-image">
                            <?php
                            if (!empty($u['cpic'])) {
                            ?>
                                <img src="<?php echo htmlspecialchars($u['cpic']); ?>" alt="Category Image">
                            <?php
                            } else {
                            ?>
                                <div class="no-image">
                                    <i class="fa-solid fa-image"></i>
                                    <span>No Image</span>
                                </div>
                            <?php
                            }
                            ?>
                            <!-- CATEGORY ID -->
                            <span class="category-id">
                                #<?php echo $u['cid']; ?>
                            </span>
                        </div>
                        <!-- CATEGORY BODY -->
                        <div class="category-body">
                            <!-- CATEGORY NAME -->
                            <h4 class="category-name">
                                <?php echo htmlspecialchars($u['cname']); ?>
                            </h4>
                            <!-- ACTION BUTTONS -->
                            <div class="category-actions">
                                <!-- EDIT -->
                                <a href="admin_update_category.php?id=<?php echo $u['cid']; ?>" class="btn btn-warning" title="Edit Category">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <a href="admin_delete_category.php?id=<?php echo $u['cid']; ?>" class="btn btn-danger" title="Delete Category">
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
            <!-- NO CATEGORY -->
            <div class="col-12">
                <div class="empty-card">
                    <i class="fa-solid fa-folder-open"></i>
                    <h4>
                        No Category Found
                    </h4>
                    <p class="text-muted mb-0">
                        Please add a new category.
                    </p>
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