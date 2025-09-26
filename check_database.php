<?php
// check_database.php - Script para verificar la conexión
require_once 'includes/config.php';

echo "<h3>Verificando conexión a MySQL...</h3>";

// Probando conexión básica
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        echo "<p style='color: red;'>❌ Error de conexión: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color: green;'>✅ Conexión al servidor MySQL exitosa</p>";
        
        // Verificar si la base de datos existe
        $result = $conn->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
        if ($result->num_rows > 0) {
            echo "<p style='color: green;'>✅ Base de datos '" . DB_NAME . "' existe</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ La base de datos '" . DB_NAME . "' no existe</p>";
            echo "<p>Ejecuta en phpMyAdmin: <code>CREATE DATABASE " . DB_NAME . "</code></p>";
        }
        
        $conn->close();
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
}

// Información del servidor
echo "<h4>Información del entorno:</h4>";
echo "<ul>";
echo "<li>PHP Version: " . phpversion() . "</li>";
echo "<li>MySQLi disponible: " . (function_exists('mysqli_connect') ? 'Sí' : 'No') . "</li>";
echo "<li>Servidor: " . DB_HOST . "</li>";
echo "<li>Usuario: " . DB_USER . "</li>";
echo "</ul>";
?>