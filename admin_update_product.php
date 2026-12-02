<?php include 'admin_header.php';
include 'connect1.php';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php

// Check ID
if (!isset($_GET['id'])) {

    echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops!',
        text: 'Product not found!'
    }).then(function() {
        window.location.href = 'admin_show_product.php';
    });
    </script>";

    exit;
}

$pid = $_GET['id'];


// Get Product
$qry = "SELECT * FROM tbl_product WHERE pid='$pid'";

$result = mysqli_query($con, $qry);


if (mysqli_num_rows($result) == 0) {

    echo "<script>
            alert('Product not found');
            window.location='admin_show_product.php';
          </script>";

    exit;
}


$row = mysqli_fetch_assoc($result);


// Update Product
if (isset($_POST['btnupdate'])) {

    $cid = $_POST['txtcid'];
    $pname = $_POST['txtpname'];
    $description = $_POST['txtdescription'];
    $gender = $_POST['txtgender'];
    $material = $_POST['txtmaterial'];
    $brand_name = $_POST['txtbrand'];
    $best_seller = $_POST['txtbestseller'];
    $new_arrival = $_POST['txtnewarrival'];
    $discount = $_POST['txtdiscount'];
    $limted_edition = $_POST['txtlimited'];
    $pmrp = $_POST['txtmrp'];
    $pprice = $_POST['txtprice'];


    // Old Image
    $old_pic = $row['pic'];


    // New Image
    $new_pic = $_FILES['txtppic']['name'];
    $tmp_name = $_FILES['txtppic']['tmp_name'];


    $upload_dir = "uploads/";


    // If new image selected
    if (!empty($new_pic)) {

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        move_uploaded_file(
            $tmp_name,
            $upload_dir . $new_pic
        );

        $pic = $new_pic;
    } else {

        $pic = $old_pic;
    }


    // Update Query
    $update_qry = "UPDATE tbl_product SET

                    cid='$cid',
                    pname='$pname',
                    pic='$pic',
                    description='$description',
                    gender='$gender',
                    material='$material',
                    brand_name='$brand_name',
                    best_seller='$best_seller',
                    new_arrival='$new_arrival',
                    discount='$discount',
                    limted_edition='$limted_edition',
                    pmrp='$pmrp',
                    pprice='$pprice'

                   WHERE pid='$pid'";


    if (mysqli_query($con, $update_qry)) {

        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Product Updated Successfully!',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location.href = 'admin_show_product.php';
        });
    </script>";

        exit;
    }
}

?>


