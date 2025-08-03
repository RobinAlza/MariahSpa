<style>
    .tab-content {
      background-color: #f8f9fa;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .nav-pills .nav-link {
      border-radius: 50rem;
      transition: all 0.3s;
    }

    .nav-pills .nav-link.active {
      background-color: #0d6efd;
      color: #fff;
    }

    @media (max-width: 576px) {
      .nav-pills {
        flex-direction: column !important;
      }
    }
    .btn-tab-custom {
    background-color: #6dd1a4;
    color: white;
    border: none;
    }

    .btn-tab-custom.active,
    .btn-tab-custom:hover,
    .btn-tab-custom:focus {
    background-color: #5bc197;
    color: white;
    }
    .modal-header-custom {
    background-color: #6dd1a4;
    color: white;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
  }

  .btn-custom {
    background-color: #6dd1a4;
    color: white;
    border: none;
  }

  .btn-custom:hover {
    background-color: #58b98f;
    color: white;
  }

  .modal-content {
    border-radius: 1rem;
  }

  .modal-body p {
    font-size: 1rem;
    margin-bottom: 0.75rem;
  }

  .modal-title {
    font-weight: 600;
  }
  .bg-verde-personalizado {
    background-color: #6dd1a4 !important;
  }

  </style>

<?php
    if (isset($_SESSION["perfil"])) {
        $perfil = $_SESSION["perfil"];
        if($perfil == 1)
        {
            require_once(__DIR__ . '/../../dao/facturaDAO.php');
            require_once(__DIR__ . '/../../models/medioPago.php');
            require_once(__DIR__ . '/../../models/factura.php');
            require_once(__DIR__ . '/../../models/servicio.php');
            require_once(__DIR__ . '/../../models/medioPago.php');
            require_once(__DIR__ . '/../../models/salon.php');

            // factura
              $factura = new Factura();
              $facturas = $factura->consultarTodos(); 
              $datos = $factura->obtenerServiciosConCantidad();
              $nombres = [];
              $cantidades = [];
              foreach ($datos as $servicio) {
                  $nombres[] = $servicio['descripcion'];
                  $cantidades[] = $servicio['cantidad'];
              }
            // cierre factura
            //medio de pago
              $medioPago = new MedioPago(); 
              $mediosPago = $medioPago->consultarTodos();
            //cierre medio de pago1
            // salon
              $salon = new Salon();
              $salones = $salon->consultarTodos();
            //cierre salon
            // meses 
              $meses = [
                1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
              ];
            //
?>
<body>
<div class="container my-5">
  <h2 class="mb-4 text-center fw-bold">Panel Financiero</h2>

  <div class="row justify-content-center">
    <!-- Navegación de pestañas -->
    <div class="col-12 mb-4">
      <div class="nav nav-pills flex-column flex-md-row justify-content-center gap-2" id="v-pills-tab" role="tablist">
        <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                data-bs-target="#v-pills-home" type="button" role="tab"
                aria-controls="v-pills-home" aria-selected="true">
          <i class="bi bi-bar-chart-fill me-1"></i> Top Servicios
        </button>
        <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                data-bs-target="#v-pills-profile" type="button" role="tab"
                aria-controls="v-pills-profile" aria-selected="false">
          <i class="bi bi-cash-stack me-1"></i> Nóminas
        </button>
        <button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill"
                data-bs-target="#v-pills-settings" type="button" role="tab"
                aria-controls="v-pills-settings" aria-selected="false">
          <i class="bi bi-funnel me-1"></i> Consultas
        </button>
      </div>
    </div>

    <!-- Contenido de pestañas -->
    <div class="col-12 col-md-10 col-lg-11">
      <div class="tab-content border rounded shadow-sm p-4 bg-white" id="v-pills-tabContent">

        <!-- Top Servicios -->
        <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
          <div class="text-center mb-4">
            <h4 class="fw-bold">Servicios Más Vendidos</h4>
            <p class="text-muted">Visualización de los servicios más solicitados.</p>
          </div>
          <div class="chart-container" style="position: relative; height:300px;">
            <canvas id="graficaVentas"></canvas>
          </div>
        </div>

        <!-- Nóminas -->
        <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
          <h4 class="fw-bold mb-3">Nóminas por Salón y Fechas</h4>
          <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
              <label for="select-salon-nomina" class="form-label">Salón:</label>
              <select id="select-salon-nomina" class="form-select">
                <option value="">Selecciona un salón</option>
                <?php foreach ($salones as $salon): ?>
                  <option value="<?= $salon->getIdSalon(); ?>"><?= htmlspecialchars($salon->getNombre()); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12 col-md-6 col-lg-5">
              <label class="form-label">Rango de Fechas:</label>
              <div class="input-group">
                <input type="date" id="input-fecha-inicio-nomina" class="form-control">
                <span class="input-group-text">a</span>
                <input type="date" id="input-fecha-fin-nomina" class="form-control">
              </div>
            </div>

            <div class="col-12 col-md-3 d-flex align-items-end">
              <button id="btn-buscar-nomina" class="btn btn-primary w-100">
                <i class="fas fa-search me-1"></i> Buscar
              </button>
            </div>
          </div>

          <!-- Resultados -->
          <div class="row mt-4 d-none" id="resultado-nomina-salon-body">
            <div id="contenedor-cards-nomina" class="row g-3">
            </div>
          </div>
        </div>

        <!-- Consultas -->
        <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
          <h4 class="fw-bold mb-3">Consultas</h4>
          <p class="text-muted">Filtra los resultados según tus criterios personalizados.</p>
          <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 rounded-pill px-4 py-2"
                  data-bs-toggle="modal" data-bs-target="#modalFiltro1">
            <i class="bi bi-search"></i> Filtrar
          </button>
        </div>

      </div>
    </div>
  </div>
</div>









  <!-- Modal para filtrar-->
<div class="modal fade" id="modalFiltro1" tabindex="-1" aria-labelledby="modalCitaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content shadow border-0 rounded-4">

      <!-- Header -->
      <div class="modal-header bg-success text-white p-4 rounded-top-4">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-funnel-fill me-2"></i> Filtro Personalizado
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4">

        <!-- Selector de tipo de filtro -->
        <div class="mb-4">
          <label for="selectFiltro" class="form-label fw-semibold">Selecciona un tipo de filtro</label>
          <select id="selectFiltro" class="form-select">
            <option value="dias">Filtrar por día y salón</option>
            <option value="mes">Filtrar por mes y salón</option>
            <option value="fecha">Filtrar por fechas y salón</option>
            <option value="salon">Filtrar por fechas global</option>
          </select>
        </div>

        <hr class="mb-4">

        <!-- Pane: Día y salón -->
        <div id="pane-dias" class="filtro-pane mb-5 p-4 bg-light rounded-3 shadow-sm">
          <h5 class="fw-bold text-primary mb-4">Filtro por Día y Salón</h5>
          <div class="row g-3">
            <div class="col-12 col-md-4">
              <label for="input-dia" class="form-label">Día</label>
              <input type="date" id="input-dia" class="form-control">
            </div>
            <div class="col-12 col-md-4">
              <label for="select-salon-dia" class="form-label">Salón</label>
              <select id="select-salon-dia" class="form-select">
                <option value="">Seleccione un salón</option>
                <?php foreach ($salones as $salon): ?>
                  <option value="<?= $salon->getIdSalon(); ?>"><?= htmlspecialchars($salon->getNombre()); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-4 d-flex align-items-end">
              <button id="btn-buscar" class="btn btn-primary w-100">
                <i class="fas fa-search me-1"></i> Buscar
              </button>
            </div>
          </div>

          <div class="row mt-4 d-none" id="resultado-dia-salon-body">
            <div class="row" id="contenedor-cards"></div>
          </div>
        </div>

        <!-- Pane: Mes y salón -->
        <div id="pane-mes" class="filtro-pane d-none mb-5 p-4 bg-light rounded-3 shadow-sm">
          <h5 class="fw-bold text-primary mb-4">Filtro por Mes y Salón</h5>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label for="select-mes" class="form-label">Mes</label>
              <select id="select-mes" class="form-select">
                <option value="">Selecciona un mes</option>
                <?php foreach ($meses as $numero => $nombre): ?>
                  <option value="<?= $numero ?>"><?= $nombre ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label for="select-salon-mes" class="form-label">Salón</label>
              <select id="select-salon-mes" class="form-select">
                <option value="">Seleccione un salón</option>
                <?php foreach ($salones as $salon): ?>
                  <option value="<?= $salon->getIdSalon(); ?>"><?= $salon->getNombre(); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button id="btn-buscar-mes" class="btn btn-primary">
                <i class="fas fa-search me-1"></i> Buscar
              </button>
            </div>
          </div>

          <div id="resultado-mes-salon-body" class="row mt-4 d-none">
            <div id="contenedor-cards-mes" class="row"></div>
          </div>
        </div>

        <!-- Pane: Fechas con salón -->
        <div id="pane-fecha" class="filtro-pane d-none mb-5 p-4 bg-light rounded-3 shadow-sm">
          <h5 class="fw-bold text-primary mb-4">Filtro por Rango de Fechas y Salón</h5>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label for="fecha-inicio" class="form-label">Fecha de inicio</label>
              <input type="date" id="fecha-inicio" class="form-control">
            </div>
            <div class="col-12 col-md-6">
              <label for="fecha-fin" class="form-label">Fecha de fin</label>
              <input type="date" id="fecha-fin" class="form-control">
            </div>
            <div class="col-12">
              <label for="select-salon-fechas" class="form-label">Salón</label>
              <select id="select-salon-fechas" class="form-select">
                <option value="">Seleccione un salón</option>
                <?php foreach ($salones as $salon): ?>
                  <option value="<?= $salon->getIdSalon(); ?>"><?= $salon->getNombre(); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button id="btn-buscar-fechas" class="btn btn-primary">
                <i class="fas fa-search me-1"></i> Buscar
              </button>
            </div>
          </div>
          <div id="resultado-fechas-salon-body" class="row mt-4 d-none">
            <div id="contenedor-cards-fechas" class="row"></div>
          </div>
        </div>

        <!-- Pane: Global sin salón -->
        <div id="pane-global" class="filtro-pane d-none mb-4 p-4 bg-light rounded-3 shadow-sm">
          <h5 class="fw-bold text-primary mb-4">Filtro por Rango de Fechas Global</h5>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label for="fecha-inicio-global" class="form-label">Fecha de inicio</label>
              <input type="date" id="fecha-inicio-global" class="form-control">
            </div>
            <div class="col-12 col-md-6">
              <label for="fecha-fin-global" class="form-label">Fecha de fin</label>
              <input type="date" id="fecha-fin-global" class="form-control">
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button id="btn-buscar-fechas-global" class="btn btn-primary">
                <i class="fas fa-search me-1"></i> Buscar
              </button>
            </div>
          </div>
          <div id="resultado-fechas-global-body" class="row mt-4 d-none">
            <div id="contenedor-cards-fechas-global" class="row"></div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer d-flex justify-content-end gap-2 flex-wrap p-3 border-top-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Cerrar
        </button>
      </div>
    </div>
  </div> 
</div>
<div class="modal fade" id="modalDetalles" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow-lg rounded-4">
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title" id="modalDetallesLabel">
          <i class="bi bi-info-circle-fill me-2"></i>Detalles del Ingreso
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body py-4 px-3" id="contenidoServicios">
        <!-- Aquí se cargará dinámicamente el contenido con tarjetas -->
        <div class="text-center text-muted">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
          </div>
          <p class="mt-3">Cargando información, por favor espera...</p>
        </div>
      </div>
      <div class="modal-footer bg-light rounded-bottom-4">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Cerrar
        </button>
      </div>
    </div>
  </div>
</div>



  <!-- Bootstrap JS -->
   <script>
    window.nombresServicios = <?php echo json_encode($nombres); ?>;
    window.cantidadesServicios = <?php echo json_encode($cantidades); ?>;
    
    </script>
  <script src="js/facturacion.js"></script>

<?php
        }
    }
    else
    {
        header("Location: /app/views/Inicio/inicio.php");
        exit();
    }