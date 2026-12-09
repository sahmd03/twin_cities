<?php
require_once 'config.php';
$pdo = db_connect();

$cities = $pdo->query(
  'SELECT c.City_ID, c.City_Name, c.Population_M, c.Region_State, co.Country_Name
   FROM cities c
   JOIN countries co ON co.Country_ID = c.Country_ID
   ORDER BY c.City_ID'
)->fetchAll(PDO::FETCH_ASSOC);

$places = $pdo->query(
  'SELECT p.POI_ID, p.POI_Name, p.Description, c.City_Name,
          GROUP_CONCAT(DISTINCT cat.Category_Type ORDER BY cat.Category_Type SEPARATOR ", ") AS Category_Type
   FROM place_of_interest p
   JOIN cities c ON c.City_ID = p.City_ID
   LEFT JOIN place_category pc ON pc.POI_ID = p.POI_ID
   LEFT JOIN category cat ON cat.Category_ID = pc.Category_ID
   GROUP BY p.POI_ID, c.City_Name
   ORDER BY p.POI_ID'
)->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/rss+xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0">
  <channel>
    <title><?php echo htmlspecialchars(SITE_NAME); ?> Feed</title>
    <link><?php echo htmlspecialchars(SITE_URL); ?></link>
    <description>Cities and places from MySQL</description>
    <?php foreach ($cities as $city): ?>
    <item>
      <title>City: <?php echo htmlspecialchars($city['City_Name']); ?></title>
      <link><?php echo htmlspecialchars(SITE_URL); ?>/index.php</link>
      <description><?php echo htmlspecialchars($city['Country_Name'] . ' (' . $city['Region_State'] . ') - population (M): ' . $city['Population_M']); ?></description>
      <guid>city-<?php echo (int)$city['City_ID']; ?></guid>
    </item>
    <?php endforeach; ?>
    <?php foreach ($places as $place): ?>
    <item>
      <title><?php echo htmlspecialchars($place['POI_Name']); ?> (<?php echo htmlspecialchars($place['City_Name']); ?>)</title>
      <link><?php echo htmlspecialchars(SITE_URL); ?>/place.php?place_id=<?php echo (int)$place['POI_ID']; ?></link>
      <description><?php echo htmlspecialchars((string)$place['Category_Type'] . ': ' . (string)$place['Description']); ?></description>
      <guid>place-<?php echo (int)$place['POI_ID']; ?></guid>
    </item>
    <?php endforeach; ?>
  </channel>
</rss>
