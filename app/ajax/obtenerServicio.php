<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/servicioDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']))
{ 
    $id = $_POST['id'];
    
    $conexion = new Conexion();
    $conexion->abrirConexion();
    $servicioDAO = new servicioDAO();
    $resultado = $conexion->ejecutarConsulta($servicioDAO->consultarPorId($id));
    
    if ($registro = $conexion->siguienteRegistro())
    {
        
        echo json_encode([	
            'idServicio' => $registro[0],
            'descripcion' => $registro[1],
            'valor' => $registro[2],
            'tiempoServicio' => $registro[3],
            'tipoServicio' => $registro[4]
        ]); 
    } else {
        echo json_encode(['error' => 'Usuario no encontrado']);
    }

    $conexion->cerrarConexion();
}
?>
