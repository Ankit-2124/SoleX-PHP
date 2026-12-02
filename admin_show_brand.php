<?php

include 'admin_header.php';
include 'connect1.php';


//    GET BRAND 

$query = "SELECT * FROM `tbl_brand`";
$res = mysqli_query($con, $query);

//    COUNT BRAND 

$count = 0;
$count = mysqli_num_rows($res);


//    STORE BRAND 

$user = array();
if ($count > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $user[] = $row;
    }
}
?>

<style>
    /* BRAND CARD */

    .brand-card {
        height: 100%;
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;

    }

    .brand-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }


    /* BRAND IMAGE */
    .brand-image {
        height: 220px;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .brand-image img {
        width: auto;
        height: auto;
        max-width: 72%;
        max-height: 72%;
        object-fit: contain;
        object-position: center;
        display: block;
        transition: transform 0.4s ease;
    }

    .brand-card:hover .brand-image img {
        transform: scale(1.05);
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


    /* BRAND ID */

    .brand-id {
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


    /* BRAND BODY */

    .brand-body {
        padding: 20px;
    }

    .brand-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #171717;
        text-transform: capitalize;
    }


    /* ACTION BUTTONS */

    .brand-actions {
        display: flex;
        gap: 10px;
    }

    .brand-actions .btn {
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

    .brand-header {

        border-radius: 16px;

        border: none;

    }


    .brand-header h3 {

        font-weight: 700;

    }


    /* RESPONSIVE */

    @media (max-width: 576px) {

        .brand-image {

            height: 200px;

        }

        .brand-image img {

            max-width: 70%;

            max-height: 70%;

        }

        .brand-name {

            font-size: 18px;

        }

    }
</style>



<!-- MAIN CONTAINER -->
<div class="container-fluid mt-4">
    <!-- PAGE HEADER -->
    <div class="card brand-header shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <!-- TITLE -->
            <div>
                <h3 class="mb-1"><i class="fa-solid fa-tags me-2"></i>Brand List</h3>
                <p class="text-muted mb-0">Manage all your Brand from here</p>
            </div>
            <!-- ADD BRAND -->
            <a href="admin_add_brand.php" class="btn btn-primary px-4 py-2" style="border-radius: 10px;"><i class="fa-solid fa-plus me-2"></i>
                Add Brand
            </a>
        </div>
    </div>



    <!-- BRAND CARDS -->
    <div class="row g-4">
        <?php
        //    CHECK BRAND 

        if ($count > 0) {
            //    DISPLAY BRAND 
            foreach ($user as $u) {
        ?>

                <!-- BRAND COLUMN -->
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <!-- BRAND CARD -->
                    <div class="brand-card">
                        <!-- BRAND IMAGE -->
                        <div class="brand-image">
                            <?php
                            if (!empty($u['bpic'])) {
                            ?>
                                <img src="<?php echo htmlspecialchars($u['bpic']); ?>" alt="Brand Image">
                            <?php
                            } else {
                            ?>
                                <div class="no-image"><i class="fa-solid fa-image"></i><span>No Image</span></div>
                            <?php
                            }
                            ?>
                            <!-- BRAND ID -->
                            <span class="brand-id">
                                #<?php echo $u['bid']; ?>
                            </span>
                        </div>
                        <!-- BRAND BODY -->
                        <div class="brand-body">
                            <!-- BRAND NAME -->
                            <h4 class="brand-name">
                                <?php echo htmlspecialchars($u['bname']); ?>
                            </h4>
                            <!-- ACTION BUTTONS -->
                            <div class="brand-actions">
                                <!-- EDIT -->
                                <a href="admin_update_brand.php?id=<?php echo $u['bid']; ?>" class="btn btn-warning" title="Edit Brand">
                                    <i class="fa-solid fa-pen-to-square me-1"></i>
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <a href="admin_delete_brand.php?id=<?php echo $u['bid']; ?>" class="btn btn-danger" title="Delete Brand">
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
            <!-- NO BRAND -->
            <div class="col-12">
                <div class="empty-card">
                    <i class="fa-solid fa-tags"></i>
                    <h4>
                        No Brand Found
                    </h4>
                    <p class="text-muted mb-0">
                        Please add a new brand.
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