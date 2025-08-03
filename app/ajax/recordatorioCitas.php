<?php
require_once(__DIR__ . '/../models/cita.php');
require_once(__DIR__ . '/../config/mailConfig.php');

$citas = (new Cita())->consultarRecordatorioCita();

$clientes = [];

foreach ($citas as $cita) {
    $correo = $cita['correo'];
    $nombre = $cita['cliente'];
    $fecha = date('Y-m-d', strtotime($cita['start']));
    $hora = date('H:i', strtotime($cita['start']));
    $servicio = $cita['servicio'];

    if (!isset($clientes[$correo])) {
        $clientes[$correo] = [
            'nombre' => $nombre,
            'citas' => []
        ];
    }

    $clientes[$correo]['citas'][] = [
        'fecha' => $fecha,
        'hora' => $hora,
        'servicio' => $servicio
    ];
}

// Enviar 1 correo por cliente
foreach ($clientes as $correo => $infoCliente) {
    enviarRecordatorioCitasAgrupadas($correo, $infoCliente['nombre'], $infoCliente['citas']);
}
?>