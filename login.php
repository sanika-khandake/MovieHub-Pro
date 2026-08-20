<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   DATABASE CONNECTION
========================= */

$host = "localhost";
$port = "3307";
$dbname = "moviehub";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$error = "";
$success = "";

if (isset($_GET['login']) && $_GET['login'] === 'success') {
    $success = "Login successful!";
}

if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success = "Logout successful!";
}

/* =========================
   LOGIN
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $userPassword = $_POST["password"];

    if (empty($email) || empty($userPassword)) {

        $error = "Please enter your email and password.";

    } else {

        /* =========================
           CHECK ADMIN FIRST
        ========================= */

        $stmt = $conn->prepare(
            "SELECT id, name, email, password
             FROM admins
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            if (password_verify($userPassword, $admin["password"])) {

                $_SESSION["admin_id"] = $admin["id"];
                $_SESSION["admin_name"] = $admin["name"];
                $_SESSION["admin_email"] = $admin["email"];

                header("Location: admin/admin-dashboard.php");
                exit();

            } else {

                $error = "Invalid email or password.";

            }

        } else {

            /* =========================
               CHECK USER
            ========================= */

            $stmt->close();

            $stmt = $conn->prepare(
                "SELECT id, name, email, password
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                if (password_verify($userPassword, $user["password"])) {

                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["name"];
                    $_SESSION["user_email"] = $user["email"];

                    header("Location: index.php?login=success");
                    exit();

                } else {

                    $error = "Invalid email or password.";

                }

            } else {

                $error = "Invalid email or password.";

            }
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | MovieHub Pro</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =========================
   BODY
========================= */

        body {

            min-height: 100vh;

            font-family: 'Poppins', sans-serif;

            background:
                radial-gradient(circle at 20% 20%,
                    rgba(229, 9, 20, 0.25),
                    transparent 30%),

                radial-gradient(circle at 80% 80%,
                    rgba(100, 0, 255, 0.18),
                    transparent 30%),

                linear-gradient(135deg,
                    #030303,
                    #090909,
                    #111);

            color: white;

            display: flex;

            justify-content: center;

            align-items: center;

            overflow: hidden;

            position: relative;
        }


        /* =========================
   CINEMATIC BACKGROUND
========================= */

        body::before {

            content: "";

            position: absolute;

            width: 700px;
            height: 700px;

            background:
                radial-gradient(circle,
                    rgba(229, 9, 20, 0.18),
                    transparent 65%);

            top: -300px;
            left: -250px;

            animation: floatingGlow 8s ease-in-out infinite alternate;
        }


        body::after {

            content: "";

            position: absolute;

            width: 600px;
            height: 600px;

            background:
                radial-gradient(circle,
                    rgba(120, 50, 255, 0.14),
                    transparent 65%);

            bottom: -300px;
            right: -200px;

            animation: floatingGlow2 10s ease-in-out infinite alternate;
        }


        @keyframes floatingGlow {

            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(100px, 80px);
            }
        }


        @keyframes floatingGlow2 {

            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(-80px, -70px);
            }
        }


        /* =========================
   CINEMA LIGHTS
========================= */

        .light {

            position: absolute;

            width: 4px;
            height: 4px;

            background: #fff;

            border-radius: 50%;

            box-shadow:
                0 0 15px #fff,
                0 0 30px rgba(229, 9, 20, 0.7);

            opacity: 0.5;

            animation: stars 5s linear infinite;
        }


        .light:nth-child(1) {
            top: 15%;
            left: 15%;
        }

        .light:nth-child(2) {
            top: 30%;
            left: 80%;
            animation-delay: 1s;
        }

        .light:nth-child(3) {
            top: 75%;
            left: 20%;
            animation-delay: 2s;
        }

        .light:nth-child(4) {
            top: 60%;
            left: 85%;
            animation-delay: 3s;
        }

        .light:nth-child(5) {
            top: 10%;
            left: 55%;
            animation-delay: 4s;
        }


        @keyframes stars {

            0% {
                transform: translateY(0) scale(1);
                opacity: 0.2;
            }

            50% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-80px) scale(1.5);
                opacity: 0;
            }
        }


        /* =========================
   LOGIN WRAPPER
========================= */

        .login-wrapper {

            width: 100%;

            max-width: 480px;

            padding: 15px;

            position: relative;

            z-index: 10;

            perspective: 1200px;
        }


        /* =========================
   3D CARD
========================= */

        .login-card {

            background:
                linear-gradient(145deg,
                    rgba(35, 35, 35, 0.88),
                    rgba(10, 10, 10, 0.96));

            backdrop-filter: blur(20px);

            -webkit-backdrop-filter: blur(20px);

            border: 1px solid rgba(255, 255, 255, 0.09);

            border-radius: 22px;

            padding: 22px 34px;

            box-shadow:

                0 40px 90px rgba(0, 0, 0, 0.8),

                0 0 50px rgba(229, 9, 20, 0.12),

                inset 0 1px 0 rgba(255, 255, 255, 0.08);

            transform-style: preserve-3d;

            animation:
                cardEnter 1s ease,
                cardFloat 5s ease-in-out infinite 1s;

            position: relative;

            overflow: hidden;
        }


        .login-card::before {

            content: "";

            position: absolute;

            top: -2px;
            left: -2px;
            right: -2px;

            height: 2px;

            background:
                linear-gradient(90deg,
                    transparent,
                    #e50914,
                    #ff3040,
                    transparent);

            animation: scan 3s linear infinite;
        }


        @keyframes scan {

            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(100%);
            }
        }


        @keyframes cardEnter {

            from {
                opacity: 0;
                transform:
                    rotateX(12deg) translateY(60px) scale(0.92);
            }

            to {
                opacity: 1;
                transform:
                    rotateX(0) translateY(0) scale(1);
            }
        }


        @keyframes cardFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }


        /* =========================
   LOGO
========================= */

        .logo {

            text-align: center;

            margin-bottom: 5px;
        }


        .logo h1 {

            font-size: 32px;

            font-weight: 800;

            letter-spacing: -1.5px;

            text-shadow:
                0 0 25px rgba(229, 9, 20, 0.35);
        }


        .logo .red {

            color: #e50914;

            text-shadow:
                0 0 20px rgba(229, 9, 20, 0.55);
        }


        .logo small {

            display: block;

            color: #888;

            font-size: 10px;

            letter-spacing: 3px;

            margin-top: 2px;

            text-transform: uppercase;
        }


        /* =========================
   HEADING
========================= */

        .heading {

            text-align: center;

            margin: 13px 0;
        }


        .heading h2 {

            font-size: 23px;

            margin-bottom: 3px;
        }


        .heading p {

            color: #888;

            font-size: 12px;
        }


        /* =========================
   ERROR
========================= */

        .error {

            background:
                rgba(229, 9, 20, 0.12);

            border:
                1px solid rgba(229, 9, 20, 0.6);

            color: #ff7b7b;

            padding: 9px;

            border-radius: 9px;

            text-align: center;

            font-size: 12px;

            margin-bottom: 12px;

            animation: errorShake 0.4s ease;
        }


        @keyframes errorShake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }


        /* =========================
   INPUT GROUP
========================= */

        .input-group {

            position: relative;

            margin-bottom: 11px;
        }


        .input-group label {

            display: block;

            color: #ccc;

            font-size: 12px;

            margin-bottom: 5px;
        }


        .input-group input {

            width: 100%;

            padding: 10px 15px;

            background:
                rgba(0, 0, 0, 0.55);

            border:
                1px solid #333;

            border-radius: 10px;

            color: white;

            font-family: inherit;

            font-size: 13px;

            outline: none;

            transition: 0.3s;
        }


        .input-group input::placeholder {

            color: #666;
        }


        .input-group input:focus {

            border-color: #e50914;

            box-shadow:
                0 0 0 3px rgba(229, 9, 20, 0.1),
                0 0 25px rgba(229, 9, 20, 0.12);
        }


        /* =========================
   LOGIN BUTTON
========================= */

        .login-btn {

            width: 100%;

            padding: 11px;

            border: none;

            border-radius: 10px;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b00610);

            color: white;

            font-family: inherit;

            font-size: 14px;

            font-weight: 700;

            cursor: pointer;

            position: relative;

            overflow: hidden;

            transition: 0.3s;

            box-shadow:
                0 10px 25px rgba(229, 9, 20, 0.25);
        }


        .login-btn::before {

            content: "";

            position: absolute;

            top: 0;
            left: -100%;

            width: 70%;
            height: 100%;

            background:
                linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.3),
                    transparent);

            transform: skewX(-20deg);

            transition: 0.6s;
        }


        .login-btn:hover::before {

            left: 130%;
        }


        .login-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 15px 35px rgba(229, 9, 20, 0.4);
        }


        .login-btn:active {

            transform: scale(0.98);
        }


        /* =========================
   LINKS
========================= */

        .links {

            display: flex;

            justify-content: space-between;

            margin-top: 10px;
        }


        .links a {

            color: #999;

            text-decoration: none;

            font-size: 11px;

            transition: 0.3s;
        }


        .links a:hover {

            color: #fff;
        }


        /* =========================
   REGISTER
========================= */

        .register {

            text-align: center;

            margin-top: 13px;

            padding-top: 11px;

            border-top:
                1px solid #292929;

            color: #777;

            font-size: 12px;
        }


        .register a {

            color: #e50914;

            font-weight: 600;

            text-decoration: none;

            margin-left: 5px;
        }


        .register a:hover {

            text-decoration: underline;
        }


        /* =========================
   BACK HOME
========================= */

        .back-home {

            text-align: center;

            margin-top: 9px;
        }


        .back-home a {

            color: #777;

            text-decoration: none;

            font-size: 11px;

            transition: 0.3s;
        }


        .back-home a:hover {

            color: white;
        }


        /* =========================
   RESPONSIVE
========================= */

        @media (max-width: 500px) {

            .login-wrapper {
                padding: 12px;
            }

            .login-card {
                padding: 20px 24px;
                border-radius: 20px;
            }

            .logo h1 {
                font-size: 29px;
            }

            .heading h2 {
                font-size: 21px;
            }
        }
    </style>

