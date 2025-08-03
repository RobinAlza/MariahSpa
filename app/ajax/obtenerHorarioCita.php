<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '/../dao/citaDAO.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['otroID'])) {

    $idUsuario = intval($_POST['id']);           // Seguridad mínima
    $fecha = $_POST['otroID'];                   // Fecha tipo 'YYYY-MM-DD'

    $conexion = new Conexion();
    $conexion->abrirConexion();

    // Consulta con control básico
    $sql = "SELECT start, end FROM cita WHERE id_usuario = $idUsuario AND DATE(start) = '$fecha' AND id_estado_cita = 1";
    $resultado = $conexion->ejecutarConsulta($sql);

    $citas = [];
    while ($registro = $conexion->siguienteRegistro()) {
        $citas[] = [
            'start' => $registro[0],
            'end' => $registro[1]
        ];
    }

    echo json_encode($citas);
    $conexion->cerrarConexion();

} else {
    echo json_encode(['error' => 'Datos incompletos']);
}
?>
