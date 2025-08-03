<?php

require_once __DIR__ . '/../models/servicio.php';

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $descripcion = $_POST["descripcion"];
$valor = $_POST["valor"];
$tiempoServicioId = $_POST["tiempoServicio"];
$tipoServicioId = $_POST["tipoServicio"];

// CORRECTO: el orden debe coincidir con el constructor de Servicio
$servicio = new Servicio(null, $descripcion, $valor, $tiempoServicioId, $tipoServicioId);

    $resultado = $servicio->guardar();
    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Servicio agregado correctamente." : "No se pudo agregar el servicio."
    ]);
}

?>