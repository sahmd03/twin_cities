<?php
require_once 'config.php';
$pdo = db_connect();

// 1. Read the id from the URL (place.php?id=3)
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// 2. Get that one place (from SQL injection)
$stmt = $pdo->prepare(
  'SELECT p.*, ci.City_Name, c.Category_Type
   FROM place_of_interest p
   JOIN cities ci ON ci.City_ID = p.City_ID
   JOIN place_category pc ON pc.POI_ID = p.POI_ID
   JOIN category c ON c.Category_ID = pc.Category_ID
   WHERE p.POI_ID = ?'
);
$stmt->execute([$id]);
$place = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo SITE_NAME; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-nav">
  <div class="site-nav__brand">Birmingham &amp; Chicago</div>
  <div class="site-nav__tag">Twin Cities</div>
  <nav>
    <ul class="site-nav__tabs">
      <li><a href="index.php">Cities</a></li>
      <li><a href="weather.php">Weather</a></li>
      <li><a href="maps.php">Maps</a></li>
      <li><a href="rss.php">RSS</a></li>
    </ul>
  </nav>
</header>

<main>
  <section>
    <?php if (!$place): ?>
      <h2>Place not found</h2>
    <?php else: ?>
      <h2><?php echo htmlspecialchars($place['POI_Name']); ?></h2>

      <?php if (!empty($place['Photo_URL'])): ?>
        <img class="detail-photo" src="<?php echo htmlspecialchars($place['Photo_URL']); ?>"
             alt="<?php echo htmlspecialchars($place['POI_Name']); ?>">
      <?php endif; ?>

      <p><?php echo htmlspecialchars($place['Description']); ?></p>
      <p><strong>City:</strong> <?php echo htmlspecialchars($place['City_Name']); ?></p>
      <p><strong>Category:</strong> <?php echo htmlspecialchars($place['Category_Type']); ?></p>
      <p><strong>Address:</strong> <?php echo htmlspecialchars($place['Address']); ?></p>
      <p><strong>Rating:</strong> ⭐ <?php echo htmlspecialchars($place['Rating']); ?></p>
      <p><strong>Prices:</strong> <?php echo htmlspecialchars($place['Prices']); ?></p>
    <?php endif; ?>
  </section>
</main>
</body>
</html>