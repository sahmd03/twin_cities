<?php
require_once __DIR__ . '/../config.php';
$pdo = db_connect();
$cities = $pdo->query(
  'SELECT c.City_ID, c.City_Name, c.Population_M, c.Region_State,
          c.City_Latitude, c.City_Longitude, c.Time_Zone, c.Area_KM2, c.Image_URL,
          co.Country_Name, co.Currency, co.Continent, co.Official_Language, co.ISO_Code
   FROM cities c
   JOIN countries co ON co.Country_ID = c.Country_ID
   ORDER BY c.City_ID'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<section id="cities">
  <h2>Cities</h2>
  <div class="city-grid">
    <?php foreach ($cities as $city): ?>
      <article>
        <?php if (!empty($city['Image_URL'])): ?>
          <img class="card-photo" src="<?php echo htmlspecialchars($city['Image_URL']); ?>" alt="<?php echo htmlspecialchars($city['City_Name']); ?>">
        <?php endif; ?>
        <h3><?php echo htmlspecialchars($city['City_Name']); ?></h3>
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
