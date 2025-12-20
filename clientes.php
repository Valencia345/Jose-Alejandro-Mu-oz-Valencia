<?php

header("Content-Type: application/json");
require_once("../config/conexion.php");

$conexion = Conexion::conectar();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {

    case 'GET':
        $res = $conexion->query("SELECT * FROM cliente");
        $data = [];
        while ($row = $res->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $sql = "INSERT INTO cliente (identificacion,nombres,apellidos,status)
                VALUES ('{$data['identificacion']}','{$data['nombres']}','{$data['apellidos']}',1)";
        $conexion->query($sql);
        echo json_encode(["mensaje"=>"Cliente creado"]);
        break;
}

