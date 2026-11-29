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
    <?php
        mysqli_query($conexion, "Insert into usuarios(nombre, password, nivel) values ('$_REQUEST[nombre]','$_REQUEST[password]','$_REQUEST[nivel]')") or die("Problemas en el select: " . mysqli_error($conexion));

        mysqli_close($conexion);

        echo "El usuario fue dado de alta.";
    ?>
    <a href="index.html" class="boton" target="_self">Menu</a>
</body>
</html>