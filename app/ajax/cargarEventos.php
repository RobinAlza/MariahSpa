<?php
session_start();
$perfil = $_SESSION["perfil"];
$idCliente = $_SESSION["id"];

require_once(__DIR__ . '/../config/conexion.php');


$conexion = new Conexion();
$conexion->abrirConexion();
if ($perfil == 3) {
    $sql = "SELECT c.id_cita,c.title,CONCAT(cl.nombre_1,' ',cl.apellido_1) AS nombreCliente,CONCAT(u.nombre_1,' ',u.apellido_1) AS nombreUsuario, CONCAT(ts.tipo_servicio,' ',s.descripcion) AS servicioSolicitado,c.start,c.end,c.color,c.observacion,c.id_cliente FROM cita AS c JOIN cliente AS cl ON c.id_cliente = cl.id_cliente JOIN usuario AS u ON c.id_usuario = u.id_usuario JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio WHERE c.id_estado_cita = 1 AND  c.id_cliente = $idCliente";
} else if ($perfil == 1) {
    $sql = "SELECT c.id_cita,c.title,CONCAT(cl.nombre_1,' ',cl.apellido_1) AS nombreCliente,CONCAT(u.nombre_1,' ',u.apellido_1) AS nombreUsuario, CONCAT(ts.tipo_servicio,' ',s.descripcion) AS servicioSolicitado,c.start,c.end,c.color,c.observacion,c.id_cliente FROM cita AS c JOIN cliente AS cl ON c.id_cliente = cl.id_cliente JOIN usuario AS u ON c.id_usuario = u.id_usuario JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio WHERE c.id_estado_cita = 1";
} else {
    $sql = "SELECT c.id_cita,c.title,CONCAT(cl.nombre_1,' ',cl.apellido_1) AS nombreCliente,CONCAT(u.nombre_1,' ',u.apellido_1) AS nombreUsuario, CONCAT(ts.tipo_servicio,' ',s.descripcion) AS servicioSolicitado,c.start,c.end,c.color,c.observacion,c.id_cliente FROM cita AS c JOIN cliente AS cl ON c.id_cliente = cl.id_cliente JOIN usuario AS u ON c.id_usuario = u.id_usuario JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio WHERE c.id_estado_cita = 1 AND  c.id_usuario = $idCliente";
}

$sql = "SELECT 
  c.id_cita,
  c.title,
  CONCAT(cl.nombre_1,' ',cl.apellido_1) AS nombreCliente,
  CONCAT(u.nombre_1,' ',u.apellido_1) AS nombreUsuario,
  CONCAT(ts.tipo_servicio,' ',s.descripcion) AS servicioSolicitado,
  c.start,
  c.end,
  c.color,
  c.observacion,
  c.abono,
  mp.descripcion AS descripcion,
  c.fecha_agendamiento
FROM cita AS c
JOIN cliente AS cl ON c.id_cliente = cl.id_cliente
JOIN usuario AS u ON c.id_usuario = u.id_usuario
JOIN servicio AS s ON c.id_servicio = s.id_servicio
JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio
JOIN medio_pago AS mp ON c.id_medio_pago_abono = mp.id_medio_pago
WHERE 
  c.id_estado_cita = 1
  AND DATE(c.start) >= CURDATE()
";
$resultado = $conexion->ejecutarConsulta($sql);

$eventos = [];


while ($registro = $conexion->siguienteRegistro()) {

    $eventos[] = [
        'id'    => $registro[0],
        'title' => $registro[1],
        'nombreCliente' => $registro[2],
        'nombreUsuario' => $registro[3],
        'servicioSolicitado' => $registro[4],
        'start' => $registro[5],
        'end'   => $registro[6],
        'color' => $registro[7],
        'observacion' => $registro[8],
        'abono' => $registro[9],
        'descripcion' => $registro[10],
        'fecha_agendamiento' => $registro[11]
    ];
}

$conexion->cerrarConexion();

header('Content-Type: application/json');
echo json_encode($eventos);
