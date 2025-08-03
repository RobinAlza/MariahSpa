<?php
session_start(); 

header('Content-Type: application/json');
require_once __DIR__ . '/../models/cliente.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigoIngresado = $_POST["codigo"];

    if (!isset($_SESSION["codigo_2fa"])) {
        echo json_encode(["success" => false, "message" => "No hay código en sesión."]);
        exit();
    }

    if (!isset($_SESSION["codigo_expira"])) {
        echo json_encode(["success" => false, "message" => "No hay tiempo de expiración en sesión."]);
        exit();
    }

    if (!isset($_SESSION["nuevo_usuario"])) {
        echo json_encode(["success" => false, "message" => "No hay datos del usuario en sesión."]);
        exit();
    }

    if (time() >= $_SESSION["codigo_expira"]) {
        echo json_encode(["success" => false, "message" => "El código expiró."]);
        exit();
    }

    if ($codigoIngresado != $_SESSION["codigo_2fa"]) {
        echo json_encode(["success" => false, "message" => "El código ingresado no coincide."]);
        exit();
    }

    // Si todo es correcto:
    $datos = $_SESSION["nuevo_usuario"];
    $cliente = new Cliente(
        null,
        $datos["nombre1"],
        $datos["nombre2"],
        $datos["apellido1"],
        $datos["apellido2"],
        $datos["direccion"],
        $datos["telefono"],
        $datos["correo"],
        $datos["password2"],
        $datos["fecha_nacimiento"]
    );
    $resultado = $cliente->RegistrarCliente();

    unset($_SESSION["codigo_2fa"], $_SESSION["codigo_expira"], $_SESSION["nuevo_usuario"]);

    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Usuario registrado correctamente" : "Error al registrar usuario."
    ]);
}
