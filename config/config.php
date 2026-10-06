<?php

// config/config.php
// Archivo de configuración central. Aquí definimos las constantes que usa toda la aplicación.

// Definimos los parámetros de conexión a la base de datos MySQL 8.0

define('DB_HOST', 'localhost');   // Dirección del servidor (generalmente localhost)
define('DB_NAME', 'tienda');      // Nombre de la base de datos que creamos anteriormente
define('DB_USER', 'root');        // Usuario de MySQL (cambiar si es necesario)
define('DB_PASS', '');            // Contraseña del usuario (dejar vacío en XAMPP por defecto)

?>