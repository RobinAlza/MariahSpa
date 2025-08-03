<?php
require_once(__DIR__ . '/../dao/cita.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $cita = new Cita($id);

    if ($cita->consultarPorId()) {
        echo json_encode([
            'id_usuario' => $cita->getIdUsuario(),
            'id_estado_cita' => $cita->getIdEstadoCita(),
            'start' => $cita->getFechaInicial(),
            'end' => $cita->getFechaFinal(),
            'id_salon' => $cita->getIdSalon(),
            'abono' => $cita->getAbono()
        ]);
    } else {
        echo json_encode(['error' => 'Cita no encontrada']);
    }
}
