<?php
include 'header.php';
?>

<style>
    /* SOLEX ABOUT PAGE - PREMIUM DESIGN */

    :root {
        --solex-green: #198754;
        --solex-green-light: #eaf7f2;
        --solex-dark: #111514;
        --solex-text: #202522;
        --solex-muted: #727976;
        --solex-border: #e5ebe8;
        --solex-bg: #f6f8f7;
    }


    /* ============= GLOBAL============== */
    .about-page {
        background: #ffffff;
        color: var(--solex-text);
    }

    .about-page * {
        box-sizing: border-box;
    }


    /* HERO */

    .about-hero {
        position: relative;

        min-height: 560px;

        display: flex;
        align-items: center;

        overflow: hidden;

        background:
            linear-gradient(90deg,
                rgba(8, 12, 10, .90) 0%,
                rgba(8, 12, 10, .67) 48%,
                rgba(8, 12, 10, .42) 100%),
            url('images/about/superkick.webp');

        background-size: cover;
        background-position: center;
    }

    .about-hero::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;
        bottom: 0;

        height: 130px;

        background:
            linear-gradient(transparent,
                rgba(255, 255, 255, .95));

        pointer-events: none;
    }

    .about-hero-content {
        position: relative;

        z-index: 2;

        width: 100%;

        max-width: 850px;

        margin: auto;

        text-align: center;

        color: #ffffff;
    }

    .about-logo {
        width: 145px;

        max-width: 70%;

        height: auto;

        margin-bottom: 30px;

        filter:
            drop-shadow(0 10px 20px rgba(0, 0, 0, .30));
    }

    .about-eyebrow {
        display: inline-flex;

        align-items: center;

        gap: 10px;

        margin-bottom: 18px;

        color: #ccebe1;

        font-size: 11px;

        font-weight: 900;

        letter-spacing: 4px;

        text-transform: uppercase;
    }

    .about-eyebrow::before,
    .about-eyebrow::after {
        content: "";

        width: 30px;

        height: 1px;

        background: rgba(255, 255, 255, .6);
    }

    .about-hero h1 {
        margin: 0;

        color: #ffffff;

        font-size: clamp(44px, 6vw, 78px);

        font-weight: 900;

        line-height: 1;

        letter-spacing: -2px;
    }

    .about-hero h1 span {
        color: #7bd5bc;
    }

    .about-hero p {
        max-width: 620px;

        margin: 20px auto 0;

        color: rgba(255, 255, 255, .85);

        font-size: 17px;

        line-height: 1.8;
    }


    /* STORY SECTION */

    .story-section {
        padding: 100px 0;
    }

    .story-image-wrap {
        position: relative;

        padding: 0 18px 18px 0;
    }

    .story-image-wrap::after {
        content: "";

        position: absolute;

        right: 0;
        bottom: 0;

        width: 72%;

        height: 72%;

        border-radius: 24px;

        border: 1px solid rgba(25, 135, 84, .22);

        background: #eaf7f2;

        z-index: 0;
    }

    .story-image {
        position: relative;

        z-index: 1;

        width: 100%;

        height: 510px;

        object-fit: cover;

        object-position: center;

        border-radius: 24px;

        box-shadow:
            0 22px 55px rgba(20, 35, 29, .14);
    }

    .story-content {
        padding-left: 50px;
    }

    .section-eyebrow {
        display: block;

        margin-bottom: 11px;

        color: var(--solex-green);

        font-size: 11px;

        font-weight: 900;

        letter-spacing: 3px;

        text-transform: uppercase;
    }

    .story-content h2 {
        margin: 0 0 22px;

        color: #151918;

        font-size: clamp(34px, 4vw, 50px);

        font-weight: 900;

        line-height: 1.12;

        letter-spacing: -1.5px;
    }

    .story-content h2 span {
        color: var(--solex-green);
    }

    .story-content p {
        margin-bottom: 17px;

        color: #707774;

        font-size: 15px;

        line-height: 1.9;
    }

    .story-highlight {
        display: flex;

        align-items: center;

        gap: 14px;

        margin-top: 28px;

        padding: 17px 18px;

        border-radius: 14px;

        background: var(--solex-green-light);

        border: 1px solid #d4eee5;

        color: #276c57;

        font-size: 13px;

        font-weight: 700;
    }

    .story-highlight i {
        font-size: 21px;

        color: var(--solex-green);
    }


    /* MISSION */

    .mission-section {
        position: relative;

        padding: 105px 20px;

        overflow: hidden;

        background:
            radial-gradient(circle at 10% 20%,
                rgba(25, 135, 84, .16),
                transparent 28%),
            radial-gradient(circle at 90% 80%,
                rgba(25, 135, 84, .12),
                transparent 30%),
            #101413;

        color: #ffffff;

        text-align: center;
    }

    .mission-section::before {
        content: "";

        position: absolute;

        width: 360px;
        height: 360px;

        top: -200px;
        right: -130px;

        border: 1px solid rgba(255, 255, 255, .07);

        border-radius: 50%;
    }

    .mission-section::after {
        content: "";

        position: absolute;

        width: 260px;
        height: 260px;

        bottom: -160px;
        left: -100px;

        border: 1px solid rgba(255, 255, 255, .06);

        border-radius: 50%;
    }

    .mission-content {
        position: relative;

        z-index: 2;

        max-width: 850px;

        margin: auto;
    }

    .mission-eyebrow {
        display: block;

        margin-bottom: 15px;

        color: #83d7be;

        font-size: 11px;

        font-weight: 900;

        letter-spacing: 4px;

        text-transform: uppercase;
    }

    .mission-content h2 {
        margin: 0 0 24px;

        color: #ffffff;

        font-size: clamp(36px, 5vw, 58px);

        font-weight: 900;

        letter-spacing: -1.5px;
    }

    .mission-content h2 span {
        color: #79d6bc;
    }

    .mission-content p {
        margin: 0 auto;

        color: #c4ccc9;

        font-size: 16px;

        line-height: 1.9;
    }


    /* BELIEFS SECTION */

    .beliefs-section {
        padding: 100px 0;

        background: #ffffff;
    }

    .center-heading {
        max-width: 700px;

        margin: 0 auto 50px;

        text-align: center;
    }

    .center-heading h2 {
        margin: 0 0 12px;

        color: #151918;

        font-size: clamp(34px, 4vw, 48px);

        font-weight: 900;

        letter-spacing: -1px;
    }

    .center-heading p {
        margin: 0;

        color: #777;

        font-size: 14px;

        line-height: 1.8;
    }


    /* BELIEF CARDS */

    .belief-card {
        height: 100%;

        padding: 36px 30px;

        border: 1px solid var(--solex-border);

        border-radius: 20px;

        background: #ffffff;

        box-shadow:
            0 8px 28px rgba(20, 35, 29, .05);

        transition:
            transform .3s ease,
            box-shadow .3s ease,
            border-color .3s ease;
    }

    .belief-card:hover {
        transform: translateY(-7px);

        border-color: #cce8df;

        box-shadow:
            0 18px 42px rgba(20, 35, 29, .11);
    }

    .belief-icon {
        width: 62px;
        height: 62px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 22px;

        border-radius: 17px;

        background: var(--solex-green-light);

        color: var(--solex-green);

        font-size: 25px;
    }

    .belief-card h3 {
        margin-bottom: 12px;

        color: #171b19;

        font-size: 21px;

        font-weight: 850;
    }

    .belief-card p {
        margin: 0;

        color: #777;

        font-size: 13px;

        line-height: 1.8;
    }


    /* STATS */

    .stats-section {
        padding: 80px 0;

        background: #f5f8f6;
    }

    .stat-card {
        position: relative;

        padding: 25px 15px;

        text-align: center;
    }

    .stat-card:not(:last-child)::after {
        content: "";

        position: absolute;

        top: 15px;
        right: 0;

        width: 1px;

        height: 75px;

        background: #dce5e1;
    }

    .stat-number {
        margin-bottom: 5px;

        color: #151918;

        font-size: clamp(34px, 4vw, 48px);

        font-weight: 900;

        letter-spacing: -1px;
    }

    .stat-number span {
        color: var(--solex-green);
    }

    .stat-label {
        margin: 0;

        color: #777;

        font-size: 12px;

        font-weight: 700;

        letter-spacing: .8px;

        text-transform: uppercase;
    }


    /* LIFESTYLE */

    .lifestyle-section {
        padding: 100px 0;
    }

    .lifestyle-content {
        padding-right: 50px;
    }

    .lifestyle-content h2 {
        margin: 0 0 22px;

        color: #151918;

        font-size: clamp(34px, 4vw, 50px);

        font-weight: 900;

        line-height: 1.12;

        letter-spacing: -1.5px;
    }

    .lifestyle-content h2 span {
        color: var(--solex-green);
    }

    .lifestyle-content p {
        margin-bottom: 16px;

        color: #727976;

        font-size: 15px;

        line-height: 1.9;
    }

    .lifestyle-image-wrap {
        position: relative;

        padding: 18px 0 0 18px;
    }

    .lifestyle-image-wrap::after {
        content: "";

        position: absolute;

        left: 0;
        top: 0;

        width: 72%;
        height: 72%;

        border-radius: 24px;

        border: 1px solid rgba(25, 135, 84, .22);

        background: #eaf7f2;

        z-index: 0;
    }

    .lifestyle-image {
        position: relative;

        z-index: 1;

        width: 100%;

        height: 510px;

        object-fit: cover;

        border-radius: 24px;

        box-shadow:
            0 22px 55px rgba(20, 35, 29, .14);
    }

    .explore-btn {
        display: inline-flex;

        align-items: center;

        gap: 9px;

        margin-top: 10px;

        padding: 13px 23px;

        border-radius: 11px;

        background: #151918;

        color: #ffffff;

        font-size: 13px;

        font-weight: 800;

        text-decoration: none;

        transition: .25s ease;
    }

    .explore-btn:hover {
        background: var(--solex-green);

        color: #ffffff;

        transform: translateY(-2px);

        box-shadow:
            0 10px 25px rgba(25, 135, 84, .18);
    }


    /* FINAL CTA */

    .about-cta {
        position: relative;

        padding: 110px 20px;

        overflow: hidden;

        background:
            linear-gradient(90deg,
                rgba(8, 12, 10, .88),
                rgba(8, 12, 10, .58)),
            url('images/about/about_cta.jpg');

        background-size: cover;

        background-position: center;

        text-align: center;

        color: #ffffff;
    }

    .about-cta-content {
        position: relative;

        z-index: 2;

        max-width: 750px;

        margin: auto;
    }

    .cta-eyebrow {
        display: block;

        margin-bottom: 13px;

        color: #83d7be;

        font-size: 11px;

        font-weight: 900;

        letter-spacing: 3px;

        text-transform: uppercase;
    }

    .about-cta h2 {
        margin: 0 0 17px;

        color: #ffffff;

        font-size: clamp(35px, 5vw, 58px);

        font-weight: 900;

        letter-spacing: -1px;
    }

    .about-cta p {
        max-width: 630px;

        margin: 0 auto 28px;

        color: rgba(255, 255, 255, .82);

        font-size: 15px;

        line-height: 1.8;
    }

    .shop-btn {
        display: inline-flex;

        align-items: center;

        gap: 9px;

        padding: 13px 26px;

        border-radius: 11px;

        background: #ffffff;

        color: #151918;

        font-size: 13px;

        font-weight: 850;

        text-decoration: none;

        transition: .25s ease;
    }

    .shop-btn:hover {
        background: var(--solex-green);

        color: #ffffff;

        transform: translateY(-2px);

        box-shadow:
            0 12px 28px rgba(0, 0, 0, .25);
    }


    /* RESPONSIVE */

    @media (max-width: 991px) {

        .about-hero {
            min-height: 500px;
        }

        .story-section,
        .beliefs-section,
        .lifestyle-section {
            padding: 75px 0;
        }

        .story-content {
            padding-left: 10px;

            margin-top: 45px;
        }

        .lifestyle-content {
            padding-right: 10px;

            margin-bottom: 45px;
        }

        .stat-card:not(:last-child)::after {
            display: none;
        }
    }


    @media (max-width: 767px) {

        .about-hero {
            min-height: 450px;
        }

        .about-logo {
            width: 120px;

            margin-bottom: 22px;
        }

        .about-eyebrow {
            font-size: 10px;

            letter-spacing: 2.5px;
        }

        .about-eyebrow::before,
        .about-eyebrow::after {
            width: 18px;
        }

        .about-hero h1 {
            font-size: 47px;

            letter-spacing: -1px;
        }

        .about-hero p {
            padding: 0 15px;

            font-size: 14px;
        }

        .story-image,
        .lifestyle-image {
            height: 420px;
        }

        .story-content,
        .lifestyle-content {
            padding-left: 0;

            padding-right: 0;
        }

        .mission-section {
            padding: 80px 20px;
        }

        .beliefs-section {
            padding: 70px 0;
        }

        .belief-card {
            padding: 30px 24px;
        }

        .stats-section {
            padding: 55px 0;
        }

        .about-cta {
            padding: 80px 20px;
        }
    }


    @media (max-width: 575px) {

        .about-hero {
            min-height: 420px;
        }

        .about-hero h1 {
            font-size: 42px;
        }

        .story-section,
        .beliefs-section,
        .lifestyle-section {
            padding: 55px 0;
        }

        .story-image-wrap {
            padding: 0 10px 10px 0;
        }

        .story-image,
        .lifestyle-image {
            height: 350px;

            border-radius: 18px;
        }

        .story-content h2,
        .lifestyle-content h2 {
            font-size: 34px;
        }

        .mission-section {
            padding: 65px 18px;
        }

        .mission-content h2 {
            font-size: 36px;
        }

        .mission-content p {
            font-size: 14px;
        }

        .stat-number {
            font-size: 34px;
        }

        .stat-label {
            font-size: 10px;
        }

        .lifestyle-image-wrap {
            padding: 10px 0 0 10px;
        }

        .about-cta h2 {
            font-size: 36px;
        }
    }
