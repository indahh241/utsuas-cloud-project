<?php

session_start();
include '../config/database.php';

$error = "";
$success = "";

if(isset($_POST['register'])){

    $nama             = trim($_POST['nama']);
    $email            = trim($_POST['email']);
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if(
        empty($nama) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ){

        $error = "Please fill in all fields.";

    }elseif($password != $confirm_password){

        $error = "Password confirmation does not match.";

    }else{

        $nama  = mysqli_real_escape_string($conn, $nama);
        $email = mysqli_real_escape_string($conn, $email);

        $check = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE email='$email'"
        );

        if(mysqli_num_rows($check) > 0){

            $error = "Email already registered.";

        }else{

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            mysqli_query(
                $conn,
                "INSERT INTO users(
                    nama,
                    email,
                    password,
                    role
                )
                VALUES(
                    '$nama',
                    '$email',
                    '$hashed_password',
                    'user'
                )"
            );

            $success = "Registration successful. Redirecting to login...";

            header("Refresh:2; url=login.php");
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Smart Room Booking</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="auth-wrapper">

    <!-- LEFT SIDE -->
    <div class="auth-left">

        <div class="overlay"></div>

        <div class="auth-content">

            <div class="auth-logo">

                <div class="logo-icon">
                    <i class="fa-solid fa-building-columns"></i>
                </div>

                <div>
                    <h2>Smart Room Booking</h2>
                    <p>Room Booking System</p>
                </div>

            </div>

            <div class="auth-text">

                <h1>
                    Create account.
                    <br>
                    Start booking smarter.
                </h1>

                <p>
                    Join Smart Room Booking and enjoy
                    a modern platform for managing
                    campus room reservations with ease.
                </p>

            </div>

        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="auth-right">

        <div class="auth-card">

            <div class="auth-top">

                <div class="auth-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>

                <h2>Create Account</h2>

                <p>
                    Register your Smart Room Booking account
                </p>

            </div>

            <?php if(!empty($error)){ ?>
                <div style="
                background:#fee2e2;
                color:#b91c1c;
                padding:14px;
                border-radius:12px;
                margin-bottom:20px;
                text-align:center;">
                    <?= $error ?>
                </div>
            <?php } ?>

            <?php if(!empty($success)){ ?>
                <div style="
                background:#dcfce7;
                color:#166534;
                padding:14px;
                border-radius:12px;
                margin-bottom:20px;
                text-align:center;">
                    <?= $success ?>
                </div>
            <?php } ?>

            <form method="POST">

                <!-- FULL NAME -->
                <div class="form-group">

                    <label>Full Name</label>

                    <div class="input-group">

                        <i class="fa-regular fa-user"></i>

                        <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Enter your full name"
                        required>

                    </div>

                </div>

                <!-- EMAIL -->
                <div class="form-group">

                    <label>Email</label>

                    <div class="input-group">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label>Password</label>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Create password"
                        required>

                    </div>

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">

                    <label>Confirm Password</label>

                    <div class="input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Confirm your password"
                        required>

                    </div>

                </div>

                <div class="auth-options">

                    <label class="remember-me">

                        <input type="checkbox" required>

                        I agree to the terms & conditions

                    </label>

                </div>

                <button
                type="submit"
                name="register"
                class="btn btn-primary auth-btn">

                    Create Account

                </button>

            </form>

            <div class="auth-footer">

                Already have an account?

                <a href="login.php">
                    Login here
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
