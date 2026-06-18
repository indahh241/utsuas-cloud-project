<?php

include '../config/database.php';

$message = "";

if(isset($_POST['reset'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password_baru = mysqli_real_escape_string($conn,$_POST['password']);

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($cek) > 0){

        mysqli_query(
            $conn,
            "UPDATE users
            SET password='$password_baru'
            WHERE email='$email'"
        );

        $message = "
        <div style='
        background:#dcfce7;
        color:#15803d;
        padding:14px;
        border-radius:14px;
        margin-bottom:20px;
        text-align:center;
        font-weight:600;'>
            Password updated successfully.
            You can now login using your new password.
        </div>";
    }
    else{

        $message = "
        <div style='
        background:#fee2e2;
        color:#b91c1c;
        padding:14px;
        border-radius:14px;
        margin-bottom:20px;
        text-align:center;
        font-weight:600;'>
            Email address not found.
            Please enter a registered email.
        </div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Smart Room Booking</title>

    <!-- GLOBAL CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- =========================================
     FORGOT PASSWORD PAGE
========================================= -->

<div class="auth-wrapper">

    <!-- =========================================
         LEFT SIDE
    ========================================== -->

    <div class="auth-left">

        <div class="overlay"></div>

        <div class="auth-content">

            <div class="auth-logo">

                <div class="logo-icon">
                    <i class="fa-solid fa-building-columns"></i>
                </div>

                <div>

                    <h2>Smart Room Booking</h2>

                    <p>
                        Room Booking System
                    </p>

                </div>

            </div>

            <div class="auth-text">

                <h1>
                    Forgot your password?
                    <br>
                    Reset it easily.
                </h1>

                <p>
                    Enter your registered email address
                    and create a new password.
                    Your password will be updated instantly
                    and you can sign in again using your
                    new credentials.
                </p>

            </div>

        </div>

    </div>

    <!-- =========================================
         RIGHT SIDE
    ========================================== -->

    <div class="auth-right">

        <div class="auth-card">

            <div class="auth-top">

                <div class="auth-icon">

                    <i class="fa-solid fa-key"></i>

                </div>

                <h2>Forgot Password</h2>

                <p>
                    Reset your Smart Room Booking account password
                </p>

            </div>

            <?php echo $message; ?>

            <div style="
            background:#eff6ff;
            border:1px solid #bfdbfe;
            color:#1e3a8a;
            padding:15px;
            border-radius:14px;
            margin-bottom:20px;
            font-size:14px;
            line-height:1.7;">

                <strong>Instructions</strong><br>

                Enter the email associated with your account
                and create a new password.
                If the email exists in our system,
                your password will be updated immediately.

            </div>

            <form method="POST">

                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email Address</label>

                    <div class="input-group">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your registered email"
                        required>

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="form-group">

                    <label>New Password</label>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your new password"
                        required>

                    </div>

                </div>

                <!-- BUTTON -->

                <button
                type="submit"
                name="reset"
                class="btn btn-primary auth-btn">

                    <i class="fa-solid fa-rotate-right"></i>
                    Reset Password

                </button>

            </form>

            <div class="auth-footer">

                Remember your password?

                <a href="login.php">

                    Login Here

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>