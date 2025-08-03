<?php

ob_start(); // Previene salidas antes del JSON
header('Content-Type: application/json');

require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/clienteDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    $conexion = new Conexion();
    $conexion->abrirConexion();
    $usuarioDAO = new ClienteDAO($id);
    $resultado = $conexion->ejecutarConsulta($usuarioDAO->consultarCliente($id));

    if ($registro = $conexion->siguienteRegistro()) {

        echo json_encode([
            'idPersona' => $registro[0],
            'nombre1' => $registro[1],
            'nombre2' => $registro[2],
            'apellido1' => $registro[3],
            'apellido2' => $registro[4],
            'direccion' => $registro[5],
            'telefono' => $registro[6],
            'correo' => $registro[7],
            'contrasena' => $registro[8],
            'fechaNacimiento' => $registro[9],
            'estado_usuario' => $registro[10]
        ]);
    } else {
        echo json_encode(['error' => 'Cliente no encontrado']);
    }

    $conexion->cerrarConexion();
}
ob_end_flush(); // Asegura que no queden salidas pendientes
