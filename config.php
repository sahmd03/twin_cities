<?php
    // Application-wide settings (used by every page)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'twin_cities');
    define('DB_USER', 'root');
    define('DB_PASS', ''); // XAMPP default is empty

    // Open-Meteo forecast API. The browser adds latitude and longitude.
    define('OPEN_METEO_URL', 'https://api.open-meteo.com/v1/forecast');

    // Leaflet replaces {s}, {z}, {x}, and {y} with the map tile it needs.
    define('OPENSTREETMAP_URL', 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');

    define('SITE_NAME', 'Birmingham & Chicago Twin Cities');
    define('SITE_URL', 'http://localhost/twin_cities');

    //error message function
    function app_error($errno, $errstr, $errfile, $errline) {
        error_log("[$errno] $errstr in $errfile on line $errline");
        echo '<p class="error">Sorry, something went wrong. Please try again later.</p>';
        return true;
    }
    set_error_handler('app_error');

    function db_connect() {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }
?>