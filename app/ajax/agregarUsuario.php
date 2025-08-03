<?php

require_once __DIR__ . '/../models/usuario.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //if (isset($_SESSION["id"], $_POST["nombres"], $_POST["apellidos"], $_POST["fecha"], $_POST["correo"], $_POST["password"], $_POST["carrera"])) {

        
        $nombre1 = $_POST["agregarNombre1"];
        $nombre2 = $_POST["agregarNombre2"];
        $apellido1 = $_POST["agregarApellido1"];
        $apellido2 = $_POST["agregarApellido2"];
        $direccion = $_POST["agregarDireccion"];
        $correo = $_POST["agregarCorreo"];
        $clave = $_POST["agregarContrasena"];
        $perfil = $_POST["add_perfil"];

        $usuario = new Usuario(null,$nombre1 ,$nombre2, $apellido1,$apellido2,$direccion,$correo, $clave, $perfil,null);
        $resultado = $usuario->guardar();

        echo json_encode([
            "success" => $resultado,
            "message" => $resultado ? "Perfil actualizado correctamente." : "No se pudo actualizar el perfil."
        ]);
    
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
