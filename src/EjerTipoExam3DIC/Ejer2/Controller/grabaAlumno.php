<?php
require_once '../Model/Alumno.php';

// Validación mínima
if (empty($_POST['nombre']) || empty($_POST['email'])) {
    header("Location: index.php?msg=vacio");
    exit;
}

// Se crea el objeto con los setters y se guarda con el modelo
$alumno = new Alumno();
$alumno->setNombre($_POST['nombre']);
$alumno->setEmail($_POST['email']);
$alumno->setCurso($_POST['curso']);
$alumno->setTurno($_POST['turno']);
$alumno->insert();

header("Location: index.php?msg=alta");