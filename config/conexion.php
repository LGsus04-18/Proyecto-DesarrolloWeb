<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "mexicana";

    $conexion = new mysqli($host, $user, $password, $database);

    if($conexion->connect_error){
        die("Error de conexion: " . $conexion->connect_error);
    }

    $conexion->set_charset("utf8");
?>