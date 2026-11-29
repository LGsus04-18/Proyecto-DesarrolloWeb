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
        $registros = mysqli_query($conexion, "select * from usuarios where nombre LIKE '%$_REQUEST[nombre]%'") or die("Problemas en el select: " . mysqli_error($conexion));

        while($reg = mysqli_fetch_array($registros)){
            echo "Nombre: " . $reg['nombre'] . "<br>";
            echo "Password: " . $reg['password'] . "<br>";
            echo "Nivel: " . $reg['nivel'] . "<br>";

            echo "<br>";
            echo "<br>";
        }

        mysqli_close($conexion)
    ?>
    <a href="index.html" class="boton" target="_self">Menu</a>
</body>
</html>