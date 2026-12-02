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
  <header>
    <h1><?php echo SITE_NAME; ?></h1>
    <nav>
      <a href="#cities">Cities</a>
      <a href="#weather">Weather</a>
      <a href="#maps">Maps</a>
      <a href="rss.php">RSS</a>
    </nav>
  </header>

  <!-- <main> -->
    <?php require 'includes/cities.php'; ?>
    <?php require 'includes/weather.php'; ?>
    <?php require 'includes/maps.php'; ?>
  <!-- </main> -->
</body>
</html>