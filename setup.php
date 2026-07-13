<?php
$host = "localhost";
$user = "root";
$password = "";

$conexion = new mysqli($host, $user, $password);

if ($conexion->connect_error) {
    die("Error de conexión al servidor: " . $conexion->connect_error);
}

$sql_db = "CREATE DATABASE IF NOT EXISTS taegalletita_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conexion->query($sql_db) === TRUE) {
    echo "¡Base de datos 'taegalletita_db' creada o ya existente! <br>";
} else {
    die("Error al crear la base de datos: " . $conexion->error);
}

$conexion->select_db("taegalletita_db");

$sql_tabla = "CREATE TABLE IF NOT EXISTS interesados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    nivel_interes VARCHAR(50) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conexion->query($sql_tabla) === TRUE) {
    echo "¡Tabla 'interesados' creada con éxito! <br>";
    echo "<strong>Listo. Ya puedes cerrar este archivo y abrir pagina.php</strong>"; // <-- Cambio aquí
} else {
    echo "Error al crear la tabla: " . $conexion->error;
}

$conexion->close();
?>