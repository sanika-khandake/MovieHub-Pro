<?php
session_start();

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit();
}


/* =========================
   DATABASE CONNECTION
========================= */

$host = "localhost";
$port = "3307";
$dbname = "moviehub";
$username = "root";
$password = "";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname,
    $port
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


/* =========================
   GET ADMIN
========================= */

$admin_id = (int) $_SESSION["admin_id"];

$stmt = $conn->prepare(
    "SELECT id, name, email, password, created_at
     FROM admins
     WHERE id = ?
     LIMIT 1"
);

if (!$stmt) {
    die("Admin query failed: " . $conn->error);
}

$stmt->bind_param("i", $admin_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();

    /*
       Fallback:
       If admin_id session is wrong,
       get the first admin account.
    */

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, created_at
         FROM admins
         ORDER BY id ASC
         LIMIT 1"
    );

    if (!$stmt) {
        die("Admin query failed: " . $conn->error);
    }

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $stmt->close();
        die("No admin account found in admins table.");
    }
}

$admin = $result->fetch_assoc();

$admin_id = (int) $admin["id"];

/*
   Keep correct admin ID in session
*/
$_SESSION["admin_id"] = $admin_id;

$stmt->close();


/* =========================
   PROFILE UPDATE
========================= */

if (isset($_POST["update_profile"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (empty($name) || empty($email)) {

        $error = "Name and email are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /*
           Check if email already belongs
           to another admin
        */

        $check = $conn->prepare(
            "SELECT id
             FROM admins
             WHERE email = ?
             AND id != ?
             LIMIT 1"
        );

        if ($check) {

            $check->bind_param(
                "si",
                $email,
                $admin_id
            );

            $check->execute();

            $check_result = $check->get_result();

            if ($check_result->num_rows > 0) {

                $error = "This email is already being used.";

            } else {

                $update = $conn->prepare(
                    "UPDATE admins
                     SET name = ?, email = ?
                     WHERE id = ?"
                );

                if ($update) {

                    $update->bind_param(
                        "ssi",
                        $name,
                        $email,
                        $admin_id
                    );

                    if ($update->execute()) {

                        $message =
                            "Profile updated successfully.";

                        $admin["name"] = $name;
                        $admin["email"] = $email;

                        $_SESSION["admin_name"] = $name;

                    } else {

                        $error =
                            "Failed to update profile.";
                    }

                    $update->close();

                } else {

                    $error =
                        "Profile update query failed.";
                }
            }

            $check->close();

        } else {

            $error =
                "Email check query failed.";
        }
    }
}


/* =========================
   CHANGE PASSWORD
========================= */

if (isset($_POST["change_password"])) {

    $current_password =
        $_POST["current_password"] ?? "";

    $new_password =
        $_POST["new_password"] ?? "";

    $confirm_password =
        $_POST["confirm_password"] ?? "";


    if (
        empty($current_password) ||
        empty($new_password) ||
        empty($confirm_password)
    ) {

        $error =
            "Please fill all password fields.";

    } elseif (
        !password_verify(
            $current_password,
            $admin["password"]
        )
    ) {

        $error =
            "Current password is incorrect.";

    } elseif ($new_password !== $confirm_password) {

        $error =
            "New passwords do not match.";

    } elseif (strlen($new_password) < 6) {

        $error =
            "Password must contain at least 6 characters.";

    } else {

        $hashed_password =
            password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

        $update = $conn->prepare(
            "UPDATE admins
             SET password = ?
             WHERE id = ?"
        );

        if ($update) {

            $update->bind_param(
                "si",
                $hashed_password,
                $admin_id
            );

            if ($update->execute()) {

                $message =
                    "Password changed successfully.";

                $admin["password"] =
                    $hashed_password;

            } else {

                $error =
                    "Failed to change password.";
            }

            $update->close();

        } else {

            $error =
                "Password update query failed.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Settings | MovieHub Pro</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: Arial, sans-serif;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(229, 9, 20, 0.12),
                    transparent 35%
                ),
                #0d0d0d;

            color: #fff;

            min-height: 100vh;
        }


        /* =========================
           HEADER
        ========================= */

        .header {

            background:
                rgba(24, 24, 24, 0.95);

            border-bottom: 1px solid #333;

            padding: 18px 35px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            position: sticky;

            top: 0;

            z-index: 100;
        }

        .logo {

            font-size: 25px;

            font-weight: bold;
        }

        .logo span {

            color: #e50914;
        }

        .back-btn {

            text-decoration: none;

            color: #fff;

            background: #292929;

            padding: 10px 18px;

            border-radius: 7px;

            transition: 0.3s;
        }

        .back-btn:hover {

            background: #e50914;

            transform: translateY(-2px);
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 94%;

            max-width: 1100px;

            margin: 35px auto;
        }


        /* =========================
           TITLE
        ========================= */

        .page-title {

            margin-bottom: 25px;
        }

        .page-title h1 {

            font-size: 32px;

            margin-bottom: 8px;
        }

        .page-title p {

            color: #999;
        }


        /* =========================
           MESSAGE
        ========================= */

        .success,
        .error {

            padding: 13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

            font-weight: bold;
        }

        .success {

            background:
                rgba(0, 180, 80, 0.12);

            border: 1px solid #00a94f;

            color: #48e88b;
        }

        .error {

            background:
                rgba(229, 9, 20, 0.12);

            border: 1px solid #e50914;

            color: #ff6b6b;
        }


        /* =========================
           GRID
        ========================= */

        .settings-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 22px;
        }


        /* =========================
           CARD
        ========================= */

        .card {

            background:
                linear-gradient(
                    145deg,
                    #1b1b1b,
                    #141414
                );

            border: 1px solid #333;

            border-radius: 16px;

            padding: 25px;

            box-shadow:
                0 10px 35px
                rgba(0, 0, 0, 0.35);

            transition: 0.3s;
        }

        .card:hover {

            border-color: #555;

            transform:
                translateY(-3px);

            box-shadow:
                0 15px 40px
                rgba(0, 0, 0, 0.5);
        }

        .card.full {

            grid-column: 1 / -1;
        }


        /* =========================
           CARD HEADER
        ========================= */

        .card-header {

            display: flex;

            align-items: center;

            gap: 14px;

            margin-bottom: 22px;
        }

        .icon {

            width: 48px;

            height: 48px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(229, 9, 20, 0.12);

            border:
                1px solid
                rgba(229, 9, 20, 0.3);

            border-radius: 12px;

            font-size: 22px;
        }

        .card-header h2 {

            font-size: 20px;
        }

        .card-header p {

            color: #888;

            font-size: 13px;

            margin-top: 4px;
        }


        /* =========================
           FORM
        ========================= */

        .form-group {

            margin-bottom: 16px;
        }

        label {

            display: block;

            margin-bottom: 7px;

            color: #ccc;

            font-size: 14px;
        }

        input {

            width: 100%;

            padding: 12px 13px;

            background: #0d0d0d;

            border: 1px solid #444;

            border-radius: 8px;

            color: #fff;

            outline: none;

            font-size: 14px;

            transition: 0.3s;
        }

        input:focus {

            border-color: #e50914;

            box-shadow:
                0 0 12px
                rgba(229, 9, 20, 0.18);
        }


        /* =========================
           BUTTON
        ========================= */

        .btn {

            width: 100%;

            padding: 12px;

            border: none;

            border-radius: 8px;

            background: #e50914;

            color: #fff;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;

            margin-top: 5px;
        }

        .btn:hover {

            background: #f6121d;

            transform:
                translateY(-2px);

            box-shadow:
                0 8px 20px
                rgba(229, 9, 20, 0.3);
        }


        /* =========================
           STATUS
        ========================= */

        .status-list {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 14px;
        }

        .status-box {

            background: #111;

            border: 1px solid #333;

            border-radius: 10px;

            padding: 16px;

            display: flex;

            align-items: center;

            justify-content: space-between;
        }

        .status-name {

            color: #ccc;

            font-size: 14px;
        }

        .online {

            color: #48e88b;

            font-size: 13px;

            font-weight: bold;
        }

        .online::before {

            content: "";

            display: inline-block;

            width: 8px;

            height: 8px;

            background: #48e88b;

            border-radius: 50%;

            margin-right: 7px;
        }


        /* =========================
           TOGGLE
        ========================= */

        .toggle-row {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 14px 0;

            border-bottom:
                1px solid #292929;
        }

        .toggle-row:last-child {

            border-bottom: none;
        }

        .toggle-info strong {

            display: block;

            margin-bottom: 4px;
        }

        .toggle-info span {

            color: #777;

            font-size: 12px;
        }

        .switch {

            width: 46px;

            height: 24px;

            background: #e50914;

            border-radius: 20px;

            position: relative;
        }

        .switch::after {

            content: "";

            position: absolute;

            width: 18px;

            height: 18px;

            background: #fff;

            border-radius: 50%;

            top: 3px;

            right: 3px;
        }


        /* =========================
           SECURITY
        ========================= */

        .security-box {

            display: flex;

            align-items: center;

            justify-content: space-between;

            background: #111;

            border: 1px solid #333;

            padding: 17px;

            border-radius: 10px;
        }

        .security-left {

            display: flex;

            align-items: center;

            gap: 12px;
        }

        .security-icon {

            font-size: 25px;
        }

        .security-left strong {

            display: block;

            margin-bottom: 4px;
        }

        .security-left span {

            color: #777;

            font-size: 12px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 750px) {

            .header {

                padding: 16px 18px;
            }

            .container {

                width: 92%;
            }

            .settings-grid {

                grid-template-columns: 1fr;
            }

            .card.full {

                grid-column: auto;
            }

            .status-list {

                grid-template-columns: 1fr;
            }

            .page-title h1 {

                font-size: 27px;
            }
        }

    </style>

</head>


<body>


<header class="header">

    <div class="logo">

        Movie<span>Hub</span> Pro

    </div>


    <a
        href="admin-dashboard.php"
        class="back-btn"
    >

        ← Dashboard

    </a>

</header>


<div class="container">


    <div class="page-title">

        <h1>⚙️ Admin Settings</h1>

        <p>
            Manage your MovieHub Pro administration settings.
        </p>

    </div>


    <?php if (!empty($message)): ?>

            <div class="success">

                ✅
                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

            <div class="error">

                ⚠️
                <?php
                echo htmlspecialchars($error);
                ?>

            </div>

    <?php endif; ?>


    <div class="settings-grid">


        <!-- =========================
             ADMIN PROFILE
        ========================== -->

        <div class="card">

            <div class="card-header">

                <div class="icon">
                    👤
                </div>

                <div>

                    <h2>Admin Profile</h2>

                    <p>
                        Update administrator information
                    </p>

                </div>

            </div>


            <form method="POST">


                <div class="form-group">

                    <label>
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="<?php
                        echo htmlspecialchars(
                            $admin["name"]
                        );
                        ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?php
                        echo htmlspecialchars(
                            $admin["email"]
                        );
                        ?>"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="update_profile"
                    class="btn"
                >

                    💾 Save Profile

                </button>

            </form>

        </div>


        <!-- =========================
             SECURITY
        ========================== -->

        <div class="card">

            <div class="card-header">

                <div class="icon">
                    🔐
                </div>

                <div>

                    <h2>Security</h2>

                    <p>
                        Protect your administrator account
                    </p>

                </div>

            </div>


            <form method="POST">


                <div class="form-group">

                    <label>
                        Current Password
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        placeholder="Enter current password"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        New Password
                    </label>

                    <input
                        type="password"
                        name="new_password"
                        placeholder="Minimum 6 characters"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm new password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="change_password"
                    class="btn"
                >

                    🔑 Change Password

                </button>

            </form>

        </div>


        <!-- =========================
             NOTIFICATIONS
        ========================== -->

        <div class="card">

            <div class="card-header">

                <div class="icon">
                    🔔
                </div>

                <div>

                    <h2>Notifications</h2>

                    <p>
                        Manage admin notifications
                    </p>

                </div>

            </div>


            <div class="toggle-row">

                <div class="toggle-info">

                    <strong>
                        New Booking Alerts
                    </strong>

                    <span>
                        Notify when a new booking arrives
                    </span>

                </div>

                <div class="switch"></div>

            </div>


            <div class="toggle-row">

                <div class="toggle-info">

                    <strong>
                        Payment Alerts
                    </strong>

                    <span>
                        Receive payment notifications
                    </span>

                </div>

                <div class="switch"></div>

            </div>


            <div class="toggle-row">

                <div class="toggle-info">

                    <strong>
                        User Registration
                    </strong>

                    <span>
                        Notify about new users
                    </span>

                </div>

                <div class="switch"></div>

            </div>

        </div>


        <!-- =========================
             SYSTEM STATUS
        ========================== -->

        <div class="card">

            <div class="card-header">

                <div class="icon">
                    📊
                </div>

                <div>

                    <h2>System Status</h2>

                    <p>
                        MovieHub Pro service status
                    </p>

                </div>

            </div>


            <div class="status-list">


                <div class="status-box">

                    <span class="status-name">
                        🗄️ Database
                    </span>

                    <span class="online">
                        Online
                    </span>

                </div>


                <div class="status-box">

                    <span class="status-name">
                        🎬 Movie System
                    </span>

                    <span class="online">
                        Active
                    </span>

                </div>


                <div class="status-box">

                    <span class="status-name">
                        🎟️ Booking System
                    </span>

                    <span class="online">
                        Active
                    </span>

                </div>


                <div class="status-box">

                    <span class="status-name">
                        💳 Payment System
                    </span>

                    <span class="online">
                        Ready
                    </span>

                </div>


            </div>

        </div>


        <!-- =========================
             ADMIN ACCESS
        ========================== -->

        <div class="card full">

            <div class="card-header">

                <div class="icon">
                    🛡️
                </div>

                <div>

                    <h2>Admin Access</h2>

                    <p>
                        Current administrator account information
                    </p>

                </div>

            </div>


            <div class="security-box">


                <div class="security-left">

                    <div class="security-icon">
                        👑
                    </div>


                    <div>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $admin["name"]
                            );
                            ?>
                        </strong>

                        <span>

                            Email:
                            <?php
                            echo htmlspecialchars(
                                $admin["email"]
                            );
                            ?>

                        </span>

                    </div>

                </div>


                <span class="online">
                    Secure
                </span>


            </div>

        </div>


    </div>

</div>


</body>

</html>


<?php

$conn->close();

?>