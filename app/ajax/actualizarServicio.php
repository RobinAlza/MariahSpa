<?php
    require_once(__DIR__ . '../../config/conexion.php');
    require_once(__DIR__ . '/../dao/servicioDAO.php');

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idServicio']))
    { 
        $id = $_POST['idServicio'];
        $editarValor = $_POST['editarValor'];
        $editarDescripcion= $_POST['editarDescripcion'];
        $editarTiempoServicio = $_POST['editarTiempoServicio'];
        $editarTipoServicio = $_POST['editarTipoServicio'];

        $conexion = new Conexion();
        $conexion->abrirConexion();
        $servicioDAO = new servicioDAO($id,$editarDescripcion, $editarValor, $editarTiempoServicio, $editarTipoServicio);
        $resultado = $conexion->ejecutarConsulta($servicioDAO->actualizar());

        echo json_encode([
            "success" => $resultado,
            "message" => $resultado ? "Perfil actualizado correctamente." : "No se pudo actualizar el perfil."
        ]);


    }


?>