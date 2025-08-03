<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/servicioPermisoDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['otroID'])) {
    $id = $_POST['id'];  // este es el ID del tipo de servicio
    $idSalon = $_POST['otroID'];
    $conexion = new Conexion();
    $conexion->abrirConexion();
    $servicioDAO = new servicioPermisoDAO();
    $resultado = $conexion->ejecutarConsulta($servicioDAO->consultarPorIdPorServicio($id, $idSalon));

    $servicios = [];

    while ($registro = $conexion->siguienteRegistro()) {
        $servicios[] = [
            'idUsuario' => $registro[0],
            'nombre' => $registro[1]
        ];
    }

    echo json_encode($servicios);
    $conexion->cerrarConexion();
}