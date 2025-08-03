<?php
    require_once(__DIR__ . '../../config/conexion.php');
    require_once(__DIR__ . '/../models/cita.php');
    

    
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $cita = new Cita();
        $resultado = $conexion->ejecutarConsulta($cita->consultarCita());

        $servicios = [];

        while ($registro = $conexion->siguienteRegistro()) {
            $servicios[] = [
                'idUsuario' => $registro[0],
                'nombre' => $registro[1]
            ];
        }

        echo json_encode($servicios);
        $conexion->cerrarConexion();
    
?>