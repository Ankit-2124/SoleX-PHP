<?php

include 'connect1.php';

$error = "";

if (isset($_POST['btnsubmit'])) {

    $username = $_POST['txtusername'];
    $email = $_POST['txtemail'];
    $password = $_POST['txtpassword'];
    $confirmpassword = $_POST['txtcpassword'];
    $mobileno = $_POST['txtmobno'];
    $address = $_POST['txtaddress'];

    if (empty(trim($username))) {
        $error .= "Username required\n";
    }

    if (empty(trim($email))) {
        $error .= "Please Enter Email\n";
    }

    if (empty(trim($password))) {
        $error .= "Please Enter Password\n";
    }

    if (empty(trim($confirmpassword))) {
        $error .= "Please Enter Confirm Password\n";
    }

    if (empty(trim($mobileno))) {
        $error .= "Please Enter Mobile No\n";
    }

    if (empty(trim($address))) {
        $error .= "Please Enter Address\n";
    }

    if (
        $password != "" &&
        $confirmpassword != "" &&
        strcmp($password, $confirmpassword) != 0
    ) {
        $error .= "Please Enter Password and Confirm Password correctly\n";
    }

    if (
        $mobileno != "" &&
        strlen($mobileno) != 10
    ) {
        $error .= "Mobile No must be 10 Digit\n";
    }

    if (
        $email != "" &&
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $error .= "Please Enter Valid Email\n";
    }

    if (empty($error)) {

        $safeUsername = mysqli_real_escape_string(
            $con,
            $username
        );

        $safeEmail = mysqli_real_escape_string(
            $con,
            $email
        );

        $safePassword = mysqli_real_escape_string(
            $con,
            $password
        );

        $safeMobile = mysqli_real_escape_string(
            $con,
            $mobileno
        );

        $safeAddress = mysqli_real_escape_string(
            $con,
            $address
        );

        $query = "
            INSERT INTO `tbl_user`
            (
                `user_id`,
                `username`,
                `password`,
                `email`,
                `mobileno`,
                `address`
            )
            VALUES
            (
                NULL,
                '$safeUsername',
                '$safePassword',
                '$safeEmail',
                '$safeMobile',
                '$safeAddress'
            )
        ";

        $res = mysqli_query(
            $con,
            $query
        );

        if ($res) {

            header(
                "Location: login2.php"
            );

            exit();
        } else {

            $error = "Something Went Wrong";
        }
    }
}

?>

<!doctype html>

<html lang="en" data-bs-theme="dark">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        SoleX | Registration
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <link
        rel="stylesheet"
        href="regtry.css?v=4">

</head>

