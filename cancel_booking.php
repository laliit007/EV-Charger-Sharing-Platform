<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

if (!isset($_POST['booking_id'], $_POST['charger_id'], $_POST['date'])) {
    die("Invalid request");
}

$booking_id = (int)$_POST['booking_id'];
$user_id    = $_SESSION['user_id'];
$charger_id = (int)$_POST['charger_id'];
$date       = $_POST['date'];

/* Ensure user owns this booking */
$stmt = $conn->prepare("
    DELETE FROM bookings
    WHERE booking_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $booking_id, $user_id);

if ($stmt->execute()) {
    header("Location: view_slots.php?charger_id=$charger_id&date=$date");
    exit;
} else {
    echo "Failed to cancel booking";
}
