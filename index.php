<?php
// Settings and database connection. The city section is loaded from cities.php in this folder.
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars(SITE_NAME); ?></title>
  <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>
  <header class="site-nav">
    <div class="site-nav__brand">Birmingham &amp; Chicago</div>
    <div class="site-nav__tag">Twin Cities</div>
    <nav>
      <ul class="site-nav__tabs">
        <li><a class="active" href="cities.php">Cities</a></li>
        <li><a href="weather.php">Weather</a></li>
        <li><a href="map.php">Map</a></li>
        <li><a href="rss.php">RSS</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <?php require 'cities.php'; ?>
  </main>
</body>
</html>
