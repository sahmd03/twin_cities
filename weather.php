<?php
require_once 'config.php';
$database = db_connect();

// the cities — coordinates come from the database
$rows = $database->query(
  'SELECT city.City_Name, city.City_Latitude, city.City_Longitude, country.ISO_Code
   FROM cities city
   JOIN countries country ON country.Country_ID = city.Country_ID
   ORDER BY city.City_ID'
)->fetchAll(PDO::FETCH_ASSOC);

$cities = [];
foreach ($rows as $row) {
  $cities[$row['City_Name']] = [
    'lat' => $row['City_Latitude'],
    'lon' => $row['City_Longitude'],
    'unit' => $row['ISO_Code'] === 'USA' ? 'fahrenheit' : 'celsius',
  ];
}

// Weather code -> a short name used for the icon and the card colour
function weather_kind($code) {
  $code = (int) $code;
  if ($code === 0) return 'clear';
  if ($code <= 2) return 'partly';
  if ($code <= 3) return 'cloudy';
  if ($code <= 48) return 'fog';
  if ($code <= 67) return 'rain';
  if ($code <= 77) return 'snow';
  if ($code <= 82) return 'showers';
  return 'storm';
}

// Weather code -> words
function weather_label($code) {
  $labels = [
    'clear' => 'Clear',
    'partly' => 'Partly cloudy',
    'cloudy' => 'Overcast',
    'fog' => 'Fog',
    'rain' => 'Rain',
    'snow' => 'Snow',
    'showers' => 'Showers',
    'storm' => 'Thunderstorm',
  ];
  return $labels[weather_kind($code)];
}

// Colour of the big conditions panel
function weather_tone($code) {
  $kind = weather_kind($code);
  if ($kind === 'partly' || $kind === 'cloudy') return 'cloud';
  if ($kind === 'showers') return 'rain';
  return $kind;
}

// Inline icon for a weather code. Colour comes from CSS (currentColor).
function weather_icon($code) {
  $icons = [
    'clear' => '<circle cx="32" cy="32" r="10" fill="currentColor"/><path d="M32 8v7M32 49v7M8 32h7M49 32h7M14.8 14.8l5 5M44.2 44.2l5 5M14.8 49.2l5-5M44.2 19.8l5-5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>',
    'partly' => '<circle cx="44" cy="16" r="7" fill="currentColor"/><path d="M44 4v3.5M44 24.5V28M32.5 8.5l2.4 2.4M53 8.5l-2.4 2.4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/><path fill="currentColor" d="M44 50H18a9 9 0 0 1-.7-18 11 11 0 0 1 20.8-2.6A8 8 0 0 1 44 50z"/>',
    'cloudy' => '<path fill="currentColor" d="M46 48H18a11 11 0 0 1-.9-22 13 13 0 0 1 24.6-3.4A10 10 0 0 1 46 48z"/>',
    'fog' => '<path fill="currentColor" d="M44 36H18a9 9 0 0 1-.6-18 11 11 0 0 1 20.6-2.2A8 8 0 0 1 44 36z"/><path d="M14 44h36M18 51h28" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>',
    'rain' => '<path fill="currentColor" d="M46 36H18a10 10 0 0 1-.8-20 12 12 0 0 1 22.6-2.8A9 9 0 0 1 46 36z"/><path d="M24 44l-3 8M32 44l-3 8M40 44l-3 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>',
    'snow' => '<path fill="currentColor" d="M46 34H18a10 10 0 0 1-.8-20 12 12 0 0 1 22.6-2.8A9 9 0 0 1 46 34z"/><path d="M24 42v10M20.5 44.5l7 5M27.5 44.5l-7 5M40 42v10M36.5 44.5l7 5M43.5 44.5l-7 5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>',
    'showers' => '<path fill="currentColor" d="M46 34H18a10 10 0 0 1-.8-20 12 12 0 0 1 22.6-2.8A9 9 0 0 1 46 34z"/><path d="M22 42l-2.2 6M22 52v2M32 42l-2.2 6M32 52v2M42 42l-2.2 6M42 52v2" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>',
    'storm' => '<path fill="currentColor" d="M46 34H18a10 10 0 0 1-.8-20 12 12 0 0 1 22.6-2.8A9 9 0 0 1 46 34z"/><path fill="currentColor" d="M34 36l-8 12h7l-3 12 12-16h-7l3-8z"/>',
  ];
  $kind = weather_kind($code);
  return '<svg class="weather-icon__svg" viewBox="0 0 64 64" aria-hidden="true">' . $icons[$kind] . '</svg>';
}

