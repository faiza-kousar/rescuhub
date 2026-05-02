<?php
include('connection.php');

$reqData = mysqli_query($con, "SELECT * FROM requests ORDER BY timestamp DESC");
$requests = [];
while ($row = mysqli_fetch_assoc($reqData)) {
    $row['types'] = explode(',', $row['types']);
    $requests[] = $row;
}
$jsonRequests = json_encode($requests);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" /><meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Requests – ResQHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css">
  <style>
    body { background: #f7f9fb; font-family: 'Segoe UI', sans-serif; }
    #reqMap { height:400px; border-radius:15px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
    .card { border-radius:15px; box-shadow:0 6px 18px rgba(0,0,0,0.05); transition:transform .2s; }
    .card:hover { transform:translateY(-5px); }
    .form-control { border-radius:30px; }
    @media (max-width:768px){ #reqMap { height:300px; } }
  </style>
</head>
<body>

<div class="container text-center py-5">
  <h2 class="text-danger mb-3">🆘 Emergency Requests</h2>
  <div id="reqMap" class="mb-4"></div>
  <div class="row mb-4">
    <div class="col-md-4 mb-2"><input id="filterType" class="form-control" placeholder="🔍 Filter by type"></div>
    <div class="col-md-4 mb-2"><input id="filterLoc" class="form-control" placeholder="📍 Filter by location"></div>
    <div class="col-md-4"><input id="filterDetails" class="form-control" placeholder="📝 Search details"></div>
  </div>
  <div id="requestsContainer" class="row g-4"></div>
</div>

<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let reqMap, markers = [], allReqs = <?php echo $jsonRequests; ?>;

  window.onload = () => {
    reqMap = L.map('reqMap').setView([24.8607, 67.0011], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(reqMap);
    render(allReqs);
    ['filterType','filterLoc','filterDetails'].forEach(id => {
      document.getElementById(id).addEventListener('input', applyFilter);
    });
  };

  function render(arr) {
    const container = document.getElementById('requestsContainer');
    container.innerHTML = '';
    markers.forEach(m=>reqMap.removeLayer(m));
    markers = [];

    arr.forEach(item => {
      const types = item.types.join(', ');
      const card = `
        <div class="col-md-4">
          <div class="card p-3">
            <h5 class="text-danger">${types} Needed</h5>
            <p><strong>📍 ${item.location}</strong></p>
            <p>${item.details}</p>
            <p class="text-muted"><small>${new Date(item.timestamp).toLocaleString()}</small></p>
          </div>
        </div>`;
      container.insertAdjacentHTML('beforeend', card);

      if (item.lat && item.lng) {
        const mk = L.marker([item.lat, item.lng]).addTo(reqMap)
          .bindPopup(`<strong>${types}</strong><br>${item.details}`);
        markers.push(mk);
      }
    });
  }

  function applyFilter() {
    const ft = document.getElementById('filterType').value.toLowerCase();
    const fl = document.getElementById('filterLoc').value.toLowerCase();
    const fd = document.getElementById('filterDetails').value.toLowerCase();

    const filtered = allReqs.filter(item =>
      item.types.join(', ').toLowerCase().includes(ft) &&
      item.location.toLowerCase().includes(fl) &&
      item.details.toLowerCase().includes(fd)
    );
    render(filtered);
  }
</script>

</body>
</html>
