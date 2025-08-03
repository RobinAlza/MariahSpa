<?php

    require_once __DIR__ . '/../models/asignarServicio.php';
    
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //if (isset($_SESSION["id"], $_POST["nombres"], $_POST["apellidos"], $_POST["fecha"], $_POST["correo"], $_POST["password"], $_POST["carrera"])) {

        
        $idServicio = $_POST["servicioMostrar"];
        $idUsuario = $_POST["asignarUsuario"];
        
        $servicio = new AsignarServicio($idServicio, $idUsuario);
        $resultado = $servicio->guardar();

        echo json_encode([
            "success" => $resultado,
            "message" => $resultado ? "Se ha asignado el servicio correctamente." : "No se pudo asignar el servicio."
        ]);
    
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}

?>