<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos</title>
</head>
<body>
    <h1>Alumnos del instituto</h1>

    <?php if ($data['mensaje'] != ""): ?>
        <p><strong><?= htmlspecialchars($data['mensaje']) ?></strong></p>
    <?php endif; ?>

    <h2>Nuevo alumno</h2>
    <form action="../Controller/grabaAlumno.php" method="POST">
        Nombre: <input type="text" name="nombre"><br>
        Email: <input type="email" name="email"><br>
        Curso:
        <select name="curso">
            <option value="1º DAW">1º DAW</option>
            <option value="2º DAW">2º DAW</option>
        </select><br>
        Turno:
        <input type="radio" name="turno" value="mañana" checked> Mañana
        <input type="radio" name="turno" value="tarde"> Tarde<br>
        <input type="submit" value="Añadir">
    </form>

    <h2>Listado</h2>
    <table border="1" cellpadding="5">
        <tr><th>Id</th><th>Nombre</th><th>Email</th><th>Curso</th><th>Turno</th><th>Acción</th></tr>
        <?php foreach ($data['alumnos'] as $alumno): ?>
            <tr>
                <td><?= $alumno->getId() ?></td>
                <td><?= htmlspecialchars($alumno->getNombre()) ?></td>
                <td><?= htmlspecialchars($alumno->getEmail()) ?></td>
                <td><?= htmlspecialchars($alumno->getCurso()) ?></td>
                <td><?= htmlspecialchars($alumno->getTurno()) ?></td>
                <td><a href="../Controller/borraAlumno.php?id=<?= $alumno->getId() ?>">Borrar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>