<?php
// db.php - conecta PHP con la base de datos MySQL

$DB_HOST = 'localhost';   // siempre 'localhost' en ambiente local
$DB_USER = 'root';        // usuario por defecto en XAMPP
$DB_PASS = '';            // contraseña (XAMPP suele dejarla vacía por defecto)
$DB_NAME = 'comentarios'; // nombre de la base que creaste

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Verificar si la conexión falló
if ($mysqli->connect_errno) {
    error_log("Error de conexión: " . $mysqli->connect_error);
    die("Error al conectar con la base de datos (revisa el log).");
}

// Asegurar que los caracteres especiales se guarden bien
$mysqli->set_charset('utf8mb4');
?>
