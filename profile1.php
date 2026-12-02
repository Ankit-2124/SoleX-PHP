<?php

session_start();

include("header.php");
include("connect1.php");


/* =====================================================
   LOGIN CHECK
===================================================== */

if (
    !isset($_SESSION['isloggedin']) ||
    $_SESSION['isloggedin'] == NULL
) {

    header("Location: login2.php");
    exit();
}


/* =====================================================
   USERNAME
===================================================== */

$username = isset($_SESSION['username'])
    ? trim($_SESSION['username'])
    : "User";


/* =====================================================
   USER ID
   SUPPORT BOTH userid AND user_id
===================================================== */

$userid = "";

if (
    isset($_SESSION['userid']) &&
    $_SESSION['userid'] != ""
) {

    $userid = $_SESSION['userid'];
} elseif (
    isset($_SESSION['user_id']) &&
    $_SESSION['user_id'] != ""
) {

    $userid = $_SESSION['user_id'];
}


/* =====================================================
   EMAIL FROM SESSION
===================================================== */

$email = isset($_SESSION['email'])
    ? trim($_SESSION['email'])
    : "";


/* =====================================================
   GET USER DATA FROM DATABASE
===================================================== */

/*
   Session email missing ho to database
   se user ka email fetch hoga.
*/

if ($userid != "") {

    $safeUserId = mysqli_real_escape_string(
        $con,
        $userid
    );


    $userQuery = "
        SELECT
            user_id,
            username,
            email
        FROM tbl_user
        WHERE user_id = '$safeUserId'
        LIMIT 1
    ";


    $userResult = mysqli_query(
        $con,
        $userQuery
    );


    if (
        $userResult &&
        mysqli_num_rows($userResult) > 0
    ) {

        $userRow =
            mysqli_fetch_assoc(
                $userResult
            );


        /* USERNAME */

        if (
            !empty($userRow['username'])
        ) {

            $username =
                $userRow['username'];

            $_SESSION['username'] =
                $username;
        }


        /* EMAIL */

        if (
            isset(
                $userRow['email']
            )
        ) {

            $email =
                trim(
                    $userRow['email']
                );


            $_SESSION['email'] =
                $email;
        }


        /* USER ID */

        if (
            isset(
                $userRow['user_id']
            ) &&
            $userRow['user_id'] != ""
        ) {

            $userid =
                $userRow['user_id'];

            $_SESSION['userid'] =
                $userid;
        }
    }
}


/* =====================================================
   USER INITIAL
===================================================== */

$userInitial = strtoupper(
    substr(
        trim($username),
        0,
        1
    )
);


if (
    $userInitial == ""
) {

    $userInitial = "U";
}

?>


<!-- =====================================================
     BOOTSTRAP ICONS
