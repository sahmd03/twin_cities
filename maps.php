<?php
require_once __DIR__ . '/config.php';
$pdo = db_connect();

// 1. Get the cities (to know where to centre each map)
$cities = $pdo->query(
  'SELECT City_ID, City_Name, City_Latitude, City_Longitude
   FROM cities
   ORDER BY City_ID'
)->fetchAll(PDO::FETCH_ASSOC);

// 2. Get every place of interest with its category name
$places = $pdo->query(
  'SELECT p.POI_ID, p.City_ID, p.POI_Name, p.Address, p.Rating, p.Prices,
          p.POI_Latitude, p.POI_Longitude,
          c.Category_Type
   FROM place_of_interest p
   JOIN place_category pc ON pc.POI_ID = p.POI_ID
   JOIN category c ON c.Category_ID = pc.Category_ID'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Maps — <?php echo htmlspecialchars(SITE_NAME); ?></title>
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>
<header class="site-nav">
  <div class="site-nav__brand">Birmingham &amp; Chicago</div>
  <div class="site-nav__tag">Twin Cities</div>
  <nav>
    <ul class="site-nav__tabs">
      <li><a href="index.php">Cities</a></li>
      <li><a href="weather.php">Weather</a></li>
      <li><a class="active" href="maps.php">Maps</a></li>
      <li><a href="rss.php">RSS</a></li>
    </ul>
  </nav>
</header>

<main>
<!-- part 2 html (boxes the maps are drawn in) -->
<section id="maps">
  <h2>Maps</h2>
  <div class="map-grid">
    <?php foreach ($cities as $city): ?> 
      <div>
        <h3><?php echo htmlspecialchars($city['City_Name']); ?></h3>
        <div class="map-box" id="map-<?php echo $city['City_ID']; ?>"></div>
      </div>
    <?php endforeach; ?>
  </div>

 
  <p class="map-key">
    <span style="color:#2563eb">●</span> Education
    <span style="color:#db2777">●</span> Retail
    <span style="color:#e08a2d">●</span> Attractions
    <span style="color:#475569">●</span> Transport
    <span style="color:#16a34a">●</span> Nature
    <span style="color:#7c3aed">●</span> Culture
    <span style="color:#dc2626">●</span> Sports
  </p>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  // 3. Pass the PHP data to JavaScript
  const cities  = <?php echo json_encode($cities); ?>;
  const places  = <?php echo json_encode($places); ?>;
  const tileUrl = '<?php echo OPENSTREETMAP_URL; ?>'; //    The map tile address comes from config.php

  // 4. One colour for each of our 7 categories
  const colours = {
    'Education': '#2563eb',   // blue
    'Retail': '#db2777',      // pink
    'Attractions': '#e08a2d', // orange
    'Transport': '#475569',   // grey
    'Nature': '#16a34a',      // green
    'Culture': '#7c3aed',     // purple
    'Sports': '#dc2626'       // red
  };

  // 5. Build one map for each city
  cities.forEach(function (city) {
    const map = L.map('map-' + city.City_ID);

    L.tileLayer(tileUrl, {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const points = [];

    places.forEach(function (place) {
      if (place.City_ID != city.City_ID) return; // only this city's places

      // Text shown on mouseover (all from our database)
      const hoverText =
        '<strong>' + place.POI_Name + '</strong><br>' +
        place.Category_Type + '<br>' +
        place.Address + '<br>' +
        '⭐ ' + place.Rating + ' · ' + place.Prices;
        
      L.circleMarker([place.POI_Latitude, place.POI_Longitude], { // Draw a coloured dot
        radius: 8,                                         // size of the dot
        color: '#ffffff',                                  // white border
        weight: 2,                                         // border thickness
        fillColor: colours[place.Category_Type] || '#555', // colour by category
        fillOpacity: 0.9
      })
        .addTo(map)
        .bindTooltip(hoverText)
        .on('click', function () {
          window.location = 'place.php?id=' + place.POI_ID;
        });

      points.push([place.POI_Latitude, place.POI_Longitude]);
    });

    // 6. Zoom so all markers fit; if none, just centre on the city
    if (points.length > 0) {
      map.fitBounds(points, { padding: [30, 30] });
    } else {
      map.setView([city.City_Latitude, city.City_Longitude], 12);
    }
  });
</script>
</main>
</body>
</html>