<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "database/db.php";

$user_id = (int) $_SESSION['user_id'];


/* =========================
   CANCEL BOOKING
========================= */

if (isset($_GET['cancel'])) {

    $booking_id = (int) $_GET['cancel'];

    if ($booking_id > 0) {

        $stmt = $conn->prepare("
            UPDATE bookings
            SET booking_status = 'Cancelled'
            WHERE id = ? AND user_id = ?
        ");

        if (!$stmt) {
            die("Cancel query error: " . $conn->error);
        }

        $stmt->bind_param("ii", $booking_id, $user_id);

        $stmt->execute();

        $stmt->close();
    }

    header("Location: mybooking.php");
    exit();
}


/* =========================
   GET USER BOOKINGS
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
    WHERE user_id = ?
    ORDER BY id DESC
");

if (!$stmt) {
    die("Booking query error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);

if (!$stmt->execute()) {
    die("Booking execute error: " . $stmt->error);
}

$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings | MovieHub Pro</title>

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
            background:
                linear-gradient(rgba(0, 0, 0, .88),
                    rgba(0, 0, 0, .95)),
                url("images/poster.jpg");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            color: #fff;
            min-height: 100vh;
        }


        /* =========================
           MAIN CONTAINER
        ========================= */

        .booking-container {

            width: 90%;

            max-width: 1000px;

            margin: 60px auto;

            padding-bottom: 40px;
        }


        /* =========================
           PAGE TITLE
        ========================= */

        .page-title {

            text-align: center;

            margin-bottom: 30px;
        }

        .page-title h1 {

            font-size: 42px;

            color: #e50914;

            text-shadow:
                0 0 15px rgba(229, 9, 20, .7);
        }

        .page-title p {

            color: #aaa;

            margin-top: 12px;

            font-size: 15px;
        }


        /* =========================
           BOOKING CARD
        ========================= */

        .booking-card {

            background:
                linear-gradient(145deg,
                    rgba(30, 30, 30, .98),
                    rgba(15, 15, 15, .98));

            border: 1px solid #333;

            border-radius: 20px;

            margin-bottom: 25px;

            overflow: hidden;

            box-shadow:
                0 0 25px rgba(229, 9, 20, .18);

            transition: .3s;
        }

        .booking-card:hover {

            transform: translateY(-5px);

            border-color: #e50914;

            box-shadow:
                0 0 30px rgba(229, 9, 20, .35);
        }


        /* =========================
           CARD HEADER
        ========================= */

        .booking-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 18px 25px;

            background: #181818;

            border-bottom: 1px solid #333;
        }

        .booking-id {

            color: #aaa;

            font-size: 13px;
        }

        .booking-id strong {

            color: #fff;
        }


        /* =========================
           STATUS
        ========================= */

        .status {

            padding: 7px 15px;

            border-radius: 30px;

            font-size: 12px;

            font-weight: 600;
        }

        .confirmed {

            background: rgba(34, 197, 94, .15);

            color: #4ade80;

            border: 1px solid rgba(34, 197, 94, .3);
        }

        .cancelled {

            background: rgba(239, 68, 68, .15);

            color: #f87171;

            border: 1px solid rgba(239, 68, 68, .3);
        }


        /* =========================
           CARD BODY
        ========================= */

        .booking-body {

            padding: 25px;
        }


        .movie-name {

            font-size: 25px;

            font-weight: 700;

            color: #fff;

            margin-bottom: 20px;
        }

        .movie-name i {

            color: #e50914;

            margin-right: 8px;
        }


        /* =========================
           DETAILS GRID
        ========================= */

        .details-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 25px;
        }


        .detail-box {

            background: #111;

            border: 1px solid #292929;

            padding: 15px;

            border-radius: 12px;
        }

        .detail-box span {

            display: block;

            color: #888;

            font-size: 12px;

            margin-bottom: 6px;
        }

        .detail-box strong {

            color: #eee;

            font-size: 14px;
        }

        .detail-box i {

            color: #e50914;

            margin-right: 7px;
        }


        /* =========================
           SEATS + PRICE
        ========================= */

        .bottom-info {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding-top: 20px;

            border-top: 1px solid #2d2d2d;
        }

        .seats {

            color: #ccc;

            font-size: 14px;
        }

        .seats strong {

            color: #fff;
        }

        .amount {

            color: #4ade80;

            font-size: 23px;

            font-weight: 700;
        }


        /* =========================
           ACTIONS
        ========================= */

        .actions {

            display: flex;

            gap: 12px;

            margin-top: 22px;
        }

        .action-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            padding: 11px 18px;

            border-radius: 25px;

            text-decoration: none;

            border: none;

            cursor: pointer;

            font-size: 13px;

            font-weight: 600;

            transition: .3s;
        }


        .download-btn {

            background: #2563eb;

            color: #fff;
        }

        .download-btn:hover {

            background: #1d4ed8;

            transform: translateY(-2px);
        }


        .cancel-btn {

            background: #dc2626;

            color: #fff;
        }

        .cancel-btn:hover {

            background: #b91c1c;

            transform: translateY(-2px);
        }


        .cancelled-btn {

            background: #333;

            color: #777;

            cursor: not-allowed;
        }


        /* =========================
           EMPTY
        ========================= */

        .empty-bookings {

            text-align: center;

            background: #151515;

            border: 1px solid #292929;

            border-radius: 20px;

            padding: 70px 20px;
        }

        .empty-bookings i {

            font-size: 65px;

            color: #555;

            margin-bottom: 20px;
        }

        .empty-bookings h2 {

            margin-bottom: 10px;
        }

        .empty-bookings p {

            color: #888;

            margin-bottom: 25px;
        }

        .browse-btn {

            display: inline-block;

            padding: 12px 25px;

            background: #e50914;

            color: white;

            text-decoration: none;

            border-radius: 25px;

            font-weight: 600;

            transition: .3s;
        }

        .browse-btn:hover {

            background: #b20710;

            transform: translateY(-2px);
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 800px) {

            .details-grid {

                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media(max-width: 600px) {

            .booking-container {

                width: 94%;

                margin-top: 30px;
            }

            .page-title h1 {

                font-size: 30px;
            }

            .details-grid {

                grid-template-columns: 1fr;
            }

            .booking-header {

                align-items: flex-start;

                gap: 10px;

                flex-direction: column;
            }

            .bottom-info {

                align-items: flex-start;

                gap: 15px;

                flex-direction: column;
            }

            .actions {

                flex-direction: column;
            }

            .action-btn {

                width: 100%;
            }

        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 22px;
            margin: 40px;

            background: rgba(255, 255, 255, 0.08);
            color: #fff;

            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 30px;

            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;

            cursor: pointer;
            text-decoration: none;

            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);

            transition: all 0.35s ease;
        }

        .back-btn:hover {
            background: #e50914;
            border-color: #e50914;
            transform: translateX(-6px) scale(1.04);

            box-shadow:
                0 0 15px rgba(229, 9, 20, 0.5),
                0 0 30px rgba(229, 9, 20, 0.25);
        }

        .back-btn:active {
            transform: translateX(-3px) scale(0.98);
        }
    </style>

</head>


<body>


    <?php include 'includes/navbar.php'; ?>


    <div class="booking-container">
        <div><button onclick="history.back()" class="back-btn">← Back</button></div>

        <div class="page-title">

            <h1>
                🎟️ My Bookings
            </h1>

            <p>
                View and manage all your MovieHub Pro bookings
            </p>

        </div>


        <?php if ($result && $result->num_rows > 0): ?>


            <?php while ($booking = $result->fetch_assoc()): ?>


                <div class="booking-card">


                    <!-- HEADER -->

                    <div class="booking-header">

                        <div class="booking-id">

                            Booking ID :
                            <strong>
                                #
                                <?php echo (int) $booking['id']; ?>
                            </strong>

                        </div>


                        <?php

                        $status =
                            $booking['booking_status'] ?? 'Confirmed';

                        if (strtolower($status) === 'confirmed'):

                            ?>

                            <span class="status confirmed">
                                ✓ Confirmed
                            </span>

                        <?php else: ?>

                            <span class="status cancelled">
                                ✕
                                <?php echo htmlspecialchars($status); ?>
                            </span>

                        <?php endif; ?>


                    </div>


                    <!-- BODY -->

                    <div class="booking-body">


                        <div class="movie-name">

                            <i class="fa-solid fa-film"></i>

                            <?php
                            echo htmlspecialchars(
                                $booking['movie_name']
                            );
                            ?>

                        </div>


                        <div class="details-grid">


                            <div class="detail-box">

                                <span>
                                    Theatre
                                </span>

                                <strong>

                                    <i class="fa-solid fa-building"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking['theatre_name']
                                    );
                                    ?>

                                </strong>

                            </div>


                            <div class="detail-box">

                                <span>
                                    Date
                                </span>

                                <strong>

                                    <i class="fa-solid fa-calendar"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking['booking_date']
                                    );
                                    ?>

                                </strong>

                            </div>


                            <div class="detail-box">

                                <span>
                                    Show Time
                                </span>

                                <strong>

                                    <i class="fa-solid fa-clock"></i>

                                    <?php
                                    echo htmlspecialchars(
                                        $booking['booking_time']
                                    );
                                    ?>

                                </strong>

                            </div>


                        </div>


                        <div class="bottom-info">


                            <div class="seats">

                                💺 Seats :
                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $booking['seats']
                                    );
                                    ?>
                                </strong>

                            </div>


                            <div class="amount">

                                ₹
                                <?php
                                echo number_format(
                                    (float) $booking['total_amount'],
                                    2
                                );
                                ?>

                            </div>


                        </div>


                        <!-- ACTIONS -->

                        <div class="actions">


                            <!-- Download / Print Ticket -->

                            <a href="booking-receipt.php?id=<?php echo (int) $booking['id']; ?>"
                                class="action-btn download-btn">
                                <i class="fa-solid fa-receipt"></i>
                                Download Receipt
                            </a>


                            <?php if (
                                strtolower($status)
                                === 'confirmed'
                            ): ?>


                                <a href="mybooking.php?cancel=<?php echo (int) $booking['id']; ?>" class="action-btn cancel-btn"
                                    onclick="return confirm(
                                    'Are you sure you want to cancel this booking?'
                                );">

                                    <i class="fa-solid fa-xmark"></i>

                                    Cancel Booking

                                </a>


                            <?php else: ?>


                                <span class="action-btn cancelled-btn">

                                    <i class="fa-solid fa-ban"></i>

                                    Booking Cancelled

                                </span>


                            <?php endif; ?>


                        </div>


                    </div>


                </div>


            <?php endwhile; ?>


        <?php else: ?>


            <div class="empty-bookings">

                <i class="fa-solid fa-ticket"></i>

                <h2>
                    No Bookings Yet
                </h2>

                <p>
                    You haven't booked any movie tickets yet.
                </p>

                <a href="movies.php" class="browse-btn">

                    🎬 Browse Movies

                </a>

            </div>


        <?php endif; ?>


    </div>


    <script>

        function downloadTicket(bookingId) {
            if (!bookingId || bookingId <= 0) {
                alert("Invalid booking ID.");
                return;
            }

            window.location.href =
                "download-ticket.php?id=" + encodeURIComponent(bookingId);
        }
    </script>


    <?php include 'includes/footer.php'; ?>


</body>

</html>

<?php

$stmt->close();

?>