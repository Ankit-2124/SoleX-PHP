<?php
include 'admin_header.php';
include_once 'connect1.php';

$admin_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : (isset($_SESSION['userid']) ? $_SESSION['userid'] : 0);

$safe_id = mysqli_real_escape_string($con, $admin_id);
$query = "SELECT * FROM tbl_user WHERE user_id = '$safe_id' LIMIT 1";
$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    $user = array(
        'user_id' => $admin_id,
        'username' => isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin',
        'email' => isset($_SESSION['email']) ? $_SESSION['email'] : '',
        'mobileno' => '',
        'address' => '',
        'role' => 'admin'
    );
}

$initial = strtoupper(substr(trim($user['username']), 0, 1));
if ($initial === '') {
    $initial = 'A';
}
?>

<div class="container-fluid py-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Admin Profile</h3>
            <p class="text-muted mb-0">Overview of your administrator profile details and account status</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="admin_account_settings.php" class="btn btn-primary me-2">
                <i class="bi bi-pencil-square me-1"></i> Edit Account Settings
            </a>
            <a href="admin_home.php" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Profile Card -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4">
                <div class="card-body">
                    <div class="mx-auto mb-3 position-relative d-inline-block">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold shadow-sm"
                            style="width: 100px; height: 100px; font-size: 2.5rem;">
                            <?php echo htmlspecialchars($initial); ?>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                    <p class="text-muted mb-2"><?php echo htmlspecialchars($user['email']); ?></p>
                    <div class="mb-3">
                        <span class="badge bg-primary px-3 py-2 rounded-pill me-1">
                            <i class="bi bi-shield-check me-1"></i> <?php echo ucfirst(htmlspecialchars($user['role'])); ?>
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Active
                        </span>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="text-start">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 text-primary"><i class="bi bi-person-badge fs-4"></i></div>
                            <div>
                                <small class="text-muted d-block">Admin ID</small>
                                <span class="fw-semibold">#<?php echo htmlspecialchars($user['user_id']); ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3 text-primary"><i class="bi bi-telephone fs-4"></i></div>
                            <div>
                                <small class="text-muted d-block">Contact Number</small>
                                <span class="fw-semibold"><?php echo !empty($user['mobileno']) ? htmlspecialchars($user['mobileno']) : '<span class="text-muted fst-italic">Not provided</span>'; ?></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-1">
                            <div class="me-3 text-primary"><i class="bi bi-geo-alt fs-4"></i></div>
                            <div>
                                <small class="text-muted d-block">Location</small>
                                <span class="fw-semibold"><?php echo !empty($user['address']) ? htmlspecialchars($user['address']) : '<span class="text-muted fst-italic">Not provided</span>'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Detailed Info Card -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Personal Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Full Name / Username</small>
                                <h6 class="fw-semibold mb-0"><?php echo htmlspecialchars($user['username']); ?></h6>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Email Address</small>
                                <h6 class="fw-semibold mb-0"><?php echo htmlspecialchars($user['email']); ?></h6>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Phone Number</small>
                                <h6 class="fw-semibold mb-0"><?php echo !empty($user['mobileno']) ? htmlspecialchars($user['mobileno']) : '<span class="text-muted">Not specified</span>'; ?></h6>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Assigned Role</small>
                                <h6 class="fw-semibold mb-0 text-capitalize"><?php echo htmlspecialchars($user['role']); ?> (Administrator)</h6>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3">
                                <small class="text-muted d-block mb-1">Address</small>
                                <h6 class="fw-semibold mb-0"><?php echo !empty($user['address']) ? htmlspecialchars($user['address']) : '<span class="text-muted">No address specified</span>'; ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security & Account Info Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Security & Privileges</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 d-flex align-items-center">
                                <i class="bi bi-shield-lock-fill text-primary fs-3 me-3"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Admin Permissions</h6>
                                    <small class="text-muted">Full administrative management access</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 d-flex align-items-center">
                                <i class="bi bi-key-fill text-success fs-3 me-3"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Password Protected</h6>
                                    <small class="text-muted">Account is secured with credentials</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2 d-flex flex-wrap gap-2">
                        <a href="admin_account_settings.php" class="btn btn-primary px-4">
                            <i class="bi bi-gear me-1"></i> Manage Account & Settings
                        </a>
                        <a href="logout.php" class="btn btn-outline-danger px-4">
                            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'admin_footer.php';
?>

