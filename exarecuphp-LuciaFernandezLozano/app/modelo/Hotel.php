<?php


class Hotel {
    private $cod_hotel;
    private $nombre;
    private $ciudad;
    private $categoria;
    private $precio_noche;
    private $habitaciones_libres;


    function __get($name){
        if ( property_exists($this,$name)){
            return $this->$name;
        }
    }

    function __set ($name,$value){
         if ( property_exists($this,$name)){
            $this->$name = $value;
        }
    }
}