<?php


require_once 'modelo/Hotel.php';

class AccesoDatos {
    private static ?AccesoDatos $instancia = null;
    private PDO $dbh;

    // Constructor privado para evitar instanciación directa (Patrón Singleton)
    private function __construct() {
        $host = '10.10.8.10';
        $dbname = 'hotelDB';
        $user = 'root';
        $pass = 'root'; // Ajustar según configuración local

        try {
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
            $this->dbh = new PDO($dsn, $user, $pass);
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    // Método estático para obtener la única instancia de la clase
    public static function getModelo(): AccesoDatos {
        if (self::$instancia === null) {
            self::$instancia = new AccesoDatos();
        }
        return self::$instancia;
    }

    
    // Evitar la clonación del objeto Singleton
    private function __clone() {}

    function getHotel($cod_hotel){
    $hotel = null;
        $stmt = $this->dbh->prepare("SELECT * FROM Hoteles WHERE cod_hotel = :cod_hotel limit 1");
        $stmt->bindValue(":cod_hotel",$cod_hotel);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Hotel');
        if ( $stmt->execute()) {
            $hotel  = $stmt->fetch();
        }
        return $hotel;
    }

    //Si existe la ciudad
    function hayCiudad($ciudad){
        $ciudad = null;
        $stmt = $this->dbh->prepare("SELECT * FROM Hoteles WHERE ciudad = :ciudad");
        $stmt->bindValue(":ciudad",$ciudad);

        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Hotel');

        if ($stmt->execute()) {
            $ciudad  = $stmt->fetchAll();
        }
        return $ciudad;
    }

    function habitacionesDisponibles($ciudad, $habitaciones_libres){
        $habitacion = null;
        $stmt = $this->dbh->prepare("SELECT * FROM Hoteles WHERE ciudad = :ciudad and habitaciones_libres >= :habitaciones_libres ORDER BY precio_noche ASC");

        $stmt->bindValue(":ciudad", $ciudad);
        $stmt->bindValue(":habitaciones_libres", $habitaciones_libres);
     
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Hotel');
        if ( $stmt->execute()) {
            $habitacion  = $stmt->fetchAll();
        }
        return $habitacion;

    }
}