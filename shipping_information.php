<?php
include "header.php";
?>

<style>
    .shipping-page {
        background: #f7f8f9;
        min-height: 75vh;
        padding: 45px 0 65px;
    }

    .shipping-container {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .shipping-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .shipping-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        color: #198754;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .shipping-eyebrow::before,
    .shipping-eyebrow::after {
        content: "";
        width: 28px;
        height: 1px;
        background: #198754;
        opacity: .55;
    }

    .shipping-title {
        color: #181818;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 700;
        letter-spacing: -.5px;
        margin: 0 0 9px;
    }

    .shipping-title span {
        color: #198754;
    }

    .shipping-subtitle {
        color: #777;
        font-size: 14px;
        line-height: 1.7;
        max-width: 650px;
        margin: 0 auto;
    }

    .shipping-hero {
        position: relative;
        overflow: hidden;
        background: #20272b;
        border-radius: 20px;
        padding: 35px;
        margin-bottom: 18px;
        color: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    }

    .shipping-hero::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: #198754;
        opacity: .12;
        right: -45px;
        top: -55px;
    }

    .shipping-hero small {
        color: #72d3a1;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .shipping-hero h2 {
        position: relative;
        z-index: 1;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(26px, 4vw, 38px);
        font-weight: 700;
        margin: 8px 0 10px;
    }

    .shipping-hero p {
        position: relative;
        z-index: 1;
        color: #c8ced1;
        font-size: 13px;
        line-height: 1.7;
        max-width: 700px;
        margin: 0;
    }

    .shipping-feature {
        height: 100%;
        background: #fff;
        border: 0;
        border-radius: 18px;
        padding: 24px 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .055);
    }

    .shipping-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #ecf8f2;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 15px;
    }

    .shipping-feature h3 {
        color: #222;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .shipping-feature p {
        color: #858a8d;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .shipping-card {
        height: 100%;
        background: #fff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .055);
    }

    .shipping-card h3 {
        color: #222;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .shipping-list {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .shipping-list li {
        position: relative;
        color: #777;
        font-size: 12px;
        line-height: 1.7;
        padding: 0 0 12px 19px;
    }

    .shipping-list li:last-child {
        padding-bottom: 0;
    }

    .shipping-list li::before {
        content: "✓";
        position: absolute;
        left: 0;
        top: 0;
        color: #198754;
        font-weight: 800;
    }

    .shipping-step {
        text-align: center;
        height: 100%;
        padding: 10px;
    }

    .shipping-step-number {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ecf8f2;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 12px;
        font-weight: 800;
    }

    .shipping-step h4 {
        color: #333;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .shipping-step p {
        color: #888;
        font-size: 11px;
        line-height: 1.6;
        margin: 0;
    }

    .shipping-help {
        background: #eaf8f3;
        border-radius: 18px;
        padding: 22px 25px;
        margin-top: 18px;
        border: 1px solid #d7eee4;
    }

    .shipping-help h3 {
        color: #222;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .shipping-help p {
        color: #777;
        font-size: 12px;
        line-height: 1.7;
        margin: 0 0 12px;
    }

    .shipping-help a {
        color: #198754;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .shipping-note {
        color: #999;
        font-size: 11px;
        line-height: 1.6;
        margin-top: 20px;
        text-align: center;
    }

    @media (max-width: 575px) {
        .shipping-page {
            padding: 30px 0 45px;
        }

        .shipping-container {
            padding: 0 10px;
        }

        .shipping-heading {
            margin-bottom: 23px;
        }

        .shipping-title {
            font-size: 29px;
        }

        .shipping-subtitle {
            font-size: 13px;
        }

        .shipping-hero {
            padding: 25px 20px;
            border-radius: 17px;
        }

        .shipping-card {
            padding: 20px;
        }
    }
</style>

<section class="shipping-page">
    <div class="shipping-container">

        <div class="shipping-heading">
            <div class="shipping-eyebrow">
                Customer Information
            </div>

            <h1 class="shipping-title">
                Shipping <span>Information</span>
            </h1>

            <p class="shipping-subtitle">
                Everything you need to know about getting your SoleX footwear delivered safely and conveniently.
            </p>
        </div>

        <div class="shipping-hero">
            <small>Delivery Information</small>
            <h2>Simple, Safe & Reliable Shipping</h2>
            <p>
                We carefully process every order so your footwear reaches you safely and in excellent condition.
                Track your order details and contact our customer care team whenever you need assistance.
            </p>
        </div>

        <div class="row g-3 mb-3">

            <div class="col-lg-4 col-md-6">
                <div class="shipping-feature">
                    <div class="shipping-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h3>Order Processing</h3>

                    <p>
                        Your order is carefully prepared and packed before it is handed over for delivery.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="shipping-feature">
                    <div class="shipping-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <h3>Safe Delivery</h3>

                    <p>
                        We work to ensure your footwear reaches the delivery address safely and securely.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="shipping-feature">
                    <div class="shipping-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <h3>Customer Support</h3>

                    <p>
                        Need help with your order or delivery? Contact our customer support team for assistance.
                    </p>
                </div>
            </div>

        </div>

        <div class="row g-3">

            <div class="col-lg-7">
                <div class="shipping-card">
                    <h3>Shipping Information</h3>

                    <ul class="shipping-list">
                        <li>
                            Please provide complete and accurate delivery information while placing your order.
                        </li>

                        <li>
                            Keep your order details ready if you need help regarding your shipment.
                        </li>

                        <li>
                            Delivery timelines may vary depending on the destination and applicable delivery conditions.
                        </li>

                        <li>
                            Orders are packed carefully before being handed over to the delivery service.
                        </li>

                        <li>
                            If there is an issue with your delivery, contact our customer support team for assistance.
                        </li>

                        <li>
                            Some products or promotional offers may have different shipping conditions.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="shipping-card">
                    <h3>How It Works</h3>

                    <div class="row g-3">

                        <div class="col-4">
                            <div class="shipping-step">
                                <div class="shipping-step-number">01</div>

                                <h4>Place Order</h4>

                                <p>
                                    Complete your order with the correct delivery details.
                                </p>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="shipping-step">
                                <div class="shipping-step-number">02</div>

                                <h4>We Pack</h4>

                                <p>
                                    Your footwear is prepared and packed carefully.
                                </p>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="shipping-step">
                                <div class="shipping-step-number">03</div>

                                <h4>Delivered</h4>

                                <p>
                                    Your order is sent to the provided delivery address.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="shipping-help">
            <h3>Need Help?</h3>

            <p>
                If you have any questions about shipping, delivery or your order,
                contact our support team and we will assist you.
            </p>

            <a href="contact.php">
                <i class="bi bi-arrow-right me-1"></i>
                Contact Customer Support
            </a>
        </div>

        <p class="shipping-note">
            Please keep your order information available when contacting customer support.
        </p>

    </div>
</section>

<?php
include "footer.php";
?>
