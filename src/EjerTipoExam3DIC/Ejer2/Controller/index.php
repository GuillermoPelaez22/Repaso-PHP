<?php
require_once '../Model/Alumno.php';

// Mensajes permitidos (el texto que se muestra nunca viene directamente de la URL)
$mensajes = [
    "alta"  => "Alumno dado de alta correctamente.",
    "baja"  => "Alumno eliminado correctamente.",
    "vacio" => "Rellena el nombre y el email.",
    "error" => "No se pudo completar la operación."
];
$data['mensaje'] = $mensajes[$_GET['msg'] ?? ''] ?? '';

// Datos para la vista
$data['alumnos'] = Alumno::getAlumnos();

// Carga la vista
include '../View/index_view.php';