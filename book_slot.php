<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require "db.php";

/* ✅ ACCEPT GET REQUEST */
if (!isset($_GET['slot_id']) || !isset($_GET['date'])) {
    die("Invalid request");
}

$slot_id = (int)$_GET['slot_id'];
$date    = $_GET['date'];
$user_id = $_SESSION['user_id'];

/* ==========================
   PREVENT DOUBLE BOOKING
   ========================== */
$check = $conn->prepare("
    SELECT booking_id 
    FROM bookings 
    WHERE slot_id = ? AND booking_date = ?
");
$check->bind_param("is", $slot_id, $date);
$check->execute();
$exists = $check->get_result();

if ($exists->num_rows > 0) {
    die("Slot already booked");
}

/* ==========================
   INSERT BOOKING
   ========================== */
$stmt = $conn->prepare("
    INSERT INTO bookings (user_id, slot_id, booking_date)
    VALUES (?, ?, ?)
");
$stmt->bind_param("iis", $user_id, $slot_id, $date);

if ($stmt->execute()) {
    header("Location: view_slots.php?charger_id=" . $_GET['charger_id'] . "&date=$date");
    exit;
} else {
    echo "Booking failed";
}
