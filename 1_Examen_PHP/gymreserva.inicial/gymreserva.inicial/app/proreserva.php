<?php
require_once "modelo/AccesoDatos.php";

// REPLAZAR Y COMPLETAR EL CÓDIGO

if (isset($_POST['codigo_socio']) &&   $_POST['codigo_socio'] == "2026") {
    $codigo_socio = $_POST['codigo_socio'];
    include_once("vistas/verReserva.php");
} else {
    // Manejar el caso en que no se reciban los datos esperados
    $mensaje = "Error: No se recibieron los datos de la reserva.";
    include_once ("vistas/verError.php");
}
