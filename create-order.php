<?php

require_once __DIR__ . '/vendor/autoload.php';

header('Content-Type: application/json');

try {

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

} catch (Throwable $e) {

    echo json_encode([
        "success" => false,
        "message" => "ENV Error: " . $e->getMessage()
    ]);

    exit();
}

session_start();

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "success" => false,
        "message" => "User not logged in"
    ]);

    exit();
}

$keyId = $_ENV['RAZORPAY_KEY_ID'];
$keySecret = $_ENV['RAZORPAY_KEY_SECRET'];

if (empty($keyId) || empty($keySecret)) {

    echo json_encode([
        "success" => false,
        "message" => "Razorpay keys not configured"
    ]);

    exit();
}

/* =====================================================
   GET AMOUNT
   ===================================================== */

$input = json_decode(file_get_contents("php://input"), true);

$amount = isset($input['amount'])
    ? (float) $input['amount']
    : 0;


if ($amount <= 0) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid amount"
    ]);

    exit();
}


/* =====================================================
   CONVERT RUPEES TO PAISE
   ===================================================== */

$amountInPaise = (int) round($amount * 100);


/* =====================================================
   CREATE RECEIPT
   ===================================================== */

$receipt = "MH_" . time() . "_" . $_SESSION['user_id'];


/* =====================================================
   ORDER DATA
   ===================================================== */

$orderData = [

    "amount" => $amountInPaise,

    "currency" => "INR",

    "receipt" => $receipt

];


/* =====================================================
   CURL REQUEST
   ===================================================== */

$ch = curl_init(
    "https://api.razorpay.com/v1/orders"
);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt(
    $ch,
    CURLOPT_POSTFIELDS,
    json_encode($orderData)
);

curl_setopt(
    $ch,
    CURLOPT_HTTPHEADER,
    [
        "Content-Type: application/json"
    ]
);

curl_setopt(
    $ch,
    CURLOPT_USERPWD,
    $keyId . ":" . $keySecret
);


$response = curl_exec($ch);

$httpCode = curl_getinfo(
    $ch,
    CURLINFO_HTTP_CODE
);

$curlError = curl_error($ch);

curl_close($ch);


/* =====================================================
   CURL ERROR
   ===================================================== */

if ($curlError) {

    echo json_encode([

        "success" => false,

        "message" => "cURL Error: " . $curlError

    ]);

    exit();
}


/* =====================================================
   DECODE RESPONSE
   ===================================================== */

$result = json_decode(
    $response,
    true
);


/* =====================================================
   SUCCESS
   ===================================================== */

if (
    $httpCode >= 200 &&
    $httpCode < 300 &&
    isset($result['id'])
) {

    echo json_encode([

        "success" => true,

        "order_id" => $result['id'],

        "amount" => $result['amount'],

        "currency" => $result['currency'],

        "key_id" => $keyId

    ]);

    exit();
}


/* =====================================================
   ERROR
   ===================================================== */

echo json_encode([

    "success" => false,

    "message" =>
        $result['error']['description']
        ?? "Unable to create Razorpay order"

]);

exit();

?>