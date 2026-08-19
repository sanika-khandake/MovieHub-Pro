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

$total = (float) $total;

if (
    $movie === '' ||
    $theatre === '' ||
    $date === '' ||
    $time === '' ||
    $seats === ''
) {
    die("Invalid payment details.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Checkout | MovieHub Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- RAZORPAY CHECKOUT -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>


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
                linear-gradient(rgba(0, 0, 0, .88),
                    rgba(0, 0, 0, .96)),
                url("images/poster.jpg");

            background-size: cover;

            background-position: center;

            color: white;
        }


        .container {

            width: 90%;

            max-width: 850px;

            margin: 50px auto;
        }


        h1 {

            text-align: center;

            color: #e50914;

            font-size: 38px;

            margin-bottom: 10px;
        }


        .subtitle {

            text-align: center;

            color: #aaa;

            margin-bottom: 30px;
        }


        /* ================================
           BOOKING SUMMARY
        ================================= */

        .summary {

            background: #151515;

            border: 1px solid #333;

            border-radius: 18px;

            padding: 22px;

            margin-bottom: 25px;

            box-shadow:
                0 0 25px rgba(229, 9, 20, .15);
        }


        .summary h2 {

            color: #fff;

            margin-bottom: 15px;

            font-size: 20px;
        }


        .summary-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 12px;
        }


        .summary-item {

            background: #0d0d0d;

            border-radius: 10px;

            padding: 12px;

            border: 1px solid #292929;
        }


        .summary-item span {

            display: block;

            color: #888;

            font-size: 12px;

            margin-bottom: 4px;
        }


        .summary-item strong {

            font-size: 14px;
        }


        .amount {

            margin-top: 18px;

            padding-top: 18px;

            border-top: 1px solid #333;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }


        .amount span {

            color: #aaa;

            font-size: 17px;
        }


        .amount strong {

            color: #4ade80;

            font-size: 27px;
        }


        /* ================================
           PAYMENT METHODS
        ================================= */

        .payment-box {

            background: #151515;

            border: 1px solid #333;

            border-radius: 18px;

            padding: 25px;
        }


        .payment-box h2 {

            margin-bottom: 8px;
        }


        .payment-box>p {

            color: #999;

            margin-bottom: 20px;
        }


        /* ================================
           PAYMENT OPTION
        ================================= */

        .payment-option {

            display: flex;

            align-items: center;

            gap: 18px;

            padding: 20px;

            background: #292929;

            border: 1px solid #3a3a3a;

            border-radius: 15px;

            margin-bottom: 15px;

            cursor: pointer;

            transition: .3s;
        }


        .payment-option:hover {

            border-color: #e50914;

            transform: translateY(-2px);

            box-shadow:
                0 5px 20px rgba(229, 9, 20, .15);
        }


        .payment-option input {

            width: 20px;

            height: 20px;

            accent-color: #e50914;
        }


        .payment-icon {

            width: 58px;

            height: 58px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #111;

            border-radius: 12px;

            font-size: 28px;
        }


        .payment-text strong {

            display: block;

            font-size: 18px;
        }


        .payment-text span {

            color: #999;

            font-size: 13px;
        }


        /* ================================
           PAYMENT FORMS
        ================================= */

        .payment-form {

            display: none;

            margin-top: 20px;

            padding: 22px;

            background: #0d0d0d;

            border-radius: 15px;

            border: 1px solid #333;
        }


        .payment-form.active {

            display: block;
        }


        .payment-form h3 {

            margin-bottom: 18px;

            color: #e50914;
        }


        .input-group {

            margin-bottom: 15px;
        }


        .input-group label {

            display: block;

            color: #aaa;

            font-size: 13px;

            margin-bottom: 6px;
        }


        .input-group input,
        .input-group select {

            width: 100%;

            padding: 13px;

            border-radius: 9px;

            border: 1px solid #444;

            background: #181818;

            color: white;

            outline: none;
        }


        .input-group input:focus,
        .input-group select:focus {

            border-color: #e50914;
        }


        /* ================================
           PAY BUTTON
        ================================= */

        .pay-now {

            width: 100%;

            margin-top: 20px;

            padding: 16px;

            border: none;

            border-radius: 30px;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b20710);

            color: white;

            font-size: 18px;

            font-weight: 600;

            cursor: pointer;

            transition: .3s;
        }


        .pay-now:hover {

            transform: translateY(-3px);

            box-shadow:
                0 10px 30px rgba(229, 9, 20, .4);
        }


        /* ================================
           BACK BUTTON
        ================================= */

        .back {

            display: block;

            width: fit-content;

            margin: 20px auto 0;

            padding: 11px 22px;

            border: 1px solid #555;

            border-radius: 30px;

            color: white;

            text-decoration: none;
        }


        .back:hover {

            background: #e50914;

            border-color: #e50914;
        }


        /* ================================
           MOBILE
        ================================= */

        @media(max-width:600px) {

            .container {

                width: 94%;

                margin: 30px auto;
            }


            h1 {

                font-size: 30px;
            }


            .summary-grid {

                grid-template-columns: 1fr;
            }

        }
    </style>