</style>


<!-- ABOUT PAGE -->

<div class="about-page">



    <!-- HERO -->

    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content">
                <img src="images/brand logo.png" alt="SoleX" class="about-logo">
                <div class="about-eyebrow"> OUR STORY </div>
                <h1>About
                    <span>SoleX</span>
                </h1>
                <p>
                    Step into a brand built around
                    confidence, comfort and modern style.
                </p>
            </div>
        </div>
    </section>



    <!-- OUR STORY -->

    <section class="story-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <!-- IMAGE -->
                <div class="col-lg-6">
                    <div class="story-image-wrap">
                        <img src="images/about/shoes1.png" alt="SoleX Shoes" class="story-image">
                    </div>
                </div>


                <!-- CONTENT -->

                <div class="col-lg-6">
                    <div class="story-content">
                        <span class="section-eyebrow">
                            OUR STORY
                        </span>
                        <h2>
                            More Than
                            <span>Just Shoes.</span>
                        </h2>
                        <p>
                            SoleX is a modern footwear brand
                            created for people who believe that
                            shoes are more than just something
                            you wear.
                        </p>
                        <p>
                            We bring together modern design,
                            everyday comfort and quality to create
                            footwear that fits naturally into your
                            lifestyle.
                        </p>
                        <p>
                            From sneakers and running shoes to
                            stylish everyday footwear, SoleX is
                            designed for people who want to move
                            with confidence.
                        </p>
                        <div class="story-highlight">
                            <i class="bi bi-stars"></i>
                            <span>
                                Designed for your everyday journey.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- MISSION -->

    <section class="mission-section">
        <div class="mission-content">
            <span class="mission-eyebrow">
                OUR MISSION
            </span>
            <h2>
                Step With
                <span>Confidence.</span>
            </h2>
            <p>
                Our mission is simple — to provide stylish,
                comfortable and reliable footwear that helps
                everyone express their personality.
                <br><br>
                We believe every step should feel comfortable,
                confident and uniquely yours.
            </p>
        </div>
    </section>



    <!-- WHY SOLEX -->
    <section class="beliefs-section">
        <div class="container">
            <div class="center-heading">
                <span class="section-eyebrow">
                    WHY SOLEX
                </span>
                <h2>
                    What We Believe
                </h2>
                <p>
                    Everything we create is guided by three
                    simple ideas: quality, style and people.
                </p>
            </div>
            <div class="row g-4">

                <!-- QUALITY -->
                <div class="col-lg-4 col-md-6">
                    <div class="belief-card">
                        <div class="belief-icon">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h3>
                            Quality
                        </h3>
                        <p>
                            We focus on quality materials and
                            thoughtful designs to create footwear
                            made for everyday life.
                        </p>
                    </div>
                </div>

                <!-- STYLE -->

                <div class="col-lg-4 col-md-6">
                    <div class="belief-card">
                        <div class="belief-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h3>
                            Modern Style
                        </h3>
                        <p>
                            Our designs combine modern fashion,
                            streetwear and everyday comfort to
                            create your own unique style.
                        </p>
                    </div>
                </div>

                <!-- CUSTOMER -->

                <div class="col-lg-4 col-md-6 mx-md-auto">
                    <div class="belief-card">
                        <div class="belief-icon">
                            <i class="bi bi-heart-fill"></i>
                        </div>

                        <h3>
                            Customer First
                        </h3>
                        <p>
                            Our customers are at the heart of
                            SoleX. We aim to provide a simple
                            and enjoyable shopping experience.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">
                            100<span>+</span>
                        </div>
                        <p class="stat-label">
                            Styles
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">
                            50<span>+</span>
                        </div>
                        <p class="stat-label">
                            Shoe Designs
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">
                            10K<span>+</span>
                        </div>
                        <p class="stat-label">
                            Happy Customers
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="stat-card">
                        <div class="stat-number">
                            24<span>/7</span>
                        </div>
                        <p class="stat-label">
                            Customer Support
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SOLEX LIFESTYLE -->
    <section class="lifestyle-section">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- CONTENT -->
                <div class="col-lg-6">
                    <div class="lifestyle-content">
                        <span class="section-eyebrow">
                            SOLEX LIFESTYLE
                        </span>
                        <h2>
                            Your Shoes.
                            <br>
                            Your <span>Style.</span>
                            <br>
                            Your Story.
                        </h2>
                        <p>
                            Your footwear should represent who
                            you are. SoleX brings together comfort
                            and style so you can confidently wear
                            your personality.
                        </p>
                        <p>
                            Whether you're heading to college,
                            meeting friends or exploring the city,
                            SoleX is designed to move with you.
                        </p>
                        <a href="home.php" class="explore-btn">Explore SoleX<i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>


                <!-- IMAGE -->
                <div class="col-lg-6">
                    <div class="lifestyle-image-wrap">
                        <img src="images/about/shoes1.png" alt="SoleX Lifestyle" class="lifestyle-image">
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- CTA -->
    <section class="about-cta">
        <div class="about-cta-content">
            <span class="cta-eyebrow">YOUR NEXT STEP</span>
            <h2>Find Your Perfect Pair.</h2>
            <p>
                Discover footwear designed for your lifestyle.
                Step into SoleX and make every step count.
            </p>
            <a href="home.php" class="shop-btn"><i class="bi bi-bag-check-fill"></i>Shop Now</a>
        </div>
    </section>
</div>
<?php
include 'footer.php';
?>