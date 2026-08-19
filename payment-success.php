<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


/* =====================================================
   GET BOOKING DETAILS
===================================================== */

$movie = $_GET['movie'] ?? '';
$theatre = $_GET['theatre'] ?? '';
$date = $_GET['date'] ?? '';
$time = $_GET['time'] ?? '';
$seats = $_GET['seats'] ?? '';
$total = $_GET['total'] ?? '0';

$paymentId = $_GET['payment_id'] ?? '';
$orderId = $_GET['order_id'] ?? '';


$total = (float) $total;


/* =====================================================
   CHECK DETAILS
===================================================== */

if (
    $movie === '' ||
    $theatre === '' ||
    $date === '' ||
    $time === '' ||
    $seats === '' ||
    $paymentId === ''
) {
    die("Invalid booking details.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Successful | MovieHub Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }


        body {

            min-height: 100vh;

            background:
                linear-gradient(rgba(0, 0, 0, .90),
                    rgba(0, 0, 0, .96)),
                url("images/poster.jpg");

            background-size: cover;

            background-position: center;

            color: white;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px 15px;

        }


        .container {

            width: 100%;

            max-width: 750px;

        }


        /* =================================================
           SUCCESS ICON
        ================================================= */

        .success-icon {

            width: 95px;

            height: 95px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #22c55e;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 50px;

            box-shadow:
                0 0 40px rgba(34, 197, 94, .45);

            animation: pop .5s ease;

        }


        @keyframes pop {

            0% {
                transform: scale(.3);
                opacity: 0;
            }

            70% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }

        }


        /* =================================================
           TITLE
        ================================================= */

        h1 {

            text-align: center;

            color: #4ade80;

            font-size: 36px;

            margin-bottom: 8px;

        }


        .subtitle {

            text-align: center;

            color: #aaa;

            margin-bottom: 30px;

        }


        /* =================================================
           SUCCESS CARD
        ================================================= */

        .success-card {

            background: #151515;

            border: 1px solid #333;

            border-radius: 20px;

            padding: 28px;

            box-shadow:
                0 0 35px rgba(0, 0, 0, .5);

        }


        .success-card h2 {

            text-align: center;

            margin-bottom: 25px;

            font-size: 22px;

        }


        /* =================================================
           BOOKING DETAILS
        ================================================= */

        .details {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 14px;

        }


        .detail {

            background: #0d0d0d;

            border: 1px solid #292929;

            border-radius: 12px;

            padding: 15px;

        }


        .detail span {

            display: block;

            color: #888;

            font-size: 12px;

            margin-bottom: 5px;

        }


        .detail strong {

            display: block;

            color: white;

            font-size: 14px;

            word-break: break-word;

        }


        /* =================================================
           TOTAL
        ================================================= */

        .total {

            margin-top: 22px;

            padding: 18px 0;

            border-top: 1px solid #333;

            border-bottom: 1px solid #333;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .total span {

            color: #aaa;

            font-size: 17px;

        }


        .total strong {

            color: #4ade80;

            font-size: 28px;

        }


        /* =================================================
           PAYMENT INFORMATION
        ================================================= */

        .payment-info {

            margin-top: 20px;

            padding: 17px;

            background: #0d0d0d;

            border: 1px solid #292929;

            border-radius: 12px;

        }


        .payment-info p {

            color: #aaa;

            font-size: 13px;

            margin-bottom: 8px;

        }


        .payment-info strong {

            color: white;

            word-break: break-all;

            font-size: 13px;

        }


        /* =================================================
           STATUS
        ================================================= */

        .status {

            margin-top: 20px;

            padding: 14px;

            border-radius: 10px;

            background: rgba(34, 197, 94, .10);

            border: 1px solid rgba(34, 197, 94, .35);

            text-align: center;

            color: #4ade80;

            font-weight: 600;

        }


        /* =================================================
           BUTTONS
        ================================================= */

        .buttons {

            display: flex;

            gap: 12px;

            margin-top: 25px;

        }


        .btn {

            flex: 1;

            padding: 14px;

            border-radius: 30px;

            text-decoration: none;

            text-align: center;

            font-weight: 600;

            transition: .3s;

        }


        .home-btn {

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b20710);

            color: white;

        }


        .booking-btn {

            border: 1px solid #555;

            color: white;

            background: #222;

        }


        .btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 8px 25px rgba(229, 9, 20, .25);

        }


        /* =================================================
           MOBILE
        ================================================= */

        @media(max-width:600px) {

            body {

                padding: 20px 12px;

            }


            h1 {

                font-size: 28px;

            }


            .success-icon {

                width: 80px;

                height: 80px;

                font-size: 40px;

            }


            .success-card {

                padding: 20px;

            }


            .details {

                grid-template-columns: 1fr;

            }


            .total strong {

                font-size: 23px;

            }


            .buttons {

                flex-direction: column;

            }

        }
    </style>

