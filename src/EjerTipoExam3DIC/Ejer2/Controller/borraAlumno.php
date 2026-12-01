<?php
require_once '../Model/Alumno.php';

// Busca el alumno con el modelo; si existe, lo borra
$alumno = Alumno::getAlumnoById((int)($_GET['id'] ?? 0));

if ($alumno) {
    $alumno->delete();
    header("Location: index.php?msg=baja");
} else {
    header("Location: index.php?msg=error");
}