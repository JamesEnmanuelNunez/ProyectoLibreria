<?php
/**
 * Conexión a la base de datos utilizando PDO
 * Cumple con el MÓDULO 2
 */

$host = 'localhost';
$dbname = 'dblibreria';
$user = 'root';
$password = '';

try {
    // Configuración DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    // Opciones adicionales para PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Manejo de errores basado en excepciones
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Arreglos asociativos por defecto
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Evita la emulación de sentencias preparadas para mayor seguridad
    ];
    
    // Instanciar PDO
    $pdo = new PDO($dsn, $user, $password, $options);
    
} catch (PDOException $e) {
    // Manejo de la excepción si la conexión falla
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>
