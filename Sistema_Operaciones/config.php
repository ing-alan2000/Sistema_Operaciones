<?php
session_start();

$host = 'localhost';
$dbname = 'sistema_capacitacion_cgt';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Lista de compañías disponibles
$companias_disponibles = [
    'Direccion de Despliegue regional', 
    'Direccion de Operaciones', 
    'Tango 1', 
    'Eco2', 
    'Tango 3', 
    'Tango 4', 
    'Eco 5', 
    'Coca 6', 
    'Coca 7', 
    'Tango 9', 
    'Eco 10', 
    'Nectar 11', 
    'Coca 12',
    'Nectar 14', 
    'FRET', 
    'Alta montaña y Agreste Valle de Mexico', 
    'Alta montaña y Agreste Valle Toluca', 
    'Servicios Especiales', 
    'Unidad canina k9'
];
?>