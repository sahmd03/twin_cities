<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    nav a { margin-right: 0.75rem; color: #dce8f2; }
    section { scroll-margin-top: 1rem; }
  </style>
</head>
<body>
  <?php
  // Make sure this section is deleted before submission, it is only for testing the database connection.
  try {
    db_connect();
    echo '<p>Database is connected.</p>';
  } catch (PDOException $e) {
    echo '<p>Database connection failed.</p>';
  }
  ?>
<header class="site-nav">
  <div class="site-nav__brand">Birmingham &amp; Chicago</div>
  <div class="site-nav__tag">Twin Cities</div>
  <nav>
    <ul class="site-nav__tabs">
      <li><a class="active" href="#cities">Cities</a></li>
      <li><a href="#weather">Weather</a></li>
      <li><a href="#maps">Maps</a></li>
      <li><a href="rss.php">RSS</a></li>
    </ul>
  </nav>
</header>

  <!-- <main> -->
    <?php require 'includes/cities.php'; ?>
    <?php require 'includes/weather.php'; ?>
    <?php require 'includes/maps.php'; ?>
  <!-- </main> -->
</body>
</html>