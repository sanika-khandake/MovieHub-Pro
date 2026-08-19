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
   CHECK BOOKING ID
========================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: manage-bookings.php");
    exit();
}

$id = (int) $_GET["id"];


/* =========================
   FETCH BOOKING
========================= */

$stmt = $conn->prepare("
    SELECT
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
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: manage-bookings.php");
    exit();
}

$booking = $result->fetch_assoc();

$stmt->close();

$status = strtolower(trim($booking["booking_status"]));

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Booking Details | MovieHub Pro</title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            min-height: 100vh;

            background:
                radial-gradient(circle at top right,
                    rgba(229, 9, 20, 0.15),
                    transparent 35%),
                #0d0d0d;

            color: white;

            padding: 40px;
        }


        .container {

            width: 100%;

            max-width: 900px;

            margin: auto;

            background:
                linear-gradient(145deg,
                    #1c1c1c,
                    #111);

            border: 1px solid #333;

            border-radius: 18px;

            padding: 30px;

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.6);
        }


        .header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            padding-bottom: 25px;

            margin-bottom: 30px;

            border-bottom: 1px solid #333;
        }


        .header h1 {

            font-size: 30px;

        }


        .header h1 span {

            color: #e50914;

        }


        .header p {

            color: #888;

            margin-top: 6px;

            font-size: 13px;
        }


        .back-btn {

            text-decoration: none;

            color: white;

            background: #292929;

            padding: 11px 18px;

            border-radius: 8px;

            transition: 0.3s;

            white-space: nowrap;
        }


        .back-btn:hover {

            background: #e50914;

        }


        .booking-id {

            background:
                rgba(229, 9, 20, 0.12);

            border:
                1px solid rgba(229, 9, 20, 0.3);

            padding: 15px;

            border-radius: 10px;

            margin-bottom: 25px;

            color: #ddd;
        }


        .booking-id strong {

            color: #e50914;

            font-size: 18px;

        }


        .details {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 18px;

        }


        .detail-card {

            background: #171717;

            border: 1px solid #333;

            border-radius: 12px;

            padding: 18px;

        }


        .detail-card.full {

            grid-column: 1 / -1;

        }


        .label {

            color: #888;

            font-size: 12px;

            margin-bottom: 8px;

        }


        .value {

            color: white;

            font-size: 16px;

            font-weight: bold;

        }


        .movie {

            color: #ff4d55;

        }


        .amount {

            color: #48e88b;

            font-size: 20px;

        }


        .seats {

            display: inline-block;

            background: #292929;

            border: 1px solid #444;

            padding: 7px 12px;

            border-radius: 7px;

        }


        .status {

            display: inline-block;

            padding: 7px 14px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .confirmed {

            background: rgba(0, 180, 80, 0.14);

            color: #48e88b;

            border: 1px solid rgba(0, 180, 80, 0.3);

        }


        .cancelled {

            background: rgba(229, 9, 20, 0.14);

            color: #ff6b6b;

            border: 1px solid rgba(229, 9, 20, 0.3);

        }


        .failed {

            background: rgba(255, 170, 0, 0.12);

            color: #ffc857;

            border: 1px solid rgba(255, 170, 0, 0.3);

        }


        .other {

            background: #292929;

            color: #ccc;

            border: 1px solid #444;

        }


        @media(max-width:650px) {

            body {

                padding: 20px;

            }


            .container {

                padding: 20px;

            }


            .header {

                flex-direction: column;

                align-items: flex-start;

            }


            .details {

                grid-template-columns: 1fr;

            }


            .detail-card.full {

                grid-column: auto;

            }

        }
    </style>

</head>


<body>


    <div class="container">


        <!-- HEADER -->

        <div class="header">

            <div>

                <h1>
                    🎟️ Booking <span>Details</span>
                </h1>

                <p>
                    View complete booking information
                </p>

            </div>


            <a href="manage-bookings.php" class="back-btn">
                ← Back to Bookings
            </a>

        </div>


        <!-- BOOKING ID -->

        <div class="booking-id">

            Booking ID:

            <strong>
                #
                <?php echo (int) $booking["id"]; ?>
            </strong>

        </div>


        <!-- DETAILS -->

        <div class="details">


            <!-- USER -->

            <div class="detail-card">

                <div class="label">
                    👤 USER ID
                </div>

                <div class="value">

                    User #
                    <?php
                    echo (int) $booking["user_id"];
                    ?>

                </div>

            </div>


            <!-- MOVIE -->

            <div class="detail-card">

                <div class="label">
                    🎬 MOVIE
                </div>

                <div class="value movie">

                    <?php
                    echo htmlspecialchars(
                        $booking["movie_name"]
                    );
                    ?>

                </div>

            </div>


            <!-- THEATRE -->

            <div class="detail-card full">

                <div class="label">
                    🏢 THEATRE
                </div>

                <div class="value">

                    <?php
                    echo htmlspecialchars(
                        $booking["theatre_name"]
                    );
                    ?>

                </div>

            </div>


            <!-- DATE -->

            <div class="detail-card">

                <div class="label">
                    📅 BOOKING DATE
                </div>

                <div class="value">

                    <?php
                    echo date(
                        "d M Y",
                        strtotime(
                            $booking["booking_date"]
                        )
                    );
                    ?>

                </div>

            </div>


            <!-- TIME -->

            <div class="detail-card">

                <div class="label">
                    ⏰ SHOW TIME
                </div>

                <div class="value">

                    <?php
                    echo htmlspecialchars(
                        $booking["booking_time"]
                    );
                    ?>

                </div>

            </div>


            <!-- SEATS -->

            <div class="detail-card">

                <div class="label">
                    💺 SELECTED SEATS
                </div>

                <div class="value">

                    <span class="seats">

                        <?php
                        echo htmlspecialchars(
                            $booking["seats"]
                        );
                        ?>

                    </span>

                </div>

            </div>


            <!-- AMOUNT -->

            <div class="detail-card">

                <div class="label">
                    💰 TOTAL AMOUNT
                </div>

                <div class="value amount">

                    ₹
                    <?php
                    echo number_format(
                        (float) $booking["total_amount"],
                        2
                    );
                    ?>

                </div>

            </div>


            <!-- STATUS -->

            <div class="detail-card">

                <div class="label">
                    📌 BOOKING STATUS
                </div>

                <div class="value">

                    <?php if ($status === "confirmed"): ?>

                        <span class="status confirmed">
                            ✅ Confirmed
                        </span>

                    <?php elseif ($status === "cancelled"): ?>

                        <span class="status cancelled">
                            ❌ Cancelled
                        </span>

                    <?php elseif ($status === "failed"): ?>

                        <span class="status failed">
                            ⚠️ Failed
                        </span>

                    <?php else: ?>

                        <span class="status other">

                            <?php
                            echo htmlspecialchars(
                                $booking["booking_status"]
                            );
                            ?>

                        </span>

                    <?php endif; ?>

                </div>

            </div>


            <!-- CREATED -->

            <div class="detail-card">

                <div class="label">
                    🕒 BOOKED ON
                </div>

                <div class="value">

                    <?php
                    echo date(
                        "d M Y, h:i A",
                        strtotime(
                            $booking["created_at"]
                        )
                    );
                    ?>

                </div>

            </div>


        </div>


    </div>


</body>

</html>


<?php

$conn->close();

?>