<?php
/**
 * Conexión a la base de datos (MySQL / MariaDB) mediante mysqli.
 *
 * Los datos de acceso se leen de config/config.php, que no se sube al repositorio.
 */

require_once __DIR__ . '/../includes/funciones.php';

$db = config('db');

// Las consultas fallidas lanzan excepciones en lugar de devolver false en silencio.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($db['host'], $db['usuario'], $db['password'], $db['nombre']);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Error de conexión a la base de datos: ' . $e->getMessage());
    http_response_code(500);
    exit(config('debug')
        ? 'Error de conexión: ' . e($e->getMessage())
        : 'El servicio no está disponible en este momento. Inténtalo más tarde.');
}
