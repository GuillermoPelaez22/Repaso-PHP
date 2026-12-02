<?php
// Dentro del contenedor, Apache escucha en el puerto 80 (el 8080 es solo para tu navegador)
$url = "http://localhost/Ejercicio3/consultaProductos.php";

// ---------- Se mira qué botón se ha pulsado (datos recogidos con $_REQUEST) ----------
if (isset($_REQUEST['listar'])) {
    mostrarDatos($url, "");

} elseif (isset($_REQUEST['filtraCategoria'])) {
    mostrarDatos($url, "?categoria=" . urlencode($_REQUEST['categoria']));

} elseif (isset($_REQUEST['filtraProveedor'])) {
    mostrarDatos($url, "?proveedor=" . urlencode($_REQUEST['proveedor']));

} elseif (isset($_REQUEST['insertar'])) {
    $datos = [
        "nombre"    => $_REQUEST['nombre'],
        "precio"    => $_REQUEST['precio'],
        "stock"     => $_REQUEST['stock'],
        "categoria" => $_REQUEST['categoria'],
        "proveedor" => $_REQUEST['proveedor']
    ];
    pideServicio($url, $datos, "POST");

} elseif (isset($_REQUEST['actualizar'])) {
    $datos = [
        "id"        => $_REQUEST['id'],
        "nombre"    => $_REQUEST['nombre'],
        "precio"    => $_REQUEST['precio'],
        "stock"     => $_REQUEST['stock'],
        "categoria" => $_REQUEST['categoria'],
        "proveedor" => $_REQUEST['proveedor']
    ];
    // Se quitan los campos vacíos: así lo que no se ha rellenado no se modifica
    $datos = array_filter($datos, fn($valor) => $valor !== "");
    pideServicio($url, $datos, "PUT");

} elseif (isset($_REQUEST['borrar'])) {
    $datos = ["id" => $_REQUEST['id']];
    pideServicio($url, $datos, "DELETE");
}

// ---------- Funciones ----------
function mostrarEstado($codEstado, $mensaje) {
    echo "STATUS: " . $codEstado;
    echo "<br>" . $mensaje;
}

// Petición GET: pide los productos y los muestra en una tabla
function mostrarDatos($url, $parametros) {
    $data = @file_get_contents($url . $parametros);
    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje   = substr($http_response_header[0], 13);

    if ($codEstado == 200) {
        $respuesta = json_decode($data);
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Id</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Proveedor</th></tr>";
        foreach ($respuesta as $producto) {
            echo "<tr><td>" . $producto->id . "</td>";
            echo "<td>" . htmlspecialchars($producto->nombre) . "</td>";
            echo "<td>" . $producto->precio . "</td>";
            echo "<td>" . $producto->stock . "</td>";
            echo "<td>" . htmlspecialchars($producto->categoria) . "</td>";
            echo "<td>" . htmlspecialchars($producto->proveedor) . "</td></tr>";
        }
        echo "</table>";
    } else {
        mostrarEstado($codEstado, $mensaje);
    }
    echo "<a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";
}

// Peticiones POST, PUT y DELETE: envían los datos y muestran el estado
function pideServicio($url, $datos, $metodo) {
    $opciones = [
        "http" => [
            "header"  => "Content-type: application/x-www-form-urlencoded\r\n",
            "method"  => $metodo,
            "content" => http_build_query($datos)
        ]
    ];
    $contexto = stream_context_create($opciones);
    @file_get_contents($url, false, $contexto);

    $codEstado = substr($http_response_header[0], 9, 3);
    $mensaje   = substr($http_response_header[0], 13);
    mostrarEstado($codEstado, $mensaje);
    echo "<br><a href='index.php'><h3>VOLVER A LA PÁGINA DE CONSULTAS</h3></a>";
}