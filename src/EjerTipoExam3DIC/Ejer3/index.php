<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de la API de productos</title>
</head>
<body>
    <h1>Consulta de la API de productos</h1>

    <form action="peticion.php" method="post">
        <h2>Listar todos los productos (GET)</h2>
        <input type="submit" name="listar" value="Listar">
    </form><hr>

    <form action="peticion.php" method="post">
        <h2>Filtrar por categoría (GET)</h2>
        Categoría <input type="text" name="categoria" required>
        <input type="submit" name="filtraCategoria" value="Filtrar">
    </form><hr>

    <form action="peticion.php" method="post">
        <h2>Filtrar por proveedor (GET)</h2>
        Proveedor <input type="text" name="proveedor" required>
        <input type="submit" name="filtraProveedor" value="Filtrar">
    </form><hr>

    <form action="peticion.php" method="post">
        <h2>Dar de alta un producto (POST)</h2>
        Nombre <input type="text" name="nombre" required>
        Precio <input type="number" step="0.01" name="precio" required>
        Stock <input type="number" name="stock" required><br>
        Categoría <input type="text" name="categoria" required>
        Proveedor <input type="text" name="proveedor" required><br><br>
        <input type="submit" name="insertar" value="Insertar">
    </form><hr>

    <form action="peticion.php" method="post">
        <h2>Actualizar un producto (PUT)</h2>
        Id <input type="number" name="id" required><br>
        (rellena solo lo que quieras cambiar)<br>
        Nombre <input type="text" name="nombre">
        Precio <input type="number" step="0.01" name="precio">
        Stock <input type="number" name="stock"><br>
        Categoría <input type="text" name="categoria">
        Proveedor <input type="text" name="proveedor"><br><br>
        <input type="submit" name="actualizar" value="Actualizar">
    </form><hr>

    <form action="peticion.php" method="post">
        <h2>Borrar un producto (DELETE)</h2>
        Id <input type="number" name="id" required>
        <input type="submit" name="borrar" value="Borrar">
    </form>
</body>
</html>