<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                Edit Product
            </h5>

        </div>


        <div class="card-body">

            <form method="post"
                enctype="multipart/form-data">


                <!-- Product Name -->

                <div class="mb-3">

                    <label class="form-label">
                        Product Name
                    </label>
                    <input type="text"class="form-control" name="txtpname"
                        value="<?php echo htmlspecialchars($row['pname']); ?>"
                        required>
                </div>
                <!-- Product Picture -->
                <div class="mb-3">
                    <label class="form-label">
                        Product Picture
                    </label>
                    <?php if (!empty($row['pic'])) { ?>
                        <div class="mb-2">
                            <img src="uploads/<?php echo htmlspecialchars($row['pic']); ?>"
                                width="100"
                                height="100"
                                style="
                                    object-fit:cover;
                                    border-radius:8px;
                                    border:1px solid #ddd;
                                ">

                        </div>

                    <?php } ?>


                    <input type="file"
                        class="form-control"
                        name="txtppic"
                        accept="image/*">

                    <small class="text-muted">
                        Leave empty if you don't want to change image.
                    </small>

                </div>


                <!-- Description -->

                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea class="form-control"
                        name="txtdescription"
                        rows="4"
                        required><?php echo htmlspecialchars($row['description']); ?></textarea>

                </div>


                <div class="row">


                    <!-- Category -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Category
                        </label>

                        <select class="form-control"
                            name="txtcid"
                            required>

                            <option value="">
                                Select Category
                            </option>


                            <?php

                            $cat_qry = "SELECT * FROM tbl_category";

                            $cat_result = mysqli_query(
                                $con,
                                $cat_qry
                            );


                            while ($cat_row = mysqli_fetch_assoc($cat_result)) {

                            ?>

                                <option value="<?php echo $cat_row['cid']; ?>"
                                    <?php
                                    if ($cat_row['cid'] == $row['cid']) {
                                        echo "selected";
                                    }
                                    ?>>

                                    <?php echo htmlspecialchars($cat_row['cname']); ?>

                                </option>

                            <?php

                            }

                            ?>

                        </select>

                    </div>


                    <!-- Gender -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Gender
                        </label>

                        <select class="form-control"
                            name="txtgender"
                            required>

                            <option value="">
                                Select Gender
                            </option>

                            <option value="Men"
                                <?php if ($row['gender'] == "Men") echo "selected"; ?>>
                                Men
                            </option>

                            <option value="Women"
                                <?php if ($row['gender'] == "Women") echo "selected"; ?>>
                                Women
                            </option>

                            <option value="Kids"
                                <?php if ($row['gender'] == "Kids") echo "selected"; ?>>
                                Kids
                            </option>

                            <option value="Unisex"
                                <?php if ($row['gender'] == "Unisex") echo "selected"; ?>>
                                Unisex
                            </option>

                        </select>

                    </div>


                    <!-- Material -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Material
                        </label>

                        <input type="text"
                            class="form-control"
                            name="txtmaterial"
                            value="<?php echo htmlspecialchars($row['material']); ?>"
                            required>

                    </div>


                    <!-- Brand -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Brand Name
                        </label>

                        <select class="form-control"
                            name="txtbrand"
                            required>

                            <option value="">
                                Select Brand Name
                            </option>

                            <?php

                            $brand_qry = "SELECT * FROM tbl_brand";

                            $brand_result = mysqli_query(
                                $con,
                                $brand_qry
                            );


                            while ($brand_row = mysqli_fetch_assoc($brand_result)) {

                            ?>

                                <option value="<?php echo $brand_row['bid']; ?>"
                                    <?php
                                    if ($brand_row['bid'] == $row['brand_name']) {
                                        echo "selected";
                                    }
                                    ?>>

                                    <?php echo htmlspecialchars($brand_row['bname']); ?>

                                </option>

                            <?php

                            }

                            ?>

                        </select>

                    </div>


                    <!-- Best Seller -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Best Seller
                        </label>

                        <select class="form-control"
                            name="txtbestseller">

                            <option value="0"
                                <?php
                                if (
                                    $row['best_seller'] == "0" ||
                                    $row['best_seller'] == "No"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                No
                            </option>

                            <option value="1"
                                <?php
                                if (
                                    $row['best_seller'] == "1" ||
                                    $row['best_seller'] == "Yes"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                Yes
                            </option>

                        </select>

                    </div>


                    <!-- New Arrival -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            New Arrival
                        </label>

                        <select class="form-control"
                            name="txtnewarrival">

                            <option value="0"
                                <?php
                                if (
                                    $row['new_arrival'] == "0" ||
                                    $row['new_arrival'] == "No"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                No
                            </option>

                            <option value="1"
                                <?php
                                if (
                                    $row['new_arrival'] == "1" ||
                                    $row['new_arrival'] == "Yes"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                Yes
                            </option>

                        </select>

                    </div>


                    <!-- Discount -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Discount (%)
                        </label>

                        <input type="number"
                            class="form-control"
                            name="txtdiscount"
                            value="<?php echo htmlspecialchars($row['discount']); ?>"
                            min="0"
                            max="100">

                    </div>


                    <!-- Limited Edition -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Limited Edition
                        </label>

                        <select class="form-control"
                            name="txtlimited">

                            <option value="0"
                                <?php
                                if (
                                    $row['limted_edition'] == "0" ||
                                    $row['limted_edition'] == "No"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                No
                            </option>

                            <option value="1"
                                <?php
                                if (
                                    $row['limted_edition'] == "1" ||
                                    $row['limted_edition'] == "Yes"
                                ) {
                                    echo "selected";
                                }
                                ?>>
                                Yes
                            </option>

                        </select>

                    </div>


                    <!-- MRP -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Product MRP
                        </label>

                        <input type="number"
                            class="form-control"
                            name="txtmrp"
                            value="<?php echo htmlspecialchars($row['pmrp']); ?>"
                            placeholder="Enter Product MRP"
                            min="0"
                            required>

                    </div>


                    <!-- Selling Price -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Selling Price
                        </label>

                        <input type="number"
                            class="form-control"
                            name="txtprice"
                            value="<?php echo htmlspecialchars($row['pprice']); ?>"
                            placeholder="Enter Selling Price"
                            min="0"
                            required>

                    </div>

                </div>


                <!-- Buttons -->

                <button type="submit"
                    class="btn btn-primary"
                    name="btnupdate"
                    style="height:50px;width:250px;">

                    Update Product

                </button>


                <a href="admin_show_product.php"
                    class="btn btn-warning"
                    style="height:50px;width:250px;">

                    Back

                </a>


            </form>

        </div>

    </div>

</div>


<?php include 'admin_footer.php'; ?>