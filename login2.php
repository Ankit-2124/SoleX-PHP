<?php

session_start();

include "connect1.php";


/* =====================================================
   LOGIN PROCESS
   HTML OUTPUT SE PEHLE
===================================================== */

$error = "";


if (isset($_POST['btnsubmit'])) {

    $email = isset($_POST['txtemail'])
        ? trim($_POST['txtemail'])
        : "";

    $password = isset($_POST['txtpassword'])
        ? trim($_POST['txtpassword'])
        : "";


    /* =================================================
       VALIDATION
    ================================================== */

    if ($email == "") {

        $error = "Please Enter Email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please Enter a Valid Email";
    } elseif ($password == "") {

        $error = "Please Enter Password";
    } else {


        /* =============================================
           ADMIN LOGIN (Default admin@gmail.com)
        ============================================== */

        if (
            $email === "admin@gmail.com" &&
            $password === "admin123"
        ) {
            $check_admin = mysqli_query($con, "SELECT * FROM tbl_user WHERE email = 'admin@gmail.com' LIMIT 1");
            if ($check_admin && mysqli_num_rows($check_admin) > 0) {
                $admin_row = mysqli_fetch_assoc($check_admin);
            } else {
                mysqli_query($con, "INSERT INTO tbl_user (username, password, email, mobileno, address, role) VALUES ('Admin', 'admin123', 'admin@gmail.com', '', '', 'admin')");
                $new_id = mysqli_insert_id($con);
                $check_admin = mysqli_query($con, "SELECT * FROM tbl_user WHERE user_id = '$new_id' LIMIT 1");
                $admin_row = mysqli_fetch_assoc($check_admin);
            }

            $_SESSION['isadmin'] = true;
            $_SESSION['isloggedin'] = true;
            $_SESSION['user_id'] = $admin_row['user_id'];
            $_SESSION['userid'] = $admin_row['user_id'];
            $_SESSION['username'] = $admin_row['username'];
            $_SESSION['email'] = $admin_row['email'];
            $_SESSION['role'] = 'admin';

            header("Location: admin_home.php");
            exit();
        }


        /* =============================================
           USER / ROLE LOGIN
        ============================================== */

        $safeEmail =
            mysqli_real_escape_string(
                $con,
                $email
            );


        $safePassword =
            mysqli_real_escape_string(
                $con,
                $password
            );


        $query = "
            SELECT
                user_id,
                username,
                email,
                role
            FROM tbl_user
            WHERE email = '$safeEmail'
            AND password = '$safePassword'
            LIMIT 1
        ";


        $result =
            mysqli_query(
                $con,
                $query
            );


        /* =============================================
           DATABASE ERROR
        ============================================== */

        if (!$result) {

            $error =
                "Database Error: " .
                mysqli_error($con);
        } else {


            if (
                mysqli_num_rows($result) > 0
            ) {


                $row =
                    mysqli_fetch_assoc(
                        $result
                    );


                /* =====================================
                   SET SESSION
                ====================================== */

                $_SESSION['isloggedin'] =
                    true;


                $_SESSION['user_id'] =
                    $row['user_id'];


                /*
                 * Your project uses userid
                 */

                $_SESSION['userid'] =
                    $row['user_id'];


                $_SESSION['username'] =
                    $row['username'];


                /*
                 * Important:
                 * Email profile ke liye
                 */

                $_SESSION['email'] =
                    $row['email'];

                $_SESSION['role'] =
                    isset($row['role']) ? $row['role'] : 'user';


                /* =====================================
                   REDIRECT BASED ON ROLE
                ====================================== */

                if (isset($row['role']) && strtolower(trim($row['role'])) === 'admin') {
                    $_SESSION['isadmin'] = true;
                    header("Location: admin_home.php");
                    exit();
                } else {
                    $_SESSION['isadmin'] = false;
                    header("Location: home.php");
                    exit();
                }
            } else {

                $error =
                    "Invalid Email or Password";
            }
        }
    }
}

?>


<!doctype html>

<html
    lang="en"
    data-bs-theme="dark">


<head>


    <!-- =================================================
         META
    ================================================== -->

    <meta
        charset="UTF-8">


    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">


    <title>
        SoleX | Login
    </title>



    <!-- =================================================
         BOOTSTRAP
    ================================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">



    <!-- =================================================
         BOOTSTRAP ICONS
    ================================================== -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



    <!-- =================================================
         FONT AWESOME
    ================================================== -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">



    <!-- =================================================
         YOUR LOGIN CSS
    ================================================== -->

    <link
        rel="stylesheet"
        href="logintry.css?v=4">


