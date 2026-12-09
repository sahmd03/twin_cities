<?php
// Load the site settings and database connection helper.
require_once 'config.php';
// Open a database connection for the feed queries.
$pdo = db_connect();

// Fetch the cities and the details shown in each city feed item.
$cities = $pdo->query(
  // Join each city to its country and keep the feed in city ID order.
  'SELECT city.City_ID, city.City_Name, city.Population_M, city.Region_State, country.Country_Name
   FROM cities city
   JOIN countries country ON country.Country_ID = city.Country_ID
   ORDER BY city.City_ID'
)->fetchAll(PDO::FETCH_ASSOC);

// Fetch places, their city names, and any categories assigned to them.
$places = $pdo->query(
  // LEFT JOIN keeps places even when they have no category.
  // GROUP_CONCAT combines multiple category names into one field per place.
  'SELECT p.POI_ID, p.POI_Name, p.Description, city.City_Name,
          GROUP_CONCAT(DISTINCT cat.Category_Type ORDER BY cat.Category_Type SEPARATOR ", ") AS Category_Type
   FROM place_of_interest p
   JOIN cities city ON city.City_ID = p.City_ID
   LEFT JOIN place_category pc ON pc.POI_ID = p.POI_ID
   LEFT JOIN category cat ON cat.Category_ID = pc.Category_ID
   GROUP BY p.POI_ID, city.City_Name
   ORDER BY p.POI_ID'
)->fetchAll(PDO::FETCH_ASSOC);

// Tell browsers and feed readers to interpret the response as UTF-8 RSS.
header('Content-Type: application/rss+xml; charset=UTF-8');
// Start the XML document before outputting the RSS markup.
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<?php  ?>
<rss>
  <channel>
    <?php // Feed-level information identifies the site and summarizes its contents. ?>
    <title><?php echo htmlspecialchars(SITE_NAME); ?></title>
    <link><?php echo htmlspecialchars(SITE_URL); ?></link>
    <description>Cities and places from MySQL</description>
    <?php // Add one RSS item for each city returned by the database. ?>
    <?php foreach ($cities as $city): ?>
    <item>
      <?php // The title names the city, and the link points to the cities page. ?>
      <title>City: <?php echo htmlspecialchars($city['City_Name']); ?></title>
      <link><?php echo htmlspecialchars(SITE_URL); ?>/index.php</link>
      <?php // Include country, region, and population as the item's summary. ?>
      <description><?php echo htmlspecialchars($city['Country_Name'] . ' (' . $city['Region_State'] . ') - population (M): ' . $city['Population_M']); ?></description>
      <?php // Use a stable, type-prefixed identifier to distinguish city items. ?>
      <guid>city-<?php echo (int)$city['City_ID']; ?></guid>
    </item>
    <?php endforeach; ?>
    <?php // Add one RSS item for each place of interest returned by the database. ?>
    <?php foreach ($places as $place): ?>
    <item>
      <?php // Show the place name and its city in the title. ?>
      <title><?php echo htmlspecialchars($place['POI_Name']); ?> (<?php echo htmlspecialchars($place['City_Name']); ?>)</title>
      <?php // Link directly to the place details page using its numeric ID. ?>
      <link><?php echo htmlspecialchars(SITE_URL); ?>/place.php?place_id=<?php echo (int)$place['POI_ID']; ?></link>
      <?php // Combine the categories and description for a readable summary. ?>
      <description><?php echo htmlspecialchars((string)$place['Category_Type'] . ': ' . (string)$place['Description']); ?></description>
      <?php // Use a stable, type-prefixed identifier to distinguish place items. ?>
      <guid>place-<?php echo (int)$place['POI_ID']; ?></guid>
    </item>
    <?php endforeach; ?>
    <?php // Close the channel and RSS document after all items have been written. ?>
  </channel>
</rss>
