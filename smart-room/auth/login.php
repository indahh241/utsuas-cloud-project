<?php

session_start();

include '../config/database.php';

if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){

            header("Location: ../admin/dashboard.php");

        }else{

            header("Location: ../user/dashboard.php");

        }

        exit;

    }else{

        echo "<script>
        alert('Email atau Password salah!');
        </script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Login | Smart Campus</title>

    <!-- GLOBAL CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- =========================================
     LOGIN PAGE
========================================= -->

<div class="auth-wrapper">

    <?php

session_start();

include '../config/database.php';

/*
|--------------------------------------------------------------------------
| CEK JIKA SUDAH LOGIN
|--------------------------------------------------------------------------
*/

if(isset($_SESSION['id'])){

    if($_SESSION['role'] == 'admin'){

        header("Location: ../admin/dashboard.php");

    }else{

        header("Location: ../user/dashboard.php");

    }

    exit;
}

/*
|--------------------------------------------------------------------------
| LOGIN PROCESS
|--------------------------------------------------------------------------
*/

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){

        $error = "Please fill in all fields.";

    }else{

        $email = mysqli_real_escape_string($conn,$email);
        $password = mysqli_real_escape_string($conn,$password);

        $query = mysqli_query(
            $conn,
            "SELECT * FROM users
             WHERE email='$email'
             AND password='$password'"
        );

        if(mysqli_num_rows($query) > 0){

            $user = mysqli_fetch_assoc($query);

            $_SESSION['id']   = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){

                header("Location: ../admin/dashboard.php");

            }else{

                header("Location: ../user/dashboard.php");

            }

            exit;

        }else{

            $error = "Invalid email or password.";

        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | Smart Campus</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<div class="auth-wrapper">

```
<!-- LEFT SIDE -->

<div class="auth-left">

    <div class="overlay"></div>

    <div class="auth-content">

        <div class="auth-logo">

            <div class="logo-icon">
                <i class="fa-solid fa-building-columns"></i>
            </div>

            <div>

                <h2>SMART CAMPUS</h2>

                <p>Room Booking System</p>

            </div>

        </div>

        <div class="auth-text">

            <h1>
                Book rooms.
                <br>
                Simplify campus life.
            </h1>

            <p>
                A smart and modern platform to manage
                campus room bookings quickly,
                efficiently, and professionally.
            </p>

        </div>

    </div>

</div>

<!-- RIGHT SIDE -->

<div class="auth-right">

    <div class="auth-card">

        <div class="auth-top">

            <div class="auth-icon">

                <i class="fa-solid fa-building-columns"></i>

            </div>

            <h2>Welcome Back</h2>

            <p>
                Login to your account
            </p>

        </div>

        <?php if(!empty($error)){ ?>

            <div style="
            background:#fee2e2;
            color:#b91c1c;
            padding:14px;
            border-radius:12px;
            margin-bottom:20px;
            text-align:center;
            font-size:14px;">

                <?php echo $error; ?>

            </div>

        <?php } ?>

        <form method="POST">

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

            <div class="form-group">

                <label>Password</label>

                <div class="input-group">

                    <i class="fa-solid fa-lock"></i>

                    <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required>

                    <i
                    class="fa-regular fa-eye"
                    onclick="togglePassword()"></i>

                </div>

            </div>

            <div class="auth-options">

                <label class="remember-me">

                    <input type="checkbox">

                    Remember me

                </label>

                <a href="forgot_password.php">
                    Forgot password?
                </a>

            </div>

            <button
            type="submit"
            name="login"
            class="btn btn-primary auth-btn">

                Login

            </button>

        </form>

        <div class="auth-footer">

            Don't have an account?

            <a href="register.php">
                Register here
            </a>

        </div>

    </div>

</div>
```

</div>

<script>

function togglePassword(){

    const password =
    document.getElementById('password');

    if(password.type === 'password'){

        password.type = 'text';

    }else{

        password.type = 'password';

    }
}

</script>

</body>
</html>
