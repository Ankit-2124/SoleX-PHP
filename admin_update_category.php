<?php
include 'admin_header.php';
$id = $_GET['id'];
include 'connect1.php';
$q = "SELECT * FROM `tbl_category` where cid=$id";
$r = mysqli_query($con, $q);
$row = mysqli_fetch_assoc($r);
if (isset($_POST['btnsubmit'])) {
    $cat_name = $_POST['txtcname'];
    $temp_name = $_FILES['txtcpic']['tmp_name'];
    $name = $_FILES['txtcpic']['name'];
    if (empty($name)) {
        $name = $row['cpic'];
    } else {
       $name = "uploads/" . $name;
    }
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
        $query = "UPDATE `tbl_category` SET `cname` = '$cat_name', `cpic` = '$name' WHERE `tbl_category`.`cid` = $id";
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
        <div class="card-header bg-primary text-white">Update</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" value="<?php echo $row['cname'] ?>" class="form-control" name="txtcname" placeholder="Enter Category Name" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Category Pic</label>
                    <input type="file" class="form-control" name="txtcpic" />

                    <img class="img-thumbnail" src="<?php echo $row['cpic'] ?>" style="height: 100px;" alt="">
                </div>

                <button type="submit" class="btn btn-primary" name="btnsubmit">Update</button>
                <a href="admin_show_category.php" class="btn btn-warning">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>