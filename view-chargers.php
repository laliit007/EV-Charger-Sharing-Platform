<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "ev_charger_share");

if (!$conn) {
    die("Database connection failed");
}

// Get user location from session or default
$user_latitude = isset($_SESSION['latitude']) ? $_SESSION['latitude'] : 28.7041;
$user_longitude = isset($_SESSION['longitude']) ? $_SESSION['longitude'] : 77.1025;

// Get sorting option
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'price';

// Build query with sorting
$query = "SELECT * FROM chargers WHERE status != 'Offline'";

// Add sorting logic
if ($sort === 'distance') {
    $query .= " ORDER BY (6371 * acos(cos(radians($user_latitude)) * cos(radians(latitude)) * 
              cos(radians(longitude) - radians($user_longitude)) + sin(radians($user_latitude)) * 
              sin(radians(latitude)))) ASC";
} elseif ($sort === 'rating') {
    $query .= " ORDER BY rating DESC";
} else {
    $query .= " ORDER BY price ASC";
}

$result = mysqli_query($conn, $query);

// Function to calculate distance
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $R = 6371; // Radius of Earth in km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return round($R * $c, 1);
}

// Function to get connector icon
function getConnectorIcon($connector_type) {
    $icons = [
        'Type 2' => '🔌',
        'CCS' => '⚡',
        'CHAdeMO' => '🔋',
        'AC' => '⭐'
    ];
    return isset($icons[$connector_type]) ? $icons[$connector_type] : '🔌';
}

