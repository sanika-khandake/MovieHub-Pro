<?php
session_start();

/* =========================
   USER SECURITY
========================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "database/db.php";

$user_id = (int) $_SESSION['user_id'];


/* =========================
   GET USER DETAILS
========================= */

$stmt = $conn->prepare("
    SELECT id, name, email, phone, created_at
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();

$stmt->close();


if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}


/* =========================
   BOOKING STATISTICS
========================= */

$totalBookings = 0;
$confirmedBookings = 0;
$cancelledBookings = 0;
$totalSpent = 0;


/* Total bookings */

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$totalBookings = (int) $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();


/* Confirmed bookings */

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE user_id = ?
    AND booking_status = 'Confirmed'
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$confirmedBookings =
    (int) $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();


/* Cancelled bookings */

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE user_id = ?
    AND booking_status = 'Cancelled'
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$cancelledBookings =
    (int) $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();


/* Total spent */

$stmt = $conn->prepare("
    SELECT COALESCE(SUM(total_amount), 0) AS total
    FROM bookings
    WHERE user_id = ?
    AND booking_status = 'Confirmed'
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$totalSpent =
    (float) $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | MovieHub Pro</title>


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <link rel="stylesheet" href="assets/style.css">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }


        body {

            min-height: 100vh;

            color: #fff;

            background:
                linear-gradient(rgba(0, 0, 0, .88),
                    rgba(0, 0, 0, .96)),
                url("images/poster.jpg");

            background-size: cover;

            background-position: center;

            background-attachment: fixed;

        }


        /* =========================
           CONTAINER
        ========================= */

        .profile-container {

            width: 92%;

            max-width: 1100px;

            margin: 50px auto 70px;

        }


        /* =========================
           TITLE
        ========================= */

        .page-title {

            text-align: center;

            margin-bottom: 35px;

        }


        .page-title h1 {

            font-size: 42px;

            color: #e50914;

            text-shadow:
                0 0 18px rgba(229, 9, 20, .6);

        }


        .page-title p {

            color: #aaa;

            margin-top: 7px;

            font-size: 14px;

        }


        /* =========================
           PROFILE CARD
        ========================= */

        .profile-card {

            background:
                linear-gradient(145deg,
                    rgba(30, 30, 30, .98),
                    rgba(15, 15, 15, .98));

            border: 1px solid #333;

            border-radius: 22px;

            padding: 35px;

            box-shadow:
                0 0 30px rgba(229, 9, 20, .2);

        }


        /* =========================
           PROFILE TOP
        ========================= */

        .profile-top {

            display: flex;

            align-items: center;

            gap: 25px;

            padding-bottom: 30px;

            border-bottom: 1px solid #333;

        }


        .avatar {

            width: 90px;

            height: 90px;

            border-radius: 50%;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #7f0000);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

            font-weight: 700;

            box-shadow:
                0 0 25px rgba(229, 9, 20, .5);

        }


        .profile-name h2 {

            font-size: 27px;

            margin-bottom: 5px;

        }


        .profile-name p {

            color: #999;

            font-size: 14px;

        }


        /* =========================
           USER DETAILS
        ========================= */

        .section-title {

            color: #e50914;

            font-size: 20px;

            margin: 30px 0 18px;

        }


        .details-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px;

        }


        .detail-box {

            background: #111;

            border: 1px solid #292929;

            border-radius: 13px;

            padding: 18px;

        }


        .detail-box span {

            display: block;

            color: #777;

            font-size: 12px;

            margin-bottom: 7px;

        }


        .detail-box strong {

            font-size: 15px;

            color: #eee;

            word-break: break-word;

        }


        .detail-box i {

            color: #e50914;

            margin-right: 7px;

        }


        /* =========================
           STATISTICS
        ========================= */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

        }


        .stat-card {

            background: #111;

            border: 1px solid #292929;

            border-radius: 15px;

            padding: 22px;

            text-align: center;

            transition: .3s;

        }


        .stat-card:hover {

            transform: translateY(-5px);

            border-color: #e50914;

            box-shadow:
                0 0 20px rgba(229, 9, 20, .25);

        }


        .stat-card i {

            font-size: 25px;

            color: #e50914;

            margin-bottom: 10px;

        }


        .stat-card h3 {

            font-size: 25px;

            margin-bottom: 4px;

        }


        .stat-card p {

            color: #888;

            font-size: 12px;

        }


        .stat-card.green i {

            color: #4ade80;

        }


        .stat-card.yellow i {

            color: #ffd700;

        }


        .stat-card.red i {

            color: #f87171;

        }


        /* =========================
           ACTIONS
        ========================= */

        .actions {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-top: 20px;

        }


        .action-btn {

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            padding: 13px;

            border-radius: 25px;

            text-decoration: none;

            color: #fff;

            font-size: 13px;

            font-weight: 600;

            background: #222;

            border: 1px solid #333;

            transition: .3s;

        }


        .action-btn:hover {

            background: #e50914;

            border-color: #e50914;

            transform: translateY(-2px);

        }


        .logout-btn:hover {

            background: #b91c1c;

            border-color: #b91c1c;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 850px) {

            .stats-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

            .actions {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media(max-width: 600px) {

            .profile-container {

                width: 94%;

                margin-top: 30px;

            }


            .profile-card {

                padding: 22px;

            }


            .page-title h1 {

                font-size: 30px;

            }


            .profile-top {

                flex-direction: column;

                text-align: center;

            }


            .details-grid {

                grid-template-columns: 1fr;

            }


            .stats-grid {

                grid-template-columns: 1fr 1fr;

            }


            .actions {

                grid-template-columns: 1fr;

            }

        }
    </style>

</head>


<body>


    <?php include 'includes/navbar.php'; ?>


    <div class="profile-container">


        <!-- PAGE TITLE -->

        <div class="page-title">

            <h1>
                👤 My Profile
            </h1>

            <p>
                Manage your MovieHub Pro account
            </p>

        </div>


        <div class="profile-card">


            <!-- PROFILE HEADER -->

            <div class="profile-top">


                <div class="avatar">

                    <?php
                    echo strtoupper(
                        substr($user['name'], 0, 1)
                    );
                    ?>

                </div>


                <div class="profile-name">

                    <h2>

                        <?php
                        echo htmlspecialchars(
                            $user['name']
                        );
                        ?>

                    </h2>

                    <p>

                        <i class="fa-solid fa-envelope"></i>

                        <?php
                        echo htmlspecialchars(
                            $user['email']
                        );
                        ?>

                    </p>

                </div>


            </div>


            <!-- ACCOUNT DETAILS -->

            <h3 class="section-title">
                <i class="fa-solid fa-user"></i>
                Account Information
            </h3>


            <div class="details-grid">


                <div class="detail-box">

                    <span>
                        Full Name
                    </span>

                    <strong>

                        <i class="fa-solid fa-user"></i>

                        <?php
                        echo htmlspecialchars(
                            $user['name']
                        );
                        ?>

                    </strong>

                </div>


                <div class="detail-box">

                    <span>
                        Email Address
                    </span>

                    <strong>

                        <i class="fa-solid fa-envelope"></i>

                        <?php
                        echo htmlspecialchars(
                            $user['email']
                        );
                        ?>

                    </strong>

                </div>


                <div class="detail-box">

                    <span>
                        Phone Number
                    </span>

                    <strong>

                        <i class="fa-solid fa-phone"></i>

                        <?php

                        if (
                            !empty($user['phone'])
                        ) {

                            echo htmlspecialchars(
                                $user['phone']
                            );

                        } else {

                            echo "Not added";

                        }

                        ?>

                    </strong>

                </div>


                <div class="detail-box">

                    <span>
                        Member Since
                    </span>

                    <strong>

                        <i class="fa-solid fa-calendar"></i>

                        <?php
                        echo date(
                            "d M Y",
                            strtotime(
                                $user['created_at']
                            )
                        );
                        ?>

                    </strong>

                </div>


            </div>


            <!-- BOOKING STATISTICS -->

            <h3 class="section-title">
                <i class="fa-solid fa-chart-simple"></i>
                Booking Statistics
            </h3>


            <div class="stats-grid">


                <div class="stat-card">

                    <i class="fa-solid fa-ticket"></i>

                    <h3>
                        <?php echo $totalBookings; ?>
                    </h3>

                    <p>
                        Total Bookings
                    </p>

                </div>


                <div class="stat-card green">

                    <i class="fa-solid fa-circle-check"></i>

                    <h3>
                        <?php echo $confirmedBookings; ?>
                    </h3>

                    <p>
                        Confirmed
                    </p>

                </div>


                <div class="stat-card red">

                    <i class="fa-solid fa-circle-xmark"></i>

                    <h3>
                        <?php echo $cancelledBookings; ?>
                    </h3>

                    <p>
                        Cancelled
                    </p>

                </div>


                <div class="stat-card yellow">

                    <i class="fa-solid fa-indian-rupee-sign"></i>

                    <h3>
                        ₹
                        <?php echo number_format($totalSpent, 0); ?>
                    </h3>

                    <p>
                        Total Spent
                    </p>

                </div>


            </div>


            <!-- QUICK ACTIONS -->

            <h3 class="section-title">
                <i class="fa-solid fa-bolt"></i>
                Quick Actions
            </h3>


            <div class="actions">


                <a href="movies.php" class="action-btn">

                    <i class="fa-solid fa-film"></i>

                    Browse Movies

                </a>


                <a href="mybooking.php" class="action-btn">

                    <i class="fa-solid fa-ticket"></i>

                    My Bookings

                </a>


                <a href="wishlist.php" class="action-btn">

                    <i class="fa-solid fa-heart"></i>

                    Wishlist

                </a>


                <a href="edit-profile.php" class="action-btn">

                    <i class="fa-solid fa-pen"></i>

                    Edit Profile

                </a>


                <a href="forgot-password.php" class="action-btn">

                    <i class="fa-solid fa-lock"></i>


                    Forgot Password

                </a>


                <a href="logout.php" class="action-btn logout-btn">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Logout

                </a>


            </div>


        </div>


    </div>


    <?php include 'includes/footer.php'; ?>


</body>

</html>