<?php

// Adatbázis beállítások
define('DB_HOST', 'localhost');
define('DB_NAME', 'mozduljmegcsik');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Timezone beállítás
date_default_timezone_set('Europe/Bucharest');

// PDO kapcsolat létrehozása
try {
    $dsn = "mysql:host=" . DB_HOST . ";port=3307;dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    // A technikai részletek csak a szerver naplójába kerülnek.
    error_log('Adatbázis-kapcsolódási hiba: ' . $e->getMessage());
    http_response_code(500);
    exit('Az adatbázis-kapcsolat jelenleg nem elérhető. Kérjük, próbáld újra később.');
}
?>