</head>


<body>


    <!-- =====================================================
     MAIN LOGIN
===================================================== -->

    <div
        class="
        login-page
        container-fluid
        p-0
    ">


        <div
            class="
            row
            g-0
            min-vh-100
        ">


            <!-- =================================================
             LEFT PANEL
        ================================================== -->

            <div
                class="
                col-lg-7
                left-panel
            ">


                <div
                    class="overlay">


                    <!-- =========================================
                     LOGO
                ========================================== -->

                    <div
                        class="logo">

                        <h1>

                            Sole<span>X</span>

                        </h1>

                    </div>



                    <!-- =========================================
                     LEFT CONTENT
                ========================================== -->

                    <div
                        class="left-content">


                        <h2>

                            Step Into
                            <br>
                            Confidence.

                        </h2>


                        <h3>

                            Discover
                            <span>

                                SoleX

                            </span>

                        </h3>


                        <p>

                            Explore stylish, comfortable and
                            premium footwear designed for every
                            step of your journey.

                        </p>


                        <p>

                            Your next favourite pair is
                            waiting for you.

                        </p>



                        <!-- =====================================
                         FEATURES
                    ====================================== -->

                        <div
                            class="left-features">


                            <div
                                class="left-feature">

                                <i
                                    class="fa-regular fa-circle-check"></i>

                                Trusted Quality

                            </div>


                            <div
                                class="left-feature">

                                <i
                                    class="fa-solid fa-sparkles"></i>

                                Premium Collection

                            </div>


                            <div
                                class="left-feature">

                                <i
                                    class="fa-solid fa-arrows-rotate"></i>

                                Easy Exchange

                            </div>


                        </div>


                    </div>



                    <!-- =========================================
                     LEFT BOTTOM
                ========================================== -->

                    <div
                        class="left-bottom">


                        <!-- SOCIAL -->

                        <div
                            class="social-icon">


                            <a
                                href="#"
                                aria-label="Instagram">

                                <i
                                    class="
                                    fa-brands
                                    fa-instagram
                                "></i>

                            </a>


                            <a
                                href="#"
                                aria-label="Facebook">

                                <i
                                    class="
                                    fa-brands
                                    fa-facebook-f
                                "></i>

                            </a>


                            <a
                                href="#"
                                aria-label="WhatsApp">

                                <i
                                    class="
                                    fa-brands
                                    fa-whatsapp
                                "></i>

                            </a>


                            <a
                                href="#"
                                aria-label="YouTube">

                                <i
                                    class="
                                    fa-brands
                                    fa-youtube
                                "></i>

                            </a>


                        </div>



                        <div
                            class="left-bottom-text">

                            <strong>
                                SOLEX
                            </strong>

                            Step Into Your Style

                        </div>


                    </div>


                </div>


            </div>



            <!-- =================================================
             RIGHT PANEL
        ================================================== -->

            <div
                class="
                col-lg-5
                right-panel
            ">


                <!-- =================================================
                 LOGIN BOX
            ================================================== -->

                <div
                    class="login-box">


                    <!-- =========================================
                     LOGIN ICON
                ========================================== -->

                    <div
                        class="login-top-icon">

                        <i
                            class="fa-solid fa-user"></i>

                    </div>



                    <!-- =========================================
                     TITLE
                ========================================== -->

                    <h1>

                        Welcome Back

                    </h1>


                    <h5>

                        Login to your SoleX account and
                        continue shopping.

                    </h5>



                    <!-- =========================================
                     ERROR
                ========================================== -->

                    <?php

                    if (
                        $error != ""
                    ) {

                    ?>

                        <div
                            class="
                            alert
                            alert-danger
                            login-alert
                            d-flex
                            align-items-center
                            gap-2
                        ">

                            <i
                                class="
                                fa-solid
                                fa-circle-exclamation
                            "></i>


                            <span>

                                <?php

                                echo htmlspecialchars(
                                    $error
                                );

                                ?>

                            </span>


                        </div>

                    <?php

                    }

                    ?>



                    <!-- =========================================
                     FORM
                ========================================== -->

                    <form
                        action=""
                        method="post"
                        autocomplete="on">


                        <!-- EMAIL -->

                        <label
                            for="txtemail"
                            class="login-label">

                            Email Address

                        </label>


                        <div
                            class="input-group">

                            <span
                                class="input-group-text">

                                <i
                                    class="
                                    fa-solid
                                    fa-at
                                "></i>

                            </span>


                            <input
                                type="email"
                                name="txtemail"
                                id="txtemail"
                                class="form-control"
                                placeholder="Enter your email"
                                autocomplete="email"
                                value="<?php

                                        echo isset(
                                            $_POST['txtemail']
                                        )
                                            ? htmlspecialchars(
                                                $_POST['txtemail']
                                            )
                                            : "";

                                        ?>"
                                required>

                        </div>



                        <!-- PASSWORD -->

                        <label
                            for="txtpassword"
                            class="login-label">

                            Password

                        </label>


                        <div
                            class="input-group">

                            <span
                                class="input-group-text">

                                <i
                                    class="
                                    fa-solid
                                    fa-lock
                                "></i>

                            </span>


                            <input
                                type="password"
                                name="txtpassword"
                                id="txtpassword"
                                class="form-control"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required>


                            <button
                                type="button"
                                class="password-toggle"
                                id="passwordToggle"
                                aria-label="Show password">

                                <i
                                    class="fa-solid fa-eye"
                                    id="passwordIcon"></i>

                            </button>


                        </div>



                        <!-- OPTIONS -->

                        <div
                            class="login-extra">


                            <div
                                class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="rememberMe">


                                <label
                                    class="form-check-label"
                                    for="rememberMe">

                                    Remember me

                                </label>

                            </div>


                            <a
                                href="#"
                                class="forgot-password"
                                onclick="
                                alert(
                                    'Please contact SoleX support for password assistance.'
                                );
                                return false;
                            ">

                                Forgot Password?

                            </a>


                        </div>



                        <!-- LOGIN -->

                        <button
                            type="submit"
                            name="btnsubmit"
                            class="btn btn-login">

                            <i
                                class="
                                fa-solid
                                fa-right-to-bracket
                                me-2
                            "></i>


                            Login to SoleX


                        </button>


                    </form>



                    <!-- REGISTER -->

                    <div
                        class="register-text">

                        Don't have an account?


                        <a
                            href="registaion.php">

                            Create Account

                        </a>


                    </div>



                    <!-- DIVIDER -->

                    <div
                        class="login-divider">

                        <span></span>


                        <small>

                            Connect With Us

                        </small>


                        <span></span>

                    </div>



                    <!-- SOCIAL -->

                    <div
                        class="social">


                        <a
                            href="#"
                            aria-label="Instagram">

                            <i
                                class="
                                fa-brands
                                fa-instagram
                            "></i>

                        </a>


                        <a
                            href="#"
                            aria-label="WhatsApp">

                            <i
                                class="
                                fa-brands
                                fa-whatsapp
                            "></i>

                        </a>


                        <a
                            href="#"
                            aria-label="YouTube">

                            <i
                                class="
                                fa-brands
                                fa-youtube
                            "></i>

                        </a>


                    </div>



                    <!-- FOOTER -->

                    <div
                        class="login-footer-text">

                        SoleX • Step Into Style

                    </div>


                </div>


            </div>


        </div>


    </div>



    <!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


    <!-- =====================================================
     SWEETALERT
===================================================== -->

    <script
        src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script>
        /* =====================================================
   PASSWORD SHOW / HIDE
===================================================== */

        document.addEventListener(
            "DOMContentLoaded",
            function() {


                const password =
                    document.getElementById(
                        "txtpassword"
                    );


                const toggle =
                    document.getElementById(
                        "passwordToggle"
                    );


                const icon =
                    document.getElementById(
                        "passwordIcon"
                    );


                if (
                    password &&
                    toggle &&
                    icon
                ) {


                    toggle.addEventListener(
                        "click",
                        function() {


                            if (
                                password.type ===
                                "password"
                            ) {


                                password.type =
                                    "text";


                                icon.classList.remove(
                                    "fa-eye"
                                );


                                icon.classList.add(
                                    "fa-eye-slash"
                                );


                                toggle.setAttribute(
                                    "aria-label",
                                    "Hide password"
                                );


                            } else {


                                password.type =
                                    "password";


                                icon.classList.remove(
                                    "fa-eye-slash"
                                );


                                icon.classList.add(
                                    "fa-eye"
                                );


                                toggle.setAttribute(
                                    "aria-label",
                                    "Show password"
                                );

                            }

                        }
                    );

                }

            }
        );
    </script>


</body>

</html>