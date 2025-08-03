<?php
session_start();
require_once(__DIR__ . '/../config/mailConfig.php');

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["nombre1"], $_POST["nombre2"], $_POST["apellido1"], $_POST["apellido2"], $_POST["correo"], $_POST["telefono"], $_POST["fecha_nacimiento"], $_POST["direccion"], $_POST["password2"])) {

        // Guardamos temporalmente los datos del usuario en sesión
        $_SESSION['nuevo_usuario'] = $_POST;

        // Generar código
        $codigo2FA = rand(100000, 999999);
        $_SESSION["codigo_2fa"] = $codigo2FA;
        $_SESSION["codigo_expira"] = time() + 300;

        if (enviarCodigo2FA($_POST["correo"], $codigo2FA)) {
            echo json_encode(["success" => true, "message" => "Código enviado correctamente."]);
        } else {
            echo json_encode(["success" => false, "message" => "No se pudo enviar el código."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Faltan datos en la solicitud o la sesión no está activa."]);
    }
}
