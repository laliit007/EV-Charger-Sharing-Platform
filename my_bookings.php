<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>My Bookings</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Charger</th>
    <th>Date</th>
    <th>Time</th>
    <th>Action</th>
</tr>

<?php
$query = "
SELECT b.booking_id, b.booking_date,
       ts.start_time, ts.end_time,
       ts.charger_id
FROM bookings b
JOIN time_slots ts ON b.slot_id = ts.slot_id
WHERE b.user_id = '$user_id'
ORDER BY b.booking_date DESC
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>Charger {$row['charger_id']}</td>";
    echo "<td>{$row['booking_date']}</td>";
    echo "<td>{$row['start_time']} - {$row['end_time']}</td>";
    echo "<td>
            <form method='POST' action='cancel_booking.php'>
                <input type='hidden' name='booking_id' value='{$row['booking_id']}'>
                <button style='background:red;color:white;'>Cancel</button>
            </form>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
