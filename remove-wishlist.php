<?php
session_start();

require_once 'database/db.php';

// User login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Wishlist ID check
if (!isset($_POST['wishlist_id'])) {
    header("Location: wishlist.php");
    exit();
}

$wishlist_id = intval($_POST['wishlist_id']);

// Delete ONLY current user's wishlist item
$sql = "DELETE FROM wishlist WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $wishlist_id, $user_id);

if ($stmt->execute()) {
    header("Location: wishlist.php");
    exit();
} else {
    echo "Something went wrong.";
}

$stmt->close();
$conn->close();
?>