<?php
// Evita mostrar errores en el navegador, pero los guarda en el log
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once '../models/factura.php';

// Establecer encabezado JSON
header('Content-Type: application/json');

// Obtener datos del POST
$fecha = $_POST['fecha'] ?? '';
$fechaFin = $_POST['fechaFin'] ?? '';
$id_salon = $_POST['salon'] ?? '';

// Verifica si todos los datos están presentes
if (empty($fecha) || empty($fechaFin) || empty($id_salon)) {
    echo json_encode(['error' => 'Parámetros incompletos']);
    exit;
}

// Ejecutar consulta
$factura = new Factura();
$resultado = $factura->consultarNominaPorSalonYFecha($fecha, $fechaFin, $id_salon);

// Formatear resultado
$respuesta = [];
foreach ($resultado as $fila) {
    $respuesta[] = [
        'id_usuario' => $fila['id_usuario'],
        'especialista' => $fila['especialista'],
        'servicios_realizados' => $fila['servicios_realizados'],
        'total_nomina' => $fila['total_nomina'],
    ];
}

// Devolver como JSON
echo json_encode($respuesta);
