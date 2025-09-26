<?php
require_once 'includes/db.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    echo "Conexión a la base de datos exitosa!";
    
    $db->closeConnection();
} catch (Exception $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>