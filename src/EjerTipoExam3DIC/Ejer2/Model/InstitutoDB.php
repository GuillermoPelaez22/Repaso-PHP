<?php
abstract class InstitutoDB {
    private static $server   = 'db';
    private static $db       = 'instituto';
    private static $user     = 'usuario';
    private static $password = '1234';

    public static function connectDB() {
        try {
            $conexion = new PDO(
                "mysql:host=" . self::$server . ";dbname=" . self::$db . ";charset=utf8mb4",
                self::$user,
                self::$password
            );
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("No se pudo conectar con la base de datos.");
        }
        return $conexion;
    }
}