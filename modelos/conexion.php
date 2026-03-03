<?php

class Conexion
{
    const HOST = "localhost";
    const DBNAME = "gym";
    const USER = "root";
    const PASSWORD = "basedatos";

    public static function conectar() {
        try {
            $link = new PDO("mysql:host=" . self::HOST . ";dbname=" . self::DBNAME, self::USER, self::PASSWORD);
            $link->exec("set names utf8");  
            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $link;
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            return null;  
        }
    }
}

?>
