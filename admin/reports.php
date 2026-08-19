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
   TOTAL USERS
========================= */

$userResult = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role != 'admin'"
);

$totalUsers = $userResult->fetch_assoc()["total"];


/* =========================
   TOTAL MOVIES
========================= */

$movieResult = $conn->query(
    "SELECT COUNT(*) AS total FROM movies"
);

$totalMovies = $movieResult->fetch_assoc()["total"];


/* =========================
   TOTAL THEATRES
========================= */

$theatreResult = $conn->query(
    "SELECT COUNT(*) AS total FROM theatres"
);

$totalTheatres = $theatreResult->fetch_assoc()["total"];


/* =========================
   TOTAL BOOKINGS
========================= */

$bookingResult = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings"
);

$totalBookings = $bookingResult->fetch_assoc()["total"];


/* =========================
   TOTAL REVENUE
========================= */

$revenueResult = $conn->query(
    "SELECT COALESCE(SUM(total_amount),0) AS total
     FROM bookings
     WHERE booking_status = 'Confirmed'"
);

$totalRevenue = $revenueResult->fetch_assoc()["total"];


/* =========================
   CONFIRMED BOOKINGS
========================= */

$confirmedResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM bookings
     WHERE booking_status = 'Confirmed'"
);

$confirmedBookings = $confirmedResult->fetch_assoc()["total"];


/* =========================
   CANCELLED BOOKINGS
========================= */

$cancelledResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM bookings
     WHERE booking_status = 'Cancelled'"
);

$cancelledBookings = $cancelledResult->fetch_assoc()["total"];


/* =========================
   TODAY BOOKINGS
========================= */

$todayResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM bookings
     WHERE booking_date = CURDATE()"
);

$todayBookings = $todayResult->fetch_assoc()["total"];


/* =========================
   TOP MOVIES
========================= */

$topMovies = $conn->query(
    "SELECT
        movie_name,
        COUNT(*) AS total_bookings,
        SUM(total_amount) AS revenue
     FROM bookings
     WHERE booking_status = 'Confirmed'
     GROUP BY movie_name
     ORDER BY total_bookings DESC
     LIMIT 5"
);


/* =========================
   RECENT BOOKINGS
========================= */

