<?php
/* =====================================================
   APARTADO B: CONEXIÓN CON try / catch (como en el manual)
   ===================================================== */
function conectar() {
    try {
        $conexion = new PDO("mysql:host=db;dbname=instituto;charset=utf8", "usuario", "1234");
    } catch (PDOException $e) {
        echo "No se ha podido establecer conexión con el servidor de bases de datos.<br>";
        die("Error: " . $e->getMessage());
    }
    return $conexion;
}

/* =====================================================
   APARTADO A: CREAR LA TABLA Y LOS DATOS DE EJEMPLO
   ===================================================== */
function crearTabla() {
    $conexion = conectar();
    $conexion->exec("CREATE TABLE IF NOT EXISTS libros (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        titulo     VARCHAR(100) NOT NULL,
        autor      VARCHAR(60)  NOT NULL,
        anio       INT,
        ejemplares INT DEFAULT 1
    )");

    // Si la tabla está vacía, se insertan 6 libros de ejemplo
    $consulta = $conexion->query("SELECT id FROM libros");
    if ($consulta->rowCount() == 0) {
        $conexion->exec("INSERT INTO libros (titulo, autor, anio, ejemplares) VALUES
            ('Don Quijote de la Mancha', 'Miguel de Cervantes', 1605, 3),
            ('Cien años de soledad', 'Gabriel García Márquez', 1967, 2),
            ('La sombra del viento', 'Carlos Ruiz Zafón', 2001, 4),
            ('Rimas y leyendas', 'Gustavo Adolfo Bécquer', 1871, 1),
            ('Platero y yo', 'Juan Ramón Jiménez', 1914, 2),
            ('Fortunata y Jacinta', 'Benito Pérez Galdós', 1887, 1)");
    }
    $conexion = null;
}

/* =====================================================
   APARTADO C: LAS 4 FUNCIONES PRINCIPALES
   ===================================================== */

// ALTA
function altaLibro($titulo, $autor, $anio, $ejemplares) {
    $conexion = conectar();
    $titulo = $conexion->quote($titulo);   // pone las comillas y protege el texto
    $autor  = $conexion->quote($autor);
    $anio = (int)$anio;
    $ejemplares = (int)$ejemplares;

    $insercion = "INSERT INTO libros (titulo, autor, anio, ejemplares)
                  VALUES ($titulo, $autor, $anio, $ejemplares)";
    $filas = $conexion->exec($insercion);
    $conexion = null;
    return $filas;
}

// BAJA
function bajaLibro($id) {
    $conexion = conectar();
    $id = (int)$id;

    $delete = "DELETE FROM libros WHERE id = $id";
    $filas = $conexion->exec($delete);
    $conexion = null;
    return $filas;
}

// MODIFICACIÓN
function modificarLibro($id, $titulo, $autor, $anio, $ejemplares) {
    $conexion = conectar();
    $id = (int)$id;
    $titulo = $conexion->quote($titulo);
    $autor  = $conexion->quote($autor);
    $anio = (int)$anio;
    $ejemplares = (int)$ejemplares;

    $update = "UPDATE libros
               SET titulo = $titulo, autor = $autor, anio = $anio, ejemplares = $ejemplares
               WHERE id = $id";
    $filas = $conexion->exec($update);
    $conexion = null;
    return $filas;
}

// LISTADO con LIMIT
function listarLibros($limite) {
    $conexion = conectar();
    $limite = (int)$limite;

    $consulta = $conexion->query("SELECT id, titulo, autor, anio, ejemplares FROM libros LIMIT $limite");

    $libros = [];
    while ($libro = $consulta->fetchObject()) {
        $libros[] = $libro;
    }
    $conexion = null;
    return $libros;
}

/* =====================================================
   APARTADO D: RECOGIDA DE DATOS (POST y GET)
   ===================================================== */
crearTabla();
$mensaje = "";

// ---------- POST: alta y modificación ----------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion     = $_POST["accion"] ?? "";
    $id         = trim($_POST["id"] ?? "");
    $titulo     = trim($_POST["titulo"] ?? "");
    $autor      = trim($_POST["autor"] ?? "");
    $anio       = trim($_POST["anio"] ?? "");
    $ejemplares = trim($_POST["ejemplares"] ?? "");

    if ($titulo == "" || $autor == "") {
        $mensaje = "El título y el autor son obligatorios.";
    } elseif (!is_numeric($anio) || !is_numeric($ejemplares)) {
        $mensaje = "El año y los ejemplares deben ser numéricos.";
    } elseif ($accion == "alta") {
        altaLibro($titulo, $autor, $anio, $ejemplares);
        $mensaje = "Libro dado de alta correctamente.";
    } elseif ($accion == "modificar") {
        if (!is_numeric($id)) {
            $mensaje = "El id debe ser numérico.";
        } elseif (modificarLibro($id, $titulo, $autor, $anio, $ejemplares) > 0) {
            $mensaje = "Libro modificado correctamente.";
        } else {
            $mensaje = "No se modificó ningún libro (¿existe ese id?).";
        }
    }
}

