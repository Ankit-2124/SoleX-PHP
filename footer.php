<!-- =====================================================
     BOOTSTRAP ICONS
===================================================== -->

<link
	rel="stylesheet"
	href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>
	/* =====================================================
   PREMIUM FOOTER
===================================================== */

	#colorlib-footer {

		background: #171a1d;

		color: #bfc4c8;

		margin-top: 60px;

	}


	/* =====================================================
   CONTAINER
===================================================== */

	#colorlib-footer .container {

		max-width: 1400px;

		width: 100%;

	}


	#colorlib-footer .row-pb-md {

		padding-top: 65px;

		padding-bottom: 45px;

	}


	/* =====================================================
   FOOTER COLUMNS
===================================================== */

	#colorlib-footer .footer-col {

		padding-left: 25px;

		padding-right: 25px;

	}


	/* =====================================================
   HEADINGS
===================================================== */

	#colorlib-footer h4 {

		color: #ffffff;

		font-size: 17px;

		font-weight: 700;

		letter-spacing: .5px;

		margin-bottom: 22px;

		position: relative;

		padding-bottom: 12px;

	}


	#colorlib-footer h4::after {

		content: "";

		position: absolute;

		left: 0;

		bottom: 0;

		width: 38px;

		height: 2px;

		background: #82c7bc;

	}


	/* =====================================================
   ABOUT TEXT
===================================================== */

	#colorlib-footer p {

		color: #aeb4b8;

		font-size: 14px;

		line-height: 1.8;

	}


	#colorlib-footer .about-text {

		max-width: 340px;

		margin-bottom: 20px;

	}


	/* =====================================================
   FOOTER LINKS
===================================================== */

	#colorlib-footer .colorlib-footer-links {

		padding: 0;

		margin: 0;

	}


	#colorlib-footer .colorlib-footer-links li {

		margin-bottom: 12px;

		list-style: none;

	}


	/* LINK */

	#colorlib-footer .colorlib-footer-links li a {

		display: inline-flex;

		align-items: center;

		gap: 9px;

		color: #aeb4b8;

		text-decoration: none;

		font-size: 14px;

		transition:
			color .25s ease,
			padding-left .25s ease;

	}


	/* LINK ICON */

	#colorlib-footer .colorlib-footer-links li a i {

		width: 18px;

		min-width: 18px;

		color: #82c7bc;

		font-size: 14px;

		text-align: center;

		transition:
			transform .25s ease;

	}


	/* HOVER */

	#colorlib-footer .colorlib-footer-links li a:hover {

		color: #82c7bc;

		padding-left: 5px;

	}


	#colorlib-footer .colorlib-footer-links li a:hover i {

		transform: translateX(2px);

	}


	/* =====================================================
   SOCIAL ICONS
===================================================== */

	#colorlib-footer .colorlib-social-icons {

		display: flex !important;

		align-items: center !important;

		justify-content: flex-start !important;

		gap: 10px !important;

		padding: 0 !important;

		margin: 22px 0 0 !important;

		list-style: none !important;

	}


	#colorlib-footer .colorlib-social-icons li {

		list-style: none !important;

		width: 40px !important;

		height: 40px !important;

		margin: 0 !important;

		padding: 0 !important;

		float: none !important;

		display: block !important;

		flex: 0 0 40px !important;

	}


	#colorlib-footer .colorlib-social-icons li a {

		width: 40px !important;

		height: 40px !important;

		padding: 0 !important;

		margin: 0 !important;

		display: inline-flex !important;

		align-items: center !important;

		justify-content: center !important;

		vertical-align: middle !important;

		box-sizing: border-box !important;

		border: 1px solid #3a4045;

		border-radius: 50% !important;

		color: #d5d9dc;

		text-decoration: none !important;

		line-height: 0 !important;

		font-size: 0 !important;

		transition:

			background .3s ease,

			border-color .3s ease,

			color .3s ease,

			transform .3s ease;

	}


	#colorlib-footer .colorlib-social-icons li a i {

		width: 18px !important;

		height: 18px !important;

		padding: 0 !important;

		margin: 0 !important;

		display: inline-flex !important;

		align-items: center !important;

		justify-content: center !important;

		font-size: 16px !important;

		line-height: 1 !important;

		font-style: normal !important;

		vertical-align: middle !important;

	}


	#colorlib-footer .colorlib-social-icons li a .bi-facebook {

		font-size: 16px !important;

	}


	#colorlib-footer .colorlib-social-icons li a .bi-twitter-x {

		font-size: 15px !important;

	}


	#colorlib-footer .colorlib-social-icons li a .bi-instagram {

		font-size: 17px !important;

	}


	#colorlib-footer .colorlib-social-icons li a .bi-linkedin {

		font-size: 16px !important;

	}

	#colorlib-footer .colorlib-social-icons li a:hover {

		background: #82c7bc;

		border-color: #82c7bc;

		color: #171a1d;

		transform: translateY(-3px);

	}


	/* =====================================================
   CONTACT INFORMATION
===================================================== */

	#colorlib-footer .contact-list {

		margin: 0;

		padding: 0;

	}


	#colorlib-footer .contact-list li {

		display: flex;

		align-items: flex-start;

		gap: 10px;

		color: #aeb4b8;

	}


	#colorlib-footer .contact-list li a {

		display: flex;

		align-items: flex-start;

		gap: 10px;

	}


	#colorlib-footer .contact-icon {

		width: 18px;

		min-width: 18px;

		color: #82c7bc;

		font-size: 15px;

		margin-top: 2px;

	}


	/* =====================================================
   COPYRIGHT
===================================================== */

	#colorlib-footer .copy {

		background: #111315;

		border-top:
			1px solid rgba(255, 255, 255, .07);

		padding: 20px 0;

	}


	#colorlib-footer .copy p {

		margin: 0;

		color: #858b90;

		font-size: 13px;

	}


	#colorlib-footer .copy .brand-name {

		color: #82c7bc;

		font-weight: 700;

	}


	/* =====================================================
   GO TO TOP
===================================================== */

	.gototop {

		position: fixed;

		right: 25px;

		bottom: 25px;

		z-index: 999;

	}


	.gototop a {

		width: 45px;

		height: 45px;

		display: flex;

		align-items: center;

		justify-content: center;

		background: #30353a;

		color: #ffffff;

		border-radius: 8px;

		text-decoration: none;

		box-shadow:
			0 6px 18px rgba(0, 0, 0, .18);

		transition: .25s ease;

	}


	.gototop a:hover {

		background: #82c7bc;

		color: #171a1d;

		transform: translateY(-3px);

	}


	.gototop a i {

		font-size: 18px;

	}


	/* =====================================================
   RESPONSIVE
===================================================== */

	@media (max-width: 991px) {

		#colorlib-footer .footer-col {

			margin-bottom: 30px;

		}


		#colorlib-footer .row-pb-md {

			padding-top: 50px;

			padding-bottom: 25px;

		}

	}


	@media (max-width: 575px) {

		#colorlib-footer {

			margin-top: 40px;

		}


		#colorlib-footer .footer-col {

			padding-left: 15px;

			padding-right: 15px;

		}


		#colorlib-footer .row-pb-md {

			padding-top: 40px;

			padding-bottom: 15px;

		}


		#colorlib-footer .colorlib-social-icons {

			justify-content: flex-start !important;

			gap: 9px !important;

		}


		#colorlib-footer .colorlib-social-icons li,

		#colorlib-footer .colorlib-social-icons li a {

			width: 40px !important;

			height: 40px !important;

		}


		.gototop {

			right: 15px;

			bottom: 15px;

		}

	}
