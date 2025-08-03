<?php
require_once __DIR__ . '/../models/factura.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);

$tipo = $data['tipo'] ?? '';
$cards = [];

//factura
$factura = new Factura();

switch ($tipo) {
  case 'dia_salon':
    $fecha = $data['fecha'];
    $salon = $data['salon'];

    $sql = "SELECT titulo, valor, icono, color_bg, color_texto 
            FROM resumen_financiero 
            WHERE fecha = ? AND salon = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $fecha, $salon);
    break;

  case 'mes':
    $mes = $data['mes']; // aquí podrías mapear a número de mes si lo necesitas
    $sql = "SELECT titulo, valor, icono, color_bg, color_texto 
            FROM resumen_financiero 
            WHERE MONTH(fecha) = MONTH(STR_TO_DATE(?, '%M'))";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $mes);
    break;

  case 'rango':
    $inicio = $data['inicio'];
    $fin = $data['fin'];
    $sql = "SELECT titulo, valor, icono, color_bg, color_texto 
            FROM resumen_financiero 
            WHERE fecha BETWEEN ? AND ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $inicio, $fin);
    break;

  case 'salon':
    $salon = $data['salon'];
    $sql = "SELECT titulo, valor, icono, color_bg, color_texto 
            FROM resumen_financiero 
            WHERE salon = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $salon);
    break;

  default:
    echo json_encode([]);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  $cards[] = [
    'titulo' => $row['titulo'],
    'valor' => $row['valor'],
    'icono' => $row['icono'],
    'colorBg' => $row['color_bg'],
    'colorTexto' => $row['color_texto']
  ];
}

echo json_encode($cards);
?>