<?php
session_start();
include "db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}
?>

<h2>Admin Booking Dashboard</h2>

<table border="1" cellpadding="10">
<tr>
    <th>User</th>
    <th>Charger</th>
    <th>Date</th>
    <th>Time</th>
</tr>

<?php
$query = "
SELECT u.name, ts.charger_id, b.booking_date,
       ts.start_time, ts.end_time
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN time_slots ts ON b.slot_id = ts.slot_id
ORDER BY b.booking_date DESC
";

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['charger_id']}</td>";
    echo "<td>{$row['booking_date']}</td>";
    echo "<td>{$row['start_time']} - {$row['end_time']}</td>";
    echo "</tr>";
}
?>
</table>
