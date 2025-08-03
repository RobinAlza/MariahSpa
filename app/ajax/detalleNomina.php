<?php
require_once(__DIR__ . '../../config/conexion.php');
require_once(__DIR__ . '../../models/cita.php');

// Validar que se recibieron los datos esperados
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_usuario'], $_POST['fecha_inicio'], $_POST['fecha_fin'])) {

    $idUsuario = intval($_POST['id_usuario']);
    $fechaInicio = trim($_POST['fecha_inicio']);
    $fechaFin = trim($_POST['fecha_fin']);

    // Crear instancia de Cita
    $cita = new Cita();
    $cita->setIdUsuario($idUsuario);
    $cita->setFechaInicial($fechaInicio);
    $cita->setFechaFinal($fechaFin);

    // Obtener los resultados como arreglo asociativo
    $resultado = $cita->filtrarDetalleCita(); // Este método debe ejecutar el query y retornar un array

    if (!empty($resultado) && is_array($resultado)) {
        foreach ($resultado as $item):
            $tipoServicio = htmlspecialchars($item['tipo_servicio'], ENT_QUOTES, 'UTF-8');
            $totalServicios = number_format((int)$item['total_servicios']);
?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 border-start border-5 border-primary">
                    <div class="card-body">
                        <h6 class="card-title fw-bold text-primary">
                            <i class="bi bi-droplet	"></i><?=" ". $tipoServicio ?>
                        </h6>
                        <p class="mb-0 fw-semibold">
                            <i class="bi bi-list-ol me-1"></i>Total de servicios:
                            <span class="text-dark"><?= $totalServicios ?></span>
                        </p>
                    </div>
                </div>
            </div>
<?php
        endforeach;
    } else {
?>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="bi bi-info-circle me-2"></i>No hay datos disponibles en el rango seleccionado.
            </div>
        </div>
<?php
    }
} else {
?>
    <div class="col-12">
        <div class="alert alert-danger text-center">
            <i class="bi bi-exclamation-triangle me-2"></i>Error: Datos incompletos o solicitud inválida.
        </div>
    </div>
<?php
}
?>
