<?php
include('connection.php');

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $contact  = trim($_POST['contact']);
    $typesArr = $_POST['type'] ?? [];
    $location = trim($_POST['location']);
    $details  = trim($_POST['details']);
    $lat      = $_POST['lat'] ?? '';
    $lng      = $_POST['lng'] ?? '';

    if (!$name || !$contact || !$typesArr || !$location || !$details || !$lat || !$lng) {
        $error = "All fields, types, and map selection are required.";
    } else {
        $types = implode(',', $typesArr);
        $stmt = mysqli_prepare($con,
            "INSERT INTO requests (name, contact, types, location, details, lat, lng)
             VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssss", $name, $contact, $types, $location, $details, $lat, $lng);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "✅ Emergency request submitted successfully!";
        } else {
            $error = "Failed to submit request. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ResQHub – Emergency Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <style>
    body { background: #f7f9fb; font-family: 'Segoe UI', sans-serif; opacity: 0; transition: opacity 1s ease; }
    .request-section { background: linear-gradient(to right,#ffe6e6,#fdfdfd); padding:60px 0; }
    .form-container { background:white; border-radius:15px; box-shadow:0 8px 24px rgba(0,0,0,0.1); padding:40px; }
    h2.section-title { font-weight:bold; color:#dc3545; text-align:center; margin-bottom:40px; }
    .form-label, .form-check-label { font-weight:600; }
    .btn-danger { padding:12px 30px; font-size:18px; border-radius:50px; }
    .btn-danger:hover { background:#bb2d3b; }
    .error-message, .server-message { color:red; font-size:0.9rem; display:none; }
    .server-message { text-align:center; margin-bottom:20px; display:block; }
    #miniMap { height:300px; border-radius:10px; margin-top:15px; }
    @media (max-width:768px) { .form-container { padding:25px; } }
  </style>
</head>
<body onload="document.body.style.opacity='1'">

<section class="request-section" id="request">
  <div class="container">
    <h2 class="section-title">🆘 Post Emergency Request</h2>
    <div class="form-container">
      <?php if ($error): ?>
        <div class="alert alert-danger server-message"><?= htmlspecialchars($error) ?></div>
      <?php elseif ($success): ?>
        <div class="alert alert-success server-message"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form class="row g-4" method="POST">
        <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Contact Info</label><input type="text" name="contact" class="form-control" required></div>

        <div class="col-md-6">
          <label class="form-check-label d-block">Request Type (select at least one)</label>
          <?php foreach (['Food','Blood','Transport','Shelter'] as $t): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="type[]" value="<?= $t ?>" id="<?= $t ?>">
              <label class="form-check-label" for="<?= $t ?>"><?= $t ?></label>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" class="form-control" required></div>
        <div class="col-12"><label class="form-label">Details</label><textarea name="details" rows="4" class="form-control" required></textarea></div>

        <div class="col-12">
          <label class="form-label">Select Precise Location on Map</label>
          <div id="miniMap"></div>
          <input type="hidden" id="lat" name="lat">
          <input type="hidden" id="lng" name="lng">
        </div>

        <div class="col-12 text-center">
          <button type="submit" class="btn btn-danger">Submit Request</button>
        </div>
      </form>
    </div>
  </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let selectedLat = null, selectedLng = null;
  const map = L.map('miniMap').setView([24.8607,67.0011],11);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
  let marker;

  map.on('click', e => {
    selectedLat = e.latlng.lat;
    selectedLng = e.latlng.lng;
    marker ? marker.setLatLng(e.latlng) : marker = L.marker(e.latlng).addTo(map);
    document.getElementById('lat').value = selectedLat;
    document.getElementById('lng').value = selectedLng;
  });
</script>
</body>
</html>
