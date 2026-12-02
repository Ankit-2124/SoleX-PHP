<?php
include("header.php");
?>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* =====================================================
       TERMS & CONDITIONS PAGE
    ===================================================== */

    .terms-page {
        background: #f7f8f9;
        padding: 55px 0 70px;
        min-height: 650px;
    }

    .terms-hero {
        background: #20252b;
        border-radius: 24px;
        padding: 45px 40px;
        color: #fff;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .terms-hero:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(130, 199, 188, .12);
        right: -80px;
        top: -100px;
    }

    .terms-eyebrow {
        color: #82c7bc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .terms-hero h1 {
        color: #fff;
        font-size: clamp(30px, 4vw, 46px);
        font-weight: 800;
        margin-bottom: 12px;
    }

    .terms-hero p {
        color: #d0d4d7;
        max-width: 720px;
        margin-bottom: 0;
        line-height: 1.8;
        font-size: 15px;
    }

    .terms-card {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .07);
        overflow: hidden;
    }

    .terms-card .card-body {
        padding: 30px;
    }

    .terms-section {
        padding-bottom: 27px;
        margin-bottom: 27px;
        border-bottom: 1px solid #eeeeee;
    }

    .terms-section:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .terms-section h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #20252b;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .terms-section h3 i {
        color: #198754;
        font-size: 20px;
    }

    .terms-section p {
        color: #666;
        font-size: 14px;
        line-height: 1.85;
        margin-bottom: 10px;
    }

    .terms-section ul {
        margin-bottom: 0;
        padding-left: 20px;
    }

    .terms-section li {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 8px;
    }

    .terms-side {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .07);
        padding: 25px;
        position: sticky;
        top: 20px;
    }

    .terms-side h4 {
        color: #20252b;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .terms-nav a {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #666;
        text-decoration: none;
        font-size: 13px;
        padding: 9px 0;
        border-bottom: 1px solid #f0f0f0;
        transition: .2s ease;
    }

    .terms-nav a:last-child {
        border-bottom: 0;
    }

    .terms-nav a:hover {
        color: #198754;
        padding-left: 4px;
    }

    .terms-nav a i {
        color: #198754;
    }

    .terms-help {
        background: #edf8f6;
        border: 1px solid #d7efeb;
        border-radius: 16px;
        padding: 20px;
        margin-top: 18px;
    }

    .terms-help h5 {
        color: #20252b;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .terms-help p {
        color: #68716f;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .terms-help a {
        color: #198754;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .terms-help a:hover {
        text-decoration: underline;
    }

    .terms-note {
        background: #f8f9fa;
        border-left: 4px solid #82c7bc;
        border-radius: 10px;
        padding: 14px 16px;
        color: #666;
        font-size: 13px;
        line-height: 1.7;
        margin-top: 14px;
    }

    @media (max-width: 991px) {
        .terms-side {
            position: static;
        }
    }

    @media (max-width: 575px) {

        .terms-page {
            padding: 30px 0 45px;
        }

        .terms-hero {
            padding: 32px 22px;
            border-radius: 18px;
        }

        .terms-card .card-body,
        .terms-side {
            padding: 22px;
        }

        .terms-section h3 {
            font-size: 18px;
        }
    }
</style>


