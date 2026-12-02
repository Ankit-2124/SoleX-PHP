<?php
include("header.php");
?>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

<style>

    /* =====================================================
       PRIVACY POLICY PAGE
    ===================================================== */

    .privacy-page {
        background: #f7f8f9;
        padding: 55px 0 70px;
        min-height: 650px;
    }

    .privacy-hero {
        background: #20252b;
        border-radius: 24px;
        padding: 45px 40px;
        color: #fff;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .privacy-hero:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(130, 199, 188, .12);
        right: -80px;
        top: -100px;
    }

    .privacy-eyebrow {
        color: #82c7bc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .privacy-hero h1 {
        color: #fff;
        font-size: clamp(30px, 4vw, 46px);
        font-weight: 800;
        margin-bottom: 12px;
    }

    .privacy-hero p {
        color: #d0d4d7;
        max-width: 700px;
        margin-bottom: 0;
        line-height: 1.8;
        font-size: 15px;
    }

    .privacy-layout {
        align-items: flex-start;
    }

    .privacy-card {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,.07);
        overflow: hidden;
    }

    .privacy-card .card-body {
        padding: 30px;
    }

    .privacy-section {
        padding-bottom: 26px;
        margin-bottom: 26px;
        border-bottom: 1px solid #eeeeee;
    }

    .privacy-section:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .privacy-section h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #20252b;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .privacy-section h3 i {
        color: #198754;
        font-size: 20px;
    }

    .privacy-section p {
        color: #666;
        font-size: 14px;
        line-height: 1.85;
        margin-bottom: 10px;
    }

    .privacy-section ul {
        margin-bottom: 0;
        padding-left: 20px;
    }

    .privacy-section li {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 8px;
    }

    .privacy-side {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,.07);
        padding: 25px;
        position: sticky;
        top: 20px;
    }

    .privacy-side h4 {
        color: #20252b;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .privacy-nav a {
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

    .privacy-nav a:last-child {
        border-bottom: 0;
    }

    .privacy-nav a:hover {
        color: #198754;
        padding-left: 4px;
    }

    .privacy-nav a i {
        color: #198754;
    }

    .privacy-help {
        background: #edf8f6;
        border: 1px solid #d7efeb;
        border-radius: 16px;
        padding: 20px;
        margin-top: 18px;
    }

    .privacy-help h5 {
        color: #20252b;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .privacy-help p {
        color: #68716f;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .privacy-help a {
        color: #198754;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .privacy-help a:hover {
        text-decoration: underline;
    }

    .privacy-note {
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
        .privacy-side {
            position: static;
        }
    }

    @media (max-width: 575px) {
        .privacy-page {
            padding: 30px 0 45px;
        }

        .privacy-hero {
            padding: 32px 22px;
            border-radius: 18px;
        }

        .privacy-card .card-body,
        .privacy-side {
            padding: 22px;
        }

        .privacy-section h3 {
            font-size: 18px;
        }
    }

</style>


<section class="privacy-page">

    <div class="container">

        <!-- =================================================
             HERO
        ================================================== -->

        <div class="privacy-hero">

            <div class="privacy-eyebrow">
                Your Privacy Matters
            </div>

            <h1>
                Privacy Policy
            </h1>

            <p>
                This Privacy Policy explains how Footwear collects,
                uses and protects information when you use our website,
                browse products, place orders or contact our team.
            </p>

        </div>


        <div class="row g-4 privacy-layout">

            <!-- =================================================
                 POLICY CONTENT
            ================================================== -->

            <div class="col-lg-8">

                <div class="card privacy-card">

                    <div class="card-body">

                        <!-- 1 -->

                        <div class="privacy-section" id="information">

                            <h3>
                                <i class="bi bi-person-lines-fill"></i>
                                1. Information We Collect
                            </h3>

                            <p>
                                We may collect information that you provide
                                when creating an account, placing an order,
                                contacting us or using features of our website.
                            </p>

                            <ul>

                                <li>
                                    Name and contact information.
                                </li>

                                <li>
                                    Delivery and billing details.
                                </li>

                                <li>
                                    Account and login information.
                                </li>

                                <li>
                                    Order, cart and purchase information.
                                </li>

                                <li>
                                    Messages and information you provide
                                    to customer support.
                                </li>

                            </ul>

                        </div>


                        <!-- 2 -->

                        <div class="privacy-section" id="usage">

                            <h3>
                                <i class="bi bi-gear"></i>
                                2. How We Use Your Information
                            </h3>

                            <p>
                                Information collected through the website
                                may be used to provide and improve our
                                services, including:
                            </p>

                            <ul>

                                <li>
                                    Processing and delivering orders.
                                </li>

                                <li>
                                    Managing your account and purchases.
                                </li>

                                <li>
                                    Providing customer support.
                                </li>

                                <li>
                                    Communicating important order updates.
                                </li>

                                <li>
                                    Improving our products and website experience.
                                </li>

                            </ul>

                        </div>


                        <!-- 3 -->

                        <div class="privacy-section" id="orders">

                            <h3>
                                <i class="bi bi-bag-check"></i>
                                3. Order & Payment Information
                            </h3>

                            <p>
                                When you place an order, we use the information
                                required to process, confirm and deliver your
                                purchase. Payment information should be handled
                                through the payment method or provider used by
                                the website.
                            </p>

                            <div class="privacy-note">
                                We only use information that is reasonably
                                required to complete your order and provide
                                related customer support.
                            </div>

                        </div>


                        <!-- 4 -->

                        <div class="privacy-section" id="cookies">

                            <h3>
                                <i class="bi bi-cookie"></i>
                                4. Cookies & Website Usage
                            </h3>

                            <p>
                                Our website may use cookies or similar
                                technologies to remember preferences,
                                maintain sessions and improve website
                                functionality.
                            </p>

                            <p>
                                You may be able to manage cookie settings
                                through your browser.
                            </p>

                        </div>


                        <!-- 5 -->

                        <div class="privacy-section" id="security">

                            <h3>
                                <i class="bi bi-shield-lock"></i>
                                5. Data Security
                            </h3>

                            <p>
                                We take reasonable steps to protect information
                                handled through our website. However, no
                                internet transmission or electronic storage
                                method can be guaranteed to be completely secure.
                            </p>

                        </div>


                        <!-- 6 -->

                        <div class="privacy-section" id="sharing">

                            <h3>
                                <i class="bi bi-share"></i>
                                6. Sharing of Information
                            </h3>

                            <p>
                                We do not use your personal information for
                                unrelated purposes. Information may be shared
                                when necessary to provide services such as
                                order delivery, payment processing, customer
                                support or when required by applicable law.
                            </p>

                        </div>


                        <!-- 7 -->

                        <div class="privacy-section" id="rights">

                            <h3>
                                <i class="bi bi-person-check"></i>
                                7. Your Choices
                            </h3>

                            <p>
                                You may contact us regarding the personal
                                information associated with your account or
                                orders. You may also request assistance with
                                updating information when appropriate.
                            </p>

                        </div>


                        <!-- 8 -->

                        <div class="privacy-section" id="changes">

                            <h3>
                                <i class="bi bi-arrow-clockwise"></i>
                                8. Changes to This Policy
                            </h3>

                            <p>
                                We may update this Privacy Policy from time
                                to time to reflect changes in our website,
                                services or business practices. Updated
                                information will be published on this page.
                            </p>

                        </div>


                        <!-- 9 -->

                        <div class="privacy-section" id="contact">

                            <h3>
                                <i class="bi bi-envelope-paper"></i>
                                9. Contact Us
                            </h3>

                            <p>
                                If you have questions about this Privacy
                                Policy or how your information is handled,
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
                 SIDE NAVIGATION
            ================================================== -->

            <div class="col-lg-4">

                <div class="privacy-side">

                    <h4>
                        Policy Sections
                    </h4>


                    <div class="privacy-nav">

                        <a href="#information">
                            <i class="bi bi-person-lines-fill"></i>
                            Information We Collect
                        </a>

                        <a href="#usage">
                            <i class="bi bi-gear"></i>
                            How We Use Information
                        </a>

                        <a href="#orders">
                            <i class="bi bi-bag-check"></i>
                            Order & Payment
                        </a>

                        <a href="#cookies">
                            <i class="bi bi-cookie"></i>
                            Cookies
                        </a>

                        <a href="#security">
                            <i class="bi bi-shield-lock"></i>
                            Data Security
                        </a>

                        <a href="#sharing">
                            <i class="bi bi-share"></i>
                            Information Sharing
                        </a>

                        <a href="#rights">
                            <i class="bi bi-person-check"></i>
                            Your Choices
                        </a>

                        <a href="#changes">
                            <i class="bi bi-arrow-clockwise"></i>
                            Policy Changes
                        </a>

                        <a href="#contact">
                            <i class="bi bi-envelope-paper"></i>
                            Contact Us
                        </a>

                    </div>


                    <div class="privacy-help">

                        <h5>
                            Need Help?
                        </h5>

                        <p>
                            Have a question about your account,
                            order or privacy?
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
