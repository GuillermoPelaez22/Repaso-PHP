<?php
require_once 'InstitutoDB.php';

class Alumno {
    private $id;
    private $nombre;
    private $email;
    private $curso;
    private $turno;

    function __construct($id = 0, $nombre = "", $email = "", $curso = "", $turno = "") {
        $this->id     = $id;
        $this->nombre = $nombre;
        $this->email  = $email;
        $this->curso  = $curso;
        $this->turno  = $turno;
    }

    // ---------- Getters ----------
    public function getId()     { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getEmail()  { return $this->email; }
    public function getCurso()  { return $this->curso; }
    public function getTurno()  { return $this->turno; }

    // ---------- Setters ----------
    public function setId($id)         { $this->id = $id; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setEmail($email)   { $this->email = $email; }
    public function setCurso($curso)   { $this->curso = $curso; }
    public function setTurno($turno)   { $this->turno = $turno; }

    // ---------- Métodos de instancia ----------
    public function insert() {
        $conexion = InstitutoDB::connectDB();
        $stmt = $conexion->prepare("INSERT INTO alumnos (nombre, email, curso, turno) VALUES (?, ?, ?, ?)");
        $stmt->execute([$this->nombre, $this->email, $this->curso, $this->turno]);
        $conexion = null;
    }

    public function update() {
        $conexion = InstitutoDB::connectDB();
        $stmt = $conexion->prepare("UPDATE alumnos SET nombre = ?, email = ?, curso = ?, turno = ? WHERE id = ?");
        $stmt->execute([$this->nombre, $this->email, $this->curso, $this->turno, $this->id]);
        $conexion = null;
    }

    public function delete() {
        $conexion = InstitutoDB::connectDB();
        $stmt = $conexion->prepare("DELETE FROM alumnos WHERE id = ?");
        $stmt->execute([$this->id]);
        $conexion = null;
    }

    // ---------- Métodos de clase ----------
    // Devuelve un array con un objeto Alumno por cada fila de la tabla
    public static function getAlumnos() {
        $conexion = InstitutoDB::connectDB();
        $consulta = $conexion->query("SELECT * FROM alumnos");

        $alumnos = [];
        while ($r = $consulta->fetchObject()) {
            $alumnos[] = new Alumno($r->id, $r->nombre, $r->email, $r->curso, $r->turno);
        }
        $conexion = null;
        return $alumnos;
    }

    // Devuelve el objeto Alumno con ese id, o false si no existe
    public static function getAlumnoById($id) {
        $conexion = InstitutoDB::connectDB();
        $stmt = $conexion->prepare("SELECT * FROM alumnos WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $r = $stmt->fetchObject();
            $alumno = new Alumno($r->id, $r->nombre, $r->email, $r->curso, $r->turno);
            $conexion = null;
            return $alumno;
        }
        $conexion = null;
        return false;
    }
}