<?php

require_once __DIR__ . '/../models/vale.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $descripcion = $_POST["descripcion"];
    $valor = $_POST["valor"];
    $usuarioSolicita = $_POST["userT"];
    $usuarioAutoriza = $_POST["userA"];
    $fecha = date("Y-m-d H:i:s");

    // CORRECTO: el orden debe coincidir con el constructor de Servicio
    $vale = new Vale(null, $valor, $fecha, $descripcion, $usuarioSolicita, $usuarioAutoriza);

    $resultado = $vale->guardar();
    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Vale agregado correctamente." : "No se pudo agregar el Vale."
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
