<?php include 'admin_header.php';
include 'connect1.php';
// $query="INSERT INTO `tbl_category` (`cid`, `cname`, `cpic`) VALUES (NULL, 'Aryan ', 'Singh');
// "
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if (isset($_POST['btnsubmit'])) {
    $cat_name = $_POST['txtbname'];
    $temp_name = $_FILES['txtbpic']['tmp_name'];
    $name = $_FILES['txtbpic']['name'];
    $name = "uploads/" . $name;

    if (empty(trim($cat_name))) {
        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Enter Destination Name!!',
                });
            </script>";
    } else if (empty($name)) {
        echo "<script>
                Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Upload File!!',
                });
            </script>";
    } else {

        $query = "INSERT INTO `tbl_brand` (`bid`, `bname`, `bpic`) VALUES (NULL, '$cat_name ', '$name')";
        $res = mysqli_query($con, $query);
        if ($res > 0) {
            move_uploaded_file($temp_name, $name);
            echo "Inserted..";
            echo "<script>window.location.href='admin_show_brand.php'</script>";
        }
    }
}

?>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">Add Brand </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="txtbname" placeholder="Enter Category Name" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Brand Pic</label>
                    <input type="file" class="form-control" name="txtbpic" />
                </div>

                <button type="submit" class="btn btn-primary" name="btnsubmit">Add</button>
                <a href="admin_show_brand.php" class="btn btn-warning">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php' ?>