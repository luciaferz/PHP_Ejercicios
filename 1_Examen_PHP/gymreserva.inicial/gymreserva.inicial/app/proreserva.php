<?php
require_once "modelo/AccesoDatos.php";

//a) No se ha introducido un código de usuario o ni un valor correcto en el número de plazas
    // Comprueba que el formulario haya enviado los tres datos necesarios para reservar.
if(empty($_POST['codigo_socio']) || empty($_POST['actividad']) || empty($_POST['plazas'])) {
    $mensajeError = "No se han rellenado todos los datos obligatorios del formulario.";
    include 'vistas/verError.php';

    // Las plazas deben ser un número mayor que cero; si no, no se puede continuar.
    if (!is_numeric($_POST['plazas']) || $_POST['plazas'] <= 0){
    $mensajeError = "El valor de plazas no es correcto .";
    include 'vistas/verError.php';
    exit;
}
}

// Guarda en variables los valores recibidos por POST para usarlos en las consultas.
$codigo_socio = $_POST['codigo_socio'];
$actividad = $_POST['actividad'];
$plazas = $_POST['plazas'];

// Obtiene el acceso compartido a la base de datos.
$db = AccesoDatos::initModelo();

//b) El código de socio no existe en la base de datos
    // Busca el socio por su código; getSocio devuelve el socio encontrado o null si no existe.
$socio = $db->getSocio($codigo_socio);
if(!$socio) {
    $mensajeError = "No existe ningún socio asociado a ese código en el sistema.";
    include 'vistas/verError.php';
    exit;
}


//c) El socio está bloqueado, es decir su valor es 1
    // La propiedad bloqueado vale 1 cuando el socio no puede hacer reservas.
if($socio->bloqueado == 1) {
    $mensajeError = " El socio " . $socio->nombre . " está bloqueado ";
    include 'vistas/verError.php';
    exit;

}

//d) El usuario ya ha realizado una reserva las ultimas 24 horas. Evitar (parcialmente) que un usuario puede realizar más de una 
//reserva al día mediante un cookie desde un mismo ordenador.
    // Comprueba la cookie del socio para impedir otra reserva desde este navegador durante 24 horas.
if(isset($_COOKIE[$codigo_socio])){
    $mensajeError = " El socio " . $socio->nombre . " ya ha realizado una reserva en las últimas horas ";
    include 'vistas/verError.php';
    exit;
}


//e) No hay plazas disponibles en la actividad seleccionada en ninguna clase.
    // Busca una clase de la actividad seleccionada que tenga plazas suficientes.
    // getClase devuelve el objeto Clase o null si no encuentra ninguna clase disponible.
$clase = $db->getClase($plazas, $actividad);
if($clase == null) {
    $mensajeError = " No hay plazas disponibles para la actividad de ". $actividad;
    include 'vistas/verError.php';
    exit;

}

//Creacion de cokkie para que el socio no pueda realizar otra reserva en las siguientes 24 horas
    // Guarda una cookie durante 24 horas para limitar nuevas reservas de este socio en este navegador.
setcookie($codigo_socio,"reservado",time()+ 24*3600);

// Incrementa el contador de asistencias del socio.
$db->anotarSocioAsistencia($codigo_socio);

// Intenta restar las plazas a la clase, pero $clase no está definida en el código actual.
$db->anotarReservaPlaza($clase->codigo_clase,$plazas);

// Muestra la vista con el resultado de la reserva.
include 'vistas/verReserva.php';

