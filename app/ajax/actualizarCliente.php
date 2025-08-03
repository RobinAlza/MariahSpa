<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/clienteDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idPersona'])) {

    $id = $_POST['idPersona'];
    $nombre1 = $_POST['nombre1'];
    $nombre2 = $_POST['nombre2'];
    $apellido1 = $_POST['apellido1'];
    $apellido2 = $_POST['apellido2'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $fechaNacimiento  = $_POST['fechaNacimiento'];
    $estado = $_POST['id_estado_editar'];
    $clave = $_POST['contrasena'];



    $conexion = new Conexion();
    $conexion->abrirConexion();
    $clienteDAO = new ClienteDAO($id, $nombre1, $nombre2, $apellido1, $apellido2, $direccion, $telefono, $correo, $clave, $fechaNacimiento, $estado);
    $resultado = $conexion->ejecutarConsulta($clienteDAO->actualizar());

    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Perfil actualizado correctamente." : "No se pudo actualizar el perfil."
    ]);
}
