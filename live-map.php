<?php
// Optional: Fetch live requests from database in future here
// include('connection.php');
// $requests = []; // Fetch from DB and encode in JSON if needed
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Live Map – ResQHub</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    #map {
      height: 500px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .legend-box {
      background: white;
      padding: 10px;
      border-radius: 10px;
      font-size: 0.9rem;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      max-width: 250px;
    }

    .legend-item {
      display: flex;
      align-items: center;
      margin-bottom: 5px;
    }

    .legend-color {
      width: 15px;
      height: 15px;
      border-radius: 50%;
      margin-right: 8px;
    }

    .filter-section {
      background: white;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }
  </style>
</head>
<body>

<div class="container py-4">
  <h2 class="text-center text-danger mb-4">📍 Live Emergency Map</h2>

  <!-- Filters -->
  <div class="filter-section row g-3">
    <div class="col-md-4">
      <select class="form-select" id="filterType">
        <option value="">🔎 Filter by Type</option>
        <option value="Blood">Blood</option>
        <option value="Food">Food</option>
        <option value="Transport">Transport</option>
        <option value="Shelter">Shelter</option>
      </select>
    </div>
    <div class="col-md-4">
      <select class="form-select" id="filterDate">
        <option value="">🗓️ Filter by Date</option>
        <option value="24">Last 24 Hours</option>
        <option value="48">Last 48 Hours</option>
        <option value="168">Last 7 Days</option>
      </select>
    </div>
    <div class="col-md-4">
      <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">Reset Filters</button>
    </div>
  </div>

  <!-- Map -->
  <div id="map"></div>

  <!-- Legend -->
  <div class="legend-box mx-auto mb-5">
    <strong class="d-block mb-2 text-center">🗺️ Legend</strong>
    <div class="legend-item"><div class="legend-color bg-danger"></div> Blood</div>
    <div class="legend-item"><div class="legend-color bg-warning"></div> Food</div>
    <div class="legend-item"><div class="legend-color bg-info"></div> Transport</div>
    <div class="legend-item"><div class="legend-color bg-success"></div> Shelter</div>
  </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
  let map, markers = [];
  let allRequests = JSON.parse(localStorage.getItem('resqhub_requests')) || [];

  const typeColors = {
    'Blood': 'red',
    'Food': 'orange',
    'Transport': 'blue',
    'Shelter': 'green'
  };

  window.onload = () => {
    map = L.map('map').setView([24.8607, 67.0011], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {}).addTo(map);
    renderMarkers(allRequests);

    document.getElementById('filterType').addEventListener('change', applyFilters);
    document.getElementById('filterDate').addEventListener('change', applyFilters);
  };

  function resetFilters() {
    document.getElementById('filterType').value = '';
    document.getElementById('filterDate').value = '';
    renderMarkers(allRequests);
  }

  function applyFilters() {
    const type = document.getElementById('filterType').value;
    const dateLimit = parseInt(document.getElementById('filterDate').value);

    let filtered = [...allRequests];

    if (type) {
      filtered = filtered.filter(r => r.types.includes(type));
    }

    if (dateLimit) {
      const now = new Date();
      filtered = filtered.filter(r => {
        const t = new Date(r.timestamp);
        const diff = (now - t) / (1000 * 60 * 60); // in hours
        return diff <= dateLimit;
      });
    }

    renderMarkers(filtered);
  }

  function renderMarkers(data) {
    markers.forEach(m => map.removeLayer(m));
    markers = [];

    data.forEach(r => {
      const popupContent = `
        <strong>${r.types.join(', ')}</strong><br>
        ${r.details}<br>
        <em>${r.location}</em><br>
        <small>${new Date(r.timestamp).toLocaleString()}</small>
      `;

      const color = typeColors[r.types[0]] || 'gray';
      const icon = L.divIcon({
        className: 'custom-div-icon',
        html: `<div style="background:${color};width:14px;height:14px;border-radius:50%;"></div>`,
        iconSize: [14, 14],
        popupAnchor: [0, -10]
      });

      if (r.lat && r.lng) {
        const marker = L.marker([r.lat, r.lng], { icon }).addTo(map).bindPopup(popupContent);
        markers.push(marker);
      }
    });
  }
</script>
</body>
</html>
