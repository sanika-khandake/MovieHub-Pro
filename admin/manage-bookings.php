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
   DELETE BOOKING
========================= */

if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare(
        "DELETE FROM bookings WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage-bookings.php?deleted=1");
    exit();
}


/* =========================
   GET BOOKINGS
========================= */

$result = $conn->query(
    "SELECT
        id,
        user_id,
        movie_name,
        theatre_name,
        booking_date,
        booking_time,
        seats,
        total_amount,
        booking_status,
        created_at
     FROM bookings
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Bookings | MovieHub Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0f0f0f;
            color: #fff;
            min-height: 100vh;
        }


        /* HEADER */

        .header {
            background: #181818;
            border-bottom: 1px solid #333;

            padding: 18px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;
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
        }


        /* CONTAINER */

        .container {
            width: 95%;
            max-width: 1450px;

            margin: 35px auto;
        }


        /* TITLE */

        .title-section {
            margin-bottom: 25px;
        }

        .title-section h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .title-section p {
            color: #999;
        }


        /* SUCCESS */

        .success {
            background: rgba(0, 180, 80, 0.12);

            border: 1px solid #00a94f;

            color: #48e88b;

            padding: 12px;

            border-radius: 7px;

            margin-bottom: 20px;

            text-align: center;
        }


        /* BOOKING COUNT */

        .booking-count {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            background: #1c1c1c;

            border: 1px solid #333;

            padding: 10px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            color: #ddd;
        }

        .booking-count strong {
            color: #e50914;
            font-size: 18px;
        }


        /* TABLE */

        .table-container {
            width: 100%;

            overflow-x: auto;

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            box-shadow:
                0 10px 35px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 1250px;
        }


        /* HEADER */

        th {
            background: #242424;

            color: #fff;

            padding: 16px 14px;

            text-align: left;

            font-size: 13px;

            white-space: nowrap;
        }


        /* DATA */

        td {
            padding: 15px 14px;

            border-top: 1px solid #333;

            color: #ddd;

            font-size: 13px;

            vertical-align: middle;
        }


        /* ROW */

        tr {
            transition: 0.25s;
        }

        tr:hover {
            background: #202020;
        }


        /* MOVIE */

        .movie-name {
            font-weight: bold;

            color: #fff;

            max-width: 180px;
        }


        /* THEATRE */

        .theatre-name {
            color: #ccc;

            max-width: 170px;
        }


        /* SEATS */

        .seats {
            display: inline-block;

            background: #292929;

            border: 1px solid #444;

            color: #fff;

            padding: 5px 9px;

            border-radius: 6px;

            font-size: 12px;
        }


        /* AMOUNT */

        .amount {
            color: #48e88b;

            font-weight: bold;

            white-space: nowrap;
        }


        /* STATUS */

        .status {
            display: inline-block;

            padding: 6px 11px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
        }


        /* CONFIRMED */

        .confirmed {
            background: rgba(0, 180, 80, 0.14);

            color: #48e88b;

            border: 1px solid rgba(0, 180, 80, 0.25);
        }


        /* CANCELLED */

        .cancelled {
            background: rgba(229, 9, 20, 0.14);

            color: #ff6b6b;

            border: 1px solid rgba(229, 9, 20, 0.25);
        }


        /* OTHER */

        .other {
            background: rgba(255, 180, 0, 0.12);

            color: #ffc857;

            border: 1px solid rgba(255, 180, 0, 0.25);
        }


        /* DELETE */

        .delete-btn {
            display: inline-block;

            text-decoration: none;

            background: #e50914;

            color: #fff;

            padding: 8px 12px;

            border-radius: 6px;

            font-size: 12px;

            transition: 0.25s;

            white-space: nowrap;
        }

        .delete-btn:hover {
            background: #ff1b26;

            transform: translateY(-2px);

            box-shadow:
                0 6px 15px rgba(229, 9, 20, 0.3);
        }


        /* EMPTY */

        .empty {
            text-align: center;

            padding: 60px 20px;

            color: #999;

            font-size: 16px;
        }


        /* MOBILE */

        @media (max-width: 700px) {

            .header {
                padding: 16px;
            }

            .container {
                width: 92%;

                margin: 25px auto;
            }

            .title-section h1 {
                font-size: 25px;
            }

        }




        /* =========================
   EXPORT EXCEL BUTTON
========================= */

        .export-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 20px;

            padding: 11px 18px;

            background: linear-gradient(135deg,
                    #168f4d,
                    #0d6b38);

            color: white;

            text-decoration: none;

            border: 1px solid #20a85a;

            border-radius: 8px;

            font-size: 13px;

            font-weight: bold;

            transition: 0.3s;

            box-shadow:
                0 5px 15px rgba(22, 143, 77, 0.2);
        }


        .export-btn:hover {

            background: linear-gradient(135deg,
                    #1db45f,
                    #168f4d);

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px rgba(22, 143, 77, 0.35);
        }


        .export-btn:active {

            transform: translateY(0);
        }
    </style>

</head>


<body>


    <!-- HEADER -->

    <header class="header">

        <div class="logo">
            Movie<span>Hub</span> Pro
        </div>

        <a href="admin-dashboard.php" class="back-btn">
            ← Dashboard
        </a>

    </header>


    <!-- MAIN -->

    <div class="container">


        <div class="title-section">
            <a href="export-bookings.php" class="export-btn">
                📥 Download Excel
            </a>

            <h1>🎟️ Manage Bookings</h1>

            <p>
                View and manage all movie ticket bookings.
            </p>

        </div>


        <?php if (isset($_GET["deleted"])): ?>

            <div class="success">
                ✅ Booking deleted successfully.
            </div>

        <?php endif; ?>


        <?php
        $bookingCount = 0;

        if ($result) {
            $bookingCount = $result->num_rows;
        }
        ?>


        <div class="booking-count">

            🎟️ Total Bookings:

            <strong>
                <?php echo $bookingCount; ?>
            </strong>

        </div>


        <?php if ($result && $result->num_rows > 0): ?>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>User ID</th>

                            <th>🎬 Movie</th>

                            <th>🏢 Theatre</th>

                            <th>📅 Date</th>

                            <th>⏰ Time</th>

                            <th>💺 Seats</th>

                            <th>💰 Amount</th>

                            <th>📌 Status</th>

                            <th>Created</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php while ($booking = $result->fetch_assoc()): ?>

                            <?php

                            $status = strtolower(
                                trim($booking["booking_status"])
                            );

                            ?>


                            <tr>


                                <!-- ID -->

                                <td>
                                    #<?php
                                    echo htmlspecialchars(
                                        $booking["id"]
                                    );
                                    ?>
                                </td>


                                <!-- USER -->

                                <td>

                                    👤
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["user_id"]
                                    );
                                    ?>

                                </td>


                                <!-- MOVIE -->

                                <td>

                                    <div class="movie-name">

                                        🎬
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["movie_name"]
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- THEATRE -->

                                <td>

                                    <div class="theatre-name">

                                        🏢
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["theatre_name"]
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- DATE -->

                                <td>

                                    📅
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $booking["booking_date"]
                                        )
                                    );
                                    ?>

                                </td>


                                <!-- TIME -->

                                <td>

                                    ⏰
                                    <?php
                                    echo htmlspecialchars(
                                        $booking["booking_time"]
                                    );
                                    ?>

                                </td>


                                <!-- SEATS -->

                                <td>

                                    <span class="seats">

                                        💺
                                        <?php
                                        echo htmlspecialchars(
                                            $booking["seats"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- AMOUNT -->

                                <td>

                                    <span class="amount">

                                        ₹<?php
                                        echo number_format(
                                            $booking["total_amount"],
                                            2
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php if ($status === "confirmed"): ?>

                                        <span class="status confirmed">
                                            ✅ Confirmed
                                        </span>

                                    <?php elseif ($status === "cancelled"): ?>

                                        <span class="status cancelled">
                                            ❌ Cancelled
                                        </span>

                                    <?php else: ?>

                                        <span class="status other">
                                            ⏳
                                            <?php
                                            echo htmlspecialchars(
                                                $booking["booking_status"]
                                            );
                                            ?>
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- CREATED -->

                                <td>

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $booking["created_at"]
                                        )
                                    );
                                    ?>

                                </td>



                                <!-- ACTION -->

                                <td>

                                    <a href="booking-details.php?id=<?php echo (int) $booking["id"]; ?>" class="delete-btn"
                                        style="background:#444; margin-right:5px;">
                                        👁️ View
                                    </a>

                                    <a href="manage-bookings.php?delete=<?php echo (int) $booking["id"]; ?>" class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this booking?');">
                                        🗑️ Delete
                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="table-container">

                <div class="empty">

                    🎟️ No bookings found.

                </div>

            </div>


        <?php endif; ?>


    </div>


</body>

</html>


<?php

$conn->close();

?>