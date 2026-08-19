<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "database/db.php";
require_once "vendor/autoload.php";

use Dompdf\Dompdf;
use Dompdf\Options;

$user_id = (int) $_SESSION['user_id'];

$booking_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($booking_id <= 0) {
    die("Invalid booking ID.");
}


/* =========================
   GET BOOKING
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
    LIMIT 1
");

if (!$stmt) {
    die("Booking query error: " . $conn->error);
}

$stmt->bind_param("ii", $booking_id, $user_id);

if (!$stmt->execute()) {
    die("Booking execute error: " . $stmt->error);
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Booking not found.");
}

$booking = $result->fetch_assoc();

$stmt->close();


/* =========================
   PDF HTML
========================= */

$html = '

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<style>

body {
    font-family: DejaVu Sans, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 20px;
    color: #222;
}

.ticket {
    width: 460px;
    margin: auto;
    background: #ffffff;
    border: 2px solid #e50914;
    border-radius: 12px;
    padding: 22px;
}

.header {
    text-align: center;
    border-bottom: 2px solid #e50914;
    padding-bottom: 14px;
    margin-bottom: 18px;
}

.logo {
    font-size: 25px;
    font-weight: bold;
}

.logo span {
    color: #e50914;
}

.title {
    font-size: 16px;
    margin-top: 5px;
    color: #555;
}

.booking-id {
    text-align: right;
    font-size: 11px;
    color: #777;
    margin-bottom: 15px;
}

.movie {
    text-align: center;
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 18px;
    color: #111;
}

.details {
    width: 100%;
    border-collapse: collapse;
}

.details td {
    padding: 8px;
    border-bottom: 1px solid #ddd;
    font-size: 12px;
}

.label {
    width: 35%;
    font-weight: bold;
    color: #666;
}

.value {
    font-weight: bold;
    color: #222;
}

.amount {
    font-size: 17px;
    color: #16803c;
}

.status {
    font-weight: bold;
}

.confirmed {
    color: #16803c;
}

.cancelled {
    color: #d11a2a;
}

.footer {
    text-align: center;
    margin-top: 20px;
    padding-top: 14px;
    border-top: 1px dashed #aaa;
    color: #777;
    font-size: 10px;
    line-height: 1.5;
}

</style>

</head>

<body>

<div class="ticket">

    <div class="header">

        <div class="logo">
            Movie<span>Hub</span> Pro
        </div>

        <div class="title">
            Movie Ticket
        </div>

    </div>

    <div class="booking-id">
        Booking ID: <strong>#' . (int) $booking['id'] . '</strong>
    </div>

    <div class="movie">
        ' . htmlspecialchars($booking['movie_name']) . '
    </div>

    <table class="details">

        <tr>
            <td class="label">Theatre</td>
            <td class="value">
                ' . htmlspecialchars($booking['theatre_name']) . '
            </td>
        </tr>

        <tr>
            <td class="label">Date</td>
            <td class="value">
                ' . htmlspecialchars($booking['booking_date']) . '
            </td>
        </tr>

        <tr>
            <td class="label">Show Time</td>
            <td class="value">
                ' . htmlspecialchars($booking['booking_time']) . '
            </td>
        </tr>

        <tr>
            <td class="label">Seats</td>
            <td class="value">
                ' . htmlspecialchars($booking['seats']) . '
            </td>
        </tr>

        <tr>
            <td class="label">Total Amount</td>
            <td class="value amount">
                ₹' . number_format((float) $booking['total_amount'], 2) . '
            </td>
        </tr>

        <tr>
            <td class="label">Booking Status</td>
            <td class="value status ' .
    (strtolower($booking['booking_status']) === 'confirmed'
        ? 'confirmed'
        : 'cancelled') .
    '">
                ' . htmlspecialchars($booking['booking_status']) . '
            </td>
        </tr>

        <tr>
            <td class="label">Booked On</td>
            <td class="value">
                ' . date(
    "d M Y, h:i A",
    strtotime($booking['created_at'])
) . '
            </td>
        </tr>

    </table>

    <div class="footer">

        Thank you for booking with MovieHub Pro.<br>
        Please carry this ticket for verification at the theatre.

    </div>

</div>

</body>

</html>
';


/* =========================
   GENERATE PDF
========================= */

$options = new Options();

$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();


/* =========================
   DOWNLOAD PDF
========================= */

$filename = "MovieHub-Ticket-" . $booking_id . ".pdf";

$dompdf->stream($filename, [
    "Attachment" => true
]);

$conn->close();

?>