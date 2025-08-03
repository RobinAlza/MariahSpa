<?php
require_once __DIR__ . '/../models/cliente.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo $_POST['id_estado_usuario']; // Verifica lo que llega
    $nombre1 = $_POST["agregarNombre1"];
    $nombre2 = $_POST["agregarNombre2"];
    $apellido1 = $_POST["agregarApellido1"];
    $apellido2 = $_POST["agregarApellido2"];
    $direccion = $_POST["agregarDireccion"];
    $telefono = $_POST["agregarTelefono"];
    $correo = $_POST["agregarCorreo"];
    $clave = $_POST["agregarContrasena"]; // Ojo: el name en el input es 'contraseña'
    $fechaNacimiento = $_POST["agregarFechaNacimiento"];
    $idEstado = $_POST["id_estado_usuario"];

    $cliente = new Cliente(null, $nombre1, $nombre2, $apellido1, $apellido2, $direccion,$telefono, $correo, $clave, $fechaNacimiento, $idEstado);
    $resultado = $cliente->guardar(); // Asegúrate de que esta función esté bien definida en tu modelo

    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Cliente agregado correctamente." : "No se pudo agregar el cliente."
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