// asking API for one city's weather
function get_weather($city){
  $url = OPEN_METEO_URL
         . "?latitude={$city['lat']}&longitude={$city['lon']}"
         . "&current=temperature_2m,weather_code"
         . "&daily=temperature_2m_max,temperature_2m_min,weather_code"
         . "&temperature_unit={$city['unit']}"
         . "&timezone=auto&forecast_days=5";
  $json = @file_get_contents($url);  // download the JSON
  return $json ? json_decode($json, true) : null; // turn it into a PHP array
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather — <?php echo htmlspecialchars(SITE_NAME); ?></title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime(__DIR__ . '/style.css'); ?>">
</head>
<body>

<header class="site-nav">
  <div class="site-nav__brand">Birmingham &amp; Chicago</div>
  <div class="site-nav__tag">Twin Cities</div>
  <nav>
    <ul class="site-nav__tabs">
      <li><a href="index.php">Cities</a></li>
      <li><a class="active" href="weather.php">Weather</a></li>
      <li><a href="maps.php">Maps</a></li>
      <li><a href="rss.php">RSS</a></li>
    </ul>
  </nav>
</header>

<main class="weather">
  <section class="weather-panel">
    <h1>Weather</h1>
    <!-- puts the city cards side by side -->
    <div class="weather__grid">
      <?php foreach ($cities as $name => $city): // runs this block once for each city ?>
      <?php
        // asks the api for this city's weather (comes back as an array, or null if it failed)
        $data = get_weather($city);
        // pick the degree symbol depending on the city's unit
        $deg = $city['unit'] == 'celsius' ? '°C' : '°F';
        $code = $data['current']['weather_code'] ?? null;
      ?>
      <section class="weather-card<?= $data ? ' weather-card--' . weather_tone($code) : '' ?>">
        <?php if (!$data): ?>
          <h2><?= htmlspecialchars($name) ?></h2>
          <!-- if the weather data can't be accessed this message is displayed -->
          <p class="weather-card__error">Weather isn't available right now.</p>
        <?php else: // current conditions, then the next five days ?>
          <div class="weather-card__now">
            <div class="weather-icon weather-icon--lg"><?= weather_icon($code) ?></div>
            <div>
              <h2><?= htmlspecialchars($name) ?></h2>
              <p class="weather-card__temp"><?= round($data['current']['temperature_2m']) . $deg ?></p>
              <p class="weather-card__summary"><?= weather_label($code) ?></p>
            </div>
          </div>

          <ol class="weather-card__days">
            <?php foreach ($data['daily']['time'] as $i => $date): ?>
              <?php $dayCode = $data['daily']['weather_code'][$i] ?? $code; ?>
              <li>
                <span class="weather-card__day<?= $i === 0 ? ' weather-card__day--today' : '' ?>">
                  <?= $i === 0 ? 'Today' : date('D', strtotime($date)) ?>
                </span>
                <span class="weather-icon weather-icon--<?= weather_kind($dayCode) ?>"><?= weather_icon($dayCode) ?></span>
                <span class="weather-card__high"><?= round($data['daily']['temperature_2m_max'][$i]) ?>°</span>
                <span class="weather-card__low"><?= round($data['daily']['temperature_2m_min'][$i]) ?>°</span>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </section>
      <?php endforeach; ?>
    </div>

    <p class="weather__credit">Weather data by <a href="https://open-meteo.com/">Open-Meteo.com</a></p>
  </section>
</main>

</body>
</html>