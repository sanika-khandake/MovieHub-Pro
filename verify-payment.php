<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
session_start();

header('Content-Type: application/json');


/* =====================================================
   CHECK USER LOGIN
===================================================== */

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);

    exit();
}


/* =====================================================
   DATABASE CONNECTION
===================================================== */

$conn = new mysqli(
    "127.0.0.1",
    "root",
    "",
    "moviehub",
    3307
);


if ($conn->connect_error) {

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit();
}
/* =====================================================
   RAZORPAY SECRET FROM .ENV
===================================================== */

$keySecret = $_ENV['RAZORPAY_KEY_SECRET'];

if (empty($keySecret)) {

    echo json_encode([
        "success" => false,
        "message" => "Razorpay secret key not configured"
    ]);

    exit();
}

/* =====================================================
   GET PAYMENT DATA
===================================================== */

$input = json_decode(
    file_get_contents("php://input"),
    true
);


$razorpayPaymentId =
    $input['razorpay_payment_id'] ?? '';

$razorpayOrderId =
    $input['razorpay_order_id'] ?? '';

$razorpaySignature =
    $input['razorpay_signature'] ?? '';


/* =====================================================
   GET BOOKING DATA
===================================================== */

$movie =
    $input['movie'] ?? '';

$theatre =
    $input['theatre'] ?? '';

$date =
    $input['date'] ?? '';

$time =
    $input['time'] ?? '';

$seats =
    $input['seats'] ?? '';

$total =
    isset($input['total'])
    ? (float) $input['total']
    : 0;


/* =====================================================
   CHECK PAYMENT DATA
===================================================== */

if (
    empty($razorpayPaymentId) ||
    empty($razorpayOrderId) ||
    empty($razorpaySignature)
) {

    echo json_encode([
        "success" => false,
        "message" => "Payment verification data missing"
    ]);

    exit();
}


/* =====================================================
   CHECK BOOKING DATA
===================================================== */

if (
    empty($movie) ||
    empty($theatre) ||
    empty($date) ||
    empty($time) ||
    empty($seats) ||
    $total <= 0
) {

    echo json_encode([
        "success" => false,
        "message" => "Booking details missing"
    ]);

    exit();
}


/* =====================================================
   GENERATE SIGNATURE
===================================================== */

$generatedSignature = hash_hmac(

    'sha256',

    $razorpayOrderId .
    "|" .
    $razorpayPaymentId,

    $keySecret

);


/* =====================================================
   VERIFY PAYMENT
===================================================== */

if (
    !hash_equals(
        $generatedSignature,
        $razorpaySignature
    )
) {

    echo json_encode([
        "success" => false,
        "message" => "Payment signature verification failed"
    ]);

    exit();
}


/* =====================================================
   PAYMENT VERIFIED
   NOW SAVE BOOKING
===================================================== */

$userId = $_SESSION['user_id'];

$bookingStatus = "Confirmed";


/* =====================================================
   INSERT BOOKING
===================================================== */

$stmt = $conn->prepare("

    INSERT INTO bookings
    (
        user_id,
        movie_name,
        theatre_name,
        booking_date,
        booking_time,
        seats,
        total_amount,
        booking_status
    )

    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )

");


if (!$stmt) {

    echo json_encode([
        "success" => false,
        "message" => "Database prepare failed: " . $conn->error
    ]);

    exit();
}

$stmt->bind_param(
    "isssssds",
    $userId,
    $movie,
    $theatre,
    $date,
    $time,
    $seats,
    $total,
    $bookingStatus
);


/* =====================================================
   EXECUTE INSERT
===================================================== */

if (!$stmt->execute()) {

    echo json_encode([

        "success" => false,

        "message" =>
            "Booking save failed: " .
            $stmt->error

    ]);

    $stmt->close();
    $conn->close();

    exit();
}


/* =====================================================
   SUCCESS
===================================================== */

$stmt->close();

$conn->close();


echo json_encode([

    "success" => true,

    "message" =>
        "Payment verified and booking saved successfully",

    "payment_id" =>
        $razorpayPaymentId,

    "order_id" =>
        $razorpayOrderId

]);

exit();

?>