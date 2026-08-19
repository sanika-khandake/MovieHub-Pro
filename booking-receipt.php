<?php

session_start();

/* =========================
   USER SECURITY
========================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


/* =========================
   DATABASE CONNECTION
========================= */

require_once "database/db.php";


/* =========================
   CHECK BOOKING ID
========================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my-bookings.php");
    exit();
}

$booking_id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];


/* =========================
   GET BOOKING
   ONLY LOGGED-IN USER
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
    WHERE id = ? AND user_id = ?
");

if (!$stmt) {
    die("Booking query error: " . $conn->error);
}

$stmt->bind_param("ii", $booking_id, $user_id);

if (!$stmt->execute()) {
    die("Booking execute error: " . $stmt->error);
}

$result = $stmt->get_result();


/* =========================
   BOOKING NOT FOUND
========================= */

if ($result->num_rows === 0) {
    $stmt->close();
    header("Location: my-bookings.php");
    exit();
}


$booking = $result->fetch_assoc();

$stmt->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Booking Receipt | MovieHub Pro
    </title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            background:
                radial-gradient(circle at top,
                    #3a0808,
                    #0d0d0d 55%,
                    #000);

            color: #fff;

            min-height: 100vh;

            padding: 40px 20px;
        }


        /* =========================
           RECEIPT CONTAINER
        ========================= */

        .receipt-wrapper {

            width: 100%;

            max-width: 700px;

            margin: auto;
        }


        /* =========================
           TOP ACTIONS
        ========================= */

        .actions {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;
        }


        .back-btn,
        .print-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            padding: 11px 18px;

            border-radius: 25px;

            text-decoration: none;

            border: 1px solid #444;

            font-weight: bold;

            font-size: 13px;

            cursor: pointer;

            transition: .3s;
        }


        .back-btn {

            background: #222;

            color: #fff;
        }


        .back-btn:hover {

            background: #333;

            border-color: #666;
        }


        .print-btn {

            background: #e50914;

            color: #fff;

            border-color: #e50914;
        }


        .print-btn:hover {

            background: #b20710;

            transform: translateY(-2px);
        }


        /* =========================
           RECEIPT
        ========================= */

        .receipt {

            background: #f0e6e6;

            color: #222;

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 20px 60px rgba(0, 0, 0, .6);
        }


        /* =========================
           RECEIPT HEADER
        ========================= */

        .receipt-header {

            background:
                linear-gradient(135deg,
                    #e50914,
                    #8b0008);

            color: #fff;

            text-align: center;

            padding: 30px 20px;
        }


        .logo {

            font-size: 30px;

            font-weight: 800;

            letter-spacing: 1px;
        }


        .logo span {

            color: #fff;
        }


        .receipt-title {

            margin-top: 8px;

            font-size: 14px;

            opacity: .9;

            letter-spacing: 1px;
        }


        /* =========================
           BOOKING ID
        ========================= */

        .booking-id {

            text-align: center;

            padding: 20px;

            border-bottom: 1px dashed #ccc;
        }


        .booking-id span {

            display: block;

            color: #777;

            font-size: 12px;

            margin-bottom: 5px;
        }


        .booking-id strong {

            font-size: 22px;

            color: #e50914;
        }


        /* =========================
           MOVIE
        ========================= */

        .movie-section {

            padding: 25px;

            border-bottom: 1px solid #eee;
        }


        .movie-section h2 {

            font-size: 24px;

            margin-bottom: 20px;

            color: #111;
        }


        .movie-section h2 i {

            color: #e50914;
        }


        /* =========================
           DETAILS
        ========================= */

        .details {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 15px;
        }


        .detail {

            background: #f7f7f7;

            border: 1px solid #eee;

            border-radius: 10px;

            padding: 13px;
        }


        .detail span {

            display: block;

            color: #777;

            font-size: 11px;

            margin-bottom: 5px;
        }


        .detail strong {

            font-size: 14px;

            color: #222;

            word-break: break-word;
        }


        /* =========================
           PAYMENT
        ========================= */

        .payment-section {

            padding: 25px;

            border-bottom: 1px dashed #ccc;
        }


        .payment-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 9px 0;

            font-size: 14px;
        }


        .payment-row.total {

            border-top: 1px solid #ddd;

            margin-top: 10px;

            padding-top: 18px;
        }


        .payment-row.total span {

            font-size: 16px;

            font-weight: bold;
        }


        .payment-row.total strong {

            font-size: 24px;

            color: #e50914;
        }


        /* =========================
           STATUS
        ========================= */

        .status {

            display: inline-block;

            padding: 6px 13px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;
        }


        .confirmed {

            background: #e7f8ed;

            color: #16803c;
        }


        .cancelled {

            background: #fde8e8;

            color: #c62828;
        }


        .other {

            background: #fff4d6;

            color: #946200;
        }


        /* =========================
           FOOTER
        ========================= */

        .receipt-footer {

            text-align: center;

            padding: 25px;

            background: #fafafa;
        }


        .receipt-footer h3 {

            color: #222;

            margin-bottom: 7px;
        }


        .receipt-footer p {

            color: #777;

            font-size: 12px;

            line-height: 1.6;
        }


        .thank-you {

            margin-top: 15px;

            color: #e50914;

            font-weight: bold;

            font-size: 13px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 600px) {

            body {

                padding: 20px 12px;
            }


            .actions {

                gap: 10px;
            }


            .back-btn,
            .print-btn {

                flex: 1;

                padding: 10px;
            }


            .details {

                grid-template-columns: 1fr;
            }


            .movie-section,
            .payment-section {

                padding: 20px;
            }

        }


        /* =========================
           PRINT
        ========================= */

        @media print {

            body {

                background: #b46363;

                padding: 0;
            }


            .actions {

                display: none;
            }


            .receipt-wrapper {

                max-width: 100%;

                width: 100%;
            }


            .receipt {

                box-shadow: none;

                border-radius: 0;
            }

        }
    </style>

