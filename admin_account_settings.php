<?php
include 'admin_header.php';
include_once 'connect1.php';

$admin_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : (isset($_SESSION['userid']) ? $_SESSION['userid'] : 0);
$safe_admin_id = mysqli_real_escape_string($con, $admin_id);

// Fetch current logged-in admin data
$qry = "SELECT * FROM tbl_user WHERE user_id = '$safe_admin_id' LIMIT 1";
$result = mysqli_query($con, $qry);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
} else {
    $row = array(
        'user_id' => $admin_id,
        'username' => isset($_SESSION['username']) ? $_SESSION['username'] : '',
        'email' => isset($_SESSION['email']) ? $_SESSION['email'] : '',
        'mobileno' => '',
        'address' => '',
        'password' => ''
    );
}

// Handle Form Submission
if (isset($_POST['btnupdate'])) {
    $username = trim($_POST['txtusername']);
    $email = trim($_POST['txtemail']);
    $mobileno = trim($_POST['txtmobileno']);
    $address = trim($_POST['txtaddress']);
    $new_password = trim($_POST['txtnewpassword']);
    $confirm_password = trim($_POST['txtconfirmpassword']);

    // Validation
    if (empty($username)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please enter username!'
            });
        </script>";
    } elseif (empty($email)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please enter email address!'
            });
        </script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please enter a valid email address!'
            });
        </script>";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'New password and confirm password do not match!'
            });
        </script>";
    } else {
        $safe_username = mysqli_real_escape_string($con, $username);
        $safe_email = mysqli_real_escape_string($con, $email);
        $safe_mobile = mysqli_real_escape_string($con, $mobileno);
        $safe_address = mysqli_real_escape_string($con, $address);

        // Check if email already used by another account
        $check_email = mysqli_query($con, "SELECT user_id FROM tbl_user WHERE email = '$safe_email' AND user_id != '$safe_admin_id' LIMIT 1");
        if ($check_email && mysqli_num_rows($check_email) > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Email Exists',
                    text: 'This email is already registered to another account!'
                });
            </script>";
        } else {
            if (!empty($new_password)) {
                $safe_pwd = mysqli_real_escape_string($con, $new_password);
                $update_qry = "UPDATE tbl_user SET 
                    username = '$safe_username',
                    email = '$safe_email',
                    mobileno = '$safe_mobile',
                    address = '$safe_address',
                    password = '$safe_pwd'
                    WHERE user_id = '$safe_admin_id'";
            } else {
                $update_qry = "UPDATE tbl_user SET 
                    username = '$safe_username',
                    email = '$safe_email',
                    mobileno = '$safe_mobile',
                    address = '$safe_address'
                    WHERE user_id = '$safe_admin_id'";
            }

            $update_res = mysqli_query($con, $update_qry);

            if ($update_res) {
                // Update session values so changes reflect immediately
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;

                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Account settings updated successfully!'
                    }).then(function() {
                        window.location.href = 'admin_profile.php';
                    });
                </script>";
            } else {
                $err = mysqli_error($con);
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: 'Database error: " . addslashes($err) . "'
                    });
                </script>";
            }
        }
    }
}
?>

<div class="container-fluid py-4">
    <!-- Header & Breadcrumb -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Account Settings</h3>
            <p class="text-muted mb-0">Manage and update your administrator credentials and profile details</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="admin_profile.php" class="btn btn-outline-secondary">
                <i class="bi bi-person me-1"></i> View Profile
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 px-md-5 pb-0">
                    <h5 class="fw-bold text-dark mb-1">
                        <i class="bi bi-sliders me-2 text-primary"></i> Edit Account Information
                    </h5>
                    <p class="text-muted small mb-0">Changes saved here will apply to your admin account immediately.</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="">
                        <!-- Profile Section -->
                        <h6 class="text-uppercase text-muted fw-bold mb-3 small">
                            <i class="bi bi-person-lines-fill me-1 text-primary"></i> Basic Information
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="txtusername" class="form-label fw-semibold">Username / Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="txtusername" name="txtusername"
                                        value="<?php echo htmlspecialchars($row['username']); ?>" required placeholder="Enter admin username">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="txtemail" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" class="form-control border-start-0 ps-0" id="txtemail" name="txtemail"
                                        value="<?php echo htmlspecialchars($row['email']); ?>" required placeholder="Enter admin email">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="txtmobileno" class="form-label fw-semibold">Mobile Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="txtmobileno" name="txtmobileno"
                                        value="<?php echo htmlspecialchars($row['mobileno']); ?>" placeholder="Enter 10-digit mobile number" maxlength="10">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">System Role</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0 bg-light"
                                        value="<?php echo ucfirst(htmlspecialchars(isset($row['role']) ? $row['role'] : 'admin')); ?> (Restricted)" readonly>
                                </div>
                                <small class="text-muted">Administrator role cannot be self-modified.</small>
                            </div>

                            <div class="col-12">
                                <label for="txtaddress" class="form-label fw-semibold">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt text-muted"></i></span>
                                    <textarea class="form-control border-start-0 ps-0" id="txtaddress" name="txtaddress" rows="3"
                                        placeholder="Enter your address or office location"><?php echo htmlspecialchars($row['address']); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted">

                        <!-- Password Section -->
                        <h6 class="text-uppercase text-muted fw-bold mb-3 small">
                            <i class="bi bi-key me-1 text-primary"></i> Change Password
                        </h6>
                        <div class="alert alert-light border py-2 px-3 mb-3 small text-muted">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Leave the password fields blank if you do not want to change your current password.
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="txtnewpassword" class="form-label fw-semibold">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-0" id="txtnewpassword" name="txtnewpassword"
                                        placeholder="Enter new password">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="txtconfirmpassword" class="form-label fw-semibold">Confirm New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" class="form-control border-start-0 ps-0" id="txtconfirmpassword" name="txtconfirmpassword"
                                        placeholder="Re-enter new password">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex flex-wrap gap-2 pt-2">
                            <button type="submit" name="btnupdate" class="btn btn-primary px-4 py-2">
                                <i class="bi bi-check2-circle me-1"></i> Save Changes
                            </button>
                            <a href="admin_profile.php" class="btn btn-outline-secondary px-4 py-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'admin_footer.php';
?>