</head>


<body>


    <div class="container">


        <!-- =================================================
         SUCCESS ICON
    ================================================= -->

        <div class="success-icon">

            ✓

        </div>


        <!-- =================================================
         TITLE
    ================================================= -->

        <h1>

            Payment Successful!

        </h1>


        <p class="subtitle">

            Your movie ticket has been booked successfully 🎬

        </p>


        <!-- =================================================
         SUCCESS CARD
    ================================================= -->

        <div class="success-card">


            <h2>

                🎟️ Booking Confirmation

            </h2>


            <!-- =================================================
             BOOKING DETAILS
        ================================================= -->

            <div class="details">


                <div class="detail">

                    <span>Movie</span>

                    <strong>

                        <?php
                        echo htmlspecialchars($movie);
                        ?>

                    </strong>

                </div>


                <div class="detail">

                    <span>Theatre</span>

                    <strong>

                        <?php
                        echo htmlspecialchars($theatre);
                        ?>

                    </strong>

                </div>


                <div class="detail">

                    <span>Date</span>

                    <strong>

                        <?php
                        echo htmlspecialchars($date);
                        ?>

                    </strong>

                </div>


                <div class="detail">

                    <span>Show Time</span>

                    <strong>

                        <?php
                        echo htmlspecialchars($time);
                        ?>

                    </strong>

                </div>


                <div class="detail">

                    <span>Selected Seats</span>

                    <strong>

                        <?php
                        echo htmlspecialchars($seats);
                        ?>

                    </strong>

                </div>


                <div class="detail">

                    <span>Booking Status</span>

                    <strong style="color:#4ade80;">

                        Confirmed ✓

                    </strong>

                </div>


            </div>


            <!-- =================================================
             TOTAL
        ================================================= -->

            <div class="total">

                <span>

                    Total Paid

                </span>

                <strong>

                    ₹<?php
                    echo number_format($total, 2);
                    ?>

                </strong>

            </div>


            <!-- =================================================
             PAYMENT INFORMATION
        ================================================= -->

            <div class="payment-info">


                <p>

                    Payment ID

                </p>

                <strong>

                    <?php
                    echo htmlspecialchars($paymentId);
                    ?>

                </strong>


                <br><br>


                <p>

                    Order ID

                </p>

                <strong>

                    <?php
                    echo htmlspecialchars($orderId);
                    ?>

                </strong>


            </div>


            <!-- =================================================
             STATUS
        ================================================= -->

            <div class="status">

                ✅ Payment Verified Successfully

            </div>


            <!-- =================================================
             BUTTONS
        ================================================= -->

            <div class="buttons">


                <a href="index.php" class="btn home-btn">

                    🏠 Back to Home

                </a>


                <a href="mybooking.php" class="btn booking-btn">

                    🎟️ My Bookings

                </a>


            </div>


        </div>


    </div>


</body>

</html>