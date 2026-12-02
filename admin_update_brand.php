<?php
include 'admin_header.php';
$id = $_GET['id'];
include 'connect1.php';
$q = "SELECT * FROM `tbl_brand` where bid=$id";
$r = mysqli_query($con, $q);
$row = mysqli_fetch_assoc($r);
if (isset($_POST['btnsubmit'])) {
    $cat_name = $_POST['txtbname'];
    $temp_name = $_FILES['txtbpic']['tmp_name'];
    $name = $_FILES['txtbpic']['name'];
    if (empty($name)) {
        $name = $row['bpic'];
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
        $query = "UPDATE `tbl_brand` SET `bname` = '$cat_name', `bpic` = '$name' WHERE `tbl_brand`.`bid` = $id";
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
        <div class="card-header bg-primary text-white">Update</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" value="<?php echo $row['bname'] ?>" class="form-control" name="txtbname" placeholder="Enter Brand Name" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Brand Pic</label>
                    <input type="file" class="form-control" name="txtbpic" />

                    <img class="img-thumbnail" src="<?php echo $row['bpic'] ?>" style="height: 100px;" alt="">
                </div>

                <button type="submit" class="btn btn-primary" name="btnsubmit">Update</button>
                <a href="admin_show_brand.php" class="btn btn-warning">Back</a>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; 
?>