</head>


<body>


    <div class="container">


        <h1>💳 Choose Payment Method</h1>


        <p class="subtitle">
            Select your preferred payment method
        </p>


        <!-- =====================================
         BOOKING SUMMARY
    ====================================== -->

        <div class="summary">

            <h2>🎬 Booking Summary</h2>


            <div class="summary-grid">


                <div class="summary-item">

                    <span>Movie</span>

                    <strong>
                        <?php echo htmlspecialchars($movie); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Theatre</span>

                    <strong>
                        <?php echo htmlspecialchars($theatre); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Date</span>

                    <strong>
                        <?php echo htmlspecialchars($date); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Show Time</span>

                    <strong>
                        <?php echo htmlspecialchars($time); ?>
                    </strong>

                </div>


                <div class="summary-item">

                    <span>Selected Seats</span>

                    <strong>
                        <?php echo htmlspecialchars($seats); ?>
                    </strong>

                </div>


            </div>


            <div class="amount">

                <span>Total Amount</span>

                <strong>
                    ₹<?php echo number_format($total, 2); ?>
                </strong>

            </div>


        </div>


        <!-- =====================================
         PAYMENT BOX
    ====================================== -->

        <div class="payment-box">


            <h2>💰 Payment Method</h2>


            <p>
                Select one payment option
            </p>


            <!-- =====================================
             CARD
        ====================================== -->

            <label class="payment-option">

                <input type="radio" name="payment" value="card" onclick="showPayment('card')">


                <div class="payment-icon">
                    💳
                </div>


                <div class="payment-text">

                    <strong>
                        Credit / Debit Card
                    </strong>

                    <span>
                        Visa, Mastercard, RuPay
                    </span>

                </div>

            </label>


            <!-- =====================================
             UPI
        ====================================== -->

            <label class="payment-option">

                <input type="radio" name="payment" value="upi" onclick="showPayment('upi')">


                <div class="payment-icon">
                    📱
                </div>


                <div class="payment-text">

                    <strong>
                        UPI
                    </strong>

                    <span>
                        Google Pay, PhonePe, Paytm
                    </span>

                </div>

            </label>


            <!-- =====================================
             NET BANKING
        ====================================== -->

            <label class="payment-option">

                <input type="radio" name="payment" value="netbanking" onclick="showPayment('netbanking')">


                <div class="payment-icon">
                    🏦
                </div>


                <div class="payment-text">

                    <strong>
                        Net Banking
                    </strong>

                    <span>
                        Select your preferred bank
                    </span>

                </div>

            </label>



            <!-- =====================================
             CARD FORM
        ====================================== -->

            <div id="card-form" class="payment-form">

                <h3>
                    💳 Card Payment
                </h3>


                <p style="color:#999; font-size:13px;">

                    You will securely enter your card
                    details in Razorpay Checkout.

                </p>


                <button type="button" class="pay-now" onclick="makePayment()">

                    Pay ₹<?php echo number_format($total, 2); ?>

                </button>

            </div>



            <!-- =====================================
             UPI FORM
        ====================================== -->

            <div id="upi-form" class="payment-form">

                <h3>
                    📱 UPI Payment
                </h3>


                <p style="color:#999; font-size:13px;">

                    Google Pay, PhonePe, Paytm and
                    other UPI methods will appear
                    in Razorpay Checkout.

                </p>


                <button type="button" class="pay-now" onclick="makePayment()">

                    Pay ₹<?php echo number_format($total, 2); ?>

                </button>

            </div>



            <!-- =====================================
             NET BANKING FORM
        ====================================== -->

            <div id="netbanking-form" class="payment-form">

                <h3>
                    🏦 Net Banking
                </h3>


                <p style="color:#999; font-size:13px;">

                    Select your bank securely inside
                    Razorpay Checkout.

                </p>


                <button type="button" class="pay-now" onclick="makePayment()">

                    Pay ₹<?php echo number_format($total, 2); ?>

                </button>

            </div>


        </div>


        <a href="javascript:history.back()" class="back">

            ← Back to Payment

        </a>


    </div>



    <!-- =========================================
     JAVASCRIPT
