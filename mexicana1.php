<?php
    require_once 'config/conexion.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mexicana - Alta Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Alta de usuarios</h1>
    <form action="mexicana2.php" method="post">
        Ingrese su nombre:
        <input type="text" name="nombre" required><br>
        Ingrese su password:
        <input type="text" name="password" required><br>
        Ingrese su nivel:
        <input type="text" name="nivel" required><br>

        <br>
        <input type="submit" class="boton" value="Registrar">
    </form>
    <a href="index.html" class="boton" target="_self">Menu</a>
</body>
</html>