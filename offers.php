<?php
include('connection.php');

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['offerName']);
    $contact  = trim($_POST['offerContact']);
    $type     = $_POST['offerType'];
    $location = trim($_POST['offerLocation']);
    $details  = trim($_POST['offerDetails']);
    $lat      = $_POST['lat'] ?? '';
    $lng      = $_POST['lng'] ?? '';

    if (!$name || !$contact || !$type || !$location || !$details || !$lat || !$lng) {
        $error = "All fields and map selection are required.";
    } else {
        $stmt = mysqli_prepare($con,
            "INSERT INTO offers (name, contact, type, location, details, lat, lng, timestamp)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "sssssss", $name, $contact, $type, $location, $details, $lat, $lng);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Offer submitted successfully!";
        } else {
            $error = "Failed to submit offer. Please try again.";
        }
    }
}

// Fetch all offers
$offers = mysqli_query($con, "SELECT * FROM offers ORDER BY timestamp DESC");
$offersData = [];
while ($row = mysqli_fetch_assoc($offers)) {
    $offersData[] = $row;
}
$jsonOffers = json_encode($offersData);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Offers – ResQHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <style>
    body { background: #f7f9fb; font-family: 'Segoe UI', sans-serif; }
    .offer-card { box-shadow: 0 8px 20px rgba(0,0,0,0.08); border-radius: 15px; padding:20px; background:white; transition: .3s; }
    .offer-card:hover { transform: translateY(-5px); }
    .section-title { font-weight: bold; color: #dc3545; }
    .form-section { background:white; border-radius:15px; padding:30px; box-shadow:0 8px 20px rgba(0,0,0,0.05); }
    .btn-danger { border-radius:50px; }
    .error-message, .server-message { font-size:0.9rem; }
    .server-message { margin-bottom:20px; }
    #liveMap, #miniMap { height: 400px; border-radius:10px; margin-bottom:30px; }
    @media (max-width:768px) { #miniMap { height:300px; } }
  </style>
</head>
<body>
<div class="container text-center py-5">
  <h2 class="section-title">🔄 Available Help / Offers</h2>
  <p class="text-muted">These offers are available from kind-hearted community members.</p>
</div>

<div class="container pb-4">
  <div id="liveMap"></div>
  <div class="row mb-4">
    <div class="col-md-4">
      <input type="text" id="searchType" class="form-control" placeholder="Filter by type (e.g. Food)">
    </div>
    <div class="col-md-4">
      <input type="text" id="searchLocation" class="form-control" placeholder="Filter by location (e.g. Gulshan)">
    </div>
    <div class="col-md-4">
      <input type="text" id="searchDetails" class="form-control" placeholder="Search in details">
    </div>
  </div>
  <div class="row g-4" id="offersContainer"></div>
</div>

<div class="container pb-5">
  <div class="form-section">
    <h4 class="text-center text-danger mb-4">➕ Add Your Help Offer</h4>
    <?php if ($error): ?>
      <div class="alert alert-danger server-message"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success server-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form id="offerForm" method="POST">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Full Name</label>
          <input name="offerName" type="text" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Contact Info</label>
          <input name="offerContact" type="text" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Offer Type</label>
          <select name="offerType" class="form-select" required>
            <option value="">-- Select --</option>
            <option>Food</option><option>Blood</option><option>Shelter</option><option>Transport</option>
          </select></div>
        <div class="col-md-6"><label class="form-label">Location</label>
          <input name="offerLocation" type="text" class="form-control" required></div>
        <div class="col-12"><label class="form-label">Details</label>
          <textarea name="offerDetails" class="form-control" rows="3" required></textarea></div>
        <div class="col-12">
          <label class="form-label">Select Location on Map</label>
          <div id="miniMap"></div>
          <input type="hidden" name="lat" id="lat">
          <input type="hidden" name="lng" id="lng">
        </div>
        <div class="col-12 text-center">
          <button type="submit" class="btn btn-danger px-5 mt-3">Submit Offer</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  let allOffers = <?php echo $jsonOffers; ?>;
  let map, miniMap, marker;

  window.onload = () => {
    map = L.map('liveMap').setView([24.8607,67.0011],11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    miniMap = L.map('miniMap').setView([24.8607,67.0011],11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(miniMap);

    miniMap.on('click', e => {
      document.getElementById('lat').value = e.latlng.lat;
      document.getElementById('lng').value = e.latlng.lng;
      if (marker) marker.setLatLng(e.latlng);
      else marker = L.marker(e.latlng).addTo(miniMap);
    });

    document.getElementById("searchType").addEventListener("input", applyFilters);
    document.getElementById("searchLocation").addEventListener("input", applyFilters);
    document.getElementById("searchDetails").addEventListener("input", applyFilters);

    renderOffers(allOffers);
  };

  function renderOffers(offers) {
    const container = document.getElementById("offersContainer");
    container.innerHTML = "";
    map.eachLayer(layer => layer instanceof L.Marker && map.removeLayer(layer));

    offers.forEach(o => {
      const card = `
        <div class="col-md-4">
          <div class="offer-card">
            <h5>${o.type} Offer by ${o.name}</h5>
            <p><strong>Location:</strong> ${o.location}</p>
            <p><strong>Details:</strong> ${o.details}</p>
            <p><strong>Contact:</strong> ${o.contact}</p>
          </div>
        </div>`;
      container.insertAdjacentHTML("beforeend", card);
      if (o.lat && o.lng) {
        L.marker([o.lat,o.lng]).addTo(map)
         .bindPopup(`<strong>${o.type}</strong><br>${o.details}<br><small>${o.location}</small>`);
      }
    });
  }

  function applyFilters() {
    const t = document.getElementById("searchType").value.toLowerCase();
    const l = document.getElementById("searchLocation").value.toLowerCase();
    const d = document.getElementById("searchDetails").value.toLowerCase();

    const filt = allOffers.filter(o =>
      o.type.toLowerCase().includes(t) &&
      o.location.toLowerCase().includes(l) &&
      o.details.toLowerCase().includes(d)
    );
    renderOffers(filt);
  }
</script>
</body>
</html>
