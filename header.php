<?php

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

include_once 'connect1.php';

$username = "Guest";
$islogin = false;
$cart_count = 0;

if (isset($_SESSION['isloggedin']) && $_SESSION['isloggedin'] != NULL) {
	$username = $_SESSION['username'];
	$islogin = true;
}

$cart_userid = isset($_SESSION['userid']) ? (int) $_SESSION['userid'] : (isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0);

if ($cart_userid > 0 && isset($con) && $con) {
	$cart_count_query = "SELECT IFNULL(SUM(quantity), 0) AS total_count FROM tbl_cart WHERE userid = $cart_userid";
	$cart_count_res = mysqli_query($con, $cart_count_query);
	if ($cart_count_res && mysqli_num_rows($cart_count_res) > 0) {
		$cart_count_row = mysqli_fetch_assoc($cart_count_res);
		$cart_count = (int) $cart_count_row['total_count'];
	}
}

?>
<!DOCTYPE HTML>
<html lang="en">

<head>

	<title>SOLEX - Premium Footwear</title>

	<meta charset="utf-8">

	<meta name="viewport"
		content="width=device-width, initial-scale=1, shrink-to-fit=no">


	<!-- Google Fonts -->

	<link
		href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800"
		rel="stylesheet">

	<link
		href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700"
		rel="stylesheet">


	<!-- Existing Theme CSS -->

	<link rel="stylesheet" href="css/animate.css">

	<link rel="stylesheet" href="css/icomoon.css">

	<link rel="stylesheet" href="css/ionicons.min.css">

	<link rel="stylesheet" href="css/bootstrap.min.css">

	<link rel="stylesheet" href="css/magnific-popup.css">

	<link rel="stylesheet" href="css/flexslider.css">

	<link rel="stylesheet" href="css/owl.carousel.min.css">

	<link rel="stylesheet" href="css/owl.theme.default.min.css">

	<link rel="stylesheet" href="css/bootstrap-datepicker.css">

	<link rel="stylesheet"
		href="fonts/flaticon/font/flaticon.css">

	<link rel="stylesheet"
		href="css/style.css">


	<!-- Bootstrap Icons -->

	<link
		rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


	<style>
		/* =====================================================
		   PREMIUM SOLEX HEADER
		===================================================== */

		.colorlib-nav {
			position: relative;
			z-index: 1000;
			background: #ffffff;
		}


		/* =====================================================
		   TOP AREA
		===================================================== */

		.colorlib-nav .top-menu {
			background: #ffffff !important;
			padding: 18px 0 0 !important;
			border-bottom: 0 !important;
		}


		.colorlib-nav .top-menu .container {
			max-width: 1400px;
		}


		/* =====================================================
		   LOGO
		===================================================== */

		.colorlib-nav #colorlib-logo {
			margin: 0 !important;
			padding: 0 !important;
			height: 72px;

			display: flex;
			align-items: center;
		}


		.colorlib-nav #colorlib-logo a {
			display: inline-flex !important;
			align-items: center !important;
			text-decoration: none !important;
			line-height: 1 !important;
		}


		.colorlib-nav #colorlib-logo img {
			display: block !important;
			width: auto !important;
			height: 55px !important;
			max-width: 190px;
			object-fit: contain;
			object-position: left center;
		}


		/* =====================================================
		   SEARCH
		===================================================== */

		.colorlib-nav .search-wrap {
			margin-top: 4px !important;
		}


		.colorlib-nav .search-wrap .form-group {
			position: relative;
			margin: 0 !important;
		}


		.colorlib-nav .search-wrap .form-control {
			height: 48px !important;
			border-radius: 30px !important;

			border: 1px solid #e4e7e8 !important;

			background: #fafafa !important;

			color: #20252b !important;

			padding: 0 58px 0 18px !important;

			font-size: 13px !important;

			box-shadow: none !important;

			transition: all .25s ease;
		}


		.colorlib-nav .search-wrap .form-control::placeholder {
			color: #999 !important;
		}


		.colorlib-nav .search-wrap .form-control:focus {
			border-color: #82c7bc !important;
			background: #ffffff !important;

			box-shadow:
				0 0 0 3px rgba(130, 199, 188, .13) !important;
		}


		.colorlib-nav .submit-search {
			position: absolute !important;
			top: 4px !important;
			right: 4px !important;

			width: 40px !important;
			height: 40px !important;

			padding: 0 !important;

			border-radius: 50% !important;

			display: flex !important;
			align-items: center !important;
			justify-content: center !important;

			background: #82c7bc !important;
			border: 0 !important;

			color: #20252b !important;

			transition: all .25s ease;
		}


		.colorlib-nav .submit-search:hover {
			background: #20252b !important;
			color: #ffffff !important;
			transform: scale(1.04);
		}


		.colorlib-nav .submit-search i {
			font-size: 16px;
			line-height: 1;
		}


		/* =====================================================
		   NAVIGATION BAR
		===================================================== */

		.colorlib-nav .menu-1 {
			margin-top: 8px !important;
		}


		.colorlib-nav .menu-1>ul {
			display: flex !important;
			align-items: center !important;

			margin: 0 !important;
			padding: 0 !important;

			min-height: 54px;

			list-style: none;
		}


		.colorlib-nav .menu-1>ul>li {
			position: relative;

			margin: 0 !important;
			padding: 0 !important;

			list-style: none;
		}


		.colorlib-nav .menu-1>ul>li>a {
			position: relative;

			display: flex !important;
			align-items: center !important;

			min-height: 54px;

			padding: 0 17px !important;

			color: #20252b !important;

			font-size: 13px !important;
			font-weight: 700 !important;

			letter-spacing: 1.1px;

			text-transform: uppercase;

			text-decoration: none !important;

			transition: color .25s ease;
		}


		.colorlib-nav .menu-1>ul>li>a:after {
			content: "";

			position: absolute;

			left: 50%;
			bottom: 7px;

			width: 0;
			height: 2px;

			background: #82c7bc;

			transform: translateX(-50%);

			transition: width .25s ease;
		}


		.colorlib-nav .menu-1>ul>li>a:hover {
			color: #198754 !important;
		}


		.colorlib-nav .menu-1>ul>li>a:hover:after {
			width: 24px;
		}


		.colorlib-nav .menu-1>ul>li.active>a {
			color: #198754 !important;
		}


		.colorlib-nav .menu-1>ul>li.active>a:after {
			width: 24px;
		}


		/* =====================================================
		   CART
		===================================================== */

		.colorlib-nav .menu-1>ul>li.cart {
			margin-left: auto !important;
		}


		.colorlib-nav .menu-1>ul>li.cart>a {
			gap: 7px;
			color: #20252b !important;
		}


		.colorlib-nav .menu-1>ul>li.cart>a i {
			font-size: 17px;
		}


		.colorlib-nav .menu-1>ul>li.cart>a:hover {
			color: #198754 !important;
		}


		/* =====================================================
		   USER MENU
		===================================================== */

		.colorlib-nav .menu-1>ul>li.has-dropdown>a {
			gap: 7px;
			white-space: nowrap;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown>a i:first-child {
			font-size: 17px;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown>a .bi-chevron-down {
			font-size: 11px;
			margin-left: 2px;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown {
			position: absolute;

			top: calc(100% - 2px);
			right: 0;
			left: auto;

			min-width: 225px;

			padding: 8px 0 !important;
			margin: 0 !important;

			background: #ffffff;

			border: 1px solid #eceeef;

			border-radius: 14px;

			box-shadow:
				0 14px 35px rgba(0, 0, 0, .12);

			z-index: 9999;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown li {
			width: 100%;
			list-style: none;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown li a {
			display: flex !important;
			align-items: center !important;

			gap: 8px;

			width: 100%;

			padding: 10px 17px !important;

			color: #50565a !important;

			font-size: 12px !important;
			font-weight: 600 !important;

			text-decoration: none !important;

			transition:
				background .2s ease,
				color .2s ease,
				padding-left .2s ease;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown li a:hover {
			background: #f2faf8 !important;

			color: #198754 !important;

			padding-left: 21px !important;
		}


		.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown li a i {
			color: #198754;
			font-size: 15px;
		}


		/* =====================================================
		   SALE BAR
		===================================================== */

		.colorlib-nav .sale {
			background: #82c7bc !important;

			border: 0 !important;

			padding: 0 !important;
		}


		.colorlib-nav .sale .container {
			max-width: 1400px;
		}


		.colorlib-nav .sale h3 {
			margin: 0 !important;
			padding: 0 !important;

			min-height: 48px;

			display: flex;
			align-items: center;
			justify-content: center;
		}


		.colorlib-nav .sale h3 a {
			color: #ffffff !important;

			font-size: 14px !important;
			font-weight: 600 !important;

			letter-spacing: .5px;

			text-decoration: none !important;
		}


		.colorlib-nav .sale h3 a:hover {
			color: #20252b !important;
		}


		/* =====================================================
		   MOBILE
		===================================================== */

		@media (max-width: 991px) {

			.colorlib-nav .top-menu {
				padding-top: 12px !important;
			}

			.colorlib-nav #colorlib-logo {
				height: 60px;
			}

			.colorlib-nav #colorlib-logo img {
				height: 48px !important;
			}

			.colorlib-nav .search-wrap {
				margin-top: 4px !important;
			}

			.colorlib-nav .menu-1>ul {
				flex-wrap: wrap;
			}

			.colorlib-nav .menu-1>ul>li>a {
				padding-left: 10px !important;
				padding-right: 10px !important;
			}

		}


		@media (max-width: 767px) {

			.colorlib-nav .menu-1>ul {
				justify-content: center;
			}

			.colorlib-nav .menu-1>ul>li.cart {
				margin-left: 0 !important;
			}

			.colorlib-nav .menu-1>ul>li.has-dropdown .dropdown {
				right: auto;
				left: 50%;
				transform: translateX(-50%);
			}

		}


		@media (max-width: 575px) {

			.colorlib-nav .menu-1>ul>li>a {
				font-size: 10px !important;
				padding: 0 7px !important;
				letter-spacing: .7px;
			}

			.colorlib-nav .sale h3 a {
				font-size: 11px !important;
			}

		}

		/* =====================================================
		   CART BADGE PULSE & FLOATING TOAST NOTIFICATIONS
		===================================================== */
		@keyframes cartBadgePulse {
			0% { transform: scale(1); }
			50% { transform: scale(1.35); color: #198754; font-weight: 800; }
			100% { transform: scale(1); }
		}

		.cart-count-val.cart-pulse {
			display: inline-block;
			animation: cartBadgePulse 0.4s ease-in-out;
		}

		.solex-toast-container {
			position: fixed;
			top: 25px;
			right: 25px;
			z-index: 999999;
			display: flex;
			flex-direction: column;
			gap: 12px;
			pointer-events: none;
			max-width: 380px;
			width: calc(100% - 50px);
		}

		.solex-toast {
			pointer-events: auto;
			background: #ffffff;
			border-radius: 14px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12), 0 2px 6px rgba(0, 0, 0, 0.05);
			padding: 14px 18px;
			display: flex;
			align-items: center;
			gap: 14px;
			border-left: 4px solid #198754;
			border-top: 1px solid #f0f0f0;
			border-right: 1px solid #f0f0f0;
			border-bottom: 1px solid #f0f0f0;
			transform: translateX(120%);
			opacity: 0;
			transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
		}

		.solex-toast.show {
			transform: translateX(0);
			opacity: 1;
		}

		.solex-toast-success {
			border-left-color: #198754;
		}

		.solex-toast-warning {
			border-left-color: #ffc107;
		}

		.solex-toast-error {
			border-left-color: #dc3545;
		}

		.solex-toast-icon {
			font-size: 24px;
			flex-shrink: 0;
			line-height: 1;
		}

		.solex-toast-success .solex-toast-icon {
			color: #198754;
		}

		.solex-toast-warning .solex-toast-icon {
			color: #ffc107;
		}

		.solex-toast-error .solex-toast-icon {
			color: #dc3545;
		}

		.solex-toast-body {
			flex: 1;
			min-width: 0;
		}

		.solex-toast-title {
			font-size: 14px;
			font-weight: 700;
			color: #181818;
			margin-bottom: 2px;
		}

		.solex-toast-msg {
			font-size: 13px;
			color: #555555;
			margin: 0;
			line-height: 1.4;
		}

		.solex-toast-close {
			background: none;
			border: none;
			color: #999999;
			font-size: 18px;
			cursor: pointer;
			padding: 0;
			line-height: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			transition: color 0.2s;
		}

		.solex-toast-close:hover {
			color: #181818;
		}
	</style>

</head>


<body>

	<!-- Floating Toast Notification Container -->
	<div id="solex-toast-container" class="solex-toast-container" aria-live="polite" aria-atomic="true"></div>

	<div class="colorlib-loader"></div>

	<div id="page">


		<!-- =====================================================
		     NAVIGATION
		===================================================== -->

		<nav class="colorlib-nav" role="navigation">

			<div class="top-menu">

				<div class="container">

					<!-- TOP ROW -->

					<div class="row align-items-center">

						<!-- LOGO -->

						<div class="col-sm-7 col-md-9">

							<div id="colorlib-logo">

								<a href="home.php">

									<img
										src="uploads/brand logo.png"
										alt="Footwear">

								</a>

							</div>

						</div>


						<!-- SEARCH -->

						<div class="col-sm-5 col-md-3">

							<form
								action="#"
								method="get"
								class="search-wrap">

								<div class="form-group">

									<input
										type="search"
										name="search"
										class="form-control search"
										placeholder="Search">

									<button
										class="btn btn-primary submit-search text-center"
										type="submit">

										<i class="bi bi-search"></i>

									</button>

								</div>

							</form>

						</div>

					</div>


					<!-- MAIN NAVIGATION -->

					<div class="row">

						<div class="col-sm-12 text-left menu-1">

							<ul>

								<li class="active">
									<a href="home.php">
										Home
									</a>
								</li>


								<li>
									<a href="category1.php">
										Category
									</a>
								</li>
								<li>
									<a href="brand1.php">
										Brand
									</a>
								</li>


								<li>
									<a href="product1.php">
										Explore
									</a>
								</li>


								<li>
									<a href="about_us.php">
										About
									</a>
								</li>


								<li>
									<a href="contact.php">
										Contact
									</a>
								</li>


								<li>
									<a href="my_orders1.php">
										My Orders
									</a>
								</li>


								<!-- CART -->

								<li class="cart">

									<a href="cart1.php">

										<i class="bi bi-cart3"></i>

										Cart [<span class="cart-count-val"><?php echo (int) $cart_count; ?></span>]

									</a>

								</li>


								<!-- USER -->

								<?php
								if ($islogin) {
								?>

									<li class="has-dropdown">

										<a href="">

											<i class="bi bi-person-circle"></i>

											<?php
											echo htmlspecialchars($username);
											?>

											<i class="bi bi-chevron-down"></i>

										</a>


										<ul class="dropdown">

											<li>

												<a href="profile1.php">

													<i class="bi bi-person"></i>

													My Profile

												</a>

											</li>


											<li>

												<a href="my_orders1.php">

													<i class="bi bi-bag-check"></i>

													My Orders

												</a>

											</li>


											<li>

												<a href="cart1.php">

													<i class="bi bi-cart3"></i>

													My Cart [<span class="cart-count-val"><?php echo (int) $cart_count; ?></span>]

												</a>

											</li>


											<li>

												<a href="return_exchange.php">

													<i class="bi bi-arrow-repeat"></i>

													Returns & Exchange

												</a>

											</li>


											<li>

												<a href="logout.php">

													<i class="bi bi-box-arrow-right"></i>

													Logout

												</a>

											</li>

										</ul>

									</li>

								<?php
								} else {
								?>

									<li>

										<a href="login2.php">

											<i class="bi bi-person-circle"></i>

											Login

										</a>

									</li>

								<?php
								}
								?>

							</ul>

						</div>

					</div>

				</div>

			</div>


			<!-- =================================================
			     SALE STRIP
			================================================== -->

			<div class="sale">

				<div class="container">

					<div class="row">

						<div class="col-sm-8 offset-sm-2 text-center">

							<div class="row">

								<div class="owl-carousel2">

									<div class="item">

										<div class="col">

											<h3>

												<a href="#">
													25% off (Almost) Everything!
													Use Code: Summer Sale
												</a>

											</h3>

										</div>

									</div>


									<div class="item">

										<div class="col">

											<h3>

												<a href="#">
													Our biggest sale yet
													50% off all summer shoes
												</a>

											</h3>

										</div>

									</div>

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

		</nav>