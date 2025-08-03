<?php

require_once(__DIR__ . '/../models/factura.php');
require_once(__DIR__ . '/../models/cita.php');
if (!isset($_SESSION['id']) || !isset($_SESSION['autenticado'])) {
    header("Location: ?pid=" . base64_encode("views/login/login.php"));
    exit();
}


if (isset($_SESSION["perfil"])) {
    $perfil = $_SESSION["perfil"];

    if ($perfil == 1) {
        require_once(__DIR__ . '/../models/factura.php');
        require_once(__DIR__ . '/../models/cita.php');

        $factura = new Factura();
        $cita = new Cita();

        $citasRealizadas = $cita->consultarCitaRealizadaEnElMes();
        $citasPendientes = $cita->consultarCitaPendiente();

        $datos = $cita->obtenerProfesionalMasSolicitadaMes();
        $nombres = [];
        $cantidades = [];
        foreach ($datos as $servicio) {
            $nombres[] = $servicio['nombre_completo'];
            $cantidades[] = $servicio['cantidad_citas'];
        }

        $datos1 = $cita->obtenerSalonMasSolicitadoMes();
        $salones = [];
        $cantidadesSalon = [];
        foreach ($datos1 as $servicio) {
            $salones[] = $servicio['salon'];
            $cantidadesSalon[] = $servicio['cantidad'];
        }

?>

        <div class="container mt-4">
            <h3 class="text-center">PÁGINA DE INICIO</h3>
            <hr style="border: 2px solid #80EF80;">

            <!-- Tarjetas -->
            <div class="row g-4 my-5">

                <!-- Ingresos del mes -->
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card bg-success text-white shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-coins fa-2x me-3"></i>
                            <h5 class="mb-0">Ingresos del mes</h5>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-transparent border-top-0">
                            <p class="card-text display-6 fw-bold mb-0">
                                $
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Citas del mes -->
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card bg-info text-white shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-calendar-check fa-2x me-3"></i>
                            <h5 class="mb-0">Citas realizadas</h5>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-transparent border-top-0">
                            <p class="card-text display-6 fw-bold mb-0">
                                <?= $citasRealizadas ?>
                            </p>
                        </div>
                    </div>
                </div>
                <!-- citas pendientes -->
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card bg-white text-black shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-calendar-times me-2 fs-3" aria-hidden="true"></i>
                            <h5 class="mb-0">Citas pendientes</h5>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-transparent border-top-0">
                            <p class="card-text display-6 fw-bold mb-0">
                                <?= $citasPendientes ?>
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Usuarios -->
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card bg-primary text-white shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-user-circle fa-2x me-3"></i>
                            <h5 class="mb-0">Usuarios</h5>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center bg-transparent border-top-0">
                            <a class="text-white stretched-link small" href="?pid=<?= base64_encode('views/usuarios/usuarios.php') ?>">Ver detalles</a>
                            <i class="fas fa-angle-right"></i>

                        </div>
                    </div>
                </div>



                <!-- Inventario -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-secondary shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-boxes-stacked fa-2x me-3"></i>
                            <h5 class="mb-0">Inventario</h5>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                            <a href="?pid=<?= base64_encode('views/inventario/inventario.php') ?>" class="text-white small stretched-link">Ver detalles</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>



                <!-- Reportes -->
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card text-white bg-warning shadow rounded-4 h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-chart-line fa-2x me-3"></i>
                            <h5 class="mb-0">Reportes</h5>
                        </div>
                        <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                            <a href="?pid=<?= base64_encode('views/reportes/reportes.php') ?>" class="text-white small stretched-link">Ver detalles</a>
                            <i class="fas fa-angle-right"></i>
                        </div>
                    </div>
                </div>


                <!-- Gráficos -->
                <div class="row mt-5">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow rounded-4 h-100">
                            <div class="card-header bg-light fw-bold">
                                <i class="fas fa-chart-pie me-2"></i>Top Especialistas Más Solicitados
                            </div>
                            <div class="card-body">
                                <canvas id="graficaEstilistaMasSolicitada" width="100%" height="50"></canvas>
                            </div>
                            <div class="card-footer text-muted small">Actualizado ayer a las 11:59 PM</div>
                        </div>
                    </div>

                    <div class="col-xl-6 mb-4">
                        <div class="card shadow rounded-4">
                            <div class="card-header bg-light">
                                <i class="fas fa-chart-pie me-1"></i> Ventas del mes
                            </div>
                            <div class="card-body">
                                <canvas id="myPieChart" width="100%" height="50"></canvas>
                            </div>
                            <div class="card-footer small text-muted">Actualizado ayer a las 11:59 PM</div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow rounded-4 h-100">
                            <div class="card-header bg-light fw-bold">
                                <i class="fas fa-chart-pie me-2"></i>Top Salones Más Solicitados
                            </div>
                            <div class="card-body">
                                <canvas id="graficaSalonMasSolicitado" width="100%" height="50"></canvas>
                            </div>
                            <div class="card-footer text-muted small">Actualizado ayer a las 11:59 PM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.nombresServicios = <?= json_encode($nombres) ?>;
            window.cantidadesServicios = <?= json_encode($cantidades) ?>;
            window.nombresSalones = <?= json_encode($salones) ?>;
            window.cantidadesSalones = <?= json_encode($cantidadesSalon) ?>;
        </script>
        <script src="js/home.js"></script>

    <?php

    } else if (isset($_SESSION["perfil"]) && $_SESSION["perfil"] == 2) {
        $cita = new Cita(null, null, null, null, null, $_SESSION['id']);
        $citasRealizadas = $cita->contarCitaFinalizadasPorUsuario();
        $citasPendientes = $cita->contarCitaPendientePorUsuario();

        $citasRealizadasDia = $cita->contarCitaFinalizadasPorUsuarioDia();
        $citasPendientesDia  = $cita->contarCitaPendientePorUsuarioDia();

    ?>
        <div class="container my-5">

            <h3 class="text-center mb-4">INFORMACIÓN GENERAL</h3>
            <hr class="mb-5" style="border: 2px solid #80EF80;">

            <div class="row g-4 justify-content-center">

                <!-- Mi Perfil -->
                <div class="col-xl-4 col-md-6">
                    <div class="card card-glass bg-gradient-blue text-white card-hover h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-user-circle fa-4x me-4"></i>
                            <div>
                                <h4 class="fw-semibold fs-4 mb-1">Mi Perfil</h4>
                                <a class="text-white stretched-link fs-6" href="?pid=<?= base64_encode('views/perfil/editPerfil.php') ?>">Ver Perfil</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendario -->
                <div class="col-xl-4 col-md-6">
                    <div class="card card-glass bg-gradient-red text-white card-hover h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-plus fa-4x me-4"></i>
                            <div>
                                <h4 class="fw-semibold fs-4 mb-1">Calendario</h4>
                                <a class="text-white stretched-link fs-6" href="?pid=<?= base64_encode('views/agenda/agenda.php') ?>">Ver Calendario</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Citas Asistidas -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-info text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-check fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Citas Realizadas en el Dia</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasRealizadasDia ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Próximas Citas del mes -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-violeta text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-days fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Próximas Citas del Dia</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasPendientesDia ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Citas Asistidas del mes -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-verde text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-check-circle fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Citas Realizadas</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasRealizadas ?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Próximas Citas -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-lila text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-bell fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Próximas Citas</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasPendientes ?></p>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>


    <?php
    } else if (isset($_SESSION["perfil"]) && $_SESSION["perfil"] == 3) {

        $cita = new Cita(null, null, null, $_SESSION['id']);
        $citasRealizadas = $cita->contarCitaFinalizadasPorCliente();
        $citasPendientes = $cita->contarCitaPendientePorCliente();

        $citasRealizadasMes = $cita->contarCitaFinalizadasPorClienteMes();
        $citasPendientesMes = $cita->contarCitaPendientePorClienteMes();

    ?>
        <div class="container my-5">

            <h3 class="text-center mb-4">INFORMACIÓN GENERAL</h3>
            <hr class="mb-5" style="border: 2px solid #80EF80;">

            <div class="row g-4 justify-content-center">

                <!-- Mi Perfil -->
                <div class="col-xl-4 col-md-6">
                    <div class="card card-glass bg-gradient-blue text-white card-hover h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-user-circle fa-4x me-4"></i>
                            <div>
                                <h4 class="fw-semibold fs-4 mb-1">Mi Perfil</h4>
                                <a class="text-white stretched-link fs-6" href="?pid=<?= base64_encode('views/perfil/editPerfil.php') ?>">Ver Perfil</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendario -->
                <div class="col-xl-4 col-md-6">
                    <div class="card card-glass bg-gradient-red text-white card-hover h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fa-solid fa-users-line fa-4x me-4"></i>
                            <div>
                                <h4 class="fw-semibold fs-4 mb-1">Calendario</h4>
                                <a class="text-white stretched-link fs-6" href="?pid=<?= base64_encode('views/agenda/agenda.php') ?>">Ver Calendario</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Agendar cita -->
                <div class="col-xl-4 col-md-6">
                    <div class="card card-glass bg-gradient-green text-white card-hover h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-plus fa-4x me-4"></i>
                            <div>
                                <h4 class="fw-semibold fs-4 mb-1">Agendar Cita</h4>
                                <a class="text-white stretched-link fs-6" href="?pid=<?= base64_encode('views/agenda/agenda.php') ?>">Ver Citas</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Citas Asistidas -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-info text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-check fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Citas Asistidas en el Mes </h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasRealizadasMes ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Próximas Citas del mes -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-violeta text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-calendar-days fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Próximas Citas del Mes</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasPendientesMes ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Citas Asistidas del mes -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-verde text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-check-circle fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Citas Asistidas</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasRealizadas ?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Próximas Citas -->
                <div class="col-lg-3 col-md-6">
                    <div class="card bg-lila text-white shadow rounded-4 h-100 card-hover">
                        <div class="card-body d-flex align-items-center p-4">
                            <i class="fas fa-bell fa-3x me-4"></i>
                            <div>
                                <h5 class="fw-semibold fs-5">Próximas Citas</h5>
                                <p class="display-5 fw-bold mb-0"><?= $citasPendientes ?></p>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>

<?php
    }
}
?>

<style>
    .bg-info {
        background: linear-gradient(135deg, #43cea2, #185a9d) !important;
        color: white !important;
    }

    .bg-violeta {
        background: linear-gradient(135deg, #ff758c, #ff7eb3) !important;
        color: white !important;
    }

    .bg-verde {
        background: linear-gradient(135deg, #f7971e, #ffd200) !important;
        color: white !important;
    }

    .bg-lila {
        background: linear-gradient(135deg, #36d1dc, #5b86e5) !important;
        color: white !important;
    }


    .rounded-4 {
        border-radius: 1.5rem !important;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }

    .card-hover {
        transition: all 0.3s ease;
        border-radius: 1rem;
        cursor: pointer;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.25);
    }

    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
    }

    .bg-gradient-red {
        background: linear-gradient(135deg, #c31432, #240b36);
    }

    .bg-gradient-green {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .card-glass {
        backdrop-filter: blur(8px);
        border: none;
    }

    .bg-light-home {
        background: #f9f9f9;
        border-radius: 1.5rem;
    }

    .card-body h5,
    .card-body h6 {
        margin: 0;
    }
</style>