$recentBookings = $conn->query(
    "SELECT
        movie_name,
        theatre_name,
        booking_date,
        total_amount,
        booking_status
     FROM bookings
     ORDER BY id DESC
     LIMIT 6"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports | MovieHub Pro</title>


    <style>
        /* =========================
   RESET
========================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =========================
   BODY
========================= */

        body {

            font-family: Arial, sans-serif;

            background:
                radial-gradient(circle at top right,
                    rgba(229, 9, 20, 0.12),
                    transparent 35%),
                #0f0f0f;

            color: #fff;

            min-height: 100vh;
        }


        /* =========================
   HEADER
========================= */

        .header {

            background: rgba(24, 24, 24, 0.96);

            border-bottom: 1px solid #333;

            padding: 18px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            position: sticky;

            top: 0;

            z-index: 10;

            backdrop-filter: blur(10px);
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

            width: 95%;

            max-width: 1400px;

            margin: 35px auto;
        }


        /* =========================
   TITLE
========================= */

        .title-section {

            margin-bottom: 28px;
        }


        .title-section h1 {

            font-size: 30px;

            margin-bottom: 8px;
        }


        .title-section p {

            color: #999;

            font-size: 14px;
        }


        /* =========================
   STAT CARDS
========================= */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }


        .stat-card {

            position: relative;

            overflow: hidden;

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            padding: 22px;

            transition: 0.3s;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.3);
        }


        .stat-card:hover {

            transform: translateY(-5px);

            border-color: #555;

            box-shadow:
                0 15px 35px rgba(0, 0, 0, 0.5);
        }


        .stat-icon {

            font-size: 30px;

            margin-bottom: 15px;
        }


        .stat-title {

            color: #999;

            font-size: 13px;

            margin-bottom: 7px;
        }


        .stat-value {

            font-size: 28px;

            font-weight: bold;
        }


        .red {
            color: #e50914;
        }


        .green {
            color: #48e88b;
        }


        .blue {
            color: #66bfff;
        }


        .yellow {
            color: #ffc857;
        }


        /* =========================
   SECONDARY STATS
========================= */

        .small-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 30px;
        }


        .small-card {

            background: #181818;

            border: 1px solid #333;

            border-radius: 12px;

            padding: 18px;
        }


        .small-card-title {

            color: #999;

            font-size: 12px;

            margin-bottom: 8px;
        }


        .small-card-value {

            font-size: 22px;

            font-weight: bold;
        }


        /* =========================
   CONTENT GRID
========================= */

        .content-grid {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 22px;

            margin-bottom: 25px;
        }


        /* =========================
   CARD
========================= */

        .report-card {

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            overflow: hidden;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.3);
        }


        .card-header {

            padding: 18px 20px;

            background: #202020;

            border-bottom: 1px solid #333;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }


        .card-header h2 {

            font-size: 17px;
        }


        /* =========================
   TOP MOVIES
========================= */

        .movie-row {

            padding: 16px 20px;

            border-bottom: 1px solid #292929;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;
        }


        .movie-row:last-child {

            border-bottom: none;
        }


        .movie-name {

            font-weight: bold;

            color: #fff;

            margin-bottom: 5px;
        }


        .movie-bookings {

            color: #999;

            font-size: 12px;
        }


        .movie-revenue {

            color: #48e88b;

            font-weight: bold;

            white-space: nowrap;
        }


        /* =========================
   RECENT BOOKINGS
========================= */

        .booking-row {

            padding: 15px 20px;

            border-bottom: 1px solid #292929;
        }


        .booking-row:last-child {

            border-bottom: none;
        }


        .booking-top {

            display: flex;

            justify-content: space-between;

            gap: 10px;

            margin-bottom: 7px;
        }


        .booking-movie {

            font-weight: bold;

            font-size: 14px;
        }


        .booking-amount {

            color: #48e88b;

            font-weight: bold;
        }


        .booking-details {

            color: #888;

            font-size: 12px;
        }


        /* =========================
   STATUS
========================= */

        .status {

            display: inline-block;

            padding: 4px 8px;

            border-radius: 15px;

            font-size: 10px;

            margin-left: 5px;
        }


        .confirmed {

            background: rgba(0, 180, 80, 0.13);

            color: #48e88b;
        }


        .cancelled {

            background: rgba(229, 9, 20, 0.13);

            color: #ff6b6b;
        }


        /* =========================
   EMPTY
========================= */

        .empty {

            padding: 40px;

            text-align: center;

            color: #777;
        }


        /* =========================
   FOOTER NOTE
========================= */

        .report-note {

            background: #181818;

            border: 1px solid #333;

            border-radius: 12px;

            padding: 18px;

            color: #999;

            font-size: 13px;

            text-align: center;
        }


        /* =========================
   MOBILE
========================= */

        @media (max-width: 1000px) {

            .stats-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }

            .small-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }

            .content-grid {

                grid-template-columns: 1fr;
            }
        }


        @media (max-width: 600px) {

            .header {

                padding: 16px;
            }

            .container {

                width: 92%;

                margin: 25px auto;
            }

            .stats-grid {

                grid-template-columns: 1fr;
            }

            .small-grid {

                grid-template-columns: 1fr;
            }

            .title-section h1 {

                font-size: 25px;
            }

        }
    </style>

</head>


<body>


    <!-- =========================
     HEADER
========================= -->

    <header class="header">

        <div class="logo">

            Movie<span>Hub</span> Pro

        </div>


        <a href="admin-dashboard.php" class="back-btn">

            ← Dashboard

        </a>

    </header>


    <!-- =========================
     MAIN
