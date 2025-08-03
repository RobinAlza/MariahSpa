<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/servicioDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];  // este es el ID del tipo de servicio

    $conexion = new Conexion();
    $conexion->abrirConexion();
    $servicioDAO = new servicioDAO();
    $resultado = $conexion->ejecutarConsulta($servicioDAO->consultarPorTipo($id));

    $servicios = [];

    while ($registro = $conexion->siguienteRegistro()) {
        $servicios[] = [
            'idServicio' => $registro[0],
            'descripcion' => $registro[1]
        ];
    }

    echo json_encode($servicios);
    $conexion->cerrarConexion();
}