<section class="terms-page">

    <div class="container">

        <!-- =================================================
             HERO
        ================================================== -->

        <div class="terms-hero">

            <div class="terms-eyebrow">
                Website Policies
            </div>

            <h1>
                Terms & Conditions
            </h1>

            <p>
                Please read these terms carefully before using our
                website. By browsing our products, creating an account
                or placing an order, you agree to follow these terms
                and conditions.
            </p>

        </div>


        <div class="row g-4">

            <!-- =================================================
                 TERMS CONTENT
            ================================================== -->

            <div class="col-lg-8">

                <div class="card terms-card">

                    <div class="card-body">

                        <!-- 1 -->

                        <div class="terms-section" id="general">

                            <h3>
                                <i class="bi bi-file-text"></i>
                                1. General Terms
                            </h3>

                            <p>
                                These Terms & Conditions apply to your use
                                of the Footwear website and the services
                                available through it.
                            </p>

                            <p>
                                By using this website, you confirm that
                                you understand and agree to these terms.
                                Please do not use the website if you do
                                not agree with them.
                            </p>

                        </div>


                        <!-- 2 -->

                        <div class="terms-section" id="account">

                            <h3>
                                <i class="bi bi-person-circle"></i>
                                2. Account & Registration
                            </h3>

                            <p>
                                Some features may require you to create
                                an account. You are responsible for
                                providing accurate information and keeping
                                your account details secure.
                            </p>

                            <ul>

                                <li>
                                    Provide correct and complete information.
                                </li>

                                <li>
                                    Keep your login credentials confidential.
                                </li>

                                <li>
                                    Notify us if you believe your account
                                    has been used without permission.
                                </li>

                            </ul>

                        </div>


                        <!-- 3 -->

                        <div class="terms-section" id="products">

                            <h3>
                                <i class="bi bi-box-seam"></i>
                                3. Products & Pricing
                            </h3>

                            <p>
                                We make reasonable efforts to display
                                product names, images, descriptions,
                                prices and availability accurately.
                            </p>

                            <p>
                                Product availability, prices, offers and
                                other details may change without prior
                                notice. The final price shown during checkout
                                will apply to the order.
                            </p>

                        </div>


                        <!-- 4 -->

                        <div class="terms-section" id="orders">

                            <h3>
                                <i class="bi bi-cart-check"></i>
                                4. Orders & Payments
                            </h3>

                            <p>
                                An order is placed when you successfully
                                complete the checkout process. We may
                                review or cancel an order when necessary,
                                including situations involving incorrect
                                information, product availability or
                                suspected misuse.
                            </p>

                            <ul>

                                <li>
                                    Check your order details before confirming.
                                </li>

                                <li>
                                    Keep your order ID for future reference.
                                </li>

                                <li>
                                    Payment must be completed through the
                                    payment method made available on the website.
                                </li>

                            </ul>

                        </div>


                        <!-- 5 -->

                        <div class="terms-section" id="delivery">

                            <h3>
                                <i class="bi bi-truck"></i>
                                5. Shipping & Delivery
                            </h3>

                            <p>
                                We aim to process and deliver orders within
                                the estimated delivery period. Delivery
                                times may vary based on location, product
                                availability and circumstances outside our
                                control.
                            </p>

                            <div class="terms-note">
                                Please make sure your delivery address and
                                contact details are correct before placing
                                an order.
                            </div>

                        </div>


                        <!-- 6 -->

                        <div class="terms-section" id="returns">

                            <h3>
                                <i class="bi bi-arrow-return-left"></i>
                                6. Returns & Exchange
                            </h3>

                            <p>
                                Returns and exchanges are handled according
                                to our Returns & Exchange Policy. Products
                                must meet the applicable eligibility
                                requirements.
                            </p>

                            <ul>

                                <li>
                                    Products should generally be unused
                                    and in original condition.
                                </li>

                                <li>
                                    Original packaging, tags and accessories
                                    should be retained.
                                </li>

                                <li>
                                    Certain products or offers may have
                                    different return conditions.
                                </li>

                            </ul>

                            <p>
                                Please refer to our
                                <a href="return_exchange.php">
                                    Returns & Exchange
                                </a>
                                page for more information.
                            </p>

                        </div>


                        <!-- 7 -->

                        <div class="terms-section" id="responsibilities">

                            <h3>
                                <i class="bi bi-person-check"></i>
                                7. User Responsibilities
                            </h3>

                            <p>
                                You agree to use the website lawfully and
                                responsibly and not to interfere with its
                                operation.
                            </p>

                            <ul>

                                <li>
                                    Do not provide false or misleading information.
                                </li>

                                <li>
                                    Do not attempt unauthorized access
                                    to accounts or website systems.
                                </li>

                                <li>
                                    Do not misuse promotions, checkout
                                    services or other website features.
                                </li>

                            </ul>

                        </div>


                        <!-- 8 -->

                        <div class="terms-section" id="intellectual">

                            <h3>
                                <i class="bi bi-c-circle"></i>
                                8. Intellectual Property
                            </h3>

                            <p>
                                Website content such as text, graphics,
                                product information, logos, design elements
                                and other materials may belong to Footwear
                                or its respective owners.
                            </p>

                            <p>
                                You may not copy, reproduce, modify,
                                distribute or use website content for
                                commercial purposes without appropriate
                                permission.
                            </p>

                        </div>


                        <!-- 9 -->

                        <div class="terms-section" id="liability">

                            <h3>
                                <i class="bi bi-shield-check"></i>
                                9. Limitation of Liability
                            </h3>

                            <p>
                                We aim to keep the website and its
                                information available and accurate.
                                However, temporary interruptions,
                                technical problems or information errors
                                may occur.
                            </p>

                            <p>
                                To the extent permitted by applicable law,
                                Footwear will not be responsible for
                                indirect losses resulting from use of
                                the website or delays outside our reasonable
                                control.
                            </p>

                        </div>


                        <!-- 10 -->

                        <div class="terms-section" id="changes">

                            <h3>
                                <i class="bi bi-arrow-clockwise"></i>
                                10. Changes to These Terms
                            </h3>

                            <p>
                                We may update these Terms & Conditions
                                from time to time. Changes become effective
                                when the updated terms are published on
                                this page.
                            </p>

                        </div>


                        <!-- 11 -->

                        <div class="terms-section" id="contact">

                            <h3>
                                <i class="bi bi-envelope"></i>
                                11. Contact Us
                            </h3>

                            <p>
                                For questions about these Terms &
                                Conditions, orders or website services,
                                please contact our support team.
                            </p>

                            <p class="mb-0">

                                <strong>Email:</strong>
                                solex@yoursite.com

                                <br>

                                <strong>Support:</strong>
                                Customer Support

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 SIDE MENU
            ================================================== -->

            <div class="col-lg-4">

                <div class="terms-side">

                    <h4>
                        Terms Sections
                    </h4>

                    <div class="terms-nav">

                        <a href="#general">
                            <i class="bi bi-file-text"></i>
                            General Terms
                        </a>

                        <a href="#account">
                            <i class="bi bi-person-circle"></i>
                            Account & Registration
                        </a>

                        <a href="product.php">
                            <i class="bi bi-box-seam"></i>
                            Products & Pricing
                        </a>

                        <a href="order_success.php">
                            <i class="bi bi-cart-check"></i>
                            Orders & Payments
                        </a>

                        <a href="order_success.php">
                            <i class="bi bi-truck"></i>
                            Shipping & Delivery
                        </a>

                        <a href="return_exchange.php">
                            <i class="bi bi-arrow-return-left"></i>
                            Returns & Exchange
                        </a>

                        <a href="#responsibilities">
                            <i class="bi bi-person-check"></i>
                            User Responsibilities
                        </a>

                        <a href="#intellectual">
                            <i class="bi bi-c-circle"></i>
                            Intellectual Property
                        </a>

                        <a href="#liability">
                            <i class="bi bi-shield-check"></i>
                            Limitation of Liability
                        </a>

                        <a href="privacy_policy.php">
                            <i class="bi bi-arrow-clockwise"></i>
                            Changes to Terms
                        </a>

                        <a href="contact.php">
                            <i class="bi bi-envelope"></i>
                            Contact Us
                        </a>

                    </div>


                    <div class="terms-help">

                        <h5>
                            Need Help?
                        </h5>

                        <p>
                            Have questions about an order, return or
                            any of our website terms?
                        </p>

                        <a href="contact.php">

                            Contact Customer Support

                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<?php
include("footer.php");
?>