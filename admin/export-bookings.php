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
   GET BOOKINGS
========================= */

$result = $conn->query("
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
    ORDER BY id DESC
");


if (!$result) {
    die("Failed to fetch bookings: " . $conn->error);
}


/* =========================
   EXCEL DOWNLOAD
========================= */

$filename = "MovieHub_Bookings_" . date("d-m-Y") . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

?>


<table border="1">

    <tr>

        <th>Booking ID</th>

        <th>User ID</th>

        <th>Movie</th>

        <th>Theatre</th>

        <th>Booking Date</th>

        <th>Booking Time</th>

        <th>Seats</th>

        <th>Total Amount</th>

        <th>Status</th>

        <th>Created At</th>

    </tr>


    <?php while ($booking = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo $booking["id"]; ?>
            </td>

            <td>
                <?php echo $booking["user_id"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($booking["movie_name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($booking["theatre_name"]); ?>
            </td>

            <td>
                <?php echo $booking["booking_date"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($booking["booking_time"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($booking["seats"]); ?>
            </td>

            <td>
                <?php echo $booking["total_amount"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($booking["booking_status"]); ?>
            </td>

            <td>
                <?php echo $booking["created_at"]; ?>
            </td>

        </tr>

    <?php endwhile; ?>

</table>


<?php

$conn->close();

?>