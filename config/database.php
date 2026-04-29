<?php

class Database {

    private static $host = "localhost";
    private static $user = "root";
    private static $pass = "";
    private static $db = "devint";

    public static function conectar() {

        $conexion = new mysqli(
            self::$host,
            self::$user,
            self::$pass,
            self::$db
        );

        if ($conexion->connect_error) {
            die("❌ Error de conexión: " . $conexion->connect_error);
        }

        // Opcional pero PRO 🔥
        $conexion->set_charset("utf8mb4");

        return $conexion;
    }
}