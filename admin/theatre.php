<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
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
   THEATRE STATISTICS
========================= */

$totalTheatres = 0;
$activeTheatres = 0;
$totalScreens = 0;
$totalSeats = 0;

/* Total theatres */

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM theatres"
);

if ($result) {
    $row = $result->fetch_assoc();
    $totalTheatres = $row["total"];
}

/* Active theatres */

$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM theatres
     WHERE status = 'Active'"
);

if ($result) {
    $row = $result->fetch_assoc();
    $activeTheatres = $row["total"];
}

/* Total screens */

$result = $conn->query(
    "SELECT COALESCE(SUM(screens),0) AS total
     FROM theatres"
);

if ($result) {
    $row = $result->fetch_assoc();
    $totalScreens = $row["total"];
}

/* Total seats */

$result = $conn->query(
    "SELECT COALESCE(SUM(seats),0) AS total
     FROM theatres"
);

if ($result) {
    $row = $result->fetch_assoc();
    $totalSeats = $row["total"];
}

/* =========================
   THEATRE BOOKING INSIGHTS
========================= */

/*
   Booking table has theatre_name,
   so we count bookings theatre-wise.
*/

$theatreBookings = [];

/* =========================
   THEATRE FILTER
========================= */

$filter = isset($_GET["status"])
    ? $_GET["status"]
    : "All";


/* =========================
   THEATRE BOOKING INSIGHTS
========================= */

$sql = "
    SELECT 
        t.name,
        t.location,
        t.screens,
        t.seats,
        t.status,
        COUNT(b.id) AS total_bookings
    FROM theatres t
    LEFT JOIN bookings b
        ON t.name = b.theatre_name
";


/* =========================
   FILTER
========================= */

if ($filter === "Active") {

    $sql .= " WHERE t.status = 'Active' ";

} elseif ($filter === "Inactive") {

    $sql .= " WHERE t.status = 'Inactive' ";

}


/* =========================
   GROUP BY
========================= */

$sql .= "
    GROUP BY
        t.id,
        t.name,
        t.location,
        t.screens,
        t.seats,
        t.status
    ORDER BY total_bookings DESC
";


$result = $conn->query($sql);


if ($result) {

    while ($row = $result->fetch_assoc()) {

        $theatreBookings[] = $row;

    }

}

/* =========================
   MOST BOOKED THEATRE
========================= */

$mostBooked = "No bookings yet";
$mostBookedCount = 0;

