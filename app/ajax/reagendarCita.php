<?php
require_once __DIR__ . '/../models/cita.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['idEditCita'], $_POST["id_salon"], $_POST["idEspecilista"], $_POST["fecha"], $_POST["hora"], $_POST["id_cliente"])) {

        $idCita = $_POST['idEditCita'];
        $salon = $_POST["id_salon"];
        $idEspecilista = $_POST["idEspecilista"];
        $idCliente = $_POST['id_cliente'];
        $fecha = $_POST["fecha"];
        $hora = $_POST["hora"];
        // Unimos con un espacio y agregamos ":00" para segundos
        $start = $fecha . ' ' . $hora . ':00'; // Resultado: "2025-07-03 08:00:00"

        $cita = new Cita($idCita, null, null, $idCliente, null,  $idEspecilista, null, $start, null, $salon);
        $resultado = $cita->reagendarCita();

        echo json_encode([
            "success" => $resultado,
            "message" => $resultado ? "Cita actualizado correctamente." : "No se pudo actualizar la Cita."
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Faltan datos en la solicitud o la sesión no está activa."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
