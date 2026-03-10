<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healer Map | Healing Compass</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary border-opacity-25 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-compass-fill me-2 text-success"></i> HEALING COMPASS</a>
            <a href="healers.php" class="btn btn-outline-light btn-sm ms-auto">List View</a>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-3">
                <div class="plant-card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Find Nearby Healers</h5>
                    <p class="text-muted small">We use your GPS to show specialists in your immediate vicinity.</p>
                    <button class="btn btn-premium btn-sm w-100 mb-3" id="locate-me">
                        <i class="bi bi-cursor-fill me-1"></i> Use My Location
                    </button>
                    <hr class="border-secondary opacity-25">
                    <h6>Legend</h6>
                    <div class="small d-flex align-items-center mb-2">
                        <i class="bi bi-caret-right-fill text-success me-2"></i> Verified Healer
                    </div>
                </div>
                
                <div id="healer-info-card" class="plant-card p-4" style="display: none;">
                    <img id="h-img" src="" class="img-fluid rounded-3 mb-3">
                    <h6 id="h-name" class="fw-bold mb-1"></h6>
                    <p id="h-spec" class="text-success small mb-2"></p>
                    <p id="h-desc" class="text-muted small mb-3"></p>
                    <a id="h-link" href="#" class="btn btn-premium btn-sm w-100">View Profile</a>
                </div>
            </div>
            <div class="col-lg-9">
                <div id="map" style="height: 700px; width: 100%;"></div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([-1.286389, 36.817223], 13); // Default to Nairobi

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Custom Leaflet Dark Mode (using CSS filter on tiles)
        document.querySelector('.leaflet-tile-container').style.filter = 'invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%)';

        // Sample Healer Data (Mocks)
        const healers = [
            { id: 1, name: "Mzee Juma", spec: "Bone Specialist", lat: -1.286, lng: 36.817, img: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100", desc: "Expert in traditional bone-setting." },
            { id: 2, name: "Mama Rehema", spec: "Maternal Health", lat: -1.300, lng: 36.830, img: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100", desc: "Postpartum herbal recovery expert." }
        ];

        const markers = [];

        healers.forEach(h => {
            const marker = L.marker([h.lat, h.lng]).addTo(map);
            marker.on('click', () => {
                document.getElementById('healer-info-card').style.display = 'block';
                document.getElementById('h-name').textContent = h.name;
                document.getElementById('h-spec').textContent = h.spec;
                document.getElementById('h-desc').textContent = h.desc;
                document.getElementById('h-img').src = h.img;
                document.getElementById('h-link').href = 'booking.php?healer_id=' + h.id;
            });
        });

        document.getElementById('locate-me').addEventListener('click', () => {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(position => {
                    const { latitude, longitude } = position.coords;
                    map.setView([latitude, longitude], 15);
                    L.marker([latitude, longitude], {icon: L.divIcon({className: 'bi bi-person-fill text-primary fs-3'})}).addTo(map);
                });
            }
        });
    </script>
</body>
</html>