========================================= -->
    <script>

        /* =====================================================
           SHOW PAYMENT FORM
        ===================================================== */

        function showPayment(type) {

            document
                .querySelectorAll('.payment-form')
                .forEach(function (form) {

                    form.classList.remove('active');

                });


            const selectedForm =
                document.getElementById(
                    type + '-form'
                );


            if (selectedForm) {

                selectedForm.classList.add('active');

            }

        }


        /* =====================================================
           RAZORPAY PAYMENT
        ===================================================== */

        function makePayment() {


            const amount =
                <?php echo json_encode($total); ?>;


            const movie =
                <?php echo json_encode($movie); ?>;


            const theatre =
                <?php echo json_encode($theatre); ?>;


            const date =
                <?php echo json_encode($date); ?>;


            const time =
                <?php echo json_encode($time); ?>;


            const seats =
                <?php echo json_encode($seats); ?>;



            /* =================================================
               CHECK AMOUNT
            ================================================= */

            if (!amount || amount <= 0) {

                alert(
                    "Invalid payment amount."
                );

                return;

            }



            /* =================================================
               CREATE RAZORPAY ORDER
            ================================================= */

            fetch(
                "create-order.php",
                {

                    method: "POST",

                    headers: {

                        "Content-Type":
                            "application/json"

                    },

                    body: JSON.stringify({

                        amount: amount

                    })

                }

            )


                .then(function (response) {

                    return response.text();

                })


                .then(function (text) {


                    console.log(
                        "CREATE ORDER RESPONSE:",
                        text
                    );


                    let data;


                    try {

                        data =
                            JSON.parse(text);

                    }

                    catch (error) {

                        console.error(
                            "Invalid JSON:",
                            text
                        );


                        alert(
                            "create-order.php ने valid response दिला नाही."
                        );


                        return;

                    }



                    /* =============================================
                       ORDER ERROR
                    ============================================= */

                    if (!data.success) {

                        alert(

                            "Order creation failed:\n" +
                            data.message

                        );

                        return;

                    }



                    /* =============================================
                       RAZORPAY OPTIONS
                    ============================================= */

                    const options = {


                        key:
                            data.key_id,


                        amount:
                            data.amount,


                        currency:
                            data.currency,


                        name:
                            "MovieHub Pro",


                        description:
                            movie +
                            " Movie Ticket",


                        order_id:
                            data.order_id,


                        notes: {

                            movie:
                                movie,

                            theatre:
                                theatre,

                            date:
                                date,

                            time:
                                time,

                            seats:
                                seats

                        },


                        theme: {

                            color:
                                "#e50914"

                        },


                        /* =========================================
                           PAYMENT SUCCESS
                        ========================================= */

                        handler:
                            function (response) {


                                console.log(
                                    "RAZORPAY SUCCESS:",
                                    response
                                );



                                /* =================================
                                   VERIFY PAYMENT
                                ================================= */

                                fetch(

                                    "verify-payment.php",

                                    {

                                        method:
                                            "POST",


                                        headers: {

                                            "Content-Type":
                                                "application/json"

                                        },


                                        body: JSON.stringify({

                                            razorpay_payment_id:
                                                response.razorpay_payment_id,

                                            razorpay_order_id:
                                                response.razorpay_order_id,

                                            razorpay_signature:
                                                response.razorpay_signature,

                                            movie: movie,

                                            theatre: theatre,

                                            date: date,

                                            time: time,

                                            seats: seats,

                                            total: amount

                                        })

                                    }

                                )


                                    .then(function (res) {

                                        return res.text();

                                    })


                                    .then(function (text) {


                                        console.log(
                                            "VERIFY RESPONSE:",
                                            text
                                        );


                                        let result;


                                        try {

                                            result =
                                                JSON.parse(text);

                                        }

                                        catch (error) {


                                            console.error(
                                                "VERIFY INVALID JSON:",
                                                text
                                            );


                                            alert(

                                                "verify-payment.php ने valid JSON response दिला नाही.\n\n" +
                                                text

                                            );


                                            return;

                                        }



                                        /* =================================
                                           VERIFIED
                                        ================================= */

                                        if (result.success) {


                                            const successUrl =

                                                "payment-success.php?" +

                                                "movie=" +
                                                encodeURIComponent(
                                                    movie
                                                ) +

                                                "&theatre=" +
                                                encodeURIComponent(
                                                    theatre
                                                ) +

                                                "&date=" +
                                                encodeURIComponent(
                                                    date
                                                ) +

                                                "&time=" +
                                                encodeURIComponent(
                                                    time
                                                ) +

                                                "&seats=" +
                                                encodeURIComponent(
                                                    seats
                                                ) +

                                                "&total=" +
                                                encodeURIComponent(
                                                    amount
                                                ) +

                                                "&payment_id=" +
                                                encodeURIComponent(
                                                    result.payment_id
                                                ) +

                                                "&order_id=" +
                                                encodeURIComponent(
                                                    result.order_id
                                                );



                                            console.log(
                                                "Redirecting:",
                                                successUrl
                                            );


                                            window.location.href =
                                                successUrl;


                                        }

                                        else {


                                            alert(

                                                "Payment verification failed:\n\n" +
                                                result.message

                                            );

                                        }


                                    })


                                    .catch(function (error) {


                                        console.error(
                                            "VERIFY FETCH ERROR:",
                                            error
                                        );


                                        alert(

                                            "Payment verification request failed:\n" +
                                            error.message

                                        );

                                    });


                            },


                        /* =========================================
                           MODAL CLOSED
                        ========================================= */

                        modal: {

                            ondismiss:
                                function () {

                                    console.log(
                                        "Razorpay payment window closed."
                                    );

                                }

                        }

                    };



                    /* =============================================
                       CREATE RAZORPAY OBJECT
                    ============================================= */

                    const razorpay =
                        new Razorpay(options);



                    /* =============================================
                       PAYMENT FAILED
                    ============================================= */

                    razorpay.on(

                        'payment.failed',

                        function (response) {


                            console.error(
                                response.error
                            );


                            alert(

                                "Payment failed:\n\n" +
                                response.error.description

                            );

                        }

                    );



                    /* =============================================
                       OPEN RAZORPAY
                    ============================================= */

                    razorpay.open();


                })


                .catch(function (error) {


                    console.error(
                        "CREATE ORDER ERROR:",
                        error
                    );


                    alert(

                        "Unable to connect to payment server.\n" +
                        error.message

                    );

                });

        }

    </script>


</body>

</html>