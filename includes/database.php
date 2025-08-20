<?php
// Conexión a MySQL local
$db = mysqli_connect(
    $_ENV['DB_HOST'],
    $_ENV['DB_USER'],
    $_ENV['DB_PASS'],
    $_ENV['DB_NAME'],
);

if (!$db) {
    die("Error: No se pudo conectar a MySQL. " . mysqli_connect_error());
}

// Establecer UTF-8 (utf8mb4)
$db->set_charset("utf8mb4");
