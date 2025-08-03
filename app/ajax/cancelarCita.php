<?php
require_once(__DIR__ . '/../models/cita.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $idCita = $_POST["cancelar_id_cita"];

    $cita = new Cita($idCita);
    $resultado = $cita->CancelarCita(); // Asegúrate de que esta función esté bien definida en tu modelo

    echo json_encode([
        "success" => $resultado,
        "message" => $resultado ? "Cita Cancelada correctamente." : "No se pudo Cancelar la cita."
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
