<?php
// config/db.php
 $servidor = "localhost";
 $usuario = "root";
 $password = ""; // Tu contraseña de MySQL
 $basededatos = "pagadiario_db";

// Crear conexión
 $conexion = new mysqli($servidor, $usuario, $password, $basededatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
 $conexion->set_charset("utf8mb4");

// --- NUEVO: Definir la URL base del proyecto ---
// Si tu carpeta se llama diferente a "pagadiario", cámbiala aquí abajo
 $BASE_URL = "/pagadiario";
?>  