========================= -->

    <div class="container">


        <div class="title-section">

            <h1>📊 Reports & Analytics</h1>

            <p>
                Monitor MovieHub Pro performance and booking statistics.
            </p>

        </div>


        <!-- =========================
         MAIN STATS
    ========================= -->

        <div class="stats-grid">


            <div class="stat-card">

                <div class="stat-icon">
                    👥
                </div>

                <div class="stat-title">
                    Total Users
                </div>

                <div class="stat-value blue">

                    <?php
                    echo number_format($totalUsers);
                    ?>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🎬
                </div>

                <div class="stat-title">
                    Total Movies
                </div>

                <div class="stat-value red">

                    <?php
                    echo number_format($totalMovies);
                    ?>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🏢
                </div>

                <div class="stat-title">
                    Total Theatres
                </div>

                <div class="stat-value yellow">

                    <?php
                    echo number_format($totalTheatres);
                    ?>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🎟️
                </div>

                <div class="stat-title">
                    Total Bookings
                </div>

                <div class="stat-value green">

                    <?php
                    echo number_format($totalBookings);
                    ?>

                </div>

            </div>


        </div>


        <!-- =========================
         SECONDARY STATS
    ========================= -->

        <div class="small-grid">


            <div class="small-card">

                <div class="small-card-title">
                    💰 Total Revenue
                </div>

                <div class="small-card-value green">

                    ₹
                    <?php
                    echo number_format(
                        $totalRevenue,
                        2
                    );
                    ?>

                </div>

            </div>


            <div class="small-card">

                <div class="small-card-title">
                    ✅ Confirmed Bookings
                </div>

                <div class="small-card-value green">

                    <?php
                    echo number_format(
                        $confirmedBookings
                    );
                    ?>

                </div>

            </div>


            <div class="small-card">

                <div class="small-card-title">
                    ❌ Cancelled Bookings
                </div>

                <div class="small-card-value red">

                    <?php
                    echo number_format(
                        $cancelledBookings
                    );
                    ?>

                </div>

            </div>


            <div class="small-card">

                <div class="small-card-title">
                    📅 Today's Bookings
                </div>

                <div class="small-card-value yellow">

                    <?php
                    echo number_format(
                        $todayBookings
                    );
                    ?>

                </div>

            </div>


        </div>


        <!-- =========================
         CONTENT
    ========================= -->

        <div class="content-grid">


            <!-- TOP MOVIES -->

            <div class="report-card">


                <div class="card-header">

                    <h2>🔥 Top Movies</h2>

                    <span>Top 5</span>

                </div>


                <?php if ($topMovies && $topMovies->num_rows > 0): ?>


                    <?php while (
                        $movie = $topMovies->fetch_assoc()
                    ): ?>


                        <div class="movie-row">


                            <div>

                                <div class="movie-name">

                                    🎬
                                    <?php
                                    echo htmlspecialchars(
                                        $movie["movie_name"]
                                    );
                                    ?>

                                </div>


                                <div class="movie-bookings">

                                    🎟️
                                    <?php
                                    echo $movie["total_bookings"];
                                    ?>
                                    bookings

                                </div>

                            </div>


                            <div class="movie-revenue">

                                ₹
                                <?php
                                echo number_format(
                                    $movie["revenue"],
                                    2
                                );
                                ?>

                            </div>


                        </div>


                    <?php endwhile; ?>


                <?php else: ?>


                    <div class="empty">

                        🎬 No booking data available.

                    </div>


                <?php endif; ?>


            </div>


            <!-- RECENT BOOKINGS -->

            <div class="report-card">


                <div class="card-header">

                    <h2>🕐 Recent Bookings</h2>

                    <span>Latest 6</span>

                </div>


                <?php if (
                    $recentBookings &&
                    $recentBookings->num_rows > 0
                ): ?>


                    <?php while (
                        $booking =
                        $recentBookings->fetch_assoc()
                    ): ?>


                        <div class="booking-row">


                            <div class="booking-top">


                                <div class="booking-movie">

                                    🎬
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["movie_name"]
                                    );
                                    ?>

                                </div>


                                <div class="booking-amount">

                                    ₹
                                    <?php
                                    echo number_format(
                                        $booking["total_amount"],
                                        2
                                    );
                                    ?>

                                </div>


                            </div>


                            <div class="booking-details">

                                🏢
                                <?php
                                echo htmlspecialchars(
                                    $booking["theatre_name"]
                                );
                                ?>

                                &nbsp; • &nbsp;

                                📅
                                <?php
                                echo date(
                                    "d M Y",
                                    strtotime(
                                        $booking["booking_date"]
                                    )
                                );
                                ?>


                                <?php

                                $status =
                                    strtolower(
                                        trim(
                                            $booking[
                                                "booking_status"
                                            ]
                                        )
                                    );

                                ?>


                                <?php if (
                                    $status === "confirmed"
                                ): ?>

                                    <span class="status confirmed">
                                        Confirmed
                                    </span>

                                <?php elseif (
                                    $status === "cancelled"
                                ): ?>

                                    <span class="status cancelled">
                                        Cancelled
                                    </span>

                                <?php endif; ?>


                            </div>


                        </div>


                    <?php endwhile; ?>


                <?php else: ?>


                    <div class="empty">

                        🎟️ No bookings available.

                    </div>


                <?php endif; ?>


            </div>


        </div>


        <!-- NOTE -->

        <div class="report-note">

            📊 Reports are generated automatically
            from your MovieHub Pro database.

        </div>


    </div>


</body>

</html>


<?php

$conn->close();

?>