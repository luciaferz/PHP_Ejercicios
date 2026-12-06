<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos {
    
    private static $modelo = null;
    private $dbh = null;
    private $stmt = null;
    
    public static function initModelo(){
        if (self::$modelo == null){
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }
    
    // CAMBIAR LA CONTRASEÑA
    private function __construct(){
        
        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            $this->dbh = new PDO($dsn, "root", "root");
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e){
            echo "Error de conexión ".$e->getMessage();
            exit();
        }
        // Construyo la consulta
        
        
    }

    public function getClase($codigo_clase){
        $sql = "SELECT * FROM clases WHERE codigo_clase = :codigo_clase";
        $this->stmt = $this->dbh->prepare($sql);
        $this->stmt->bindParam(':codigo_clase', $codigo_clase, PDO::PARAM_INT);
        $this->stmt->execute();
        $row = $this->stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            $clase = new Clase();
            $clase->codigo_clase = $row['codigo_clase'];
            $clase->actividad = $row['actividad'];
            $clase->instalacion = $row['instalacion'];
            $clase->precio_sesion = $row['precio_sesion'];
            $clase->plazas_libres = $row['plazas_libres'];
            return $clase;
        } else {
            return null; // No se encontró la clase
        }
    }

}