<?php

// CODIGO DE PREUBA A MODIFICAR
require_once 'modelo/AccesoDatos.php';
require_once 'tools.php';

$ciudad = trim($_GET['ciudad'] ?? '');
$habitaciones = $_GET['habitaciones'] ?? '';
$promo = trim($_GET['promo'] ?? '');

//caso1 

if($habitaciones <1 || $habitaciones > 10){
    $mensajeError = "ERROR. El numero de habitaciones debe ser un valor entre 1 y 10";
    require 'vistas/error.php';
    exit;
}

$db = AccesoDatos::getModelo();

//caso2
if($ciudad === '' ||!$db->hayCiudad($ciudad)){
    $mensajeError = "ERROR. No disponemos de hoteles registrados en la ciudad de " . $ciudad;
    require 'vistas/error.php';
    exit;
}

//caso3
$hoteles = $db-> habitacionesDisponibles($ciudad, $habitaciones);
if(!is_array($hoteles) ||count($hoteles) === 0){
    $mensajeError = "ERROR. No hay habitaciones disponibles actualemnte de " . $ciudad;
    require 'vistas/error.php';
    exit;
}

//caso4
$contadorBusqueda = isset($_COOKIE['busqueda_hotel']) ? (int) $_COOKIE['busqueda_hotel'] : 0;
$contadorBusqueda++;

setcookie($contadorBusqueda, 'busqueda_hotel',time()+ 30*24*60*60);

$aplicacionDescuento = ($promo === 'VERANO26');

include 'vistas/listado.php';

