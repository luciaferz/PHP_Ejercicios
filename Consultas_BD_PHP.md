# Consultas a una base de datos con PHP (PDO)

Esta guía muestra cómo consultar y modificar una base de datos MySQL desde PHP usando **PDO**. PDO permite preparar las consultas y pasar los datos por separado, lo que ayuda a evitar inyecciones SQL.

## 1. Conectar con la base de datos

En los ejemplos se utiliza una tabla `usuarios` con las columnas `id`, `nombre`, `email` y `edad`. Cambia estos nombres por los de tu propia base de datos.

```php
<?php
// Datos para localizar la base de datos y autenticarte en MySQL.
$host = 'localhost';
$baseDatos = 'mi_base_de_datos';
$usuario = 'root';
$contrasena = '';

// DSN: indica a PDO qué motor usar, dónde está la base de datos y su codificación.
$dsn = "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4";

try {
    // Crea la conexión PDO usando el DSN y las credenciales.
    $pdo = new PDO($dsn, $usuario, $contrasena, [
        // Hace que PDO lance excepciones si una consulta falla.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Devuelve cada fila como un array asociativo, por ejemplo $usuario['nombre'].
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Detiene el programa si no se pudo abrir la conexión.
    die('Error al conectar con la base de datos.');
}
```

`$pdo` es el objeto que se usa para preparar y ejecutar las consultas.

## 2. Consultar datos (SELECT)

### Sintaxis

```sql
SELECT columnas FROM tabla WHERE condicion;
```

### Ejemplo: buscar un usuario por su correo

```php
// Define qué columnas leer y deja un parámetro para el correo que se buscará.
$sql = 'SELECT id, nombre, email, edad FROM usuarios WHERE email = :email';
// Prepara el SQL; :email es un marcador que recibirá el valor aparte.
$consulta = $pdo->prepare($sql);
// Envía el valor del correo y ejecuta la consulta preparada.
$consulta->execute(['email' => $emailBuscado]);
// Obtiene la primera fila coincidente; devuelve false si no hay resultados.
$usuario = $consulta->fetch();

// Comprueba si se encontró una fila antes de intentar leer sus columnas.
if ($usuario) {
    // Muestra el valor de la columna nombre.
    echo $usuario['nombre'];
} else {
    // Informa cuando la búsqueda no devuelve ningún usuario.
    echo 'No se encontró el usuario';
}
```

Para obtener varias filas, se puede usar `$consulta->fetchAll()` después de ejecutar la consulta. Devuelve todas las filas encontradas en un array.

## 3. Crear o insertar datos (INSERT)

### Sintaxis

```sql
INSERT INTO tabla (columna1, columna2) VALUES (:valor1, :valor2);
```

### Ejemplo: crear un usuario

```php
// Define la inserción y los marcadores de los datos que se guardarán.
$sql = 'INSERT INTO usuarios (nombre, email, edad)
        VALUES (:nombre, :email, :edad)';
// Prepara la sentencia para pasar los valores separados del SQL.
$consulta = $pdo->prepare($sql);
// Asocia cada marcador con su valor y ejecuta la inserción.
$consulta->execute([
    'nombre' => $nombre,
    'email' => $email,
    'edad' => $edad,
]);

// Muestra el ID generado automáticamente para la nueva fila (si la tabla lo genera).
echo 'Usuario creado con ID: ' . $pdo->lastInsertId();
```

## 4. Actualizar o modificar datos (UPDATE)

### Sintaxis

```sql
UPDATE tabla SET columna1 = :valor1 WHERE condicion;
```

### Ejemplo: cambiar el nombre y la edad de un usuario

```php
// Indica qué columnas actualizar y limita el cambio al usuario con el ID indicado.
$sql = 'UPDATE usuarios
        SET nombre = :nombre, edad = :edad
        WHERE id = :id';
// Prepara la consulta para que los valores se envíen como parámetros.
$consulta = $pdo->prepare($sql);
// Pasa los nuevos valores y el ID del usuario; luego ejecuta el UPDATE.
$consulta->execute([
    'nombre' => $nuevoNombre,
    'edad' => $nuevaEdad,
    'id' => $idUsuario,
]);

// Informa cuántas filas reporta PDO como afectadas por esta ejecución.
echo 'Filas modificadas: ' . $consulta->rowCount();
```

Incluye una condición `WHERE` para limitar qué filas se actualizan. Sin ella, se actualizarían todas las filas de la tabla.

## 5. Eliminar datos (DELETE)

### Sintaxis

```sql
DELETE FROM tabla WHERE condicion;
```

### Ejemplo: eliminar un usuario por su ID

```php
// Define qué fila eliminar; :id se sustituye por el ID proporcionado abajo.
$sql = 'DELETE FROM usuarios WHERE id = :id';
// Prepara la sentencia de borrado.
$consulta = $pdo->prepare($sql);
// Proporciona el ID y ejecuta la eliminación.
$consulta->execute(['id' => $idUsuario]);

// Informa cuántas filas reporta PDO como afectadas por esta ejecución.
echo 'Filas eliminadas: ' . $consulta->rowCount();
```

También aquí es importante usar `WHERE`: sin esa condición se eliminarían todas las filas de la tabla.

## Resumen

| Operación | SQL | Uso |
|---|---|---|
| Consultar | `SELECT` | Leer datos |
| Crear | `INSERT INTO` | Añadir filas |
| Modificar | `UPDATE` | Cambiar filas existentes |
| Eliminar | `DELETE FROM` | Borrar filas |

Usa `prepare()` y `execute()` con parámetros para los valores que vienen de formularios o del usuario. No pegues esos valores directamente dentro del texto SQL.
