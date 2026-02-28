<?php
$conn = mysqli_connect("localhost", "root", "", "ev_charger_share");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
