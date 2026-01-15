<?php

class Controlador
{
    // Mostrar sección seleccionada (GET)
    public function mostrarSeccion()
    {
        if (isset($_GET['seccion'])) {
            echo "<h3>Sección seleccionada:</h3>";
            echo "<p>" . $_GET['seccion'] . "</p>";
        }
    }

    // Mostrar datos del formulario (POST)
    public function mostrarFormulario()
    {
        if (isset($_POST['nombre']) && isset($_POST['correo'])) {
            echo "<h3>Datos enviados:</h3>";
            echo "<p><strong>Nombre:</strong> " . $_POST['nombre'] . "</p>";
            echo "<p><strong>Correo:</strong> " . $_POST['correo'] . "</p>";
        }
    }
}