</style>



<!-- =====================================================
     FOOTER
===================================================== -->

<footer
	id="colorlib-footer"
	role="contentinfo">


	<div class="container">


		<div class="row row-pb-md">


			<!-- =================================================
                 ABOUT SOLEX
            ================================================== -->

			<div
				class="col-lg-4 col-md-6 footer-col">


				<h4>

					About SoleX

				</h4>


				<p
					class="about-text">

					Discover stylish and comfortable
					footwear designed for every step.
					Explore our latest collection of
					shoes made for your everyday style.

				</p>



				<!-- =========================================
                     SOCIAL ICONS
                ========================================== -->

				<ul
					class="colorlib-social-icons">


					<!-- FACEBOOK -->

					<li>

						<a
							href="#"
							aria-label="Facebook"
							title="Facebook">

							<i
								class="bi bi-facebook">
							</i>

						</a>

					</li>



					<!-- X -->

					<li>

						<a
							href="#"
							aria-label="X"
							title="X">

							<i
								class="bi bi-twitter-x">
							</i>

						</a>

					</li>



					<!-- INSTAGRAM -->

					<li>

						<a
							href="#"
							aria-label="Instagram"
							title="Instagram">

							<i
								class="bi bi-instagram">
							</i>

						</a>

					</li>



					<!-- LINKEDIN -->

					<li>

						<a
							href="#"
							aria-label="LinkedIn"
							title="LinkedIn">

							<i
								class="bi bi-linkedin">
							</i>

						</a>

					</li>


				</ul>


			</div>



			<!-- =================================================
                 CUSTOMER CARE
            ================================================== -->

			<div
				class="col-lg-2 col-md-6 footer-col">


				<h4>

					Customer Care

				</h4>


				<ul
					class="colorlib-footer-links">


					<!-- CONTACT -->

					<li>

						<a
							href="contact.php">


							<i
								class="bi bi-headset">
							</i>


							<span>

								Contact Us

							</span>


						</a>

					</li>



					<!-- RETURNS -->

					<li>

						<a
							href="return_exchange.php">


							<i
								class="bi bi-arrow-repeat">
							</i>


							<span>

								Returns & Exchange

							</span>


						</a>

					</li>



					<!-- SHIPPING -->

					<li>

						<a
							href="shipping_information.php">


							<i
								class="bi bi-truck">
							</i>


							<span>

								Shipping Information

							</span>


						</a>

					</li>



					<!-- FAQ -->

					<li>

						<a
							href="faq.php">


							<i
								class="bi bi-question-circle">
							</i>


							<span>

								FAQ

							</span>


						</a>

					</li>


				</ul>


			</div>



			<!-- =================================================
                 INFORMATION
            ================================================== -->

			<div
				class="col-lg-2 col-md-6 footer-col">


				<h4>

					Information

				</h4>


				<ul
					class="colorlib-footer-links">


					<!-- ABOUT -->

					<li>

						<a
							href="about_us.php">


							<i
								class="bi bi-info-circle">
							</i>


							<span>

								About Us

							</span>


						</a>

					</li>



					<!-- CATEGORIES -->

					<li>

						<a
							href="category1.php">


							<i
								class="bi bi-grid-3x3-gap">
							</i>


							<span>

								Categories

							</span>


						</a>

					</li>



					<!-- PRODUCTS -->

					<li>

						<a
							href="product1.php">


							<i
								class="bi bi-box-seam">
							</i>


							<span>

								Products

							</span>


						</a>

					</li>



					<!-- PRIVACY -->

					<li>

						<a
							href="privacy_policy.php">


							<i
								class="bi bi-shield-check">
							</i>


							<span>

								Privacy Policy

							</span>


						</a>

					</li>



					<!-- TERMS -->

					<li>

						<a
							href="terms_conditions.php">


							<i
								class="bi bi-file-earmark-text">
							</i>


							<span>

								Terms & Conditions

							</span>


						</a>

					</li>


				</ul>


			</div>



			<!-- =================================================
                 QUICK LINKS
            ================================================== -->

			<div
				class="col-lg-2 col-md-6 footer-col">


				<h4>

					Quick Links

				</h4>


				<ul
					class="colorlib-footer-links">


					<!-- HOME -->

					<li>

						<a
							href="home.php">


							<i
								class="bi bi-house-door">
							</i>


							<span>

								Home

							</span>


						</a>

					</li>



					<!-- CATEGORY -->

					<li>

						<a
							href="category1.php">


							<i
								class="bi bi-grid">
							</i>


							<span>

								Category

							</span>


						</a>

					</li>



					<!-- EXPLORE -->

					<li>

						<a
							href="product1.php">


							<i
								class="bi bi-bag">
							</i>


							<span>

								Explore Products

							</span>


						</a>

					</li>



					<!-- MY ORDERS -->

					<li>

						<a
							href="my_orders1.php">


							<i
								class="bi bi-box2-heart">
							</i>


							<span>

								My Orders

							</span>


						</a>

					</li>



					<!-- CART -->

					<li>

						<a
							href="cart1.php">


							<i
								class="bi bi-cart3">
							</i>


							<span>

								Cart

							</span>


						</a>

					</li>


				</ul>


			</div>



			<!-- =================================================
                 CONTACT INFORMATION
            ================================================== -->

			<div
				class="col-lg-2 col-md-6 footer-col">


				<h4>

					Contact Information

				</h4>


				<ul
					class="colorlib-footer-links contact-list">


					<!-- LOCATION -->

					<li>


						<i
							class="bi bi-geo-alt-fill contact-icon">
						</i>


						<span>

							Your Store Address

						</span>


					</li>



					<!-- PHONE -->

					<li>


						<a
							href="tel:+911234567890">


							<i
								class="bi bi-telephone-fill contact-icon">
							</i>


							<span>

								+91 12345 67890

							</span>


						</a>


					</li>



					<!-- EMAIL -->

					<li>


						<a
							href="mailto:solex@yoursite.com">


							<i
								class="bi bi-envelope-fill contact-icon">
							</i>


							<span>

								solex@yoursite.com

							</span>


						</a>


					</li>



					<!-- SUPPORT -->

					<li>


						<a
							href="contact.php">


							<i
								class="bi bi-headset contact-icon">
							</i>


							<span>

								Customer Support

							</span>


						</a>


					</li>


				</ul>


			</div>


		</div>


	</div>



	<!-- =====================================================
         COPYRIGHT
    ====================================================== -->

	<div
		class="copy">


		<div class="container">


			<div class="row">


				<div
					class="col-sm-12 text-center">


					<p>


						Copyright &copy;


						<script>
							document.write(
								new Date().getFullYear()
							);
						</script>


						<span
							class="brand-name">

							SoleX

						</span>


						. All rights reserved.


					</p>


				</div>


			</div>


		</div>


	</div>