===================================================== -->

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>
    /* =====================================================
   SOLEX PREMIUM PROFILE PAGE
===================================================== */

    .solex-profile-page {

        background:
            radial-gradient(circle at 0% 0%,
                rgba(130, 199, 188, .10),
                transparent 28%),
            linear-gradient(180deg,
                #f2f4f4 0%,
                #f8f9f9 45%,
                #ffffff 100%);

        min-height: 80vh;

        padding:
            45px 0 75px;

    }


    /* =====================================================
   CONTAINER
===================================================== */

    .solex-profile-container {

        width: 100%;

        max-width: 1240px;

        margin: 0 auto;

        padding:
            0 15px;

    }


    /* =====================================================
   HERO
===================================================== */

    .solex-profile-hero {

        position: relative;

        overflow: hidden;

        border-radius: 30px;

        background:
            linear-gradient(135deg,
                #0e1215 0%,
                #20272b 48%,
                #111518 100%);

        box-shadow:
            0 25px 60px rgba(0, 0, 0, .15);

        margin-bottom: 23px;

    }


    .solex-profile-hero::before {

        content: "";

        position: absolute;

        width: 460px;

        height: 460px;

        border-radius: 50%;

        right: -210px;

        top: -275px;

        background:
            radial-gradient(circle,
                rgba(130, 199, 188, .18),
                rgba(130, 199, 188, .03) 50%,
                transparent 75%);

    }


    .solex-profile-hero::after {

        content: "";

        position: absolute;

        width: 260px;

        height: 260px;

        border-radius: 50%;

        right: 180px;

        bottom: -220px;

        border:
            1px solid rgba(255, 255, 255, .06);

    }


    .solex-profile-top-line {

        position: absolute;

        left: 0;

        top: 0;

        width: 200px;

        height: 3px;

        background:
            linear-gradient(90deg,
                #82c7bc,
                transparent);

    }


    /* =====================================================
   HERO INNER
===================================================== */

    .solex-profile-hero-inner {

        min-height: 255px;

        padding:
            38px 40px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 30px;

        position: relative;

        z-index: 2;

    }


    /* =====================================================
   USER
===================================================== */

    .solex-user-area {

        display: flex;

        align-items: center;

        gap: 21px;

    }


    /* =====================================================
   AVATAR
===================================================== */

    .solex-avatar-ring {

        width: 98px;

        height: 98px;

        padding: 5px;

        border-radius: 50%;

        background:
            linear-gradient(135deg,
                #82c7bc,
                #d6bd88);

        box-shadow:
            0 12px 32px rgba(0, 0, 0, .32);

        flex-shrink: 0;

    }


    .solex-avatar {

        width: 100%;

        height: 100%;

        border-radius: 50%;

        background:
            linear-gradient(145deg,
                #343a3f,
                #14181a);

        color: #ffffff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 32px;

        font-weight: 900;

    }


    /* =====================================================
   HERO TEXT
===================================================== */

    .solex-profile-overline {

        color: #82c7bc;

        font-size: 10px;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: 2.6px;

        margin-bottom: 7px;

    }


    .solex-profile-hero h1 {

        color: #fff;

        font-size:
            clamp(29px,
                4vw,
                43px);

        line-height: 1.05;

        font-weight: 800;

        letter-spacing: -.9px;

        margin:
            0 0 9px;

    }


    .solex-profile-description {

        color: #bac1c5;

        font-size: 13px;

        line-height: 1.7;

        max-width: 560px;

        margin: 0;

    }


    /* =====================================================
   MEMBER ID
===================================================== */

    .solex-user-id {

        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-top: 12px;

        padding:
            6px 11px;

        border-radius: 50px;

        background:
            rgba(255, 255, 255, .055);

        border:
            1px solid rgba(255, 255, 255, .10);

        color: #abb3b7;

        font-size: 10px;

        font-weight: 700;

    }


    .solex-user-id i {

        color: #82c7bc;

    }


    /* =====================================================
   STATUS
===================================================== */

    .solex-status-card {

        min-width: 205px;

        padding:
            19px 20px;

        border:
            1px solid rgba(255, 255, 255, .11);

        border-radius: 18px;

        background:
            linear-gradient(145deg,
                rgba(255, 255, 255, .07),
                rgba(255, 255, 255, .025));

        backdrop-filter:
            blur(12px);

    }


    .solex-status-label {

        color: #858e93;

        font-size: 9px;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: 1.5px;

        margin-bottom: 8px;

    }


    .solex-status-value {

        display: flex;

        align-items: center;

        gap: 9px;

        color: #ffffff;

        font-size: 14px;

        font-weight: 800;

    }


    .solex-status-dot {

        width: 9px;

        height: 9px;

        border-radius: 50%;

        background: #64dc9c;

        box-shadow:
            0 0 0 4px rgba(100, 220, 156, .12);

    }


    /* =====================================================
   STAT STRIP
===================================================== */

    .solex-stat-strip {

        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        background:
            rgba(255, 255, 255, .06);

    }


    .solex-stat {

        padding:
            16px 21px;

        border-right:
            1px solid rgba(255, 255, 255, .06);

    }


    .solex-stat:last-child {

        border-right: 0;

    }


    .solex-stat-icon {

        color: #82c7bc;

        font-size: 16px;

        margin-bottom: 5px;

    }


    .solex-stat-label {

        color: #858d92;

        font-size: 9px;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: 1px;

    }


    .solex-stat-value {

        color: #ffffff;

        font-size: 13px;

        font-weight: 700;

        margin-top: 2px;

    }


    /* =====================================================
   MAIN GRID
===================================================== */

    .solex-profile-grid {

        display: grid;

        grid-template-columns:
            minmax(0, 1fr) minmax(350px, .88fr);

        gap: 22px;

    }


    /* =====================================================
   MAIN CARD
===================================================== */

    .solex-card {

        background: #ffffff;

        border:
            1px solid #e8ecee;

        border-radius: 22px;

        overflow: hidden;

        box-shadow:
            0 11px 30px rgba(0, 0, 0, .055);

    }


    /* =====================================================
   CARD HEADER
===================================================== */

    .solex-card-header {

        padding:
            20px 24px;

        border-bottom:
            1px solid #edf0f1;

        display: flex;

        align-items: center;

        gap: 12px;

    }


    .solex-card-header-icon {

        width: 42px;

        height: 42px;

        border-radius: 12px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #198754;

        background:
            linear-gradient(145deg,
                #eef8f5,
                #f7fbfa);

        font-size: 17px;

    }


    .solex-card-header h2 {

        color: #20252b;

        font-size: 18px;

        font-weight: 800;

        margin: 0;

    }


    .solex-card-header p {

        color: #9aa0a4;

        font-size: 10px;

        margin:
            3px 0 0;

    }


    /* =====================================================
   PROFILE INFO
===================================================== */

    .solex-info-list {

        padding:
            8px 24px 20px;

    }


    .solex-info-item {

        display: flex;

        align-items: center;

        gap: 15px;

        padding:
            17px 0;

        border-bottom:
            1px solid #f0f2f3;

    }


    .solex-info-item:last-child {

        border-bottom: 0;

    }


    .solex-info-icon {

        width: 48px;

        height: 48px;

        border-radius: 13px;

        background: #f5f7f7;

        color: #198754;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 18px;

        flex-shrink: 0;

        transition: .25s ease;

    }


    .solex-info-item:hover .solex-info-icon {

        background: #edf8f5;

        transform:
            scale(1.04);

    }


    .solex-info-label {

        color: #989fa3;

        font-size: 9px;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: 1px;

        margin-bottom: 4px;

    }


    .solex-info-value {

        color: #24292d;

        font-size: 14px;

        font-weight: 700;

        word-break: break-word;

    }


    /* =====================================================
   ACCOUNT LINKS
===================================================== */

    .solex-account-list {

        padding:
            7px 19px 18px;

    }


    .solex-account-link {

        display: flex;

        align-items: center;

        gap: 12px;

        padding:
            13px 4px;

        color: #30373b;

        text-decoration: none;

        border-bottom:
            1px solid #f0f2f3;

        transition:
            .25s ease;

    }


    .solex-account-link:last-child {

        border-bottom: 0;

    }


    .solex-account-link:hover {

        color: #198754;

        transform:
            translateX(5px);

    }


    .solex-link-icon {

        width: 39px;

        height: 39px;

        border-radius: 11px;

        background: #f5f7f7;

        color: #198754;

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        transition: .25s ease;

    }


    .solex-account-link:hover .solex-link-icon {

        background: #edf8f5;

    }


    .solex-link-content {

        flex: 1;

    }


    .solex-link-title {

        display: block;

        color: inherit;

        font-size: 13px;

        font-weight: 800;

        margin-bottom: 2px;

    }


    .solex-link-subtitle {

        color: #9da4a8;

        font-size: 10px;

    }


    .solex-link-arrow {

        color: #afb5b8;

        font-size: 12px;

        transition: .25s ease;

    }


    .solex-account-link:hover .solex-link-arrow {

        color: #198754;

        transform:
            translateX(4px);

    }


    /* =====================================================
   LOGOUT
===================================================== */

    .solex-logout-link {

        color: #9d3f3f;

    }


    .solex-logout-link .solex-link-icon {

        background: #fff5f5;

        color: #c54040;

    }


    .solex-logout-link:hover {

        color: #b42323;

    }


    /* =====================================================
   SECURITY BOX
===================================================== */

    .solex-security-box {

        display: flex;

        align-items: flex-start;

        gap: 13px;

        margin-top: 22px;

        padding:
            17px 18px;

        border:
            1px solid #dcefeb;

        border-left:
            4px solid #82c7bc;

        border-radius: 15px;

        background:
            linear-gradient(135deg,
                #effaf7,
                #f8fcfb);

    }


    .solex-security-icon {

        width: 36px;

        height: 36px;

        border-radius: 10px;

        background: #e7f6f1;

        color: #198754;

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

    }


    .solex-security-box h4 {

        color: #313836;

        font-size: 12px;

        font-weight: 800;

        margin:
            0 0 4px;

    }


    .solex-security-box p {

        color: #71807b;

        font-size: 11px;

        line-height: 1.7;

        margin: 0;

    }


    .solex-security-box a {

        color: #198754;

        font-weight: 800;

        text-decoration: none;

    }


    .solex-security-box a:hover {

        text-decoration: underline;

    }


    /* =====================================================
   BOTTOM ACTIONS
===================================================== */

    .solex-actions {

        display: flex;

        justify-content: center;

        align-items: center;

        gap: 10px;

        margin-top: 22px;

    }


    .solex-action-btn {

        min-height: 46px;

        border-radius: 12px !important;

        padding:
            11px 19px !important;

        font-size: 12px !important;

        font-weight: 800 !important;

        transition:
            .25s ease;

    }


    .solex-action-dark {

        background: #20252b !important;

        border:
            1px solid #20252b !important;

        color: #fff !important;

    }


    .solex-action-dark:hover {

        background: #000 !important;

        border-color: #000 !important;

        color: #fff !important;

        transform:
            translateY(-2px);

    }


    .solex-action-outline {

        background: #fff !important;

        border:
            1px solid #c8ced0 !important;

        color: #30373b !important;

    }


    .solex-action-outline:hover {

        color: #b42323 !important;

        border-color: #b42323 !important;

        transform:
            translateY(-2px);

    }


    /* =====================================================
   MOBILE
===================================================== */

    @media (max-width: 991px) {

        .solex-profile-grid {

            grid-template-columns: 1fr;

        }


        .solex-status-card {

            min-width: 190px;

        }

    }


    @media (max-width: 575px) {

        .solex-profile-page {

            padding:
                25px 0 45px;

        }


        .solex-profile-container {

            padding:
                0 10px;

        }


        .solex-profile-hero {

            border-radius: 20px;

        }


        .solex-profile-hero-inner {

            padding:
                26px 18px 17px;

            flex-direction: column;

            align-items: stretch;

            min-height: auto;

            gap: 18px;

        }


        .solex-user-area {

            align-items:
                flex-start;

            gap: 13px;

        }


        .solex-avatar-ring {

            width: 68px;

            height: 68px;

            padding: 4px;

        }


        .solex-avatar {

            font-size: 22px;

        }


        .solex-profile-overline {

            font-size: 8px;

            letter-spacing: 1.8px;

        }


        .solex-profile-hero h1 {

            font-size: 25px;

        }


        .solex-profile-description {

            font-size: 11px;

        }


        .solex-status-card {

            min-width: 0;

            width: 100%;

        }


        .solex-stat {

            padding:
                13px 8px;

            text-align: center;

        }


        .solex-stat-icon {

            font-size: 14px;

        }


        .solex-stat-label {

            font-size: 7px;

        }


        .solex-stat-value {

            font-size: 10px;

        }


        .solex-card {

            border-radius: 18px;

        }


        .solex-card-header {

            padding:
                18px 18px;

        }


        .solex-info-list {

            padding:
                6px 18px 17px;

        }


        .solex-account-list {

            padding:
                6px 15px 15px;

        }


        .solex-link-subtitle {

            font-size: 9px;

        }


        .solex-actions {

            flex-direction: column;

        }


        .solex-action-btn {

            width: 100%;

        }

    }
</style>



<!-- =====================================================
     PROFILE PAGE
===================================================== -->

<section
    class="solex-profile-page">


    <div
        class="solex-profile-container">


        <!-- =================================================
             HERO
        ================================================== -->

        <div
            class="solex-profile-hero">


            <div
                class="solex-profile-top-line">
            </div>


            <div
                class="solex-profile-hero-inner">


                <!-- =========================================
                     USER
                ========================================== -->

                <div
                    class="solex-user-area">


                    <div
                        class="solex-avatar-ring">


                        <div
                            class="solex-avatar">


                            <?php

                            echo htmlspecialchars(
                                $userInitial
                            );

                            ?>


                        </div>


                    </div>



                    <div>


                        <div
                            class="solex-profile-overline">


                            SoleX Member


                        </div>


                        <h1>


                            <?php

                            echo htmlspecialchars(
                                $username
                            );

                            ?>


                        </h1>


                        <p
                            class="solex-profile-description">


                            Your personal SoleX space.
                            Manage your account, orders,
                            cart and shopping journey.


                        </p>



                        <?php if (
                            $userid != ""
                        ) { ?>


                            <div
                                class="solex-user-id">


                                <i
                                    class="bi bi-person-badge-fill">
                                </i>


                                Member ID #<?php

                                            echo htmlspecialchars(
                                                $userid
                                            );

                                            ?>


                            </div>


                        <?php } ?>


                    </div>


                </div>



                <!-- =========================================
                     STATUS
                ========================================== -->

                <div
                    class="solex-status-card">


                    <div
                        class="solex-status-label">


                        Account Status


                    </div>


                    <div
                        class="solex-status-value">


                        <span
                            class="solex-status-dot">
                        </span>


                        Active Member


                    </div>


                </div>


            </div>



            <!-- =============================================
                 QUICK STATS
            ============================================== -->

            <div
                class="solex-stat-strip">


                <!-- ORDERS -->

                <div
                    class="solex-stat">


                    <div
                        class="solex-stat-icon">


                        <i
                            class="bi bi-bag-check-fill">
                        </i>


                    </div>


                    <div
                        class="solex-stat-label">

                        Orders

                    </div>


                    <div
                        class="solex-stat-value">

                        My Orders

                    </div>


                </div>



                <!-- CART -->

                <div
                    class="solex-stat">


                    <div
                        class="solex-stat-icon">


                        <i
                            class="bi bi-cart-fill">
                        </i>


                    </div>


                    <div
                        class="solex-stat-label">

                        Shopping

                    </div>


                    <div
                        class="solex-stat-value">

                        My Cart

                    </div>


                </div>



                <!-- SUPPORT -->

                <div
                    class="solex-stat">


                    <div
                        class="solex-stat-icon">


                        <i
                            class="bi bi-headset">
                        </i>


                    </div>


                    <div
                        class="solex-stat-label">

                        Support

                    </div>


                    <div
                        class="solex-stat-value">

                        Available

                    </div>


                </div>


            </div>


        </div>



        <!-- =================================================
             MAIN GRID
        ================================================== -->

        <div
            class="solex-profile-grid">


            <!-- =================================================
                 PROFILE INFORMATION
            ================================================== -->

            <div
                class="solex-card">


                <div
                    class="solex-card-header">


                    <div
                        class="solex-card-header-icon">


                        <i
                            class="bi bi-person-vcard-fill">
                        </i>


                    </div>


                    <div>


                        <h2>

                            Profile Information

                        </h2>


                        <p>

                            Your registered account details

                        </p>


                    </div>


                </div>



                <div
                    class="solex-info-list">


                    <!-- USERNAME -->

                    <div
                        class="solex-info-item">


                        <div
                            class="solex-info-icon">


                            <i
                                class="bi bi-person-fill">
                            </i>


                        </div>


                        <div>


                            <div
                                class="solex-info-label">

                                Username

                            </div>


                            <div
                                class="solex-info-value">


                                <?php

                                echo htmlspecialchars(
                                    $username
                                );

                                ?>


                            </div>


                        </div>


                    </div>



                    <!-- EMAIL -->

                    <div
                        class="solex-info-item">


                        <div
                            class="solex-info-icon">


                            <i
                                class="bi bi-envelope-fill">
                            </i>


                        </div>


                        <div>


                            <div
                                class="solex-info-label">

                                Email Address

                            </div>


                            <div
                                class="solex-info-value">


                                <?php

                                if (
                                    $email != ""
                                ) {

                                    echo htmlspecialchars(
                                        $email
                                    );
                                } else {

                                    echo "Email not available";
                                }

                                ?>


                            </div>


                        </div>


                    </div>



                    <!-- USER ID -->

                    <?php if (
                        $userid != ""
                    ) { ?>


                        <div
                            class="solex-info-item">


                            <div
                                class="solex-info-icon">


                                <i
                                    class="bi bi-hash">
                                </i>


                            </div>


                            <div>


                                <div
                                    class="solex-info-label">

                                    User ID

                                </div>


                                <div
                                    class="solex-info-value">


                                    #<?php

                                        echo htmlspecialchars(
                                            $userid
                                        );

                                        ?>


                                </div>


                            </div>


                        </div>


                    <?php } ?>



                    <!-- ACCOUNT -->

                    <div
                        class="solex-info-item">


                        <div
                            class="solex-info-icon">


                            <i
                                class="bi bi-shield-check">
                            </i>


                        </div>


                        <div>


                            <div
                                class="solex-info-label">

                                Account Status

                            </div>


                            <div
                                class="solex-info-value text-success">


                                Active SoleX Member


                            </div>


                        </div>


                    </div>


                </div>


            </div>



            <!-- =================================================
                 MY ACCOUNT
            ================================================== -->

            <div
                class="solex-card">


                <div
                    class="solex-card-header">


                    <div
                        class="solex-card-header-icon">


                        <i
                            class="bi bi-grid-1x2-fill">
                        </i>


                    </div>


                    <div>


                        <h2>

                            My Account

                        </h2>


                        <p>

                            Quick access to your SoleX activity

                        </p>


                    </div>


                </div>



                <div
                    class="solex-account-list">


                    <!-- MY ORDERS -->

                    <a
                        href="my_orders1.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-bag-check-fill">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                My Orders

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Track purchases and orders

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- MY CART -->

                    <a
                        href="cart1.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-cart-fill">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                My Cart

                            </span>


                            <span
                                class="solex-link-subtitle">

                                View your selected products

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- CATEGORIES -->

                    <a
                        href="category1.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-grid-3x3-gap-fill">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Browse Categories

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Explore footwear styles

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- PRODUCTS -->

                    <a
                        href="product1.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-box-seam-fill">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Explore Products

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Discover the latest SoleX collection

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- BRANDS -->

                    <a
                        href="brand1.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-award-fill">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Shop By Brand

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Explore trusted brands

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- RETURNS -->

                    <a
                        href="return_exchange.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-arrow-repeat">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Returns & Exchange

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Get help with returns

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- CONTACT -->

                    <a
                        href="contact.php"
                        class="solex-account-link">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-headset">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Customer Support

                            </span>


                            <span
                                class="solex-link-subtitle">

                                We're here to help

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>



                    <!-- LOGOUT -->

                    <a
                        href="logout.php"
                        class="
                            solex-account-link
                            solex-logout-link
                        ">


                        <div
                            class="solex-link-icon">


                            <i
                                class="bi bi-box-arrow-right">
                            </i>


                        </div>


                        <div
                            class="solex-link-content">


                            <span
                                class="solex-link-title">

                                Logout

                            </span>


                            <span
                                class="solex-link-subtitle">

                                Sign out from your account

                            </span>


                        </div>


                        <i
                            class="
                                bi
                                bi-chevron-right
                                solex-link-arrow
                            ">
                        </i>


                    </a>


                </div>


            </div>


        </div>



        <!-- =================================================
             SECURITY NOTE
        ================================================== -->

        <div
            class="solex-security-box">


            <div
                class="solex-security-icon">


                <i
                    class="bi bi-shield-lock-fill">
                </i>


            </div>


            <div>


                <h4>

                    Account Privacy & Security

                </h4>


                <p>


                    Your profile details are securely
                    displayed from your current login
                    account.


                    <a
                        href="contact.php">


                        Contact Support
                        <i
                            class="bi bi-arrow-right ms-1">
                        </i>


                    </a>


                    for account-related assistance.


                </p>


            </div>


        </div>



        <!-- =================================================
             ACTION BUTTONS
        ================================================== -->

        <div
            class="solex-actions">


            <a
                href="home.php"
                class="
                    btn
                    solex-action-btn
                    solex-action-dark
                ">


                <i
                    class="bi bi-house-door-fill me-2">
                </i>


                Back to Home


            </a>



            <a
                href="logout.php"
                class="
                    btn
                    solex-action-btn
                    solex-action-outline
                ">


                <i
                    class="bi bi-box-arrow-right me-2">
                </i>


                Logout


            </a>


        </div>


    </div>


</section>



<?php

include("footer.php");

?>