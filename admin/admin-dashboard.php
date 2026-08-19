<?php
session_start();

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION["admin_name"];
$adminEmail = $_SESSION["admin_email"];


/* =========================
   DATABASE CONNECTION
========================= */

require_once "../database/db.php";


/* =========================
   DASHBOARD COUNTS
========================= */

$totalMovies = 0;
$totalUsers = 0;
$totalBookings = 0;
$totalTheatres = 0;


/* =========================
   TOTAL MOVIES
========================= */

$result = $conn->query("SELECT COUNT(*) AS total FROM movies");

if ($result) {
    $row = $result->fetch_assoc();
    $totalMovies = $row["total"];
}

/* =========================
   TOTAL USERS
========================= */

$result = $conn->query("SELECT COUNT(*) AS total FROM users");

if ($result) {
    $row = $result->fetch_assoc();
    $totalUsers = $row["total"];
}


/* =========================
   TOTAL BOOKINGS
========================= */

$result = $conn->query("SELECT COUNT(*) AS total FROM bookings");

if ($result) {
    $row = $result->fetch_assoc();
    $totalBookings = $row["total"];
}


/* =========================
   TOTAL THEATRES
========================= */

$result = $conn->query("SELECT COUNT(*) AS total FROM theatres");

if ($result) {
    $row = $result->fetch_assoc();
    $totalTheatres = $row["total"];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | MovieHub Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: #fff;
        }


        /* =========================
   SIDEBAR
========================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;

            width: 250px;
            height: 100vh;

            background: #181818;
            border-right: 1px solid #333;

            padding: 25px 15px;

            animation: slideLeft 0.5s ease;
        }

        @keyframes slideLeft {

            from {
                transform: translateX(-100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }


        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo h2 {
            font-size: 25px;
        }

        .logo span {
            color: #e50914;
        }


        /* Navigation */

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin-bottom: 8px;
        }

        .sidebar a {
            display: block;

            padding: 13px 15px;

            color: #bbb;
            text-decoration: none;

            border-radius: 7px;

            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e50914;
            color: #fff;
            transform: translateX(5px);
        }


        /* Logout */

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        .logout a {
            background: #333;
        }

        .logout a:hover {
            background: #e50914;
        }


        /* =========================
   MAIN
========================= */

        .main {
            margin-left: 250px;
            padding: 30px;
        }


        /* =========================
   TOP BAR
========================= */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 35px;

            padding-bottom: 20px;

            border-bottom: 1px solid #333;
        }

        .topbar h1 {
            font-size: 30px;
        }

        .admin-info {
            text-align: right;
        }

        .admin-info strong {
            display: block;
        }

        .admin-info span {
            color: #999;
            font-size: 13px;
        }


        /* =========================
   STAT CARDS
========================= */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 35px;
        }

        .card {
            background: #1c1c1c;

            padding: 25px;

            border-radius: 12px;

            border: 1px solid #333;

            transition: 0.3s;

            animation: cardFade 0.7s ease both;
        }

        .card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .card:nth-child(4) {
            animation-delay: 0.3s;
        }

        @keyframes cardFade {

            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card:hover {
            transform: translateY(-7px);
            border-color: #e50914;
        }

        .card-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
        }


        /* =========================
   QUICK ACTIONS
========================= */

        .section-title {
            margin-bottom: 20px;
        }

        .actions {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;
        }

        .action {
            background: #1c1c1c;

            border: 1px solid #333;

            padding: 25px;

            border-radius: 12px;

            text-decoration: none;

            color: white;

            transition: 0.3s;
        }

        .action:hover {
            transform: translateY(-5px);
            border-color: #e50914;
            background: #202020;
        }

        .action h3 {
            margin-bottom: 8px;
        }

        .action p {
            color: #999;
            font-size: 14px;
        }


        /* =========================
   MOBILE
========================= */

        @media (max-width: 1000px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .actions {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media (max-width: 700px) {

            .sidebar {
                position: relative;

                width: 100%;
                height: auto;
            }

            .sidebar ul {
                display: flex;
                flex-wrap: wrap;
            }

            .sidebar li {
                margin: 4px;
            }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                display: block;
            }

            .admin-info {
                text-align: left;
                margin-top: 10px;
            }

            .stats,
            .actions {
                grid-template-columns: 1fr;
            }

        }
    </style>

</head>


<body>


    <!-- =========================
     SIDEBAR
========================= -->

    <div class="sidebar">

        <div class="logo">

            <h2>
                Movie<span>Hub</span> Pro
            </h2>

            <small>Admin Panel</small>

        </div>


        <ul>

            <li>
                <a href="admin-dashboard.php" class="active">
                    📊 Dashboard
                </a>
            </li>

            <li>
                <a href="movies.php">
                    🎬 Movies
                </a>
            </li>

            <li>
                <a href="theatre.php">
                    🏢 Theatres
                </a>
            </li>

            <li>
                <a href="booking.php">
                    🎟️ Bookings
                </a>
            </li>

            <li>
                <a href="users.php">
                    👥 Users
                </a>
            </li>
        </ul>


        <div class="logout">

            <a href="../logout.php">
                🚪 Logout
            </a>

        </div>

    </div>



    <!-- =========================
     MAIN CONTENT
========================= -->

    <div class="main">


        <!-- TOP BAR -->

        <div class="topbar">

            <div>

                <h1>Dashboard</h1>

                <p style="color:#999; margin-top:5px;">
                    Welcome to MovieHub Pro Admin Panel
                </p>

            </div>


            <div class="admin-info">

                <strong>
                    👤
                    <?php echo htmlspecialchars($adminName); ?>
                </strong>

                <span>
                    <?php echo htmlspecialchars($adminEmail); ?>
                </span>

            </div>

        </div>



        <!-- STAT CARDS -->

        <div class="stats">


            <div class="card">

                <div class="card-icon">
                    🎬
                </div>

                <h3>Total Movies</h3>

                <p>
                    <?php echo $totalMovies; ?>
                </p>

            </div>



            <div class="card">

                <div class="card-icon">
                    👥
                </div>

                <h3>Total Users</h3>

                <p>
                    <?php echo $totalUsers; ?>
                </p>

            </div>



            <div class="card">

                <div class="card-icon">
                    🏢
                </div>

                <h3>Total Theatres</h3>

                <p>
                    <?php echo $totalTheatres; ?>
                </p>

            </div>



            <div class="card">

                <div class="card-icon">
                    🎟️
                </div>

                <h3>Total Bookings</h3>

                <p>
                    <?php echo $totalBookings; ?>
                </p>

            </div>


        </div>



        <!-- QUICK ACTIONS -->

        <h2 class="section-title">
            Quick Actions
        </h2>


        <div class="actions">


            <a href="manage-movies.php" class="action">

                <h3>🎬 Manage Movies</h3>

                <p>
                    Add, edit and delete movies.
                </p>

            </a>



            <a href="manage-theatres.php" class="action">

                <h3>🏢 Manage Theatres</h3>

                <p>
                    Add and manage theatres.
                </p>

            </a>



            <a href="manage-bookings.php" class="action">

                <h3>🎟️ Manage Bookings</h3>

                <p>
                    View customer bookings.
                </p>

            </a>

            <a href="manage-users.php" class="action">
                <h3>👥 Manage Users</h3>
                <p>View registered users.</p>
            </a>
            <a href="reports.php" class="action">

                <h3>📊 Reports</h3>

                <p>
                    View booking and revenue reports.
                </p>

            </a>

            <a href="admin-settings.php" class="action">

                <h3>⚙️ Settings</h3>

                <p>
                    Manage admin settings.
                </p>
            </a>
        </div>
    </div>
</body>

</html>