</footer>



<!-- =====================================================
     GO TO TOP
===================================================== -->

<div
	class="gototop js-top">


	<a
		href="#"
		class="js-gotop"
		aria-label="Go to top"
		title="Go to top">


		<i
			class="bi bi-chevron-up">
		</i>


	</a>


</div>



<!-- =====================================================
     SCRIPTS
===================================================== -->

<script
	src="js/jquery.min.js">
</script>


<script
	src="js/popper.min.js">
</script>


<script
	src="js/bootstrap.min.js">
</script>


<script
	src="js/jquery.easing.1.3.js">
</script>


<script
	src="js/jquery.waypoints.min.js">
</script>


<script
	src="js/jquery.flexslider-min.js">
</script>


<script
	src="js/owl.carousel.min.js">
</script>


<script
	src="js/jquery.magnific-popup.min.js">
</script>


<script
	src="js/magnific-popup-options.js">
</script>


<script
	src="js/bootstrap-datepicker.js">
</script>


<script
	src="js/jquery.stellar.min.js">
</script>


<script
	src="js/main.js">
</script>

<script
	src="js/cart-ajax.js">
</script>



<script>
	/* =====================================================
   GO TO TOP
===================================================== */

	document.addEventListener(
		"DOMContentLoaded",
		function() {


			const topButton =
				document.querySelector(
					".js-gotop"
				);


			if (!topButton) {

				return;

			}


			topButton.addEventListener(
				"click",
				function(event) {


					event.preventDefault();


					window.scrollTo({

						top: 0,

						behavior: "smooth"

					});


				}
			);


		}
	);
</script>


</body>

</html>