// Function to get availability status color
function getStatusColor($status) {
    $colors = [
        'Available' => '#0FA958',
        'Busy' => '#F59E0B',
        'Offline' => '#DC2626'
    ];
    return isset($colors[$status]) ? $colors[$status] : '#6B7280';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Chargers</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header>
    <div class="navbar">
        <div class="logo">⚡ EV Charger Share</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="view-chargers.php">View Chargers</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="add-charger.php">Add Charger</a></li>
            <li><a class="btn-primary" href="login.php">Login</a></li>
        </ul>
    </div>
</header>

<div class="container">
    <h1>Available EV Chargers</h1>

    <!-- Search & Filter Section -->
    <div style="display:flex;gap:1rem;margin:2rem 0;padding:1rem;background:#F6F8F7;border-radius:8px;flex-wrap:wrap;align-items:center;">
        
        <input type="text" id="location" placeholder="Search by location..." style="flex:2;padding:0.5rem;min-width:200px;border:2px solid #E3E8E6;border-radius:6px;">

        <select style="flex:1;padding:0.5rem;min-width:150px;border:2px solid #E3E8E6;border-radius:6px;">
            <option>Charging Level 1</option>
            <option>Charging Level 2</option>
            <option>DC Charger</option>
        </select>

        <select style="flex:1;padding:0.5rem;min-width:150px;border:2px solid #E3E8E6;border-radius:6px;">
            <option>Status</option>
            <option>Available</option>
            <option>Busy</option>
        </select>

        <button onclick="searchOnMaps()" style="padding:0.5rem 1.2rem;cursor:pointer;background:#0FA958;color:#fff;border:none;border-radius:5px;font-weight:700;">
            Search
        </button>
    </div>

    <!-- Charger Cards -->
    <div class="grid-3">

        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { 
                $distance = calculateDistance($user_latitude, $user_longitude, $row['latitude'], $row['longitude']);
                $connector_icon = getConnectorIcon($row['charger_type']);
                $status_color = getStatusColor($row['status']);
            ?>

                <div class="charger-card" style="border:1px solid #E3E8E6;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.1);transition:all 0.3s ease;background:#fff;">
                    
                    <!-- Card Header with Image -->
                    <div class="charger-img" style="background:linear-gradient(135deg,#0FA958 0%,#0B3D2E 100%);padding:1.5rem;position:relative;min-height:120px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;">
                        <i class="fas fa-bolt"></i>
                        
                        <!-- Status Badge -->
                        <span class="status-badge" style="position:absolute;top:12px;right:12px;background:<?php echo $status_color; ?>;color:#fff;padding:0.4rem 0.8rem;border-radius:20px;font-size:0.85rem;font-weight:700;display:flex;align-items:center;gap:4px;">
                            <span style="width:8px;height:8px;background:#fff;border-radius:50%;display:inline-block;"></span>
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>

                        <!-- Distance Badge (Top Left) -->
                        <span style="position:absolute;top:12px;left:12px;background:rgba(255,255,255,0.95);color:#0B3D2E;padding:0.4rem 0.8rem;border-radius:20px;font-size:0.85rem;font-weight:700;display:flex;align-items:center;gap:4px;">
                            📍 <?php echo $distance; ?> km
                        </span>
                    </div>

                    <!-- Card Info -->
                    <div class="charger-info" style="padding:1.5rem;">
                        
                        <!-- Location & Rating -->
                        <h3 style="font-size:1.25rem;margin-bottom:0.5rem;color:#1F2933;"><?php echo htmlspecialchars($row['location']); ?></h3>
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1rem;font-size:0.9rem;color:#6B7280;">
                            <i class="fas fa-star" style="color:#F59E0B;"></i>
                            <span><?php echo isset($row['rating']) ? number_format($row['rating'], 1) : '4.5'; ?>/5 (<?php echo isset($row['reviews']) ? $row['reviews'] : '0'; ?> reviews)</span>
                        </div>

                        <!-- Description -->
                        <p style="color:#6B7280;margin-bottom:1rem;font-size:0.9rem;"><?php echo htmlspecialchars($row['description']); ?></p>

                        <!-- Power & Connector Type -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;padding:1rem;background:#F6F8F7;border-radius:8px;">
                            <div style="text-align:center;">
                                <div style="font-size:1.5rem;margin-bottom:0.3rem;">⚡</div>
                                <small style="color:#6B7280;">Power</small>
                                <div style="font-weight:700;color:#1F2933;"><?php echo isset($row['power']) ? htmlspecialchars($row['power']) : '22'; ?> kW</div>
                            </div>
                            <div style="text-align:center;">
                                <div style="font-size:1.5rem;margin-bottom:0.3rem;"><?php echo $connector_icon; ?></div>
                                <small style="color:#6B7280;">Type</small>
                                <div style="font-weight:700;color:#1F2933;"><?php echo htmlspecialchars($row['charger_type']); ?></div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div style="font-size:1.3rem;font-weight:700;color:#0FA958;margin-bottom:1rem;">
                            ₹<?php echo $row['price']; ?>/hour
                        </div>

                        <!-- Buttons -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem;margin-top:1.5rem;">
                            
                            <!-- View Slots Button (Highlighted) -->
                            <a href="view_slots.php?charger_id=<?php echo $row['id']; ?>" 
                               style="background:#0FA958;color:#fff;padding:0.7rem 1rem;border-radius:8px;text-align:center;font-weight:700;display:flex;align-items:center;justify-content:center;gap:0.5rem;transition:all 0.3s ease;cursor:pointer;border:2px solid #0FA958;"
                               onmouseover="this.style.background='#1BC47D';this.style.transform='scale(1.05)';"
                               onmouseout="this.style.background='#0FA958';this.style.transform='scale(1)';">
                               <i class="fas fa-calendar-check"></i> Book Slot
                            </a>

                            <!-- View on Map Button (Secondary) -->
                            <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>"
                               target="_blank"
                               style="background:transparent;color:#0FA958;padding:0.7rem 1rem;border-radius:8px;text-align:center;font-weight:700;display:flex;align-items:center;justify-content:center;gap:0.5rem;transition:all 0.3s ease;cursor:pointer;border:2px solid #0FA958;"
                               onmouseover="this.style.background:'#F6F8F7';"
                               onmouseout="this.style.background='transparent';"
                            >>
                               <i class="fas fa-map-location-dot"></i> Map
                            </a>

                        </div>

                    </div>
                </div>

            <?php } ?>
        <?php } else { ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: #6b7280;">
                <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; color: #d1d5db;"></i>
                <p style="font-size: 1.1rem;">No chargers available at the moment.</p>
            </div>
        <?php } ?>

    </div>
</div>

<!-- JavaScript -->
<script>
// Apply sorting filter
function applySorting(sortType) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('sort', sortType);
    window.location.href = window.location.pathname + '?' + urlParams.toString();
}

// Search on maps
function searchOnMaps() {
    let location = document.getElementById("location").value.trim();

    if (location === "") {
        window.open(
            "https://www.google.com/maps/search/EV+charging+stations+near+me",
            "_blank"
        );
    } else {
        let url = "https://www.google.com/maps/search/EV+charging+stations+in+" 
                  + encodeURIComponent(location);
        window.open(url, "_blank");
    }
}

// Add hover effects for cards
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.charger-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.boxShadow = '0 8px 16px rgba(0,0,0,0.15)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
        });
    });
});
</script>

</body>
</html>
