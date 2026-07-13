<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "taegalletita_db";

$conexion = @new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("<div style='padding:20px; background:#f8d7da; color:#721c24; font-family:sans-serif; border-radius:8px; margin:20px;'>
            <strong>Error crítico de conexión:</strong> La base de datos aún no ha sido creada. 
            Por favor, ejecuta primero el archivo <a href='setup.php'>setup.php</a>.
         </div>");
}

$conexion->set_charset("utf8mb4");
?>