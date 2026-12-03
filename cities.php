<?php
/**
 * Cities page. City facts come from the cities table. Country name,
 * currency, and language come from countries, joined on Country_ID.
 * index.php also loads this file, and then only the city section is printed.
 */
require_once 'config.php';
$database = db_connect();
$isCitiesPage = basename($_SERVER['SCRIPT_NAME']) === 'cities.php';
$cities = $database->query(
  'SELECT city.City_ID, city.City_Name, city.Population_M, city.Region_State,
          city.City_Latitude, city.City_Longitude, city.Time_Zone, city.Area_KM2, city.Image_URL,
          country.Country_Name, country.Currency, country.Continent, country.Official_Language, country.ISO_Code
   FROM cities city
   JOIN countries country ON country.Country_ID = city.Country_ID
   ORDER BY city.City_ID'
)->fetchAll(PDO::FETCH_ASSOC);
if ($isCitiesPage):
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cities — <?php echo htmlspecialchars(SITE_NAME); ?></title>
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
<?php endif; ?>
    <section id="cities">
      <h2>Cities</h2>
      <div class="city-grid">
        <?php foreach ($cities as $city): ?>
          <article>
            <?php if (!empty($city['Image_URL'])): ?>
              <div class="city-hero">
                <img class="card-photo" src="<?php echo htmlspecialchars($city['Image_URL']); ?>" alt="">
                <div class="city-hero__title">
                  <h3><?php echo htmlspecialchars($city['City_Name']); ?></h3>
                  <p><?php echo htmlspecialchars($city['Country_Name']); ?> · <?php echo htmlspecialchars($city['Continent']); ?></p>
                </div>
              </div>
            <?php else: ?>
              <h3><?php echo htmlspecialchars($city['City_Name']); ?></h3>
            <?php endif; ?>
            <p><strong>Country:</strong> <?php echo htmlspecialchars($city['Country_Name']); ?> (<?php echo htmlspecialchars($city['ISO_Code']); ?>)</p>
            <p><strong>Continent:</strong> <?php echo htmlspecialchars($city['Continent']); ?></p>
            <p><strong>Region:</strong> <?php echo htmlspecialchars($city['Region_State']); ?></p>
            <p><strong>Population (millions):</strong> <?php echo htmlspecialchars($city['Population_M']); ?></p>
            <p><strong>Area (km²):</strong> <?php echo htmlspecialchars($city['Area_KM2']); ?></p>
            <p><strong>Currency:</strong> <?php echo htmlspecialchars($city['Currency']); ?></p>
            <p><strong>Language:</strong> <?php echo htmlspecialchars($city['Official_Language']); ?></p>
            <p><strong>Time zone:</strong> <?php echo htmlspecialchars($city['Time_Zone']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
<?php if ($isCitiesPage): ?>
  </main>
</body>
</html>
<?php endif; ?>
