<?php
require_once(__DIR__ . '/../models/factura.php');
require_once(__DIR__ . '/../models/detalleFactura.php');
require_once(__DIR__ . '/../models/cita.php');
header('Content-Type: application/json');
date_default_timezone_set('UTC');
// Obtener el cuerpo JSON del fetch
$input = json_decode(file_get_contents('php://input'), true);

// Verifica si se recibió correctamente
if (!$input) {
    echo json_encode([
        'success' => false,
        'message' => 'No se recibió información válida'
    ]);
    exit;
}

// Obtener último consecutivo
$ultimoConsecutivo = Factura::obtenerUltimoConsecutivo();
if ($ultimoConsecutivo == null || $ultimoConsecutivo == 0) {
    $numeroConsecutivo = 1;
} else {
    $numeroConsecutivo = $ultimoConsecutivo + 1;
}
//se obtiene el consecutivo
$insertUltimoConsecutivo = "FACT- " . $numeroConsecutivo;
// Obtener datos del input JSON
$citas = $input['citas'];             
$idCliente = $input['id_cliente'];    
$medioPago = $input['medio_pago'];    
$abono = $input['abono'];             
$total = $input['total'];    
$fecha = date("Y-m-d H:i:s");          

// insert para factura
$insertarFactura = new Factura( null, $insertUltimoConsecutivo, $total, $medioPago, $fecha);
$insertarFacturaOficial = $insertarFactura->guardar();
// insert detalle de factura
foreach ($citas as $citaId) {
    $detalleFactura = new DetalleFactura($citaId, $numeroConsecutivo);
    $resultado = $detalleFactura->guardar();    
    $cambioEstadoCita = new Cita($citaId);
    $resultadoCambioEstadoCita= $cambioEstadoCita->cambiarEstadoCitaRealizada();
}
echo json_encode([
        "success" => $insertarFacturaOficial,
        "message" => $insertarFacturaOficial ? "Factura creada correctamente." : "No se pudo crear la factura."
    ]);
// Por ahora, imprimimos los ID para verificar (solo para pruebas)
foreach ($citas as $citaId) {
    
}


