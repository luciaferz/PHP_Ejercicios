<?php
// Carga la clase que permite conectarse a la base de datos y ejecutar sus operaciones.
require_once "modelo/AccesoDatos.php";

// CASO A: comprueba que el formulario haya enviado los tres datos obligatorios.
// empty() también considera vacío un campo que no existe en $_POST.
if (empty($_POST['codigo_socio']) || empty($_POST['actividad'])
    || empty($_POST['plazas'])) {
    $mensajeError = "No se han rellenado todos los datos obligatorios del formulario.";
    include 'vistas/verError.php';
    exit;
}

// Comprueba que las plazas sean un número mayor que cero antes de usarlas.
if (!is_numeric($_POST['plazas']) || $_POST['plazas'] <= 0){
    $mensajeError = "El valor de plazas no es correcto .";
    include 'vistas/verError.php';
    exit;
}

// Convierte los datos a los tipos esperados y elimina espacios de la actividad.
// Esto facilita trabajar con ellos y evita espacios sobrantes en el nombre.
$codigo_socio = intval($_POST['codigo_socio']);
$actividad = trim($_POST['actividad']);
$plazas = intval($_POST['plazas']);

// Obtiene la instancia de acceso a datos para consultar y modificar la base de datos.
$db = AccesoDatos::initModelo();

// CASO B: busca al socio por su código para comprobar que está registrado.
$socio = $db->obtenerSocio($codigo_socio);
if (!$socio) {
    $mensajeError = "No existe ningún socio asociado a ese código en el sistema.";
    // Sin un socio válido no se puede continuar con la reserva.
    include 'vistas/verError.php';
    exit;
}

// CASO C: impide reservar si el socio tiene marcada la propiedad bloqueado.
if ($socio->bloqueado == 1) {
    $mensajeError = " El socio " . $socio->nombre . " está bloqueado ";
    include 'vistas/verError.php';
    exit;
}

// CASO D: comprueba la cookie del socio para limitar las reservas durante 24 horas.
if (isset($_COOKIE[$codigo_socio]) ) {
    $mensajeError = " El socio " . $socio->nombre . " ya ha realizado una reserva en las últimas horas ";
    include 'vistas/verError.php';
    exit;
}

// Busca una clase de esa actividad que tenga suficientes plazas libres.
$clase = $db->obtenerActividad($actividad,$plazas);
if ($clase == null) {
    $mensajeError = " No hay plazas disponibles para la actividad de ". $actividad;
    // Si no hay una clase disponible, informa del problema y detiene la reserva.
    include 'vistas/verError.php';
    exit;
}
// Crea una cookie que caduca en 24 horas para recordar que este socio reservó.
setcookie($codigo_socio,"reservado",time()+ 24*3600);

// Actualiza en la base de datos el contador de asistencias del socio.
$db->anotarSocioAsistencia($codigo_socio);

// Descuenta de la clase las plazas que se acaban de reservar.
$db->anotarReservaPlaza($clase->codigo_clase,$plazas);

// Muestra la vista con los datos de la reserva confirmada.
include 'vistas/verReserva.php';

