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

    die(
        "Database connection failed: "
        . $conn->connect_error
    );

}


/* =========================
   GET FILTER VALUES
========================= */

$movie_filter =
    trim($_GET["movie"] ?? "");

$theatre_filter =
    trim($_GET["theatre"] ?? "");

$status_filter =
    trim($_GET["status"] ?? "");

$date_filter =
    trim($_GET["date"] ?? "");


/* =========================
   BUILD FILTER QUERY
========================= */

$where = [];

$params = [];

$types = "";


/* =========================
   MOVIE FILTER
========================= */

if ($movie_filter !== "") {

    $where[] = "movie_name = ?";

    $params[] = $movie_filter;

    $types .= "s";

}


/* =========================
   THEATRE FILTER
========================= */

if ($theatre_filter !== "") {

    $where[] = "theatre_name = ?";

    $params[] = $theatre_filter;

    $types .= "s";

}


/* =========================
   STATUS FILTER
========================= */

if ($status_filter !== "") {

    $where[] = "LOWER(booking_status) = LOWER(?)";

    $params[] = $status_filter;

    $types .= "s";

}


/* =========================
   DATE FILTER
========================= */

if ($date_filter !== "") {

    $where[] = "booking_date = ?";

    $params[] = $date_filter;

    $types .= "s";

}


/* =========================
   MAIN QUERY
========================= */

$sql = "

    SELECT *

    FROM bookings

";


if (!empty($where)) {

    $sql .=
        " WHERE "
        . implode(" AND ", $where);

}


$sql .= "

    ORDER BY created_at DESC

";


/* =========================
   PREPARE QUERY
========================= */

$stmt = $conn->prepare($sql);


if (!$stmt) {

    die(
        "Query preparation failed: "
        . $conn->error
    );

}


/* =========================
   BIND FILTER VALUES
========================= */

if (!empty($params)) {

    $stmt->bind_param(
        $types,
        ...$params
    );

}


/* =========================
   EXECUTE QUERY
========================= */

$stmt->execute();

$result = $stmt->get_result();


/* =========================
   STORE BOOKINGS
========================= */

$bookings = [];

while ($row = $result->fetch_assoc()) {

    $bookings[] = $row;

}


/* =========================
   STATISTICS
========================= */

$total_bookings = count($bookings);

$total_revenue = 0;

$confirmed = 0;

$cancelled = 0;

$failed = 0;


foreach ($bookings as $row) {

    $total_revenue +=
        (float) $row["total_amount"];


    $status =
        strtolower(
            trim(
                $row["booking_status"]
            )
        );


    if ($status === "confirmed") {

        $confirmed++;

    }


    if ($status === "cancelled") {

        $cancelled++;

    }


    if ($status === "failed") {

        $failed++;

    }

}


/* =========================
   MOST BOOKED MOVIE
========================= */

$movie_sql = "

    SELECT
        movie_name,
        COUNT(*) AS total

    FROM bookings

    GROUP BY movie_name

    ORDER BY total DESC

    LIMIT 1

";


$movie_result =
    $conn->query($movie_sql);


$most_booked_movie =
    "No bookings";


$most_booked_count = 0;


if (
    $movie_result &&
    $movie_result->num_rows > 0
) {

    $movie_row =
        $movie_result->fetch_assoc();


    $most_booked_movie =
        $movie_row["movie_name"];


    $most_booked_count =
        (int) $movie_row["total"];

}


/* =========================
   MOVIE LIST
========================= */

