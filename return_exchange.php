<?php
include("header.php");
?>

<style>

    /* =====================================================
       RETURN & EXCHANGE PAGE
    ===================================================== */

    .return-page {
        background: #f7f8f9;
        padding: 55px 0 70px;
        min-height: 650px;
    }

    .return-hero {
        background: #20252b;
        border-radius: 24px;
        padding: 45px 40px;
        color: #fff;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .return-hero:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(130, 199, 188, .12);
        right: -80px;
        top: -100px;
    }

    .return-eyebrow {
        color: #82c7bc;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .return-hero h1 {
        color: #fff;
        font-size: clamp(30px, 4vw, 46px);
        font-weight: 800;
        margin-bottom: 12px;
    }

    .return-hero p {
        color: #d0d4d7;
        max-width: 650px;
        margin-bottom: 0;
        line-height: 1.8;
        font-size: 15px;
    }

    .return-card {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,.07);
        height: 100%;
    }

    .return-card .card-body {
        padding: 28px;
    }

    .return-card h4 {
        color: #20252b;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .return-card p {
        color: #70757a;
        font-size: 14px;
        line-height: 1.75;
        margin-bottom: 0;
    }

    .return-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #edf8f6;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 18px;
    }

    .policy-card {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,.07);
        overflow: hidden;
    }

    .policy-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eeeeee;
        padding: 22px 26px;
    }

    .policy-card .card-header h3 {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
        color: #20252b;
    }

    .policy-card .card-body {
        padding: 26px;
    }

    .policy-list {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .policy-list li {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 10px;
    }

    .return-form-card {
        background: #fff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,.07);
        padding: 28px;
    }

    .return-form-card h3 {
        color: #20252b;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .return-form-card .form-label {
        color: #353a3e;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .return-form-card .form-control,
    .return-form-card .form-select {
        min-height: 46px;
        border: 1px solid #e2e5e7;
        border-radius: 10px;
        font-size: 14px;
        box-shadow: none;
    }

    .return-form-card textarea.form-control {
        min-height: 115px;
        resize: vertical;
    }

    .return-form-card .form-control:focus,
    .return-form-card .form-select:focus {
        border-color: #82c7bc;
        box-shadow: 0 0 0 .2rem rgba(130,199,188,.15);
    }

    .return-submit {
        background: #20252b;
        border-color: #20252b;
        border-radius: 10px;
        padding: 11px 22px;
        font-size: 14px;
        font-weight: 700;
    }

    .return-submit:hover {
        background: #000;
        border-color: #000;
    }

    .help-box {
        background: #edf8f6;
        border: 1px solid #d7efeb;
        border-radius: 16px;
        padding: 20px;
    }

    .help-box h5 {
        color: #20252b;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .help-box p {
        color: #68716f;
        font-size: 13px;
        margin-bottom: 12px;
        line-height: 1.7;
    }

    .help-box a {
        color: #198754;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .help-box a:hover {
        text-decoration: underline;
    }

    @media (max-width: 575px) {

        .return-page {
            padding: 30px 0 45px;
        }

        .return-hero {
            padding: 32px 22px;
            border-radius: 18px;
        }

        .return-card .card-body,
        .return-form-card,
        .policy-card .card-body {
            padding: 22px;
        }
    }

</style>


<section class="return-page">

    <div class="container">

        <!-- =================================================
             HERO
        ================================================== -->

        <div class="return-hero">

            <div class="return-eyebrow">
                Customer Care
            </div>

            <h1>
                Returns & Exchange
            </h1>

            <p>
                We want you to be completely happy with your purchase.
                If your footwear is not the right fit or you received
                an incorrect or damaged item, you can request a return
                or exchange according to our policy.
            </p>

        </div>


        <!-- =================================================
             QUICK INFORMATION
        ================================================== -->

        <div class="row g-4 mb-4">

            <div class="col-lg-4 col-md-6">

                <div class="card return-card">

                    <div class="card-body">

                        <div class="return-icon">
                            <i class="fa-solid fa-rotate-left"></i>
                        </div>

                        <h4>
                            Easy Returns
                        </h4>

                        <p>
                            Request a return for eligible products
                            within the applicable return period.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="card return-card">

                    <div class="card-body">

                        <div class="return-icon">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </div>

                        <h4>
                            Product Exchange
                        </h4>

                        <p>
                            Need another size or a different product?
                            Submit an exchange request and our team
                            will assist you.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="card return-card">

                    <div class="card-body">

                        <div class="return-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <h4>
                            Safe & Simple
                        </h4>

                        <p>
                            Keep your order details ready so we can
                            process your request quickly and accurately.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <div class="row g-4">

            <!-- =================================================
                 POLICY
            ================================================== -->

            <div class="col-lg-7">

                <div class="card policy-card mb-4">

                    <div class="card-header">

                        <h3>
                            Return Policy
                        </h3>

                    </div>

                    <div class="card-body">

                        <ul class="policy-list">

                            <li>
                                Products should be unused and returned
                                in their original condition.
                            </li>

                            <li>
                                Original packaging, tags and accessories
                                should be kept with the product.
                            </li>

                            <li>
                                Return or exchange requests should be
                                submitted within the applicable return
                                period.
                            </li>

                            <li>
                                Products damaged after delivery due to
                                improper use may not be eligible.
                            </li>

                            <li>
                                Some products or promotional items may
                                have different return conditions.
                            </li>

                            <li>
                                Refunds, where applicable, are processed
                                after the returned product is received
                                and inspected.
                            </li>

                        </ul>

                    </div>

                </div>


                <div class="card policy-card">

                    <div class="card-header">

                        <h3>
                            How It Works
                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-4">

                                <div class="text-center">

                                    <div class="return-icon mx-auto">
                                        <i class="fa-solid fa-file-pen"></i>
                                    </div>

                                    <h6 class="fw-bold">
                                        1. Submit Request
                                    </h6>

                                    <p class="small text-muted">
                                        Enter your order details and
                                        select return or exchange.
                                    </p>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="text-center">

                                    <div class="return-icon mx-auto">
                                        <i class="fa-solid fa-box"></i>
                                    </div>

                                    <h6 class="fw-bold">
                                        2. Send Product
                                    </h6>

                                    <p class="small text-muted">
                                        Follow the instructions provided
                                        by our support team.
                                    </p>

                                </div>

                            </div>


                            <div class="col-md-4">

                                <div class="text-center">

                                    <div class="return-icon mx-auto">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>

                                    <h6 class="fw-bold">
                                        3. Get Resolution
                                    </h6>

                                    <p class="small text-muted">
                                        After inspection, your exchange
                                        or eligible refund is processed.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 RETURN FORM
            ================================================== -->

            <div class="col-lg-5">

                <div class="return-form-card">

                    <h3>
                        Start a Return
                    </h3>

                    <p class="text-muted small mb-4">
                        Enter your order information to contact our
                        customer care team.
                    </p>


                    <form action="contact.php" method="get">

                        <div class="mb-3">

                            <label
                                for="order_id"
                                class="form-label"
                            >
                                Order ID
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="order_id"
                                name="order_id"
                                placeholder="Enter your order ID"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label
                                for="return_type"
                                class="form-label"
                            >
                                Request Type
                            </label>

                            <select
                                class="form-select"
                                id="return_type"
                                name="return_type"
                                required
                            >

                                <option value="">
                                    Select request type
                                </option>

                                <option value="Return">
                                    Return Product
                                </option>

                                <option value="Exchange">
                                    Exchange Product
                                </option>

                            </select>

                        </div>


                        <div class="mb-3">

                            <label
                                for="reason"
                                class="form-label"
                            >
                                Reason
                            </label>

                            <select
                                class="form-select"
                                id="reason"
                                name="reason"
                                required
                            >

                                <option value="">
                                    Select reason
                                </option>

                                <option value="Wrong Size">
                                    Wrong Size
                                </option>

                                <option value="Damaged Product">
                                    Damaged Product
                                </option>

                                <option value="Wrong Product">
                                    Wrong Product Received
                                </option>

                                <option value="Product Not Required">
                                    Product Not Required
                                </option>

                                <option value="Other">
                                    Other
                                </option>

                            </select>

                        </div>


                        <div class="mb-4">

                            <label
                                for="message"
                                class="form-label"
                            >
                                Additional Details
                            </label>

                            <textarea
                                class="form-control"
                                id="message"
                                name="message"
                                placeholder="Tell us briefly about your request..."
                            ></textarea>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-dark return-submit w-100"
                        >

                            <i class="fa-solid fa-paper-plane me-2"></i>

                            Submit Return Request

                        </button>

                    </form>

                </div>


                <!-- HELP -->

                <div class="help-box mt-4">

                    <h5>
                        Need Help?
                    </h5>

                    <p>
                        If you have any questions about a return,
                        exchange or refund, contact our support team.
                    </p>

                    <a href="contact.php">
                        Contact Customer Support
                        <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<?php
include("footer.php");
?>
