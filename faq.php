<?php
include "header.php";
?>

<style>
    .faq-page {
        position: relative;
        overflow: hidden;
        background: #f5f7f7;
        min-height: 75vh;
        padding: 55px 0 75px;
    }

    .faq-page::before {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: #198754;
        opacity: .045;
        top: -190px;
        left: -180px;
        pointer-events: none;
    }

    .faq-page::after {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        border-radius: 50%;
        background: #198754;
        opacity: .035;
        right: -170px;
        bottom: -150px;
        pointer-events: none;
    }

    .faq-container {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 15px;
    }

    .faq-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .faq-page,
    .faq-page * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .faq-page p {
        letter-spacing: .1px;
    }

    .faq-section-heading {
        position: relative;
        padding-bottom: 2px;
    }

    .faq-section-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -10px;
        width: 34px;
        height: 2px;
        border-radius: 10px;
        background: #198754;
    }

    .faq-stat strong {
        letter-spacing: .15px;
    }

    .faq-stat span {
        letter-spacing: .05px;
    }

    .faq-accordion .accordion-button {
        letter-spacing: .08px;
    }

    .faq-accordion .accordion-button:focus {
        box-shadow: none !important;
    }

    .faq-help h3 {
        font-family: Georgia, "Times New Roman", serif;
        letter-spacing: -.2px;
    }

    .faq-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #198754;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .faq-eyebrow::before,
    .faq-eyebrow::after {
        content: "";
        width: 32px;
        height: 1px;
        background: #198754;
        opacity: .55;
    }

    .faq-title {
        color: #171a1b;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(32px, 4.5vw, 48px);
        font-weight: 700;
        letter-spacing: -1.2px;
        line-height: 1.08;
        margin: 0 0 12px;
    }

    .faq-title span {
        color: #198754;
    }

    .faq-subtitle {
        color: #777d7f;
        font-size: 14px;
        line-height: 1.8;
        max-width: 680px;
        margin: 0 auto;
    }

    .faq-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1e2528 0%, #293235 100%);
        border-radius: 24px;
        padding: 40px 42px;
        margin-bottom: 20px;
        color: #fff;
        box-shadow: 0 16px 40px rgba(25, 35, 38, .14);
    }

    .faq-hero::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(114, 211, 161, .2);
        border-radius: 50%;
        right: -80px;
        top: -95px;
    }

    .faq-hero::after {
        content: "";
        position: absolute;
        width: 175px;
        height: 175px;
        border-radius: 50%;
        background: #198754;
        opacity: .13;
        right: 20px;
        bottom: -105px;
    }

    .faq-hero-content {
        position: relative;
        z-index: 2;
        max-width: 730px;
    }

    .faq-hero-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(25, 135, 84, .16);
        border: 1px solid rgba(114, 211, 161, .18);
        color: #72d3a1;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .faq-hero small {
        color: #72d3a1;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .faq-hero h2 {
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(28px, 4vw, 41px);
        font-weight: 700;
        line-height: 1.12;
        letter-spacing: -.7px;
        margin: 8px 0 11px;
    }

    .faq-hero p {
        color: #c7ced0;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
        max-width: 700px;
    }

    .faq-stats {
        margin-bottom: 20px;
    }

    .faq-stat {
        height: 100%;
        background: #fff;
        border: 1px solid #edf0ef;
        border-radius: 17px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 7px 24px rgba(0, 0, 0, .045);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .faq-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, .075);
    }

    .faq-stat-icon {
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #edf8f2;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .faq-stat strong {
        display: block;
        color: #272b2c;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .faq-stat span {
        color: #929799;
        font-size: 10px;
        line-height: 1.5;
    }

    .faq-section {
        background: #fff;
        border: 1px solid #edf0ef;
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .05);
        margin-bottom: 20px;
    }

    .faq-section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 20px;
    }

    .faq-section-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #edf8f2;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex: 0 0 42px;
    }

    .faq-section-title {
        color: #222;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 22px;
        font-weight: 800;
        margin: 0;
    }

    .faq-section-heading p {
        color: #999;
        font-size: 11px;
        margin: 3px 0 0;
    }

    .faq-count {
        margin-left: auto;
        flex: 0 0 auto;
        border: 1px solid #d9eee3;
        background: #f3fbf7;
        color: #198754;
        border-radius: 50px;
        padding: 7px 11px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .faq-accordion .accordion-item {
        border: 1px solid #edf0f1;
        border-radius: 13px !important;
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .faq-accordion .accordion-item:last-child {
        margin-bottom: 0;
    }

    .faq-accordion .accordion-item:has(.accordion-button:not(.collapsed)) {
        border-color: #cde9da;
        box-shadow: 0 7px 18px rgba(25, 135, 84, .07);
    }

    .faq-accordion .accordion-button {
        position: relative;
        color: #292d2e;
        background: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .05px;
        line-height: 1.55;
        padding: 17px 50px 17px 18px;
        box-shadow: none !important;
    }

    .faq-accordion .accordion-button:not(.collapsed) {
        color: #198754;
        background: #f5fbf8;
    }

    .faq-accordion .accordion-button::after {
        position: absolute;
        right: 18px;
        width: 13px;
        height: 13px;
        background-size: 13px;
    }

    .faq-accordion .accordion-body {
        color: #7a7f80;
        font-size: 12px;
        line-height: 1.85;
        letter-spacing: .05px;
        padding: 0 50px 19px 18px;
        background: #f5fbf8;
    }

    .faq-help {
        position: relative;
        overflow: hidden;
        background: #eaf8f3;
        border: 1px solid #d4eee2;
        border-radius: 20px;
        padding: 25px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .faq-help::after {
        content: "";
        position: absolute;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 1px solid rgba(25, 135, 84, .12);
        right: -35px;
        bottom: -55px;
    }

    .faq-help-content {
        position: relative;
        z-index: 1;
    }

    .faq-help h3 {
        color: #222;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .faq-help p {
        color: #777;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
        max-width: 650px;
    }

    .faq-help a {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #20252b;
        color: #fff;
        border-radius: 11px;
        padding: 11px 17px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .25s ease;
    }

    .faq-help a:hover {
        background: #000;
        color: #fff;
        transform: translateY(-2px);
    }

    .faq-note {
        color: #9a9e9f;
        font-size: 10px;
        line-height: 1.6;
        margin: 18px 0 0;
        text-align: center;
    }

    @media (max-width: 767px) {
        .faq-help {
            align-items: flex-start;
            flex-direction: column;
        }

        .faq-help a {
            width: 100%;
        }
    }

    @media (max-width: 575px) {
        .faq-page {
            padding: 32px 0 48px;
        }

        .faq-container {
            padding: 0 10px;
        }

        .faq-heading {
            margin-bottom: 25px;
        }

        .faq-title {
            font-size: 30px;
        }

        .faq-subtitle {
            font-size: 12px;
        }

        .faq-hero {
            padding: 27px 21px;
            border-radius: 18px;
        }

        .faq-hero h2 {
            font-size: 28px;
        }

        .faq-hero p {
            font-size: 12px;
        }

        .faq-section {
            padding: 18px;
            border-radius: 18px;
        }

        .faq-section-heading {
            align-items: flex-start;
        }

        .faq-count {
            padding: 6px 8px;
            font-size: 8px;
        }

        .faq-section-title {
            font-size: 19px;
        }

        .faq-accordion .accordion-button {
            font-size: 12px;
            padding: 15px 42px 15px 14px;
        }

        .faq-accordion .accordion-body {
            font-size: 11px;
            padding: 0 42px 15px 14px;
        }

        .faq-help {
            padding: 20px;
        }
    }
</style>

<section class="faq-page">
    <div class="faq-container">

        <div class="faq-heading">
            <div class="faq-eyebrow">
                Customer Care
            </div>

            <h1 class="faq-title">
                Frequently Asked <span>Questions</span>
            </h1>

            <p class="faq-subtitle">
                Find helpful information about your SoleX order, delivery, returns and customer support.
            </p>
        </div>

        <div class="faq-hero">
            <div class="faq-hero-content">
                <div class="faq-hero-icon">
                    <i class="bi bi-chat-square-text"></i>
                </div>

                <small>Need Information?</small>

                <h2>How Can We Help?</h2>

                <p>
                    Find quick answers to common questions about your SoleX purchase,
                    returns, exchanges, refunds and customer support.
                </p>
            </div>
        </div>

        <div class="row g-3 faq-stats">

            <div class="col-md-4">
                <div class="faq-stat">
                    <div class="faq-stat-icon">
                        <i class="bi bi-bag-check"></i>
                    </div>

                    <div>
                        <strong>Order Support</strong>
                        <span>Get help with your order details and requests.</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="faq-stat">
                    <div class="faq-stat-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                    <div>
                        <strong>Returns & Exchange</strong>
                        <span>Learn about eligible returns and product exchanges.</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="faq-stat">
                    <div class="faq-stat-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div>
                        <strong>Customer Care</strong>
                        <span>Contact our support team when you need assistance.</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="faq-section">

            <div class="faq-section-heading">
                <div class="faq-section-icon">
                    <i class="bi bi-question-lg"></i>
                </div>

                <div>
                    <h2 class="faq-section-title">
                        General Questions
                    </h2>

                    <p>Everything you need to know about your SoleX purchase.</p>
                </div>

                <span class="faq-count">
                    09 Questions
                </span>
            </div>

            <div class="accordion faq-accordion" id="faqAccordion">

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqOne"
                            aria-expanded="true"
                            aria-controls="faqOne">
                            How can I get help with my order?
                        </button>
                    </h2>

                    <div id="faqOne"
                        class="accordion-collapse collapse show"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Keep your order details ready and contact the SoleX customer support team
                            for assistance with your order.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqTwo"
                            aria-expanded="false"
                            aria-controls="faqTwo">
                            What should I do if I receive an incorrect or damaged item?
                        </button>
                    </h2>

                    <div id="faqTwo"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            You can contact customer care and request a return or exchange according
                            to the applicable return and exchange policy.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqThree"
                            aria-expanded="false"
                            aria-controls="faqThree">
                            Can I request a product exchange?
                        </button>
                    </h2>

                    <div id="faqThree"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Yes. If you need another size or a different product, you can submit
                            an exchange request and the support team will assist you.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqFour"
                            aria-expanded="false"
                            aria-controls="faqFour">
                            What condition should a product be in for a return?
                        </button>
                    </h2>

                    <div id="faqFour"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Products should be unused and returned in their original condition.
                            Original packaging, tags and accessories should also be kept with the product.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqFive"
                            aria-expanded="false"
                            aria-controls="faqFive">
                            When should I submit a return or exchange request?
                        </button>
                    </h2>

                    <div id="faqFive"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Return or exchange requests should be submitted within the applicable
                            return period.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqSix"
                            aria-expanded="false"
                            aria-controls="faqSix">
                            How does the return process work?
                        </button>
                    </h2>

                    <div id="faqSix"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Submit your request with the order details, follow the instructions
                            provided by the support team to send the product, and after inspection
                            the eligible exchange or refund is processed.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqSeven"
                            aria-expanded="false"
                            aria-controls="faqSeven">
                            Are all products eligible for the same return conditions?
                        </button>
                    </h2>

                    <div id="faqSeven"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Not necessarily. Some products or promotional items may have different
                            return conditions. Please contact customer support if you are unsure.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqEight"
                            aria-expanded="false"
                            aria-controls="faqEight">
                            How are eligible refunds processed?
                        </button>
                    </h2>

                    <div id="faqEight"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Where applicable, refunds are processed after the returned product
                            is received and inspected.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#faqNine"
                            aria-expanded="false"
                            aria-controls="faqNine">
                            What if my product was damaged after delivery?
                        </button>
                    </h2>

                    <div id="faqNine"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Products damaged after delivery due to improper use may not be eligible
                            for return or exchange under the applicable policy.
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="faq-help">
            <div class="faq-help-content">
                <h3>Still Need Help?</h3>

                <p>
                    If your question is not answered here, contact our support team for help
                    with your return, exchange, refund or order.
                </p>
            </div>

            <a href="contact.php">
                Contact Customer Support
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

        <p class="faq-note">
            Please keep your order details ready so your request can be processed quickly and accurately.
        </p>

    </div>
</section>

<?php
include "footer.php";
?>