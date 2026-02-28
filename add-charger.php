<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "ev_charger_share");

if (!$conn) {
    die("Database connection failed");
}

$successMsg = "";
$errorMsg = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $location      = mysqli_real_escape_string($conn, $_POST['location']);
    $charger_type  = mysqli_real_escape_string($conn, $_POST['charger_type']);
    $description   = mysqli_real_escape_string($conn, $_POST['description']);
    $price         = mysqli_real_escape_string($conn, $_POST['price']);
    $status        = mysqli_real_escape_string($conn, $_POST['status']);
    $latitude      = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude     = mysqli_real_escape_string($conn, $_POST['longitude']);

    // Validate inputs
    if (empty($latitude) || empty($longitude)) {
        $errorMsg = "❌ Please select a location on the map.";
    } else {

        $sql = "INSERT INTO chargers 
                (location, charger_type, description, price, status, latitude, longitude)
                VALUES 
                ('$location', '$charger_type', '$description', '$price', '$status', '$latitude', '$longitude')";

        if (mysqli_query($conn, $sql)) {
            $successMsg = "✅ Charger added successfully! Your charger is now live on the platform.";
        } else {
            $errorMsg = "❌ Error adding charger. Please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Charger - EV Charger Share</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root{--primary-green:#0FA958;--secondary-green:#1BC47D;--dark-green:#0B3D2E;--light-bg:#F6F8F7;--text-main:#1F2933;--text-muted:#6B7280;--text-light:#9CA3AF;--border:#E3E8E6;--success:#16A34A;--error:#DC2626;--warning:#F59E0B;}
        .page-wrapper{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:2rem;background:var(--light-bg);}
        .charger-form{max-width:650px;width:100%;margin:0 auto;background:#fff;padding:2.5rem;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,0.12);}
        .step-indicator{display:flex;gap:1rem;margin-bottom:2.5rem;justify-content:space-between;}
        .step{display:flex;flex-direction:column;align-items:center;gap:0.5rem;flex:1;}
        .step-number{width:40px;height:40px;background:#f3f4f6;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;color:#6b7280;font-size:1.1rem;}
        .step.active .step-number{background:var(--primary-green);color:#fff;}
        .step-label{font-size:0.85rem;color:#6b7280;text-align:center;font-weight:500;}
        .step.active .step-label{color:var(--primary-green);font-weight:600;}
        .form-section{margin-bottom:2rem;}
        .section-title{font-size:1.35rem;font-weight:800;color:var(--text-main);margin-bottom:1.5rem;display:flex;align-items:center;gap:0.8rem;padding-bottom:1rem;border-bottom:3px solid var(--primary-green);}
        .section-title i{font-size:1.6rem;color:var(--primary-green);}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;margin-bottom:1.2rem;}
        .form-row.full{grid-template-columns:1fr;}
        .form-row.center{display:flex;flex-direction:column;align-items:center;gap:0.8rem;}
        .form-group{display:flex;flex-direction:column;}
        label{font-weight:600;color:var(--text-main);margin-bottom:0.4rem;display:flex;align-items:center;gap:0.4rem;font-size:0.95rem;}
        .required{color:var(--error);font-weight:700;}
        input,select,textarea{padding:0.8rem;border:2px solid var(--border);border-radius:8px;font-size:1rem;font-family:inherit;transition:all 0.3s ease;color:var(--text-main);}
        input:focus,select:focus,textarea:focus{outline:0;border-color:var(--secondary-green);box-shadow:0 0 0 3px rgba(27,196,125,0.1);}
        input:invalid,select:invalid{border-color:var(--error);}
        .helper-text{font-size:0.8rem;color:var(--text-muted);margin-top:0.4rem;display:flex;align-items:center;gap:0.3rem;}
        .helper-text i{color:var(--primary-green);}
        .char-count{font-size:0.8rem;color:var(--text-light);margin-top:0.3rem;text-align:right;}
        #map{border-radius:8px;border:2px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-bottom:1rem;min-height:300px;}
        .map-instruction{background:#ede9fe;border-left:4px solid var(--primary-green);color:var(--text-main);padding:0.8rem;border-radius:6px;margin-bottom:1rem;display:flex;align-items:flex-start;gap:0.6rem;font-size:0.9rem;}
        .coords-display{background:var(--light-bg);border:1px solid var(--border);border-radius:8px;padding:0.8rem;margin-bottom:1rem;font-size:0.85rem;display:grid;grid-template-columns:1fr 1fr;gap:0.8rem;}
        .coord-item{display:flex;flex-direction:column;gap:0.3rem;}
        .coord-label{color:var(--text-muted);font-weight:600;}
        .coord-value{color:var(--text-main);font-family:'Courier New',monospace;font-weight:600;}
        .btn-location{background:#fff;color:var(--primary-green);border:2px solid var(--primary-green);padding:0.6rem 1.2rem;border-radius:6px;cursor:pointer;font-weight:600;transition:all 0.3s ease;font-size:0.9rem;}
        .btn-location:hover{background:var(--primary-green);color:#fff;}
        .price-hint{background:#fef3c7;border-left:4px solid var(--warning);color:#92400e;padding:0.8rem;border-radius:6px;margin-bottom:1rem;font-size:0.85rem;}
        .textarea-wrapper{position:relative;}
        textarea{resize:vertical;min-height:140px;}
        .btn-submit{width:100%;padding:1.4rem;font-size:1.15rem;font-weight:700;background:var(--primary-green);color:#fff;border:0;border-radius:8px;cursor:pointer;transition:all 0.3s ease;display:flex;align-items:center;justify-content:center;gap:0.8rem;margin-top:1.5rem;}
        .btn-submit:hover:not(:disabled){background:var(--secondary-green);transform:translateY(-2px);box-shadow:0 8px 20px rgba(15,169,88,0.3);}
        .btn-submit:disabled{background:#d1d5db;cursor:not-allowed;opacity:0.7;}
        .btn-submit.loading{pointer-events:none;}
        .loading-spinner{display:inline-block;width:16px;height:16px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin 0.6s linear infinite;}
        @keyframes spin{to{transform:rotate(360deg);}}
        .success-message{background:#d1fae5;border-left:4px solid var(--success);color:#065f46;padding:1rem;border-radius:6px;margin-bottom:2rem;display:flex;align-items:center;gap:0.8rem;max-width:650px;margin-left:auto;margin-right:auto;}
        .error-message{background:#fee2e2;border-left:4px solid var(--error);color:#7f1d1d;padding:1rem;border-radius:6px;margin-bottom:2rem;display:flex;align-items:center;gap:0.8rem;max-width:650px;margin-left:auto;margin-right:auto;}
        .inline-error{color:var(--error);font-size:0.8rem;margin-top:0.3rem;display:none;}
        @media (max-width:768px){.form-row{grid-template-columns:1fr;}.charger-form{padding:1.5rem;}.page-wrapper{padding:1rem;}.step-indicator{gap:0.5rem;}.step-label{font-size:0.75rem;}}
    </style>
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

<div class="page-wrapper">
    <div style="max-width:650px;width:100%;">
        <h1 style="text-align:center;margin-bottom:1.5rem;font-size:1.8rem;">Add Your EV Charger</h1>

        <!-- Success Message -->
        <?php if ($successMsg): ?>
            <div class="success-message">
                <i class="fas fa-check-circle" style="font-size:1.3rem;"></i>
                <div>
                    <p style="margin:0;font-weight:700;">✅ Charger Added Successfully!</p>
                    <p style="margin:0.5rem 0 0 0;font-size:0.9rem;">Your charger is now visible to users on the platform.</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Error Message -->
        <?php if ($errorMsg): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle" style="font-size:1.3rem;"></i>
                <p style="margin:0;font-weight:700;"><?php echo $errorMsg; ?></p>
            </div>
        <?php endif; ?>

        <form class="charger-form" id="chargerForm" method="POST">

            <!-- STEP 1: LOCATION INFO -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-map-pin"></i>
                    📍 Location Information
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label><i class="fas fa-location-dot"></i> Location <span class="required">*</span></label>
                        <input type="text" name="location" id="location" placeholder="e.g., Mumbai, Bandra" required>
                        <div class="helper-text"><i class="fas fa-lightbulb"></i>Enter the city and locality where your charger is located</div>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label><i class="fas fa-map"></i> Select on Map <span class="required">*</span></label>
                        <div class="map-instruction"><i class="fas fa-cursor"></i><span><strong>Click anywhere on the map</strong> to set your charger's exact location</span></div>
                        <div id="map"></div>
                        <button type="button" class="btn-location" onclick="useCurrentLocation()"><i class="fas fa-location-arrow"></i> Use Current Location</button>
                        <div class="coords-display">
                            <div class="coord-item">
                                <div class="coord-label">Latitude</div>
                                <div class="coord-value" id="latDisplay">Not set</div>
                            </div>
                            <div class="coord-item">
                                <div class="coord-label">Longitude</div>
                                <div class="coord-value" id="lonDisplay">Not set</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: CHARGER DETAILS -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-bolt"></i>
                    ⚡ Charger Details
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-plug"></i> Charger Type <span class="required">*</span></label>
                        <select name="charger_type" id="chargerType" required>
                            <option value="">Select Type</option>
                            <option value="AC Level 1">AC Level 1 (⚡)</option>
                            <option value="AC Level 2">AC Level 2 (⚡⚡)</option>
                            <option value="DC Fast Charger">DC Fast Charger (⚡⚡⚡)</option>
                        </select>
                        <div class="helper-text"><i class="fas fa-info-circle"></i>Choose your charger type</div>
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label><i class="fas fa-pen"></i> Description <span class="required">*</span></label>
                        <div class="textarea-wrapper">
                            <textarea name="description" id="description" placeholder="Describe your charger station&#10;Examples: Parking available, CCTV, shaded area, restroom nearby, working hours 24/7" maxlength="200" required oninput="updateCharCount()"></textarea>
                            <div class="char-count"><span id="charCount">0</span>/200</div>
                        </div>
                        <div class="helper-text"><i class="fas fa-info-circle"></i>Help users decide to book your charger</div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: PRICING & AVAILABILITY -->
            <div class="form-section">
                <div class="section-title">
                    <i class="fas fa-money-bill-wave"></i>
                    💰 Pricing & Availability
                </div>

                <div class="price-hint">
                    <strong>💡 Tip:</strong> Recommended pricing is ₹20–₹50 per hour for competitive rates
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Price/Hour (₹) <span class="required">*</span></label>
                        <input type="number" name="price" id="price" placeholder="₹ 20–100" step="1" min="0" required>
                        <div class="helper-text"><i class="fas fa-info-circle"></i>Rupees per hour of charging</div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-circle-check"></i> Status <span class="required">*</span></label>
                        <select name="status" id="status" required>
                            <option value="Available">✅ Available</option>
                            <option value="Busy">⏳ Busy</option>
                        </select>
                        <div class="helper-text"><i class="fas fa-info-circle"></i>Current availability</div>
                    </div>
                </div>
            </div>

            <!-- Hidden lat/long -->
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <!-- Submit Button -->
            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="fas fa-plus-circle"></i> Add Charger to Network
            </button>
        </form>
    </div>
</div>

<script>
let map;
let marker;

function initMap(){
    const defaultLocation={lat:19.0760,lng:72.8777};
    map=new google.maps.Map(document.getElementById("map"),{zoom:13,center:defaultLocation,mapTypeControl:true,fullscreenControl:true,streetViewControl:true});
    map.addListener("click",(e)=>{placeMarker(e.latLng);});
}

function placeMarker(location){
    if(!marker){marker=new google.maps.Marker({position:location,map:map,animation:google.maps.Animation.DROP,title:"Charger Location"});}
    else{marker.setPosition(location);}
    document.getElementById("latitude").value=location.lat();
    document.getElementById("longitude").value=location.lng();
    document.getElementById("latDisplay").textContent=location.lat().toFixed(6);
    document.getElementById("lonDisplay").textContent=location.lng().toFixed(6);
    map.panTo(location);
}

function useCurrentLocation(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(position=>{
            const{latitude,longitude}=position.coords;
            placeMarker(new google.maps.LatLng(latitude,longitude));
        },()=>{alert("Unable to get your current location. Please click on the map instead.");});
    }else{alert("Geolocation is not supported by your browser.");}
}

function updateCharCount(){
    const count=document.getElementById("description").value.length;
    document.getElementById("charCount").textContent=count;
}


document.getElementById("chargerForm").addEventListener("submit",function(e){
    const lat=document.getElementById("latitude").value;
    const lon=document.getElementById("longitude").value;
    if(!lat||!lon){e.preventDefault();alert("Please select a location on the map.");return false;}
    const btn=document.getElementById("submitBtn");
    btn.disabled=true;
    btn.classList.add("loading");
    btn.innerHTML='<span class="loading-spinner"></span> Adding Charger...';
});

document.addEventListener("DOMContentLoaded",function(){
    const requiredFields=document.querySelectorAll("[required]");
    function checkFormValidity(){const allFilled=Array.from(requiredFields).every(field=>field.value.trim()!=="");document.getElementById("submitBtn").disabled=!allFilled;}
    requiredFields.forEach(field=>{field.addEventListener("change",checkFormValidity);field.addEventListener("input",checkFormValidity);});
    checkFormValidity();
});
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyARtkblMD3BEdSyu_Q5UMyL8RM3k8fehpg&callback=initMap" async defer></script>

</body>
</html>
