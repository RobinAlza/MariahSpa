<?php
session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../models/cliente.php';
require_once __DIR__ . '/../models/usuario.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST['idPersona'];
    $nombres1 = $_POST["inputNombres1"];
    $nombres2 = $_POST["inputNombres2"];
    $apellido1 = $_POST["inputApellido1"];
    $apellido2 = $_POST["inputApellido2"];

    $email = $_POST["inputEmail"];
    $direccion = $_POST["inputDireccion"];
    $password = $_POST["inputPassword"];

    if (isset($_SESSION["perfil"]) && $_SESSION["perfil"] == 3) {
        $fecha = $_POST["inputFecha"];
        $telefono = $_POST["inputTelefono"];
        $cliente = new Cliente($id, $nombres1, $nombres2, $apellido1, $apellido2, $direccion, $telefono,  $email,  $password,  $fecha, null);
        $resultado = $cliente->actualizar();
    } else {
        $usuario = new Usuario($id, $nombres1, $nombres2, $apellido1, $apellido2, $direccion, $email,  $password);
        $resultado = $usuario->actualizarPerfil();
    }

    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Perfil actualizado correctamente." : "No se pudo actualizar el perfil."
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
