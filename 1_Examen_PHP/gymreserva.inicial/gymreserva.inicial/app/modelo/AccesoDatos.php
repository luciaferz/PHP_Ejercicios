<?php
require_once "Clase.php";
require_once "Socio.php";

class AccesoDatos
{

    private static $modelo = null;
    private $dbh = null;
    private $stmt = null;

    public static function initModelo()
    {
        if (self::$modelo == null) {
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }

    // CAMBIAR LA CONTRASEÑA
    private function __construct()
    {

        try {
            $dsn = "mysql:host=localhost;dbname=gestionfitness;charset=utf8";
            $this->dbh = new PDO($dsn, "root", "root");
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión " . $e->getMessage();
            exit();
        }
        // Construyo la consulta


    }

    function getSocio($codigo_socio)
    {
        // Inicializa el resultado; si la consulta se ejecuta, se sustituye por el socio encontrado.
        $socio = null;
        $sql = "SELECT *
                FROM Socio
                WHERE codigo_socio = :codigo_socio;";

        $stmt = $this->dbh->prepare($sql);
        // bindValue sustituye :codigo_socio por el valor recibido, sin concatenarlo dentro del SQL.
        $stmt->bindValue(":codigo_socio", $codigo_socio);
        // Indica que cada fila obtenida se convierta en un objeto de la clase Socio.
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Socio');

        if ($stmt->execute()) {
            $socio =  $stmt->fetch();
        }

        return $socio;
    }

    function getClase($plazas_libres, $actividad)
    {
        $clase = null;
        // Busca una clase de la actividad solicitada que tenga plazas suficientes:
        // plazas_libres debe ser mayor o igual que la cantidad de plazas que se pide.
        $sql = "SELECT *
                FROM Clase
                WHERE actividad = :actividad AND plazas_libres >= :plazas;";

        $stmt = $this->dbh->prepare($sql);
        // bindValue sustituye cada marcador por su valor, sin concatenar esos datos dentro del SQL.
        $stmt->bindValue(":actividad", $actividad);
        $stmt->bindValue(":plazas", $plazas_libres);
        // Indica que cada fila obtenida se convierta en un objeto de la clase Clase.
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Clase');

        if ($stmt->execute()) {
            $clase = $stmt->fetch();
        }

        return $clase;
    }

    public function anotarSocioAsistencia($codigo_socio)
    {
        // Prepara el UPDATE para sumar una asistencia al socio indicado.
        $stmt = $this->dbh->prepare("UPDATE Socio
                SET contador_asistencias = contador_asistencias + 1
                WHERE codigo_socio = :codigo_socio");

        // Vincula el código del socio con :codigo_socio; el marcador se reemplaza al ejecutar la consulta.
        $stmt->bindValue(":codigo_socio", $codigo_socio);

        // Ejecuta el UPDATE en la base de datos.
        $stmt->execute();

        // Devuelve el número de filas actualizadas (normalmente 1 si existe el socio).
        return $stmt->rowCount();
    }

    public function anotarReservaPlaza($codigo_clase, $plazas_libres)
    {
        // Prepara el UPDATE para restar de la clase las plazas que se van a reservar.
        $stmt = $this->dbh->prepare("UPDATE Clase
                SET plazas_libres = plazas_libres - :plazas_libres
                WHERE codigo_clase = :codigo_clase");

        // Vincula el código de la clase y la cantidad de plazas a sus marcadores.
        $stmt->bindValue(":codigo_clase", $codigo_clase);
        $stmt->bindValue(":plazas_libres", $plazas_libres);

        // Ejecuta la actualización de las plazas disponibles.
        $stmt->execute();

        // Devuelve cuántas filas se actualizaron (normalmente 1 si existe la clase).
        return $stmt->rowCount();
    }
}
