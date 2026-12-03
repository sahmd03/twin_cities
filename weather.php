<!-- API for weather is OpenMeteo- see config file line 8
Use OpenMeteo to generate a display of the current and forecast weather for Chicago and Birmingham
Add detailed comments above each section of code so we can all understand the code # -->

<?php
/**
 * Weather page. PHP supplies each city's name and coordinates from the
 * cities table. The browser then calls Open-Meteo with those coordinates.
 */
require_once 'config.php';
$database = db_connect();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Weather — <?php echo htmlspecialchars(SITE_NAME); ?></title>
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
  <header class="site-nav">
    <div class="site-nav__brand">Birmingham &amp; Chicago</div>
    <div class="site-nav__tag">Twin Cities</div>
    <nav>
      <ul class="site-nav__tabs">
        <li><a href="cities.php">Cities</a></li>
        <li><a class="active" href="weather.php">Weather</a></li>
        <li><a href="map.php">Map</a></li>
        <li><a href="rss.php">RSS</a></li>
      </ul>
    </nav>
  </header>
</body>
</html>