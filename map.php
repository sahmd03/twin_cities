<!-- API for weather is OpenMeteo- see config file line 8
All 12 places of interest (6 for each city) should be shown on each map using OpenStreetMap 
Use appropriate functional icons (like the one below)
MouseOver on the icons should show some data drawn from your dataset. Eg. Name of the place and its address would look nice 😊
MouseClick on icons should load another page showing all the details (photos, description etc.) of a specific point of interest drawn from our database. 
Add detailed comments above each section of code so we can all understand the code -->

<?php
/**
 * Map page. City centres come from cities. Markers come from
 * place_of_interest, with the category name joined through place_category.
 * The map pictures themselves are OpenStreetMap tiles, loaded by Leaflet.
 */
require_once 'config.php';
$database = db_connect();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Map — <?php echo htmlspecialchars(SITE_NAME); ?></title>
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>
  <header class="site-nav">
    <div class="site-nav__brand">Birmingham &amp; Chicago</div>
    <div class="site-nav__tag">Twin Cities</div>
    <nav>
      <ul class="site-nav__tabs">
        <li><a href="cities.php">Cities</a></li>
        <li><a href="weather.php">Weather</a></li>
        <li><a class="active" href="map.php">Map</a></li>
        <li><a href="rss.php">RSS</a></li>
      </ul>
    </nav>
  </header>
</body>
</html>
