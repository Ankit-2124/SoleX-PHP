<?php

session_start();

$isadmin = false;

if (isset($_SESSION['isadmin']) && $_SESSION['isadmin'] == true) {

  $isadmin = true;
} else {

  header("Location: login2.php");
  exit();
}

include_once 'connect1.php';

$admin_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : (isset($_SESSION['userid']) ? $_SESSION['userid'] : null);
$admin_name = "Admin";
$admin_email = "";
$admin_mobile = "";
$admin_address = "";

if ($admin_id && isset($con)) {
  $safe_admin_id = mysqli_real_escape_string($con, $admin_id);
  $admin_qry = "SELECT * FROM tbl_user WHERE user_id = '$safe_admin_id' LIMIT 1";
  $admin_res = mysqli_query($con, $admin_qry);
  if ($admin_res && mysqli_num_rows($admin_res) > 0) {
    $admin_row = mysqli_fetch_assoc($admin_res);
    $admin_name = $admin_row['username'];
    $admin_email = $admin_row['email'];
    $admin_mobile = $admin_row['mobileno'];
    $admin_address = $admin_row['address'];
    $_SESSION['username'] = $admin_name;
  }
} elseif (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
  $admin_name = $_SESSION['username'];
} elseif (isset($con)) {
  $admin_res = mysqli_query($con, "SELECT * FROM tbl_user WHERE role = 'admin' LIMIT 1");
  if ($admin_res && mysqli_num_rows($admin_res) > 0) {
    $admin_row = mysqli_fetch_assoc($admin_res);
    $admin_id = $admin_row['user_id'];
    $admin_name = $admin_row['username'];
    $admin_email = $admin_row['email'];
    $admin_mobile = $admin_row['mobileno'];
    $admin_address = $admin_row['address'];
    $_SESSION['user_id'] = $admin_id;
    $_SESSION['userid'] = $admin_id;
    $_SESSION['username'] = $admin_name;
  }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Admin SoleX </title>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.2.0/css/all.min.css" integrity="sha512-F/yRpRY8sctKzP7exU5PLGejwg/QtjDX6CIy/41nApe7JqdZgCcCzJTNq9Rcp/XwbeeTGillGevBakruY15pxA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="..." crossorigin="anonymous" referrerpolicy="no-referrer">

  <script>
    window.adminHMDUser = {
      name: <?php echo json_encode($admin_name); ?>,
      workspace: "Active Workspace",
      avatar: "Image/brand logo.png"
    };
  </script>
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header ">
        <a class="brand-mark justify-content-center" href="admin_home.php" aria-label="adminHMD dashboard">
          <img src="Image/brand logo.png" width="200" height="90" alt="Logo">
        </a>
      </div>

      <nav class="sidebar-nav">
        <a class="nav-link  " href="admin_home.php" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link" href="admin_show_user.php">
          <span class="nav-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
          <span class="nav-text">Users</span>
        </a>
        <a class="nav-link" href="admin_show_category.php">
          <span class="nav-icon"><i class="bi bi-stack"></i></span>
          <span class="nav-text">Category</span>
        </a>
        <a class="nav-link" href="admin_show_product.php">
          <span class="nav-icon"><i class="bi bi-box"></i></span>
          <span class="nav-text">Product</span>
        </a>
        <a class="nav-link" href="admin_show_brand.php">
          <span class="nav-icon"><i class="bi bi-xbox"></i></span>
          <span class="nav-text">Brand</span>
        </a>
        <a class="nav-link" href="admin_show_orders1.php">
          <span class="nav-icon"><i class="bi bi-bag"></i></span>
          <span class="nav-text">Orders</span>
        </a>
        <a class="nav-link" href="home.php">
          <span class="nav-icon"><i class="bi bi-arrow-90deg-right"></i></span>
          <span class="nav-text">Go To Client Side</span>
        </a>

        <a class="nav-link" href="logout.php">
          <span class="nav-icon"><i class="fa-solid fa-door-open"></i></span>
          <span class="nav-text">Log Out </span>
        </a>
      </nav>

      <div class="sidebar-user">
        <img class="" style="height: auto; width:100px;" src="./Image/redlogo.jpeg" alt="Solex">
        <strong><?php echo htmlspecialchars($admin_name); ?></strong>
        <small>Active Workspace</small>
      </div>

      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">Active Admin </span>
      </div>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search">
            <input class="form-control search-input" type="search" placeholder="Search users, orders, reports" aria-label="Search">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <div class="dropdown">
              <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <span class="notification-dot"></span>
                <i class="bi bi-bell" aria-hidden="true"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end notification-menu">
                <div class="dropdown-header fw-bold text-body">Notifications</div>
                <a class="dropdown-item" href="users.html">
                  <span class="notification-title">New user registered</span>
                  <span class="notification-time">4 minutes ago</span>
                </a>
                <a class="dropdown-item" href="charts.html">
                  <span class="notification-title">Revenue target reached</span>
                  <span class="notification-time">32 minutes ago</span>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="notification-title">Security review completed</span>
                  <span class="notification-time">1 hour ago</span>
                </a>
              </div>
            </div>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- <img class="avatar-img avatar-sm" src="Image/" alt="<?php echo htmlspecialchars($admin_name); ?>"> -->
                <span class="profile-name d-none d-sm-inline"><?php echo htmlspecialchars($admin_name); ?></span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="admin_profile.php">Profile</a></li>
                <li><a class="dropdown-item" href="admin_account_settings.php">Account settings</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          