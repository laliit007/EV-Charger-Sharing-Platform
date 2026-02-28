<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require "db.php";

if (!isset($_GET['charger_id'])) {
    die("Charger ID missing");
}

$charger_id  = (int)$_GET['charger_id'];
$user_id     = $_SESSION['user_id'];
$date        = $_GET['date'] ?? date("Y-m-d");
$currentTime = date("H:i:s");

/* =========================
   AUTO-GENERATE SLOTS
   ========================= */
function generateSlots($conn, $charger_id) {
    $startHour = 9;
    $endHour   = 12; // change to 18 later

    for ($hour = $startHour; $hour < $endHour; $hour++) {
        $start = sprintf("%02d:00:00", $hour);
        $end   = sprintf("%02d:00:00", $hour + 1);

        $stmt = $conn->prepare("
            INSERT IGNORE INTO time_slots (charger_id, start_time, end_time, status)
            VALUES (?, ?, ?, 'FREE')
        ");
        $stmt->bind_param("iss", $charger_id, $start, $end);
        $stmt->execute();
    }
}

/* Generate slots once per charger */
$check = $conn->prepare("
    SELECT slot_id FROM time_slots WHERE charger_id = ?
");
$check->bind_param("i", $charger_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    generateSlots($conn, $charger_id);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Slots</title>
    <style>
        table { width: 70%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }

        .btn-book {
            background: green;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-cancel {
            background: red;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .booked { color: red; font-weight: bold; }
        .expired { color: gray; font-weight: bold; }
    </style>
</head>
<body>

<h2>Available Slots</h2>

<form method="GET">
    <input type="hidden" name="charger_id" value="<?= $charger_id ?>">
    <label>Select Date:</label>
    <input type="date" name="date" value="<?= $date ?>" required>
    <button type="submit">View</button>
</form>

<p>Date: <b><?= $date ?></b></p>

<table>
<tr>
    <th>Time</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$stmt = $conn->prepare("
    SELECT 
        ts.slot_id,
        ts.start_time,
        ts.end_time,
        b.booking_id,
        b.user_id AS booked_user
    FROM time_slots ts
    LEFT JOIN bookings b
        ON ts.slot_id = b.slot_id
        AND b.booking_date = ?
    WHERE ts.charger_id = ?
    ORDER BY ts.start_time
");
$stmt->bind_param("si", $date, $charger_id);
$stmt->execute();
$slots = $stmt->get_result();

while ($row = $slots->fetch_assoc()) {

    $isPast = ($date === date("Y-m-d") && $row['start_time'] <= $currentTime);
?>
<tr>
    <td>
        <?= date("g:i A", strtotime($row['start_time'])) ?> –
        <?= date("g:i A", strtotime($row['end_time'])) ?>
    </td>

    <td>
        <?php
        if ($row['booking_id']) {
            echo "<span class='booked'>BOOKED</span>";
        } elseif ($isPast) {
            echo "<span class='expired'>EXPIRED</span>";
        } else {
            echo "<span style='color:green;'>FREE</span>";
        }
        ?>
    </td>

    <td>
        <?php if (!$row['booking_id'] && !$isPast): ?>
            <a class="btn-book"
               href="book_slot.php?slot_id=<?= $row['slot_id'] ?>&date=<?= $date ?>&charger_id=<?= $charger_id ?>">
                Book Slot
            </a>

        <?php elseif ($row['booking_id'] && $row['booked_user'] == $user_id): ?>
            <!-- ✅ FIXED CANCEL FORM -->
            <form method="POST" action="cancel_booking.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                <input type="hidden" name="charger_id" value="<?= $charger_id ?>">
                <input type="hidden" name="date" value="<?= $date ?>">
                <button class="btn-cancel">Cancel</button>
            </form>

        <?php else: ?>
            <span class="booked">Booked</span>
        <?php endif; ?>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