<body>

    <div class="register-page container-fluid p-0">

        <div class="row g-0 min-vh-100">

            <!-- LEFT PANEL -->

            <div class="col-lg-7 left-panel">

                <div class="overlay">

                    <!-- LOGO -->

                    <div class="logo">

                        <h1>
                            Sole<span>X</span>
                        </h1>

                    </div>

                    <!-- CONTENT -->

                    <div class="left-content">

                        <h2>
                            Create Your
                            <br>
                            Account.
                        </h2>

                        <h3>
                            Join
                            <span>SoleX</span>
                        </h3>

                        <p>
                            Create your account and discover
                            stylish, comfortable and premium
                            footwear designed for every step
                            of your journey.
                        </p>

                        <p>
                            Your next favourite pair is waiting
                            for you.
                        </p>

                        <!-- FEATURES -->

                        <div class="left-features">

                            <div class="left-feature">

                                <i class="fa-solid fa-user-check"></i>

                                Easy Account Setup

                            </div>

                            <div class="left-feature">

                                <i class="fa-solid fa-bag-shopping"></i>

                                Track Your Orders

                            </div>

                            <div class="left-feature">

                                <i class="fa-solid fa-star"></i>

                                Premium Collection

                            </div>

                        </div>

                    </div>

                    <!-- LEFT BOTTOM -->

                    <div class="left-bottom">

                        <div class="social-icon">

                            <a
                                href="#"
                                aria-label="Instagram">
                                <i class="fa-brands fa-instagram"></i>
                            </a>

                            <a
                                href="#"
                                aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>

                            <a
                                href="#"
                                aria-label="WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>

                            <a
                                href="#"
                                aria-label="YouTube">
                                <i class="fa-brands fa-youtube"></i>
                            </a>

                        </div>

                        <div class="left-bottom-text">

                            <strong>SOLEX</strong>

                            Step Into Your Style

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT PANEL -->

            <div class="col-lg-5 right-panel">

                <div class="register-box">

                    <!-- ICON -->

                    <div class="register-top-icon">

                        <i class="fa-solid fa-user-plus"></i>

                    </div>

                    <!-- TITLE -->

                    <h1>
                        Create Account
                    </h1>

                    <h5>
                        Register now and start your
                        SoleX journey.
                    </h5>

                    <!-- ERROR -->

                    <?php if ($error != "") { ?>

                        <div class="alert alert-danger register-alert d-flex align-items-start gap-2">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            <span style="white-space: pre-line;">
                                <?php
                                echo htmlspecialchars($error);
                                ?>
                            </span>

                        </div>

                    <?php } ?>

                    <!-- FORM -->

                    <form
                        action=""
                        method="post"
                        autocomplete="on">

                        <!-- USERNAME -->

                        <label
                            for="txtusername"
                            class="register-label">
                            Username
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="fa-solid fa-user"></i>

                            </span>

                            <input
                                type="text"
                                name="txtusername"
                                id="txtusername"
                                class="form-control"
                                placeholder="Enter your username"
                                autocomplete="username"
                                value="<?php
                                        echo isset($_POST['txtusername'])
                                            ? htmlspecialchars($_POST['txtusername'])
                                            : "";
                                        ?>">

                        </div>

                        <!-- EMAIL -->

                        <label
                            for="txtemail"
                            class="register-label">
                            Email Address
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="fa-solid fa-at"></i>

                            </span>

                            <input
                                type="email"
                                name="txtemail"
                                id="txtemail"
                                class="form-control"
                                placeholder="Enter your email"
                                autocomplete="email"
                                value="<?php
                                        echo isset($_POST['txtemail'])
                                            ? htmlspecialchars($_POST['txtemail'])
                                            : "";
                                        ?>">

                        </div>

                        <!-- PASSWORD -->

                        <label
                            for="txtpassword"
                            class="register-label">
                            Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="fa-solid fa-lock"></i>

                            </span>

                            <input
                                type="password"
                                name="txtpassword"
                                id="txtpassword"
                                class="form-control"
                                placeholder="Enter your password"
                                autocomplete="new-password">

                            <button
                                type="button"
                                class="register-password-toggle"
                                onclick="togglePassword('txtpassword','passwordIcon')"
                                aria-label="Show password">

                                <i
                                    class="fa-solid fa-eye"
                                    id="passwordIcon"></i>

                            </button>

                        </div>

                        <!-- CONFIRM PASSWORD -->

                        <label
                            for="txtcpassword"
                            class="register-label">
                            Confirm Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="fa-solid fa-lock"></i>

                            </span>

                            <input
                                type="password"
                                name="txtcpassword"
                                id="txtcpassword"
                                class="form-control"
                                placeholder="Enter confirm password"
                                autocomplete="new-password">

                            <button
                                type="button"
                                class="register-password-toggle"
                                onclick="togglePassword('txtcpassword','confirmPasswordIcon')"
                                aria-label="Show password">

                                <i
                                    class="fa-solid fa-eye"
                                    id="confirmPasswordIcon"></i>

                            </button>

                        </div>

                        <!-- MOBILE -->

                        <label
                            for="txtmobno"
                            class="register-label">
                            Mobile Number
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="fa-solid fa-phone"></i>

                            </span>

                            <input
                                type="text"
                                name="txtmobno"
                                id="txtmobno"
                                class="form-control"
                                placeholder="Enter your mobile number"
                                maxlength="10"
                                inputmode="numeric"
                                value="<?php
                                        echo isset($_POST['txtmobno'])
                                            ? htmlspecialchars($_POST['txtmobno'])
                                            : "";
                                        ?>">

                        </div>

                        <!-- ADDRESS -->

                        <label
                            for="txtaddress"
                            class="register-label">
                            Address
                        </label>

                        <div class="input-group">

                            <span class="input-group-text address-icon">

                                <i class="fa-regular fa-address-book"></i>

                            </span>

                            <textarea
                                name="txtaddress"
                                id="txtaddress"
                                class="form-control register-address"
                                placeholder="Enter your address"><?php
                                                                    echo isset($_POST['txtaddress'])
                                                                        ? htmlspecialchars($_POST['txtaddress'])
                                                                        : "";
                                                                    ?></textarea>

                        </div>

                        <!-- BUTTON -->

                        <button
                            type="submit"
                            name="btnsubmit"
                            class="btn btn-register">

                            <i class="fa-solid fa-user-plus me-2"></i>

                            Create Account

                        </button>

                    </form>

                    <!-- LOGIN -->

                    <div class="register-text">

                        Already have an account?

                        <a href="login2.php">
                            Login Here
                        </a>

                    </div>

                    <!-- DIVIDER -->

                    <div class="register-divider">

                        <span></span>

                        <small>
                            Connect With Us
                        </small>

                        <span></span>

                    </div>

                    <!-- RIGHT SOCIAL -->

                    <div class="right-social">

                        <a
                            href="#"
                            aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a
                            href="#"
                            aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>

                        <a
                            href="#"
                            aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>

                    </div>

                    <!-- FOOTER -->

                    <div class="register-footer-text">
                        SoleX • Step Into Style
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(inputId, iconId) {

            const input = document.getElementById(inputId);

            const icon = document.getElementById(iconId);

            if (!input || !icon) {
                return;
            }

            if (input.type === "password") {

                input.type = "text";

                icon.classList.remove("fa-eye");

                icon.classList.add("fa-eye-slash");

            } else {

                input.type = "password";

                icon.classList.remove("fa-eye-slash");

                icon.classList.add("fa-eye");

            }
        }
    </script>

</body>

</html>