<?php
require_once '../models/Cita.php';
require_once '../dao/citaDAO.php';
require_once '../models/Servicio.php';

if (
    isset($_POST['servicio_id'], $_POST['usuario_id'], $_POST['fecha'])
) {
    $servicioId = $_POST['servicio_id'];
    $usuarioId = $_POST['usuario_id'];
    $fecha = $_POST['fecha']; // formato: YYYY-MM-DD

    // Obtener duración del servicio
    $servicio = Servicio::buscarPorId($servicioId); // Este método debe existir
    $duracion = $servicio->getDuracion(); // en minutos

    // Obtener citas ocupadas
    $citas = CitaDAO::obtenerCitasPorUsuarioYFecha($usuarioId, $fecha);

    // Definir rango de trabajo (por ejemplo 08:00 a 18:00)
    $inicioDia = new DateTime($fecha . ' 08:00');
    $finDia = new DateTime($fecha . ' 18:00');

    $intervalo = 15; // minutos entre bloques a evaluar
    $disponibles = [];

    while ($inicioDia < $finDia) {
        $bloqueFin = clone $inicioDia;
        $bloqueFin->modify("+$duracion minutes");

        $disponible = true;

        foreach ($citas as $cita) {
            $citaInicio = new DateTime($cita['fecha_inicial']);
            $citaFin = new DateTime($cita['fecha_final']);

            if (
                ($inicioDia < $citaFin) && ($bloqueFin > $citaInicio)
            ) {
                $disponible = false;
                break;
            }
        }

        if ($disponible) {
            $disponibles[] = $inicioDia->format('H:i');
        }

        $inicioDia->modify("+$intervalo minutes");
    }

    echo json_encode($disponibles);
}