// ---------- GET: baja ----------
if (isset($_GET["baja"])) {
    if (is_numeric($_GET["baja"]) && bajaLibro($_GET["baja"]) > 0) {
        $mensaje = "Libro eliminado correctamente.";
    } else {
        $mensaje = "No se pudo eliminar el libro (¿existe ese id?).";
    }
}

/* =====================================================
   APARTADO E: LIMIT
   ===================================================== */
// LIMIT 3     -> devuelve las 3 primeras filas.
// LIMIT 2, 3  -> se salta 2 filas y devuelve las 3 siguientes (filas 3, 4 y 5).
$limite = 5; // por defecto
if (isset($_GET["limite"]) && in_array($_GET["limite"], ["3", "5", "10"])) {
    $limite = (int)$_GET["limite"];
}
$libros = listarLibros($limite);
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Biblioteca</title>
  </head>
  <body>
    <h1>Base de datos <u>instituto</u></h1>
    <h2>Tabla <u>libros</u></h2>

    <?php if ($mensaje != "") { ?>
      <p><b><?= htmlspecialchars($mensaje) ?></b></p>
    <?php } ?>

    <h3>Alta de libro</h3>
    <form action="index.php" method="post">
      <input type="hidden" name="accion" value="alta">
      Título <input type="text" name="titulo"><br>
      Autor <input type="text" name="autor"><br>
      Año <input type="text" name="anio"><br>
      Ejemplares <input type="text" name="ejemplares" value="1"><br>
      <input type="submit" value="Añadir">
    </form>

    <h3>Modificar libro</h3>
    <form action="index.php" method="post">
      <input type="hidden" name="accion" value="modificar">
      Id <input type="text" name="id"><br>
      Título <input type="text" name="titulo"><br>
      Autor <input type="text" name="autor"><br>
      Año <input type="text" name="anio"><br>
      Ejemplares <input type="text" name="ejemplares"><br>
      <input type="submit" value="Modificar">
    </form>

    <h3>Listado (mostrando <?= $limite ?>)</h3>
    Mostrar:
    <a href="index.php?limite=3">3</a> |
    <a href="index.php?limite=5">5</a> |
    <a href="index.php?limite=10">10</a>
    <br><br>

    <table border="1">
      <tr>
        <td><b>Id</b></td>
        <td><b>Título</b></td>
        <td><b>Autor</b></td>
        <td><b>Año</b></td>
        <td><b>Ejemplares</b></td>
        <td><b>Acción</b></td>
      </tr>
      <?php foreach ($libros as $libro) { ?>
        <tr>
          <td><?= $libro->id ?></td>
          <td><?= htmlspecialchars($libro->titulo) ?></td>
          <td><?= htmlspecialchars($libro->autor) ?></td>
          <td><?= $libro->anio ?></td>
          <td><?= $libro->ejemplares ?></td>
          <td>
            <a href="index.php?baja=<?= $libro->id ?>"
               onclick="return confirm('¿Seguro que quieres borrar este libro?');">Eliminar</a>
          </td>
        </tr>
      <?php } ?>
    </table>
    <br>
    Número de libros mostrados: <?= count($libros) ?>
  </body>
</html>