if (!empty($theatreBookings)) {

    $mostBooked = $theatreBookings[0]["name"];

    $mostBookedCount =
        intval($theatreBookings[0]["total_bookings"]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Theatre Overview | MovieHub Pro</title>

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
                    rgba(229, 9, 20, 0.15),
                    transparent 35%),
                #0d0d0d;

            color: white;

            min-height: 100vh;
        }

        /* =========================
   HEADER
========================= */

        .header {

            background: #181818;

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

            color: white;

            background: #292929;

            padding: 10px 18px;

            border-radius: 7px;

            transition: .3s;
        }

        .back-btn:hover {

            background: #e50914;
        }

        /* =========================
   CONTAINER
========================= */

        .container {

            width: 94%;

            max-width: 1200px;

            margin: 35px auto;
        }

        /* =========================
   TITLE
========================= */

        .page-title {

            margin-bottom: 30px;
        }

        .page-title h1 {

            font-size: 32px;

            margin-bottom: 8px;
        }

        .page-title p {

            color: #888;
        }

        /* =========================
   STATS
========================= */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 30px;
        }

        .stat-card {

            background:
                linear-gradient(145deg,
                    #1b1b1b,
                    #131313);

            border: 1px solid #333;

            border-radius: 15px;

            padding: 22px;

            transition: .3s;
        }

        .stat-card:hover {

            transform: translateY(-4px);

            border-color: #555;
        }

        .stat-icon {

            font-size: 28px;

            margin-bottom: 12px;
        }

        .stat-title {

            color: #888;

            font-size: 13px;

            margin-bottom: 6px;
        }

        .stat-value {

            font-size: 28px;

            font-weight: bold;
        }

        /* =========================
   INSIGHT
========================= */

        .insight-card {

            background:
                linear-gradient(145deg,
                    #1b1b1b,
                    #131313);

            border: 1px solid #333;

            border-radius: 15px;

            padding: 25px;

            margin-bottom: 25px;
        }

        .insight-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;
        }

        .insight-header h2 {

            font-size: 20px;
        }

        .manage-btn {

            text-decoration: none;

            background: #e50914;

            color: white;

            padding: 10px 17px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: bold;

            transition: .3s;
        }

        .manage-btn:hover {

            background: #f6121d;

            transform: translateY(-2px);
        }

        /* =========================
   MOST BOOKED
========================= */

        .most-booked {

            background: #111;

            border: 1px solid #333;

            border-radius: 12px;

            padding: 20px;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .most-left {

            display: flex;

            align-items: center;

            gap: 15px;
        }

        .trophy {

            width: 50px;

            height: 50px;

            border-radius: 12px;

            background:
                rgba(229, 9, 20, .12);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 25px;
        }

        .most-left strong {

            display: block;

            margin-bottom: 5px;
        }

        .most-left span {

            color: #777;

            font-size: 13px;
        }

        .booking-count {

            color: #48e88b;

            font-weight: bold;

            font-size: 18px;
        }

        /* =========================
   TABLE
========================= */

        .table-card {

            background:
                linear-gradient(145deg,
                    #1b1b1b,
                    #131313);

            border: 1px solid #333;

            border-radius: 15px;

            padding: 25px;

            overflow-x: auto;
        }

        .table-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;
        }

        .table-header h2 {

            font-size: 20px;
        }

        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 700px;
        }

        th {

            text-align: left;

            padding: 13px;

            background: #111;

            color: #aaa;

            font-size: 13px;
        }

        td {

            padding: 15px 13px;

            border-bottom: 1px solid #292929;

            font-size: 14px;
        }

        tr:hover td {

            background: rgba(255, 255, 255, .02);
        }

        /* =========================
   STATUS
========================= */

        .status {

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }

        .active {

            color: #48e88b;

            background:
                rgba(72, 232, 139, .1);
        }

        .inactive {

            color: #ff6b6b;

            background:
                rgba(229, 9, 20, .1);
        }

        /* =========================
   BOOKING NUMBER
========================= */

        .booking-number {

            color: #e50914;

            font-weight: bold;
        }

        /* =========================
   EMPTY
========================= */

        .empty {

            text-align: center;

            color: #777;

            padding: 35px;
        }

        /* =========================
   RESPONSIVE
========================= */

        @media(max-width:900px) {

            .stats-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media(max-width:600px) {

            .header {

                padding: 15px 18px;
            }

            .container {

                width: 92%;
            }

            .stats-grid {

                grid-template-columns: 1fr;
            }

            .page-title h1 {

                font-size: 26px;
            }

            .most-booked {

                align-items: flex-start;

                gap: 15px;

                flex-direction: column;
            }
        }


        /* THEATRE FILTER */

        .filter-buttons {
            display: flex;
            gap: 8px;
        }

        .filter {
            text-decoration: none;
            color: #aaa;
            background: #111;
            border: 1px solid #333;
            padding: 8px 14px;
            border-radius: 7px;
            font-size: 13px;
        }

        .filter:hover {
            color: white;
            border-color: #e50914;
        }

        .active-filter {
            background: #e50914;
            color: white;
            border-color: #e50914;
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


    <div class="container">


        <!-- =========================
     TITLE
========================= -->

        <div class="page-title">

            <h1>🎭 Theatre Overview</h1>

            <p>
                Monitor theatre performance and booking activity.
            </p>

        </div>


        <!-- =========================
     STATISTICS
========================= -->

        <div class="stats-grid">


            <div class="stat-card">

                <div class="stat-icon">
                    🎭
                </div>

                <div class="stat-title">
                    Total Theatres
                </div>

                <div class="stat-value">
                    <?php echo $totalTheatres; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🟢
                </div>

                <div class="stat-title">
                    Active Theatres
                </div>

                <div class="stat-value">
                    <?php echo $activeTheatres; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🎬
                </div>

                <div class="stat-title">
                    Total Screens
                </div>

                <div class="stat-value">
                    <?php echo $totalScreens; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    💺
                </div>

                <div class="stat-title">
                    Total Seats
                </div>

                <div class="stat-value">
                    <?php echo $totalSeats; ?>
                </div>

            </div>


        </div>


        <!-- =========================
     BOOKING INSIGHT
========================= -->

        <div class="insight-card">

            <div class="insight-header">

                <h2>
                    🏆 Theatre Booking Leader
                </h2>

                <a href="manage-theatres.php" class="manage-btn">
                    ⚙ Manage Theatres
                </a>

            </div>


            <div class="most-booked">

                <div class="most-left">

                    <div class="trophy">
                        🏆
                    </div>

                    <div>

                        <strong>
                            <?php
                            echo htmlspecialchars($mostBooked);
                            ?>
                        </strong>

                        <span>
                            Most booked theatre
                        </span>

                    </div>

                </div>


                <div class="booking-count">

                    <?php
                    echo $mostBookedCount;
                    ?>

                    Bookings

                </div>

            </div>

        </div>


        <!-- =========================
     THEATRE PERFORMANCE
========================= -->

        <div class="table-header">

            <h2>
                📊 Theatre Performance
            </h2>

            <div class="filter-buttons">

                <a href="theatre.php" class="filter <?php echo ($filter === "All") ? "active-filter" : ""; ?>">
                    All
                </a>

                <a href="theatre.php?status=Active"
                    class="filter <?php echo ($filter === "Active") ? "active-filter" : ""; ?>">
                    🟢 Active
                </a>

                <a href="theatre.php?status=Inactive"
                    class="filter <?php echo ($filter === "Inactive") ? "active-filter" : ""; ?>">
                    🔴 Inactive
                </a>

            </div>

        </div>

        <?php if (!empty($theatreBookings)): ?>

            <table>

                <thead>

                    <tr>

                        <th>
                            Theatre
                        </th>

                        <th>
                            Location
                        </th>

                        <th>
                            Screens
                        </th>

                        <th>
                            Seats
                        </th>

                        <th>
                            Bookings
                        </th>

                        <th>
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($theatreBookings as $theatre): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $theatre["name"]
                                    );
                                    ?>
                                </strong>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $theatre["location"]
                                );
                                ?>

                            </td>


                            <td>

                                <?php
                                echo intval(
                                    $theatre["screens"]
                                );
                                ?>

                            </td>


                            <td>

                                <?php
                                echo intval(
                                    $theatre["seats"]
                                );
                                ?>

                            </td>


                            <td>

                                <span class="booking-number">

                                    <?php
                                    echo intval(
                                        $theatre["total_bookings"]
                                    );
                                    ?>

                                </span>

                            </td>


                            <td>

                                <?php if (
                                    strtolower(
                                        $theatre["status"]
                                    ) === "active"
                                ): ?>

                                    <span class="status active">
                                        ● Active
                                    </span>

                                <?php else: ?>

                                    <span class="status inactive">
                                        ● Inactive
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty">

                🎭 No theatres available yet.

            </div>

        <?php endif; ?>


    </div>


    </div>

</body>

</html>

<?php

$conn->close();

?>