<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$movie = $_GET['movie'] ?? '';
$theatre = $_GET['theatre'] ?? '';
$date = $_GET['date'] ?? '';
$time = $_GET['time'] ?? '';
$seats = $_GET['seats'] ?? '';
$total = $_GET['total'] ?? 0;

if ($movie === '' || $theatre === '' || $date === '' || $time === '' || $seats === '') {
    die("Invalid booking details.");
}

$total = (float) $total;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment | MovieHub Pro</title>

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
                linear-gradient(rgba(0, 0, 0, .90), rgba(0, 0, 0, .96)),
                url("images/poster.jpg");

            background-size: cover;
            background-position: center;
            color: white;
        }

        .payment-container {
            width: 50%;
            max-width: 600px;
            margin: 60px auto;
        }

        h1 {
            text-align: center;
            color: #e50914;
            font-size: 40px;
            margin-bottom: 35px;
        }

        .payment-card {
            background: #151515;
            border: 1px solid #333;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 30px rgba(229, 9, 20, .25);
        }

        .booking-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .detail {
            background: #0d0d0d;
            border: 1px solid #292929;
            border-radius: 12px;
            padding: 16px;
        }

        .detail span {
            display: block;
            color: #888;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .detail strong {
            color: white;
            font-size: 15px;
        }

        .total-box {
            border-top: 1px solid #333;
            margin-top: 20px;
            padding-top: 25px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-box span {
            color: #aaa;
            font-size: 18px;
        }

        .total-box strong {
            color: #4ade80;
            font-size: 30px;
        }

        .payment-note {
            margin-top: 25px;
            padding: 15px;
            background: rgba(255, 193, 7, .08);
            border: 1px solid rgba(255, 193, 7, .25);
            border-radius: 12px;
            color: #ffc107;
            text-align: center;
        }

        .pay-btn {
            width: 100%;
            margin-top: 25px;
            padding: 16px;

            border: none;
            border-radius: 30px;

            background: #e50914;
            color: white;

            font-size: 18px;
            font-weight: 600;

            cursor: pointer;
            transition: .3s;
        }

        .pay-btn:hover {
            background: #ff1f2d;
            transform: translateY(-2px);
            box-shadow: 0 0 20px red;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #aaa;
            text-decoration: none;
        }

        .back-btn:hover {
            color: white;
        }

        @media(max-width:600px) {

            .payment-container {
                width: 94%;
                margin: 30px auto;
            }

            h1 {
                font-size: 30px;
            }

            .booking-details {
                grid-template-columns: 1fr;
            }

            .total-box {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

        }




        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 22px;
            margin: 20px;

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



        .pay-btn {
            width: 100%;
            margin-top: 25px;
            height: 50px;
            padding: 17px 25px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;

            box-sizing: border-box;

            border-radius: 12px;

            background: linear-gradient(135deg, #e50914, #b20710);
            color: white;

            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.3px;

            text-decoration: none;

            cursor: pointer;

            box-shadow:
                0 8px 20px rgba(229, 9, 20, 0.25);

            transition: all 0.3s ease;
        }

        .pay-btn:hover {
            background: linear-gradient(135deg, #ff1f2d, #e50914);

            transform: translateY(-3px);

            box-shadow:
                0 12px 30px rgba(229, 9, 20, 0.45);
        }

        .pay-btn:active {
            transform: translateY(-1px);
        }

        .pay-icon {
            font-size: 22px;
        }

        .pay-arrow {
            font-size: 24px;
            transition: transform 0.3s ease;
        }

        .pay-btn:hover .pay-arrow {
            transform: translateX(5px);
        }
    </style>

</head>

<body>

    <div class="payment-container">

        <h1>💳 Payment</h1>

        <div class="payment-card">

            <div class="booking-details">

                <div class="detail">
                    <span>🎬 Movie</span>
                    <strong>
                        <?php echo htmlspecialchars($movie); ?>
                    </strong>
                </div>

                <div class="detail">
                    <span>🏢 Theatre</span>
                    <strong>
                        <?php echo htmlspecialchars($theatre); ?>
                    </strong>
                </div>

                <div class="detail">
                    <span>📅 Date</span>
                    <strong>
                        <?php echo htmlspecialchars($date); ?>
                    </strong>
                </div>

                <div class="detail">
                    <span>⏰ Show Time</span>
                    <strong>
                        <?php echo htmlspecialchars($time); ?>
                    </strong>
                </div>

                <div class="detail">
                    <span>💺 Selected Seats</span>
                    <strong>
                        <?php echo htmlspecialchars($seats); ?>
                    </strong>
                </div>

            </div>

            <div class="total-box">

                <span>Total Amount</span>

                <strong>
                    ₹<?php echo number_format($total, 2); ?>
                </strong>

            </div>

            <div class="payment-note">
                🔒 Secure payment will be enabled here.
            </div>
            <a href="payment-checkout.php?movie=<?php echo urlencode($movie); ?>&theatre=<?php echo urlencode($theatre); ?>&date=<?php echo urlencode($date); ?>&time=<?php echo urlencode($time); ?>&seats=<?php echo urlencode($seats); ?>&total=<?php echo urlencode($total); ?>"
                class="pay-btn">

                <span class="pay-icon">💳</span>
                <span>Proceed to Secure Payment</span>
                <span class="pay-arrow">→</span>

            </a>
            <a href="javascript:history.back()" class="back-btn">
                ← Back to Seat Selection
            </a>

        </div>

    </div>

    <script>

        function startPayment() {

            alert(
                "Payment gateway will be connected here.\n\n" +
                "Real-time payment integration will be added in the final step."
            );

        }

    </script>

</body>

</html>