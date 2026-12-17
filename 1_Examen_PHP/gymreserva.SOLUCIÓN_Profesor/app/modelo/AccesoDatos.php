<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos {
    
    // Guarda la única instancia del modelo (patrón Singleton).
    // Así se reutiliza la misma conexión a la base de datos.
    private static $modelo = null;

    // Conexión PDO con la base de datos.
    private $dbh = null;

    // Propiedad reservada para una consulta preparada, si se necesita reutilizarla.
    private $stmt = null;
    
    // Devuelve la instancia única; la crea la primera vez que se solicita.
    // Se usa para centralizar el acceso a la base de datos.
    public static function initModelo(){
        if (self::$modelo == null){
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }
    
    
    // Constructor privado: impide crear objetos desde fuera y obliga a usar initModelo().
    // También establece la conexión con MySQL.
    private function __construct(){
        
        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            // Crea la conexión PDO con el servidor, la base de datos y las credenciales.
            $this->dbh = new PDO($dsn, "root", "");
            // Hace que los errores de SQL se comuniquen mediante excepciones.
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e){
            // Si la conexión falla, muestra el error y detiene la aplicación.
            echo "Error de conexión ".$e->getMessage();
            exit();
        }
    }

    // Busca un socio por su código y devuelve un objeto Socio, o null si no existe.
    public function obtenerSocio($codigo_socio) {
        $socio = null;
        // Prepara la búsqueda con un marcador para evitar insertar el dato directamente en el SQL.
        $stmt = $this->dbh->prepare("SELECT * FROM Socio WHERE codigo_socio = :codigo_socio");
        // Asigna el código recibido al marcador de la consulta.
        $stmt->bindValue(":codigo_socio",$codigo_socio);
        // Pide a PDO que convierta la fila obtenida en un objeto de la clase Socio.
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Socio');
        // Ejecuta la consulta y, si todo va bien, recoge la primera fila coincidente.
        if ( $stmt->execute()) {
            $socio  = $stmt->fetch();
        }
        // Devuelve el objeto encontrado o null si no hubo coincidencias.
        return $socio;
     }

     // Busca una clase de la actividad solicitada que tenga suficientes plazas libres.
     // Devuelve un objeto Clase o null si no encuentra ninguna.
     public function obtenerActividad($actividad,$plazas) {
        $clase = null;
        // La condición de plazas comprueba que la reserva quepa en la clase.
        $stmt = $this->dbh->prepare("SELECT * FROM Clase WHERE actividad = :actividad and plazas_libres >= :plazas");
        // Asigna los valores a los marcadores de la consulta preparada.
        $stmt->bindValue(":actividad", $actividad);
        $stmt->bindValue(":plazas", $plazas);
     
        // Convierte la fila encontrada en un objeto Clase.
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Clase');
        // Ejecuta la búsqueda y obtiene la primera clase que cumple las condiciones.
        if ( $stmt->execute()) {
            $clase  = $stmt->fetch();
        }
        // Devuelve la clase encontrada o null si no hay resultados.
        return $clase;
     }
    
     // Suma una asistencia al contador del socio identificado por su código.
     // Devuelve el número de filas afectadas para saber si el UPDATE encontró una fila que cambiar.
     public function anotarSocioAsistencia($codigo_socio) {
        $stmt = $this->dbh->prepare("UPDATE Socio set contador_asistencias=contador_asistencias+1  WHERE codigo_socio = :codigo_socio");
        // Asigna el código al marcador para actualizar solo al socio correspondiente.
        $stmt->bindValue(":codigo_socio",$codigo_socio);
        // Ejecuta la modificación en la base de datos.
        $stmt->execute();
        // rowCount() devuelve cuántas filas afectó la última consulta.
        return $stmt->rowCount(); 
     }

      // Descuenta de la clase las plazas que se acaban de reservar.
      // Devuelve el número de filas afectadas para comprobar si se actualizó una clase.
      public function anotarReservaPlaza($codigo_clase,$plazas) {
        $stmt = $this->dbh->prepare("UPDATE Clase set plazas_libres=plazas_libres-:plazas  WHERE codigo_clase=:codigo_clase");
        // Asigna el código de la clase y la cantidad de plazas a descontar.
        $stmt->bindValue(":codigo_clase",$codigo_clase);
        $stmt->bindValue(":plazas",$plazas);
        // Ejecuta la modificación de las plazas libres.
        $stmt->execute();
        // Informa cuántas filas fueron afectadas por el UPDATE.
        return $stmt->rowCount(); 
     }


}
