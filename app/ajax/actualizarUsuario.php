<?php
// Evita errores que rompan el JSON
ini_set('display_errors', 0);
error_reporting(0);

require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/usuarioDAO.php');
require_once(__DIR__ . '/../models/usuario.php');
require_once(__DIR__ . '/../models/perfil.php');
require_once(__DIR__ . '/../models/estado.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idPersona'])) {
    $id = $_POST['idPersona'];
    $nombre1 = $_POST['editarNombre1'];
    $nombre2 = $_POST['editarNombre2'];
    $apellido1 = $_POST['editarApellido1'];
    $apellido2 = $_POST['editarApellido2'];
    $direccion = $_POST['editarDireccion'];
    $correo = $_POST['editarCorreo'];
    $clave = $_POST['editarClave'];
    $perfil = $_POST['editarPerfil'];
    $estado = $_POST['editarEstado'];

    $conexion = new Conexion();
    $conexion->abrirConexion();

    $usuarioDAO = new UsuarioDAO($id, $nombre1, $nombre2, $apellido1, $apellido2, $direccion, $correo, $clave, $perfil, $estado);
    $resultado = $conexion->ejecutarConsulta($usuarioDAO->actualizar());

    if ($resultado) {
        // Consultar perfil y estado para enviar texto descriptivo
        $perfilDAO = new Perfil($perfil);
        $estadoDAO = new Estado($estado);

        $perfilObj = $perfilDAO->consultarPorId();
        $estadoObj = $estadoDAO->consultarPorId();

        $nombreCompleto = trim("$nombre1 $nombre2 $apellido1 $apellido2");

        echo json_encode([
            "success" => true,
            "data" => [
                "id_persona" => $id,
                "nombre_completo" => $nombreCompleto,
                "direccion" => $direccion,
                "correo" => $correo,
                "perfil" => $perfilObj ? $perfilObj->getDescripcion() : '',
                "estado" => $estadoObj ? $estadoObj->getDescripcion() : ''
            ]
        ]);
        exit;
    } else {
        echo json_encode([
            "success" => false,
            "error" => "No se pudo actualizar el perfil."
        ]);
        exit;
    }
}