</head>

<body>

    <!-- Floating lights -->

    <div class="light"></div>
    <div class="light"></div>
    <div class="light"></div>
    <div class="light"></div>
    <div class="light"></div>


    <div class="login-wrapper">

        <div class="login-card">

            <!-- LOGO -->

            <div class="logo">

                <h1>
                    Movie<span class="red">Hub</span> Pro
                </h1>

                <small>
                    Your Cinema Universe
                </small>

            </div>


            <!-- HEADING -->

            <div class="heading">

                <h2>Welcome Back 👋</h2>

                <p>
                    Sign in to continue your movie journey
                </p>

            </div>


            <!-- ERROR -->

            <?php if (!empty($error)): ?>

                <div class="error">

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form method="POST" action="">

                <div class="input-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email" placeholder="Enter your email" required
                        autocomplete="email">

                </div>


                <div class="input-group">

                    <label for="password">
                        Password
                    </label>

                    <input type="password" id="password" name="password" placeholder="Enter your password" required
                        autocomplete="current-password">

                </div>


                <button type="submit" class="login-btn">
                    🚀 Sign In
                </button>

            </form>


            <!-- LINKS -->

            <div class="links">

                <a href="forgot-password.php">
                    Forgot Password?
                </a>

                <a href="register.php">
                    Create Account
                </a>

            </div>


            <!-- REGISTER -->

            <div class="register">

                New to MovieHub?

                <a href="register.php">
                    Sign Up Now
                </a>

            </div>


            <!-- BACK -->

            <div class="back-home">

                <a href="index.php">
                    ← Back to MovieHub
                </a>

            </div>

        </div>

    </div>

</body>

</html>