</head>


<body>


    <div class="receipt-wrapper">


        <!-- =========================
         ACTION BUTTONS
    ========================= -->

        <div class="actions">

            <a href="mybooking.php" class="back-btn">

                ← Back to My Bookings

            </a>


            <a href="download-ticket.php?id=<?php echo (int) $booking['id']; ?>" class="print-btn">

                🧾 Download Receipt

            </a>

        </div>


        <!-- =========================
         RECEIPT
    ========================= -->

        <div class="receipt">


            <!-- HEADER -->

            <div class="receipt-header">

                <div class="logo">

                    Movie<span>Hub</span> Pro

                </div>

                <div class="receipt-title">

                    MOVIE TICKET BOOKING RECEIPT

                </div>

            </div>


            <!-- BOOKING ID -->

            <div class="booking-id">

                <span>
                    Booking ID
                </span>

                <strong>

                    #
                    <?php
                    echo (int) $booking['id'];
                    ?>

                </strong>

            </div>


            <!-- MOVIE -->

            <div class="movie-section">

                <h2>

                    🎬
                    <?php
                    echo htmlspecialchars(
                        $booking['movie_name']
                    );
                    ?>

                </h2>


                <div class="details">


                    <!-- THEATRE -->

                    <div class="detail">

                        <span>
                            THEATRE
                        </span>

                        <strong>

                            🏢
                            <?php
                            echo htmlspecialchars(
                                $booking['theatre_name']
                            );
                            ?>

                        </strong>

                    </div>


                    <!-- DATE -->

                    <div class="detail">

                        <span>
                            DATE
                        </span>

                        <strong>

                            📅
                            <?php
                            echo htmlspecialchars(
                                $booking['booking_date']
                            );
                            ?>

                        </strong>

                    </div>


                    <!-- TIME -->

                    <div class="detail">

                        <span>
                            SHOW TIME
                        </span>

                        <strong>

                            ⏰
                            <?php
                            echo htmlspecialchars(
                                $booking['booking_time']
                            );
                            ?>

                        </strong>

                    </div>


                    <!-- SEATS -->

                    <div class="detail">

                        <span>
                            SEATS
                        </span>

                        <strong>

                            💺
                            <?php
                            echo htmlspecialchars(
                                $booking['seats']
                            );
                            ?>

                        </strong>

                    </div>


                    <!-- BOOKED ON -->

                    <div class="detail">

                        <span>
                            BOOKED ON
                        </span>

                        <strong>

                            <?php
                            echo date(
                                "d M Y, h:i A",
                                strtotime(
                                    $booking['created_at']
                                )
                            );
                            ?>

                        </strong>

                    </div>


                    <!-- STATUS -->

                    <div class="detail">

                        <span>
                            BOOKING STATUS
                        </span>


                        <?php

                        $status = strtolower(
                            trim(
                                $booking['booking_status']
                            )
                        );

                        ?>


                        <?php if ($status === 'confirmed'): ?>

                            <strong>

                                <span class="status confirmed">
                                    ✓ Confirmed
                                </span>

                            </strong>

                        <?php elseif ($status === 'cancelled'): ?>

                            <strong>

                                <span class="status cancelled">
                                    ✕ Cancelled
                                </span>

                            </strong>

                        <?php else: ?>

                            <strong>

                                <span class="status other">

                                    <?php
                                    echo htmlspecialchars(
                                        $booking['booking_status']
                                    );
                                    ?>

                                </span>

                            </strong>

                        <?php endif; ?>


                    </div>


                </div>

            </div>


            <!-- PAYMENT -->

            <div class="payment-section">


                <div class="payment-row">

                    <span>
                        Selected Seats
                    </span>

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $booking['seats']
                        );
                        ?>

                    </strong>

                </div>


                <div class="payment-row total">

                    <span>
                        Total Amount
                    </span>

                    <strong>

                        ₹
                        <?php
                        echo number_format(
                            (float) $booking['total_amount'],
                            2
                        );
                        ?>

                    </strong>

                </div>


            </div>


            <!-- FOOTER -->

            <div class="receipt-footer">

                <h3>
                    MovieHub Pro
                </h3>

                <p>
                    Please keep this receipt for your records.
                </p>

                <p>
                    This is a computer-generated booking receipt.
                </p>

                <div class="thank-you">

                    🎬 Thank you for booking with MovieHub Pro!

                </div>

            </div>


        </div>


    </div>


</body>

</html>