$movies_result = $conn->query("

    SELECT DISTINCT movie_name

    FROM bookings

    WHERE movie_name IS NOT NULL

    AND movie_name != ''

    ORDER BY movie_name ASC

");


/* =========================
   THEATRE LIST
========================= */

$theatres_result = $conn->query("

    SELECT DISTINCT theatre_name

    FROM bookings

    WHERE theatre_name IS NOT NULL

    AND theatre_name != ''

    ORDER BY theatre_name ASC

");

?>



<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bookings | MovieHub Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

            background: rgba(24, 24, 24, 0.96);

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

            border-radius: 8px;

            transition: 0.3s;
        }

        .back-btn:hover {

            background: #e50914;
        }


        /* =========================
   CONTAINER
========================= */

        .container {

            width: 94%;

            max-width: 1400px;

            margin: 35px auto;
        }


        /* =========================
   TITLE
========================= */

        .title {

            margin-bottom: 25px;
        }

        .title h1 {

            font-size: 32px;

            margin-bottom: 7px;
        }

        .title p {

            color: #888;
        }


        /* =========================
   STATS
========================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }

        .stat-card {

            background:
                linear-gradient(145deg,
                    #1c1c1c,
                    #131313);

            border: 1px solid #333;

            border-radius: 14px;

            padding: 20px;

            transition: 0.3s;
        }

        .stat-card:hover {

            transform: translateY(-3px);

            border-color: #555;
        }

        .stat-icon {

            font-size: 25px;

            margin-bottom: 10px;
        }

        .stat-card h3 {

            font-size: 25px;

            margin-bottom: 5px;
        }

        .stat-card p {

            color: #888;

            font-size: 13px;
        }


        /* =========================
   MOST BOOKED
========================= */

        .most-booked {

            background:
                linear-gradient(135deg,
                    rgba(229, 9, 20, 0.16),
                    #171717);

            border: 1px solid #442020;

            border-radius: 14px;

            padding: 20px;

            margin-bottom: 25px;
        }

        .most-booked h2 {

            font-size: 18px;

            margin-bottom: 8px;
        }

        .most-booked strong {

            color: #ff4d55;
        }


        /* =========================
   FILTER
========================= */

        .filter-card {

            background: #171717;

            border: 1px solid #333;

            border-radius: 14px;

            padding: 22px;

            margin-bottom: 25px;
        }

        .filter-card h2 {

            font-size: 19px;

            margin-bottom: 18px;
        }

        .filters {

            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 14px;
        }

        select,
        input {

            width: 100%;

            padding: 12px;

            background: #0d0d0d;

            border: 1px solid #444;

            color: white;

            border-radius: 8px;

            outline: none;
        }

        select:focus,
        input:focus {

            border-color: #e50914;
        }

        .filter-btn {

            border: none;

            background: #e50914;

            color: white;

            border-radius: 8px;

            font-weight: bold;

            cursor: pointer;

            padding: 12px;
        }

        .filter-btn:hover {

            background: #f6121d;
        }

        .reset-btn {

            background: #292929;

            color: white;

            text-decoration: none;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            padding: 12px;
        }

        .reset-btn:hover {

            background: #444;
        }


        /* =========================
   TABLE
========================= */

        .table-card {

            background: #171717;

            border: 1px solid #333;

            border-radius: 14px;

            padding: 20px;

            overflow-x: auto;
        }

        .table-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 18px;
        }

        .table-header h2 {

            font-size: 20px;
        }

        .booking-count {

            color: #999;

            font-size: 13px;
        }

        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1100px;
        }

        thead {

            background: #222;
        }

        th {

            text-align: left;

            padding: 14px;

            font-size: 13px;

            color: #bbb;

            border-bottom: 1px solid #333;
        }

        td {

            padding: 14px;

            border-bottom: 1px solid #292929;

            font-size: 13px;
        }

        tbody tr:hover {

            background: #1e1e1e;
        }


        /* =========================
   STATUS
========================= */

        .status {

            display: inline-block;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;
        }

        .status.confirmed {

            background: rgba(0, 180, 80, 0.15);

            color: #48e88b;
        }

        .status.cancelled {

            background: rgba(255, 170, 0, 0.15);

            color: #ffc107;
        }

        .status.failed {

            background: rgba(229, 9, 20, 0.15);

            color: #ff6b6b;
        }


        /* =========================
   EMPTY
========================= */

        .empty {

            text-align: center;

            padding: 50px;

            color: #777;
        }


        /* =========================
   RESPONSIVE
========================= */

        @media(max-width:1100px) {

            .stats {

                grid-template-columns:
                    repeat(3, 1fr);
            }

            .filters {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media(max-width:650px) {

            .header {

                padding: 16px 18px;
            }

            .container {

                width: 92%;
            }

            .stats {

                grid-template-columns: 1fr;
            }

            .filters {

                grid-template-columns: 1fr;
            }

            .title h1 {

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

        <a href="admin-dashboard.php" class="back-btn">
            ← Dashboard
        </a>

    </header>


    <div class="container">


        <!-- TITLE -->

        <div class="title">

            <h1>🎟️ Booking Management</h1>

            <p>
                View, filter and monitor all MovieHub Pro bookings.
            </p>

        </div>


        <!-- STATISTICS -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">
                    🎟️
                </div>

                <h3>
                    <?php echo $total_bookings; ?>
                </h3>

                <p>
                    Total Bookings
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    💰
                </div>

                <h3>
                    ₹<?php echo number_format($total_revenue, 2); ?>
                </h3>

                <p>
                    Total Revenue
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ✅
                </div>

                <h3>
                    <?php echo $confirmed; ?>
                </h3>

                <p>
                    Confirmed
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ❌
                </div>

                <h3>
                    <?php echo $cancelled + $failed; ?>
                </h3>

                <p>
                    Cancelled / Failed
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🏆
                </div>

                <h3>
                    <?php echo $most_booked_count; ?>
                </h3>

                <p>
                    Most Booked Movie
                </p>

            </div>


        </div>


        <!-- MOST BOOKED MOVIE -->

        <div class="most-booked">

            🏆

            <h2>
                Most Booked Movie
            </h2>

            <strong>
                <?php echo htmlspecialchars($most_booked_movie); ?>
            </strong>

            <span>
                — <?php echo $most_booked_count; ?> booking(s)
            </span>

        </div>


        <!-- FILTER -->

        <div class="filter-card">

            <h2>
                🔎 Filter Bookings
            </h2>


            <form method="GET">

                <div class="filters">


                    <!-- MOVIE -->

                    <select name="movie">

                        <option value="">
                            All Movies
                        </option>

                        <?php while ($movie = $movies_result->fetch_assoc()): ?>

                            <option value="<?php echo htmlspecialchars($movie["movie_name"]); ?>" <?php
                               echo
                                   ($movie_filter === $movie["movie_name"])
                                   ? "selected"
                                   : "";
                               ?>>

                                <?php
                                echo htmlspecialchars(
                                    $movie["movie_name"]
                                );
                                ?>

                            </option>

                        <?php endwhile; ?>

                    </select>


                    <!-- THEATRE -->

                    <select name="theatre">

                        <option value="">
                            All Theatres
                        </option>

                        <?php while ($theatre = $theatres_result->fetch_assoc()): ?>

                            <option value="<?php echo htmlspecialchars($theatre["theatre_name"]); ?>" <?php
                               echo
                                   ($theatre_filter === $theatre["theatre_name"])
                                   ? "selected"
                                   : "";
                               ?>>

                                <?php
                                echo htmlspecialchars(
                                    $theatre["theatre_name"]
                                );
                                ?>

                            </option>

                        <?php endwhile; ?>

                    </select>


                    <!-- STATUS -->

                    <select name="status">

                        <option value="">
                            All Status
                        </option>

                        <option value="Confirmed" <?php
                        echo
                            ($status_filter === "Confirmed")
                            ? "selected"
                            : "";
                        ?>>
                            Confirmed
                        </option>

                        <option value="Cancelled" <?php
                        echo
                            ($status_filter === "Cancelled")
                            ? "selected"
                            : "";
                        ?>>
                            Cancelled
                        </option>

                        <option value="Failed" <?php
                        echo
                            ($status_filter === "Failed")
                            ? "selected"
                            : "";
                        ?>>
                            Failed
                        </option>

                    </select>


                    <!-- DATE -->

                    <input type="date" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">


                    <!-- BUTTON -->

                    <button type="submit" class="filter-btn">
                        🔍 Apply Filter
                    </button>


                </div>


                <div style="margin-top:12px;">

                    <a href="booking.php" class="reset-btn">
                        🔄 Reset Filters
                    </a>

                </div>

            </form>

        </div>


        <!-- BOOKINGS TABLE -->

        <div class="table-card">


            <div class="table-header">

                <h2>
                    📋 Booking Records
                </h2>

                <span class="booking-count">

                    <?php echo $total_bookings; ?>
                    result(s)

                </span>

            </div>


            <?php if (!empty($bookings)): ?>


                <table>

                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                User ID
                            </th>

                            <th>
                                Movie
                            </th>

                            <th>
                                Theatre
                            </th>

                            <th>
                                Date
                            </th>

                            <th>
                                Time
                            </th>

                            <th>
                                Seats
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Booked On
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($bookings as $booking): ?>


                            <?php

                            $status = strtolower(
                                $booking["booking_status"]
                            );

                            ?>


                            <tr>


                                <td>

                                    #<?php
                                    echo (int) $booking["id"];
                                    ?>

                                </td>


                                <td>

                                    User #
                                    <?php
                                    echo (int) $booking["user_id"];
                                    ?>

                                </td>


                                <td>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $booking["movie_name"]
                                        );
                                        ?>

                                    </strong>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking["theatre_name"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking["booking_date"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking["booking_time"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    🎟️

                                    <?php
                                    echo htmlspecialchars(
                                        $booking["seats"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <strong>

                                        ₹<?php
                                        echo number_format(
                                            (float) $booking["total_amount"],
                                            2
                                        );
                                        ?>

                                    </strong>

                                </td>


                                <td>


                                    <span class="status <?php echo $status; ?>">

                                        <?php

                                        echo htmlspecialchars(
                                            $booking["booking_status"]
                                        );

                                        ?>

                                    </span>


                                </td>


                                <td>

                                    <?php
                                    echo date(
                                        "d M Y, h:i A",
                                        strtotime(
                                            $booking["created_at"]
                                        )
                                    );
                                    ?>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>

                </table>


            <?php else: ?>


                <div class="empty">

                    <div style="font-size:45px;">
                        🎟️
                    </div>

                    <h3>
                        No bookings found
                    </h3>

                    <p>
                        Try changing your filters.
                    </p>

                </div>


            <?php endif; ?>


        </div>


    </div>


</body>

</html>


<?php

$stmt->close();

$conn->close();

?>