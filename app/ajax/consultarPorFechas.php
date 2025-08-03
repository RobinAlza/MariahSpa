<?php
require_once(__DIR__ . '/../models/factura.php');

$dia = $_POST['fecha'];
$fechaFin = $_POST['fechaFin'];
$salon = $_POST['salon'];

$factura = new Factura();
$ingresosDia = $factura->obtenerTotalPorFechas($dia ,$fechaFin ,$salon);



if (!empty($ingresosDia)):
    foreach ($ingresosDia as $ingreso):

        // Clase e icono según el origen
        $colorClase = match ($ingreso['origen']) {
            'abono' => 'border-primary text-primary',
            'factura' => 'border-primary text-primary',
            'todos' => 'border-success text-success',
            default => 'border-secondary text-secondary'
        };

        $icono = match ($ingreso['origen']) {
            'abono' => 'bi-cash-coin',
            'factura' => 'bi-receipt',
            'todos' => 'bi-graph-up',
            default => 'bi-question-circle'
        };
?>
        <div class="col-12 col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm <?= $colorClase ?> border-2">
                <div class="card-body">
                    <h6 class="card-title fw-bold">
                        <i class="bi <?= $icono ?> me-2"></i><?= htmlspecialchars($ingreso['medio_pago']) ?>
                    </h6>
                    <p class="mb-1 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Origen:
                        <span class="text-capitalize"><?= htmlspecialchars($ingreso['origen']) ?></span>
                    </p>
                    <p class="mb-0 fw-semibold">
                        <i class="bi bi-currency-dollar me-1"></i>Total recibido:
                        <span class="text-dark">$<?= number_format($ingreso['total_recibido'], 2) ?></span>
                    </p>
                </div>
            </div>
        </div>
<?php
    endforeach;
else:
?>
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle me-2"></i>No hay datos para mostrar.
        </div>
    </div>
<?php endif; ?>
