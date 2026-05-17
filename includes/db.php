<?php
// includes/db.php

$db_file = __DIR__ . '/../podologia.db';

try {
    $pdo = new PDO('sqlite:' . $db_file);
    // Set errormode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Activar claves foráneas
    $pdo->exec('PRAGMA foreign_keys = ON;');
} catch (\PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>
