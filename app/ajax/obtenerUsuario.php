<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/usuarioDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']))
{ 
    $id = $_POST['id'];
    
    $conexion = new Conexion();
    $conexion->abrirConexion();
    $usuarioDAO = new UsuarioDAO($id);
    $resultado = $conexion->ejecutarConsulta($usuarioDAO->consultarUsuarios($id));
    
    if ($registro = $conexion->siguienteRegistro())
    {
        
        echo json_encode([	
            'idPersona' => $registro[0],
            'nombre1' => $registro[1],
            'nombre2' => $registro[2],
            'apellido1' => $registro[3],
            'apellido2' => $registro[4],
            'direccion' => $registro[5],
            'correo' => $registro[6],
            'clave' => $registro[7],
            'perfil' => $registro[8],	
            'estado_usuario' => $registro[9]
        ]);
    } else {
        echo json_encode(['error' => 'Usuario no encontrado']);
    }

    $conexion->cerrarConexion();
}
?>
