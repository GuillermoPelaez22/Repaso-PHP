<?php
/* =========================================================
   APARTADO A + B: CONEXIÓN, CREACIÓN DE BD Y EXCEPCIONES
   ========================================================= */
try {
    // Abre la comunicación con MySQL || host = donde está || dbname = el nombre de la bbdd || y luego el usuario y la contraseña
    $pdo = new PDO("mysql:host=db;dbname=instituto;charset=utf8mb4", "usuario", "1234");
} catch (PDOException $e) {
    // Mensaje genérico: no se revelan usuario, contraseña ni detalles del servidor
    die("No se pudo conectar con la base de datos. Inténtalo más tarde");
}

/* =========================================================
   APARTADO C: FUNCIONES (consultas preparadas)
   ========================================================= */

// ALTA
function altaLibro($titulo, $autor, $anio, $ejemplares) {
    // Para que use la conexión $pdo de arriba
    global $pdo;
    try {
        $sentencia = $pdo->prepare("INSERT INTO libros (titulo, autor, anio, ejemplares)
                               VALUES (:titulo, :autor, :anio, :ejemplares)");
        return $sentencia   ->execute([
            ":titulo"     => $titulo,
            ":autor"      => $autor,
            ":anio"       => $anio,
            ":ejemplares" => $ejemplares
        ]);
    } catch (PDOException $e) {
        return false;
    }   
}

// BAJA
function bajaLibro($id) {
    global $pdo;
    try {
        $sentencia = $pdo->prepare("DELETE FROM libros WHERE id = :id");
        $sentencia->execute([":id" => $id]);
        return $sentencia->rowCount() > 0; // true solo si se borró alguna fila
    } catch (PDOException $e) {
        return false;
    }
}

// MODIFICACIÓN
function modificarLibro($id, $titulo, $autor, $anio, $ejemplares) {
    global $pdo;
    try {
        $sentencia = $pdo->prepare("UPDATE libros
                               SET titulo = :titulo, autor = :autor, anio = :anio, ejemplares = :ejemplares
                               WHERE id = :id");
        return $sentencia->execute([
            ":titulo"     => $titulo,
            ":autor"      => $autor,
            ":anio"       => $anio,
            ":ejemplares" => $ejemplares,
            ":id"         => $id
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

// LISTADO con LIMIT
function listarLibros($limite) {
    global $pdo;
    try {
        $sentencia = $pdo->prepare("SELECT * FROM libros ORDER BY id LIMIT :limite");
        // LIMIT exige un entero: si no se enlaza como INT, PDO lo pone entre comillas y falla
        $sentencia->bindValue(":limite", $limite, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/* =========================================================
   APARTADO D: RECOGIDA DE DATOS (POST y GET)
   ========================================================= */
$mensaje = "";

// ---------- POST: alta y modificación ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion     = $_POST["accion"] ?? "";
    $id         = trim($_POST["id"] ?? "");
    $titulo     = trim($_POST["titulo"] ?? "");
    $autor      = trim($_POST["autor"] ?? "");
    $anio       = trim($_POST["anio"] ?? "");
    $ejemplares = trim($_POST["ejemplares"] ?? "");

    // Validación en el servidor
    if ($titulo === "" || $autor === "") {
        $mensaje = "El título y el autor son obligatorios.";
    } elseif (!is_numeric($anio) || !is_numeric($ejemplares)) {
        $mensaje = "El año y los ejemplares deben ser numéricos.";
    } elseif ($accion === "alta") {
        $mensaje = altaLibro($titulo, $autor, (int)$anio, (int)$ejemplares)
            ? "Libro dado de alta correctamente."
            : "Error al dar de alta el libro.";
    } elseif ($accion === "modificar") {
        if (!is_numeric($id)) {
            $mensaje = "El id debe ser numérico.";
        } else {
            $mensaje = modificarLibro((int)$id, $titulo, $autor, (int)$anio, (int)$ejemplares)
                ? "Libro modificado correctamente."
                : "Error al modificar el libro.";
        }
    }
}

// ---------- GET: baja ----------
if (isset($_GET["baja"])) {
    if (is_numeric($_GET["baja"])) {
        $mensaje = bajaLibro((int)$_GET["baja"])
            ? "Libro eliminado correctamente."
            : "No se pudo eliminar el libro (¿existe ese id?).";
    } else {
        $mensaje = "Identificador no válido.";
    }
}

/* =========================================================
   APARTADO E: CLÁUSULA LIMIT
   ========================================================= */
// LIMIT 3     -> devuelve las 3 primeras filas.
// LIMIT 2, 3  -> se salta 2 filas (offset) y devuelve las 3 siguientes (filas 3, 4 y 5).
$limite = 5; // valor por defecto
if (isset($_GET["limite"]) && in_array((int)$_GET["limite"], [3, 5, 10])) {
    $limite = (int)$_GET["limite"];
}

$libros = listarLibros($limite);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca</title>
</head>
<body>
    <h1>Catálogo de la biblioteca</h1>

    <?php if ($mensaje !== ""): ?>
        <p><strong><?= htmlspecialchars($mensaje) ?></strong></p>
    <?php endif; ?>

    <h2>Alta de libro</h2>
    <form method="post" action="index.php">
        <input type="hidden" name="accion" value="alta">
        Título: <input type="text" name="titulo"><br>
        Autor: <input type="text" name="autor"><br>
        Año: <input type="text" name="anio"><br>
        Ejemplares: <input type="text" name="ejemplares" value="1"><br>
        <button type="submit">Añadir</button>
    </form>

    <h2>Modificar libro</h2>
    <form method="post" action="index.php">
        <input type="hidden" name="accion" value="modificar">
        Id: <input type="text" name="id"><br>
        Título: <input type="text" name="titulo"><br>
        Autor: <input type="text" name="autor"><br>
        Año: <input type="text" name="anio"><br>
        Ejemplares: <input type="text" name="ejemplares"><br>
        <button type="submit">Modificar</button>
    </form>

    <h2>Listado (mostrando <?= $limite ?>)</h2>
    <p>Mostrar:
        <a href="index.php?limite=3">3</a> |
        <a href="index.php?limite=5">5</a> |
        <a href="index.php?limite=10">10</a>
    </p>

    <table border="1" cellpadding="5">
        <tr><th>Id</th><th>Título</th><th>Autor</th><th>Año</th><th>Ejemplares</th><th>Acción</th></tr>
        <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?= $libro["id"] ?></td>
                <td><?= htmlspecialchars($libro["titulo"]) ?></td>
                <td><?= htmlspecialchars($libro["autor"]) ?></td>
                <td><?= $libro["anio"] ?></td>
                <td><?= $libro["ejemplares"] ?></td>
                <td><a href="index.php?baja=<?= $libro["id"] ?>">Eliminar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>