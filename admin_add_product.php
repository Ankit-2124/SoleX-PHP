<?php include 'admin_header.php';
include 'connect1.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

if (isset($_POST['btnsubmit'])) {

    $cid = $_POST['txtcid'];
    $product_name = $_POST['txtpname'];
    $description = $_POST['txtdesc'];
    $gender = $_POST['txtgender'];
    $material = $_POST['txtmaterial'];
    $brand_name = $_POST['txtbrand'];
    $best_seller = $_POST['txtbestseller'];
    $new_arrival = $_POST['txtnewarrival'];
    $discount = $_POST['txtdiscount'];
    $limited_edition = $_POST['txtlimited'];
    $pmrp = $_POST['txtmrp'];
    $pprice = $_POST['txtprice'];

    $temp_name = $_FILES['txtppic']['tmp_name'];
    $name = $_FILES['txtppic']['name'];

    $upload_dir = "uploads/";


    if (empty($cid)) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Select Category!!',
                });
              </script>";
    } else if (empty(trim($product_name))) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter Product Name!!',
                });
              </script>";
    } else if (empty($_FILES['txtppic']['name'])) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Upload Product Image!!',
                });
              </script>";
    } else if (empty(trim($description))) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter Description!!',
                });
              </script>";
    } else if (empty($gender)) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Select Gender!!',
                });
              </script>";
    } else if (empty(trim($material))) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter Material!!',
                });
              </script>";
    } else if (empty($brand_name)) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Select Brand!!',
                });
              </script>";
    } else if (empty($pmrp)) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter MRP!!',
                });
              </script>";
    } else if (empty($pprice)) {

        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter Product Price!!',
                });
              </script>";
    } else {

        $query = "INSERT INTO `tbl_product`
        (`pid`, `cid`, `pname`, `pic`, `description`, `gender`, `material`, `brand_name`, `best_seller`, `new_arrival`, `discount`, `limted_edition`, `pmrp`, `pprice`)
        VALUES
        (NULL, '$cid', '$product_name', '$name', '$description', '$gender', '$material', '$brand_name', '$best_seller', '$new_arrival', '$discount', '$limited_edition', '$pmrp', '$pprice')";

        $res = mysqli_query($con, $query);

        if ($res > 0) {

            move_uploaded_file($temp_name, $upload_dir . $name);

            echo "<script>
                    Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Product Added Successfully!!',
                    }).then(function(){
                        window.location.href='admin_show_product.php';
                    });
                  </script>";
        } else {

            echo "<script>
                    Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Product Not Added!!',
                    });
                  </script>";
        }
    }
}

?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add Product</h4>
        </div>

        <div class="card-body">
            <form method="post" enctype="multipart/form-data">

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <select class="form-control" name="txtcid">
                        <option value="">Select Category Name</option>
                        <?php
                        $query = "SELECT * FROM `tbl_category`";
                        $res = mysqli_query($con, $query);
                        while ($c = mysqli_fetch_assoc($res)) {
                        ?>
                            <option value="<?php echo $c['cid']; ?>">
                                <?php echo $c['cname']; ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>


                <!-- Product Name -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="txtpname" placeholder="Enter Product Name" />
                </div>


                <!-- Product Picture -->
                <div class="mb-3">
                    <label class="form-label">Product Pic</label>
                    <input type="file" class="form-control" name="txtppic" accept="image/*" />
                </div>


                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="txtdesc" placeholder="Enter Product Description" style="height: 120px;"></textarea>
                </div>
                <div class="row">


                <!-- Gender -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="txtgender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Men">Men</option>
                            <option value="Women">Women</option>
                            <option value="Kids">Kids</option>
                            <!-- <option value="Unisex">Unisex</option> -->
                        </select>
                    </div>


                    <!-- Material -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Size</label>
                        <input type="text" class="form-control" name="txtmaterial" placeholder="Enter Size Name" />
                    </div>


                    <!-- Brand -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Brand Name</label>
                        <select class="form-control" name="txtbrand">
                            <option value="">
                                Select Brand Name
                            </option>
                            <?php
                            $query = "SELECT * FROM `tbl_brand`";
                            $res = mysqli_query($con, $query);
                            while ($b = mysqli_fetch_assoc($res)) {
                            ?>
                                <option value="<?php echo $b['bid']; ?>">
                                    <?php echo $b['bname']; ?>
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>


                    <!-- Best Seller -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Best Seller</label>
                        <select class="form-control" name="txtbestseller">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <!-- New Arrival -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">New Arrival</label>
                        <select class="form-control" name="txtnewarrival">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <!-- Discount -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount (%)</label>
                        <input type="number" class="form-control" name="txtdiscount" placeholder="Enter Discount" min="0" max="100" />
                    </div>

                    <!-- Limited Edition -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Limited Edition</label>
                        <select class="form-control" name="txtlimited">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <!-- MRP -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Product MRP</label>
                        <input type="number" class="form-control" name="txtmrp" placeholder="Enter Product MRP" min="0" />
                    </div>


                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Selling Price</label>
                        <input type="number" class="form-control" name="txtprice" placeholder="Enter Selling Price" min="0" />
                    </div>
                </div>
                <!-- Buttons -->
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary" name="btnsubmit" style="height:50px;width:250px;">Add Product</button>
                    <a href="admin_show_product.php" class="btn btn-warning" style="height:50px;width:250px;">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>