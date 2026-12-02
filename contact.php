<?php

include 'header.php';

?>


<style>
    /* =========================================================
   SOLEX CONTACT PAGE
   PREMIUM REDESIGN
========================================================= */

    :root {
        --solex-green: #198754;
        --solex-dark: #111315;
        --solex-text: #20252b;
        --solex-muted: #777;
        --solex-light: #f6f8f7;
        --solex-border: #e7ebe9;
    }


    /* =========================================================
   GLOBAL
========================================================= */

    .contact-page {
        background: #ffffff;
        color: var(--solex-text);
    }

    .contact-page * {
        box-sizing: border-box;
    }


    /* =========================================================
   HERO
========================================================= */

    .contact-hero {
        position: relative;

        min-height: 520px;

        display: flex;
        align-items: center;

        overflow: hidden;

        background:
            linear-gradient(90deg,
                rgba(8, 12, 10, .88) 0%,
                rgba(8, 12, 10, .70) 45%,
                rgba(8, 12, 10, .48) 100%),
            url('images/about/superkick.webp');

        background-size: cover;
        background-position: center;
    }

    .contact-hero::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 120px;

        background:
            linear-gradient(transparent,
                rgba(255, 255, 255, .9));

        pointer-events: none;
    }

    .contact-hero-content {
        position: relative;

        z-index: 2;

        width: 100%;

        max-width: 850px;

        margin: auto;

        text-align: center;

        color: #ffffff;
    }

    .contact-hero-logo {
        width: 145px;

        max-width: 70%;

        height: auto;

        margin-bottom: 28px;

        filter:
            drop-shadow(0 8px 18px rgba(0, 0, 0, .35));
    }

    .contact-eyebrow {
        display: inline-flex;

        align-items: center;

        gap: 10px;

        margin-bottom: 16px;

        font-size: 12px;

        font-weight: 800;

        letter-spacing: 4px;

        text-transform: uppercase;

        color: #d8eee7;
    }

    .contact-eyebrow::before,
    .contact-eyebrow::after {
        content: "";

        width: 28px;

        height: 1px;

        background: rgba(255, 255, 255, .65);
    }

    .contact-hero h1 {
        margin: 0;

        font-size: clamp(42px, 6vw, 76px);

        line-height: 1;

        font-weight: 900;

        letter-spacing: -2px;

        color: #ffffff;

        text-shadow:
            0 5px 25px rgba(0, 0, 0, .3);
    }

    .contact-hero h1 span {
        color: #79d6bb;
    }

    .contact-hero-text {
        max-width: 620px;

        margin: 20px auto 0;

        color: rgba(255, 255, 255, .84);

        font-size: 17px;

        line-height: 1.8;
    }


    /* =========================================================
   CONTACT QUICK CARDS
========================================================= */

    .contact-quick {
        position: relative;

        z-index: 5;

        margin-top: -65px;
    }

    .quick-card {
        height: 100%;

        padding: 30px 25px;

        background: rgba(255, 255, 255, .96);

        border: 1px solid rgba(255, 255, 255, .8);

        border-radius: 20px;

        box-shadow:
            0 18px 50px rgba(22, 40, 34, .12);

        transition:
            transform .3s ease,
            box-shadow .3s ease;

        text-align: center;
    }

    .quick-card:hover {
        transform: translateY(-7px);

        box-shadow:
            0 25px 60px rgba(22, 40, 34, .18);
    }

    .quick-icon {
        width: 62px;
        height: 62px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin: 0 auto 18px;

        border-radius: 17px;

        background: #eaf7f2;

        color: var(--solex-green);

        font-size: 25px;
    }

    .quick-card h4 {
        margin-bottom: 8px;

        color: #151918;

        font-size: 18px;

        font-weight: 800;
    }

    .quick-card p {
        margin: 0;

        color: #777;

        font-size: 13px;

        line-height: 1.7;
    }

    .quick-card a {
        color: #555;

        text-decoration: none;

        transition: color .2s ease;
    }

    .quick-card a:hover {
        color: var(--solex-green);
    }


    /* =========================================================
   SECTION HEADING
========================================================= */

    .contact-section {
        padding: 95px 0;
    }

    .section-heading {
        margin-bottom: 45px;
    }

    .section-eyebrow {
        display: block;

        margin-bottom: 10px;

        color: var(--solex-green);

        font-size: 11px;

        font-weight: 900;

        letter-spacing: 3px;

        text-transform: uppercase;
    }

    .section-heading h2 {
        margin: 0 0 12px;

        color: #151918;

        font-size: clamp(30px, 4vw, 45px);

        font-weight: 900;

        letter-spacing: -1px;
    }

    .section-heading p {
        max-width: 650px;

        margin: 0;

        color: #777;

        font-size: 15px;

        line-height: 1.8;
    }


    /* =========================================================
   MAIN CONTACT AREA
========================================================= */

    .contact-main {
        background: #f6f8f7;
    }

    .contact-form-card {
        padding: 42px;

        background: #ffffff;

        border: 1px solid #e9eeec;

        border-radius: 24px;

        box-shadow:
            0 15px 45px rgba(25, 50, 42, .07);
    }

    .form-title {
        margin-bottom: 30px;
    }

    .form-title h3 {
        margin: 0 0 8px;

        color: #151918;

        font-size: 28px;

        font-weight: 850;
    }

    .form-title p {
        margin: 0;

        color: #777;

        font-size: 13px;
    }

    .contact-form .form-label {
        margin-bottom: 8px;

        color: #272c2a;

        font-size: 12px;

        font-weight: 800;

        letter-spacing: .3px;
    }

    .contact-form .form-control {
        min-height: 52px;

        padding: 13px 15px;

        border: 1px solid #dfe6e3;

        border-radius: 12px;

        background: #fbfcfc;

        color: #222;

        font-size: 14px;

        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .contact-form textarea.form-control {
        min-height: 145px;

        resize: vertical;
    }

    .contact-form .form-control:focus {
        background: #ffffff;

        border-color: #70b9a5;

        box-shadow:
            0 0 0 4px rgba(25, 135, 84, .09);
    }

    .contact-submit {
        min-height: 52px;

        padding: 12px 28px;

        border: 0;

        border-radius: 12px;

        background: #151918;

        color: #ffffff;

        font-size: 14px;

        font-weight: 800;

        transition:
            transform .2s ease,
            background .2s ease,
            box-shadow .2s ease;
    }

    .contact-submit:hover {
        background: var(--solex-green);

        transform: translateY(-2px);

        box-shadow:
            0 10px 25px rgba(25, 135, 84, .22);
    }


    /* =========================================================
   PREMIUM INFO PANEL
========================================================= */

    .contact-info-panel {
        position: relative;

        height: 100%;

        min-height: 100%;

        padding: 42px;

        overflow: hidden;

        border-radius: 24px;

        background:
            radial-gradient(circle at 100% 0%,
                rgba(56, 170, 139, .25),
                transparent 35%),
            linear-gradient(145deg,
                #101413,
                #181e1c);

        color: #ffffff;

        box-shadow:
            0 20px 50px rgba(10, 20, 16, .20);
    }

    .contact-info-panel::before {
        content: "";

        position: absolute;

        width: 220px;
        height: 220px;

        right: -90px;
        bottom: -90px;

        border: 1px solid rgba(255, 255, 255, .08);

        border-radius: 50%;
    }

    .contact-info-panel::after {
        content: "";

        position: absolute;

        width: 150px;
        height: 150px;

        right: -55px;
        bottom: -55px;

        border: 1px solid rgba(255, 255, 255, .06);

        border-radius: 50%;
    }

    .info-logo {
        width: 125px;

        max-width: 80%;

        height: auto;

        margin-bottom: 28px;
    }

    .info-eyebrow {
        display: block;

        margin-bottom: 10px;

        color: #85d7c0;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 3px;

        text-transform: uppercase;
    }

    .contact-info-panel h3 {
        margin-bottom: 15px;

        color: #ffffff;

        font-size: 34px;

        font-weight: 900;

        letter-spacing: -1px;
    }

    .info-description {
        margin-bottom: 32px;

        color: #c4cdca;

        font-size: 14px;

        line-height: 1.85;
    }


    /* =========================================================
   INFO ITEMS
========================================================= */

    .info-item {
        display: flex;

        gap: 15px;

        padding: 17px 0;

        border-top: 1px solid rgba(255, 255, 255, .10);
    }

    .info-item:last-of-type {
        border-bottom: 1px solid rgba(255, 255, 255, .10);
    }

    .info-item-icon {
        width: 42px;
        min-width: 42px;

        height: 42px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 12px;

        background:
            rgba(255, 255, 255, .08);

        color: #82d4bd;

        font-size: 18px;
    }

    .info-item h5 {
        margin: 0 0 5px;

        color: #ffffff;

        font-size: 13px;

        font-weight: 800;
    }

    .info-item p,
    .info-item a {
        margin: 0;

        color: #bfc8c5;

        font-size: 13px;

        line-height: 1.6;

        text-decoration: none;
    }

    .info-item a:hover {
        color: #82d4bd;
    }


    /* =========================================================
   QUICK ACTIONS
========================================================= */

    .info-actions {
        display: flex;

        gap: 10px;

        flex-wrap: wrap;

        margin-top: 30px;
    }

    .info-action {
        display: inline-flex;

        align-items: center;

        gap: 8px;

        padding: 11px 15px;

        border: 1px solid rgba(255, 255, 255, .13);

        border-radius: 11px;

        background:
            rgba(255, 255, 255, .06);

        color: #ffffff;

        font-size: 12px;

        font-weight: 700;

        text-decoration: none;

        transition: .2s ease;
    }

    .info-action:hover {
        background: #ffffff;

        color: #151918;
    }


    /* =========================================================
   SOCIAL
========================================================= */

    .social-title {
        margin-top: 34px;

        margin-bottom: 13px;

        color: #ffffff;

        font-size: 12px;

        font-weight: 800;

        letter-spacing: 1px;
    }

    .social-row {
        display: flex;

        gap: 9px;
    }

    .social-link {
        width: 38px;
        height: 38px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 11px;

        background:
            rgba(255, 255, 255, .07);

        color: #ffffff;

        text-decoration: none;

        transition: .2s ease;
    }

    .social-link:hover {
        background: #ffffff;

        color: #151918;

        transform: translateY(-2px);
    }


    /* =========================================================
   SUPPORT SECTION
========================================================= */

    .support-section {
        padding: 95px 0;

        background: #ffffff;
    }

    .support-card {
        position: relative;

        overflow: hidden;

        padding: 55px 30px;

        border-radius: 25px;

        background:
            linear-gradient(135deg,
                #eff8f4,
                #f8fbfa);

        border: 1px solid #dfeee8;

        text-align: center;
    }

    .support-card::before {
        content: "";

        position: absolute;

        width: 230px;
        height: 230px;

        top: -120px;
        left: -80px;

        border-radius: 50%;

        border: 1px solid rgba(25, 135, 84, .10);
    }

    .support-icon {
        width: 65px;
        height: 65px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin: 0 auto 20px;

        border-radius: 18px;

        background: #ffffff;

        color: var(--solex-green);

        font-size: 25px;

        box-shadow:
            0 8px 25px rgba(25, 135, 84, .10);
    }

    .support-card h2 {
        position: relative;

        margin-bottom: 12px;

        color: #151918;

        font-size: clamp(28px, 4vw, 40px);

        font-weight: 900;
    }

    .support-card p {
        max-width: 650px;

        margin: 0 auto 25px;

        color: #707876;

        font-size: 14px;

        line-height: 1.8;
    }

    .support-btn {
        display: inline-flex;

        align-items: center;

        gap: 9px;

        padding: 12px 24px;

        border-radius: 11px;

        background: #151918;

        color: #ffffff;

        text-decoration: none;

        font-size: 13px;

        font-weight: 800;

        transition: .2s ease;
    }

    .support-btn:hover {
        background: var(--solex-green);

        color: #ffffff;

        transform: translateY(-2px);
    }


    /* =========================================================
   RESPONSIVE
========================================================= */

    @media (max-width: 991px) {

        .contact-hero {
            min-height: 470px;
        }

        .contact-quick {
            margin-top: -45px;
        }

        .contact-section,
        .support-section {
            padding: 70px 0;
        }

        .contact-form-card,
        .contact-info-panel {
            padding: 32px;
        }
    }


    @media (max-width: 767px) {

        .contact-hero {
            min-height: 450px;

            background-position: center;
        }

        .contact-hero h1 {
            letter-spacing: -1px;
        }

        .contact-hero-text {
            padding: 0 15px;

            font-size: 14px;
        }

        .contact-quick {
            margin-top: -25px;
        }

        .quick-card {
            padding: 25px 20px;
        }

        .contact-section,
        .support-section {
            padding: 55px 0;
        }

        .section-heading {
            margin-bottom: 30px;
        }

        .contact-form-card,
        .contact-info-panel {
            padding: 25px 20px;

            border-radius: 18px;
        }

        .contact-info-panel h3 {
            font-size: 29px;
        }
    }


    @media (max-width: 575px) {

        .contact-hero {
            min-height: 420px;
        }

        .contact-hero-logo {
            width: 120px;

            margin-bottom: 20px;
        }

        .contact-eyebrow {
            font-size: 10px;

            letter-spacing: 2.5px;
        }

        .contact-eyebrow::before,
        .contact-eyebrow::after {
            width: 18px;
        }

        .contact-hero h1 {
            font-size: 43px;
        }

        .contact-hero-text {
            font-size: 13px;

            line-height: 1.7;
        }

        .quick-icon {
            width: 55px;
            height: 55px;

            border-radius: 15px;
        }

        .quick-card h4 {
            font-size: 16px;
        }

        .contact-form-card {
            padding: 22px 17px;
        }

        .contact-info-panel {
            padding: 25px 18px;
        }

        .info-logo {
            width: 110px;
        }

        .support-card {
            padding: 42px 18px;
        }
    }
</style>


<!-- =========================================================
     CONTACT PAGE
========================================================= -->

<div class="contact-page">


    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="contact-hero">

        <div class="container">

            <div class="contact-hero-content">


                <img
                    src="images/brand logo.png"
                    alt="SoleX"
                    class="contact-hero-logo">


                <div class="contact-eyebrow">

                    GET IN TOUCH

                </div>


                <h1>

                    Contact
                    <span>Us</span>

                </h1>


                <p class="contact-hero-text">

                    Have a question about our products,
                    your order or returns? We're here to
                    make your SOLEX experience better.

                </p>


            </div>

        </div>

    </section>



    <!-- =====================================================
         QUICK CONTACT CARDS
    ====================================================== -->

    <section class="contact-quick">

        <div class="container">

            <div class="row g-3">


                <!-- ADDRESS -->

                <div class="col-lg-4 col-md-6">

                    <div class="quick-card">

                        <div class="quick-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>

                        <h4>
                            Visit Our Store
                        </h4>

                        <p>

                            SoleX Footwear Store
                            <br>

                            Ahmedabad, Gujarat, India

                        </p>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="col-lg-4 col-md-6">

                    <div class="quick-card">

                        <div class="quick-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </div>

                        <h4>
                            Call Us
                        </h4>

                        <p>

                            <a href="tel:+919876543210">

                                +91 98765 43210

                            </a>

                            <br>

                            Mon - Sat · 10 AM - 7 PM

                        </p>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="col-lg-4 col-md-6 mx-md-auto">

                    <div class="quick-card">

                        <div class="quick-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </div>

                        <h4>
                            Email Us
                        </h4>

                        <p>

                            <a href="mailto:info@solex.com">

                                info@solex.com

                            </a>

                            <br>

                            We reply within 24 hours

                        </p>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================================
         MAIN CONTACT
    ====================================================== -->

    <section class="contact-section contact-main">

        <div class="container">


            <!-- SECTION HEADING -->

            <div class="section-heading">

                <span class="section-eyebrow">
                    SOLEX SUPPORT
                </span>

                <h2>
                    Let's Start a Conversation.
                </h2>

                <p>

                    Whether you need product information,
                    order assistance or help with returns,
                    send us a message and our team will
                    get back to you.

                </p>

            </div>



            <div class="row g-4 align-items-stretch">


                <!-- =================================================
                     FORM
                ================================================== -->

                <div class="col-lg-7">

                    <div class="contact-form-card">


                        <div class="form-title">

                            <h3>
                                How Can We Help?
                            </h3>

                            <p>
                                Fill in the details below and
                                we'll get back to you.
                            </p>

                        </div>


                        <form
                            method="post"
                            action=""
                            class="contact-form">


                            <!-- NAME -->

                            <div class="row">

                                <div class="col-md-6 mb-4">

                                    <label
                                        class="form-label">

                                        Your Name

                                    </label>

                                    <input
                                        type="text"
                                        name="txtname"
                                        class="form-control"
                                        placeholder="Enter your name"
                                        required>

                                </div>


                                <!-- EMAIL -->

                                <div class="col-md-6 mb-4">

                                    <label
                                        class="form-label">

                                        Email Address

                                    </label>

                                    <input
                                        type="email"
                                        name="txtemail"
                                        class="form-control"
                                        placeholder="Enter your email"
                                        required>

                                </div>

                            </div>


                            <!-- PHONE -->

                            <div class="row">

                                <div class="col-md-6 mb-4">

                                    <label
                                        class="form-label">

                                        Phone Number

                                    </label>

                                    <input
                                        type="tel"
                                        name="txtphone"
                                        class="form-control"
                                        placeholder="Enter your phone number">

                                </div>


                                <!-- SUBJECT -->

                                <div class="col-md-6 mb-4">

                                    <label
                                        class="form-label">

                                        Subject

                                    </label>

                                    <input
                                        type="text"
                                        name="txtsubject"
                                        class="form-control"
                                        placeholder="What can we help with?"
                                        required>

                                </div>

                            </div>


                            <!-- MESSAGE -->

                            <div class="mb-4">

                                <label
                                    class="form-label">

                                    Your Message

                                </label>

                                <textarea
                                    name="txtmessage"
                                    class="form-control"
                                    rows="6"
                                    placeholder="Tell us how we can help..."
                                    required></textarea>

                            </div>


                            <!-- BUTTON -->

                            <div
                                class="d-flex
                                align-items-center
                                flex-wrap
                                gap-3">

                                <button
                                    type="submit"
                                    name="btnsubmit"
                                    class="contact-submit">

                                    <i
                                        class="bi
                                        bi-send-fill
                                        me-2">
                                    </i>

                                    Send Message

                                </button>


                                <small
                                    class="text-muted">

                                    <i
                                        class="bi
                                        bi-shield-check
                                        me-1">
                                    </i>

                                    Your information is safe with us.

                                </small>

                            </div>


                        </form>

                    </div>

                </div>



                <!-- =================================================
                     INFO PANEL
                ================================================== -->

                <div class="col-lg-5">

                    <div class="contact-info-panel">


                        <img
                            src="images/brand logo.png"
                            alt="SoleX"
                            class="info-logo">


                        <span class="info-eyebrow">
                            SOLEX STORE
                        </span>


                        <h3>
                            We're Here<br>
                            to Help.
                        </h3>


                        <p class="info-description">

                            From finding the right pair to
                            tracking your order, our support
                            team is ready whenever you need us.

                        </p>


                        <!-- ADDRESS -->

                        <div class="info-item">

                            <div class="info-item-icon">

                                <i
                                    class="bi
                                    bi-geo-alt-fill">
                                </i>

                            </div>

                            <div>

                                <h5>
                                    Store Address
                                </h5>

                                <p>
                                    Ahmedabad, Gujarat, India
                                </p>

                            </div>

                        </div>


                        <!-- PHONE -->

                        <div class="info-item">

                            <div class="info-item-icon">

                                <i
                                    class="bi
                                    bi-telephone-fill">
                                </i>

                            </div>

                            <div>

                                <h5>
                                    Phone
                                </h5>

                                <a
                                    href="tel:+919876543210">

                                    +91 98765 43210

                                </a>

                            </div>

                        </div>


                        <!-- EMAIL -->

                        <div class="info-item">

                            <div class="info-item-icon">

                                <i
                                    class="bi
                                    bi-envelope-fill">
                                </i>

                            </div>

                            <div>

                                <h5>
                                    Email
                                </h5>

                                <a
                                    href="mailto:info@solex.com">

                                    info@solex.com

                                </a>

                            </div>

                        </div>


                        <!-- ACTIONS -->

                        <div class="info-actions">


                            <a
                                href="tel:+919876543210"
                                class="info-action">

                                <i
                                    class="bi
                                    bi-telephone-fill">
                                </i>

                                Call Now

                            </a>


                            <a
                                href="mailto:info@solex.com"
                                class="info-action">

                                <i
                                    class="bi
                                    bi-envelope-fill">
                                </i>

                                Email Us

                            </a>


                        </div>


                        <!-- SOCIAL -->

                        <div class="social-title">

                            FOLLOW SOLEX

                        </div>


                        <div class="social-row">


                            <a
                                href="#"
                                class="social-link"
                                aria-label="Facebook">

                                <i class="bi bi-facebook"></i>

                            </a>


                            <a
                                href="#"
                                class="social-link"
                                aria-label="Instagram">

                                <i class="bi bi-instagram"></i>

                            </a>


                            <a
                                href="#"
                                class="social-link"
                                aria-label="Twitter">

                                <i class="bi bi-twitter-x"></i>

                            </a>


                            <a
                                href="#"
                                class="social-link"
                                aria-label="YouTube">

                                <i class="bi bi-youtube"></i>

                            </a>


                        </div>


                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =====================================================
         SUPPORT CTA
    ====================================================== -->

    <section class="support-section">

        <div class="container">

            <div class="support-card">


                <div class="support-icon">

                    <i
                        class="bi
                        bi-headset">
                    </i>

                </div>


                <h2>
                    Need Help With Your Order?
                </h2>


                <p>

                    Our support team can help with
                    product information, order updates,
                    returns and exchanges.

                </p>


                <a
                    href="product1.php"
                    class="support-btn">

                    <i
                        class="bi
                        bi-bag-check-fill">
                    </i>

                    Explore SOLEX

                </a>


            </div>

        </div>

    </section>


</div>


<?php

include 'footer.php';

?>