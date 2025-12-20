<?php

class Conexion {
    public static function conectar() {
        $conexion = new mysqli("localhost","root","","cliente");
        if ($conexion->connect_error) {
            die("Error de conexión");
        }
        return $conexion;
    }
}

