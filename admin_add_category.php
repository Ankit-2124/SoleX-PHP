<?php include 'admin_header.php';
include 'connect1.php';
// $query="INSERT INTO `tbl_category` (`cid`, `cname`, `cpic`) VALUES (NULL, 'Aryan ', 'Singh');
// "
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if (isset($_POST['btnsubmit'])) {
    $cat_name = $_POST['txtcname'];
    $temp_name = $_FILES['txtcpic']['tmp_name'];
    $name = $_FILES['txtcpic']['name'];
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

        $query = "INSERT INTO `tbl_category` (`cid`, `cname`, `cpic`) VALUES (NULL, '$cat_name ', '$name')";
        $res = mysqli_query($con, $query);
        if ($res > 0) {
            move_uploaded_file($temp_name, $name);
            echo "Inserted..";
            echo "<script>window.location.href='admin_show_category.php'</script>";
        }
    }
}

?>

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">Add Category</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" class="form-control" name="txtcname" placeholder="Enter Category Name" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Category Pic</label>
                    <input type="file" class="form-control" name="txtcpic" />
                </div>

                <button type="submit" class="btn btn-primary" name="btnsubmit">Add</button>
                <a href="admin_show_category.php" class="btn btn-warning">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php' ?>