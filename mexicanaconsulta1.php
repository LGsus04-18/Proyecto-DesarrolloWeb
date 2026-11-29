<?php
    require_once 'config/conexion.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mexicana - Listado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Que usuario quiere buscar</h1>
    <form action="mexicanaconsulta2.php" method="post">
        Ingrese nombre:
        <input type="text" name="nombre"><br>

        <br>
        <input type="submit" class="boton" value="Buscar">
    </form>
    <a href="index.html" class="boton" target="_self">Menu</a>
</body>
</html>