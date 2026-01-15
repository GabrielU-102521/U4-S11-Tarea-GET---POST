<?php
require_once "clases/Controlador.php";

$controlador = new Controlador();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto PHP con Clases</title>
</head>
<body>

    <h1>Institución Educativa</h1>

    <!-- Navegación usando GET -->
    <h2>Navegación</h2>
    <a href="index.php?seccion=Inicio">Inicio</a> |
    <a href="index.php?seccion=Unidades">Unidades</a> |
    <a href="index.php?seccion=Contacto">Contacto</a>

    <hr>

    <?php
        // Mostrar sección seleccionada
        $controlador->mostrarSeccion();
    ?>

    <hr>

    <!-- Formulario usando POST -->
    <h2>Formulario de Contacto</h2>

    <form method="POST" action="index.php">
        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <?php
        // Mostrar datos del formulario
        $controlador->mostrarFormulario();
    ?>

</body>
</html>
