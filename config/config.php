<?php
// ======================================================
// ⚙️ CONFIGURACIÓN GENERAL DEL SISTEMA
// ======================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------
// 🌐 Detección automática de la URL base
// ------------------------------------------------------
if (!defined('APPURL')) {
    $envAppUrl = getenv("APP_URL");

    if ($envAppUrl && filter_var($envAppUrl, FILTER_VALIDATE_URL)) {
        // Preferir variable de entorno (usada en ECS)
        $baseUrl = rtrim($envAppUrl, '/');
    } else {
        // Detección automática local o en contenedor sin ENV
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
        $baseUrl = $protocol . "://" . $host;
    }

    define("APPURL", $baseUrl);
    define("HOTELSIMAGES", APPURL . "/admin-panel/hotels-admins/hotel_images");
    define("ROOMSIMAGES", APPURL . "/admin-panel/rooms-admins/room_images");
}

// ======================================================
// 🗄️ CONEXIÓN A BASE DE DATOS (MySQL / AWS RDS)
// ======================================================
$host = getenv("DB_HOST") ?: "localhost";
$db   = getenv("DB_NAME") ?: "hotel-booking";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") ?: "";

try {
    $dsn = "mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4";

    $conn = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        PDO::MYSQL_ATTR_SSL_CA => "/etc/ssl/certs/ca-certificates.crt"
    ]);

} catch (PDOException $e) {
    // Log interno pero mensaje controlado al usuario
    error_log("[DB ERROR] " . $e->getMessage());
    http_response_code(500);
    die("<h3>⚠️ Database connection failed. Please try again later.</h3>");
}
?>
