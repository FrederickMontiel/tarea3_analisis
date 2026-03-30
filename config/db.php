<?php
// ===========================================
// Configuración de base de datos
// ===========================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cifrado_token');
define('DB_CHARSET', 'utf8mb4');

// Clave secreta para cifrado AES-256 (32 bytes = 256 bits)
// IMPORTANTE: En producción usa una clave aleatoria y guárdala en variable de entorno
define('ENCRYPTION_KEY', 'C1fr4d0S3gur0K3y_32BytesLong!!XY');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Error de conexión a la base de datos.']));
        }
    }
    return $pdo;
}
