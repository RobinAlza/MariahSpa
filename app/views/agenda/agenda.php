<?php
require_once __DIR__ . '/../../models/usuario.php';
require_once __DIR__ . '/../../models/salon.php';
require_once __DIR__ . '/../../models/tipoServicio.php';
require_once __DIR__ . '/../../models/servicio.php';
require_once __DIR__ . '/../../models/medioPago.php';

if (isset($_SESSION["perfil"])) {
  $perfil = $_SESSION["perfil"];


  $idCliente = $_SESSION["id"];
  $cita = new Cita(null, null, null, $idCliente);
  $citas = $cita->consultarPorCliente();

  $servicio = new Servicio();
  $ser = $servicio->consultarTodos();

  $perso = new Usuario();
  $personas = $perso->consultarTodosT();

  $salon = new Salon();
  $salones = $salon->consultarTodos();

  $tipoServicio = new TipoServicio();
  $tipoServicios = $tipoServicio->consultarTodos();

  $medioPago = new MedioPago();
  $mediosPago = $medioPago->consultarTodos();
?>
  <style>
    .bg-gradient-primary {
      background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
    }

    .bg-verde-personalizado {
      background-color: #6dd1a4 !important;
    }

    .btn-verde {
      background-color: #6dd1a4;
      color: #fff;
      border: none;
    }

    .btn-verde:hover {
      background-color: #5cb892;
    }

    .card-custom,
    .servicio-bloque {
      background-color: #f8f9fa;
      border-radius: 1rem;
    }

    .card-custom {
      border: none;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .form-label {
      font-weight: 500;
    }

    .bg-light-subtle {
      background-color: #f8f9fa !important;
    }

    #resultadosBusqueda .list-group-item:hover,
    #resultadosBusqueda1 .list-group-item:hover {
      background-color: #e6f7ef;
      cursor: pointer;
    }

    /* Base styles for the calendar container */
    #calendar-container {
      padding: 1.5rem;
      background-color: white;
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(0, 0, 0, 0.08);
    }

    /* FullCalendar styles */
    .fc .fc-toolbar-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #343a40;
    }

    .fc .fc-button {
      background-color: #007bff;
      border-color: #007bff;
      color: white;
      transition: all 0.3s ease;
    }

    .fc .fc-button:hover {
      background-color: #0056b3;
      border-color: #0056b3;
      transform: translateY(-2px);
      box-shadow: 0 0.25rem 0.5rem rgba(0, 123, 255, 0.2);
    }

    .fc .fc-button-active {
      background-color: #0056b3 !important;
      border-color: #0056b3 !important;
    }

    .fc-theme-standard td,
    .fc-theme-standard th {
      border-color: rgba(0, 0, 0, 0.08);
    }

    .fc-daygrid-day-number {
      font-weight: 600;
      color: #495057;
    }

    .fc-day-other .fc-daygrid-day-number {
      color: #adb5bd;
    }

    .fc-event {
      background-color: #fff;
      border-color: #fff;
      font-weight: 500;
      border-radius: 0.3rem;
      padding: 0.2rem 0.4rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .fc .fc-toolbar-title {
        font-size: 1.5rem;
      }

      .fc .fc-button-group {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
      }

      .fc .fc-button {
        margin: 0.2rem;
      }

      #calendar-container {
        padding: 1rem;
        border-radius: 0.75rem;
      }
    }

    @media (max-width: 576px) {
      .fc .fc-toolbar-chunk {
        display: block;
        text-align: center;
        margin-bottom: 0.5rem;
      }

      .fc .fc-toolbar-title {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
      }

      .fc .fc-button-group {
        flex-direction: column;
      }

      .fc .fc-button {
        width: 100%;
        margin-bottom: 0.5rem;
      }

      #calendar {
        font-size: 0.8rem;
        height: 700px;
      }
    }

    .form-select:required:invalid {
      border-color: #dc3545;
    }

    .form-select:required:focus:invalid {
      box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }
  </style>



  <div class="container mt-4">
    <div class="container my-4">
      <!-- Botones -->
      <div class="row g-2 justify-content-center mb-3">
        <div class="col-12 col-sm-auto">
          <button type="button" class="btn btn-primary w-100 btn-sm px-4 py-2 d-flex align-items-center justify-content-center"
            data-bs-toggle="modal" data-bs-target="#modalReagendarCita">
            <span class="material-symbols-rounded me-1" style="font-size: 16px;">checkbook</span>
            <small>Reagendar</small>
          </button>
        </div>
        <?php
        if ($_SESSION["perfil"] == 1) {
        ?>
          <div class="col-12 col-sm-auto">
            <button type="button" class="btn btn-success w-100 btn-sm px-4 py-2 d-flex align-items-center justify-content-center"
              data-bs-toggle="modal" data-bs-target="#modalFacturarCita">
              <span class="material-symbols-rounded me-1" style="font-size: 16px;">request_page</span>
              <small>Facturar</small>
            </button>
          </div>
        <?php
        }
        ?>
      </div>
      <!-- Calendario -->
      <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
          <div id="calendar-container">
            <div id="calendar"></div>
          </div>
        </div>
      </div>
    </div>


    <!-- Modal Body-->

    <div class="modal fade" id="modalCargarCita" tabindex="-1" aria-labelledby="modalCitaLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0 rounded-4">
          <form id="formCita">
            <!-- Encabezado con color personalizado -->
            <div class="modal-header bg-verde-personalizado text-white p-4 rounded-top-4">
              <h5 class="modal-title fw-bold" id="modalCitaLabel">
                <i class="bi bi-calendar-check-fill me-2"></i> Detalle de la Cita
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- Cuerpo -->
            <div class="modal-body px-5 py-4">
              <input type="hidden" id="idCita" name="idCita">
              <div class="row g-4">
                <div class="col-12 col-md-6">
                  <div class="card card-custom p-3">
                    <label for="servicioSolicitado" class="form-label text-muted mb-1">Servicio</label>
                    <input type="text" class="form-control form-control-plaintext fs-6" id="servicioSolicitado" name="servicioSolicitado" readonly>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="card card-custom p-3">
                    <label for="nombreCliente" class="form-label text-muted mb-1">Cliente</label>
                    <input type="text" class="form-control form-control-plaintext fs-6" id="nombreCliente" name="nombreCliente" readonly>
                  </div>
                </div>

                <div class="col-12 col-md-4">
                  <div class="card card-custom p-3">
                    <label for="nombreUsuario" class="form-label text-muted mb-1">Quien lo atiende</label>
                    <input type="text" class="form-control form-control-plaintext fs-6" id="nombreUsuario" name="nombreUsuario" readonly>
                  </div>
                </div>

                <div class="col-12 col-md-4">
                  <div class="card card-custom p-3">
                    <label for="hora" class="form-label text-muted mb-1">Hora</label>
                    <input type="time" class="form-control form-control-plaintext fs-6" id="hora" name="hora" readonly>
                  </div>
                </div>
                <div class="col-12 col-md-4">
                  <div class="card card-custom p-3">
                    <label for="nombreUsuario" class="form-label text-muted mb-1">Abono</label>
                    <input type="text" class="form-control form-control-plaintext fs-6" id="abonoCita" name="abonoCita" readonly>
                  </div>
                </div>
                <!-- Medio de pago -->
                <div class="col-12 col-md-6">
                  <div class="bg-light border rounded-3 p-3 h-100">
                    <label for="medioPagoAbono" class="form-label text-muted">Medio de pago del abono</label>
                    <input type="text" class="form-control-plaintext fs-6" id="medioPagoAbono" name="medioPagoAbono" readonly>
                  </div>
                </div>

                <!-- Fecha de agendamiento -->
                <div class="col-12 col-md-6">
                  <div class="bg-light border rounded-3 p-3 h-100">
                    <label for="fechaAgendamiento" class="form-label text-muted">Fecha de Agendamiento</label>
                    <input type="text" class="form-control-plaintext fs-6" id="fechaAgendamiento" name="fechaAgendamiento" readonly>
                  </div>
                </div>

                <div class="col-12">
                  <div class="card card-custom p-3">
                    <label for="observacionCitaAgendada" class="form-label text-muted mb-1">Observación</label>
                    <textarea class="form-control form-control-plaintext fs-6" id="observacionCitaAgendada" name="observacionCitaAgendada" rows="1" readonly></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pie de modal -->
            <div class="modal-footer d-flex justify-content-end p-3 border-top-0">
              <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                <i class="bi bi-x-circle me-1"></i> Cerrar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Body crear  cita -->
    <div class="modal fade" id="modalCita" tabindex="-1" aria-labelledby="modalTitleId" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0 rounded-4">
          <form action="" method="post" name="formCrearCita" id="formCrearCita">
            <!-- ENCABEZADO -->
            <div class="modal-header bg-verde-personalizado text-white p-4 rounded-top-4">
              <h5 class="modal-title fw-bold" id="modalTitleId">
                <i class="bi bi-calendar-plus-fill me-2"></i> Asignar Nueva Cita
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- CUERPO -->
            <div class="modal-body p-4">
              <input type="hidden" id="fechaSeleccionada" name="fechaSeleccionada" class="form-control" readonly>

              <div class="container-fluid">
                <!-- Buscar cliente y salón -->
                <div class="row g-4 mb-4">
                  <div class="col-12 col-md-6">
                    <label for="asignarSalon" class="form-label text-muted mb-1">Salón</label>
                    <select class="form-select" id="asignarSalon" name="asignarSalon" required>
                      <option value="">Seleccione un salón</option>
                      <?php foreach ($salones as $salon): ?>
                        <option value="<?= $salon->getIdSalon(); ?>">
                          <?= $salon->getNombre(); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <?php
                  if ($_SESSION["perfil"] == 3) {
                  ?>
                    <input type="hidden" name="id_cliente" id="id_cliente" value="<?= $idCliente ?>">

                  <?php
                  } else {
                  ?>
                    <div class="col-12 col-md-6">
                      <label for="buscador" class="form-label text-muted mb-1">Buscar cliente</label>
                      <input type="text" id="buscador" class="form-control" placeholder="Nombre, apellido, identificación o teléfono" autocomplete="off">
                      <input type="hidden" id="id_cliente" name="id_cliente">
                      <div id="resultadosBusqueda" class="list-group mt-2 shadow-sm rounded"></div>
                    </div>
                  <?php
                  }
                  ?>
                </div>

                <hr class="my-4">

                <!-- Servicios -->
                <div id="serviciosContainer">
                  <div class="row g-4 servicio-bloque border p-4 rounded position-relative mb-4 shadow-sm mt-4">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 eliminar-bloque" aria-label="Eliminar"></button>
                    <div class="col-12 col-md-6">
                      <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="activarAbono1">
                        <label class="form-label fw-bold text-alert fs-6" for="activarAbono1">Ingresar abono</label>
                      </div>
                      <input type="number" class="form-control" id="inputAbonoCita" name="inputAbonoCita" placeholder="Valor del abono" disabled>
                    </div>
                    <div class="col-12 col-md-6">
                      <label for="asignarMedioPagoCita" class="form-label text-muted mb-1">Medio de pago</label>
                      <select class="form-select" id="asignarMedioPagoCita" name="asignarMedioPagoCita">
                        <option value="">Seleccione un medio de pago</option>
                        <?php foreach ($mediosPago as $medios): ?>
                          <option value="<?= $medios->getIdMedioPago(); ?>">
                            <?= $medios->getDescripcion(); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label text-muted mb-1">Tipo de servicio</label>
                      <select class="form-select asignarTipoServicio" name="asignarTipoServicio[]" required>
                        <option value="">Seleccione un tipo de servicio</option>
                        <?php foreach ($tipoServicio->consultarTodos() as $tipo): ?>
                          <option value="<?= $tipo->getIdTipoServicio(); ?>">
                            <?= $tipo->getDescripcion(); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <div class="col-12 col-md-6">
                      <label class="form-label text-muted mb-1">Servicio</label>
                      <select class="form-select tipoServicioEditar" name="tipoServicioEditar[]" required>
                        <option value="">Seleccione un servicio</option>
                      </select>
                    </div>

                    <div class="col-12 col-md-6">
                      <label class="form-label text-muted mb-1">Usuario (Profesional)</label>
                      <select class="form-select usuarioP" name="usuarioP[]" required>
                        <option value="">Seleccione un profesional</option>
                      </select>
                    </div>

                    <div class="col-12 col-md-6">
                      <label class="form-label text-muted mb-1">Hora</label>
                      <select class="form-select hora" name="hora[]" required>
                        <option value="">Seleccione una hora</option>
                      </select>
                    </div>

                    <div class="col-12">
                      <div class="mb-3">
                        <label for="observacion" class="form-label text-muted mb-1">Observación</label>
                        <textarea class="form-control" name="observacion" rows="3" placeholder="Añade cualquier observación relevante aquí"></textarea>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Botón para añadir más servicios -->
                <div class="d-flex justify-content-center mt-3">
                  <button type="button" class="btn btn-outline-success btn-lg rounded-pill px-4" id="agregarServicio">
                    <i class="bi bi-plus-circle-fill me-2"></i> Añadir otro servicio
                  </button>
                </div>
              </div>
            </div>

            <!-- PIE DEL MODAL -->
            <div class="modal-footer d-flex justify-content-end p-3 border-top-0">
              <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                <i class="bi bi-x-circle me-1"></i> Cerrar
              </button>
              <button type="submit" class="btn btn-verde">
                <i class="bi bi-save-fill me-2"></i> Guardar Cita
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Body reagendar cita -->
    <div class="modal fade" id="modalReagendarCita" tabindex="-1" aria-labelledby="modalTitleId" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4">
          <!-- Encabezado -->
          <div class="modal-header bg-verde-personalizado text-white p-4 rounded-top-4">
            <h5 class="modal-title fw-bold" id="modalTitleId">
              <i class="bi bi-arrow-repeat me-2"></i> Reagendar Cita
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <!-- Cuerpo -->

          <div class="modal-body p-4">
            <div class="container-fluid">

              <?php
              if ($_SESSION["perfil"] == 3) {
              ?>
                <div class="row">
                  <div class="col-12">
                    <h6 class="text-success mb-3">Servicios Agendados</h6>
                    <div id="tablaCliente" class="table-responsive">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>ID Cita</th>
                            <th>Fecha</th>
                            <th>Título</th>
                            <th>Servicio</th>
                            <th>Especialista</th>
                            <th>Salon</th>
                            <th>Editar</th>
                            <th>Cancelar</th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($citas as $c): ?>
                            <tr id="fila-cita-<?= $c->getIdCita(); ?>">
                              <td><?= $c->getIdCita(); ?></td>
                              <td><?= $c->getFechaInicial(); ?></td>
                              <td><?= $c->getTitulo(); ?></td>
                              <td><?= $c->getIdServicio()->getDescripcion(); ?></td>
                              <td><?= $c->getIdUsuario()->NombreCompleto(); ?></td>
                              <td><?= $c->getIdSalon()->getNombre() ?></td>

                              <td>
                                <button class="btn btn-primary btn-sm editar-cita"
                                  data-id="<?= $c->getIdCita(); ?>"
                                  data-title="<?= $c->getTitulo(); ?>"
                                  data-start="<?= $c->getFechaInicial(); ?>" x
                                  data-servi="<?= $c->getIdServicio()->getIdServicio(); ?>"
                                  data-especialista="<?= $c->getIdUsuario()->getIdPersona(); ?>"
                                  data-salon="<?= $c->getIdSalon()->getIdSalon(); ?>">
                                  Editar
                                </button>
                              </td>
                              <td>
                                <button
                                  class="btn btn-danger btn-sm  cancelar-cita"
                                  data-id="<?= $c->getIdCita(); ?>">
                                  Cancelar
                                </button>
                              </td>

                            </tr>
                          <?php endforeach; ?>


                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>

              <?php
              } else {
              ?>
                <input type="hidden" id="fechaSeleccionada" name="fechaSeleccionada" class="form-control" readonly>

                <div class="row g-4 mb-4 align-items-end">
                  <div class="col-12 col-md-8 col-lg-6">
                    <label for="buscador1" class="form-label text-muted mb-1">Buscar cliente</label>
                    <input type="text" id="buscador1" name="buscador1" class="form-control" placeholder="Buscar por nombre, apellido, identificación o número" autocomplete="off">
                  </div>
                </div>

                <div class="row mb-4">
                  <div class="col-12">
                    <div id="resultadosBusqueda1" class="list-group shadow-sm rounded">
                      <!-- Resultados aparecerán aquí -->
                    </div>
                    <input type="hidden" id="id_cliente1" name="id_cliente1">
                  </div>
                </div>

                <hr class="my-4">

                <div class="row">
                  <div class="col-12">
                    <h6 class="text-success mb-3">Servicios Agendados</h6>
                    <div id="tablaCliente" class="table-responsive">
                      <p class="text-muted text-center">Cargando servicios del cliente...</p>
                    </div>
                  </div>
                </div>
            </div>
          </div>
        <?php
              }
        ?>
        <!-- Pie -->
        <div class="modal-footer d-flex justify-content-end p-3 border-top-0 bg-light-subtle">
          <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Cerrar
          </button>
          <button type="submit" class="btn btn-verde">
            <i class="bi bi-save-fill me-2"></i> Guardar Cambios
          </button>
        </div>
        </div>
      </div>
    </div>

    <!-- Modal Editar Cita -->
    <div class="modal fade" id="modalEditarCita" tabindex="-1" aria-labelledby="modalEditarCitaLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form id="formEditarCita"> <!-- FORMULARIO -->
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalEditarCitaLabel">Editar Cita</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <input type="hidden" id="idEditCita" name="idEditCita">
            <input type="hidden" name="id_cliente" id="id_cliente" value="<?= $idCliente ?>">

            <div class="modal-body">
              <div class="row g-4 mb-4">
                <div class="col-12 col-md-6">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="activarSalon">
                    <label class="form-label fw-bold text-alert fs-6" for="activarSalon">Asignar salón</label>
                  </div>
                  <label for="selectSalon" class="form-label text-muted mb-1">Salón Agendada</label>
                  <input type="hidden" name="id_salon" id="inputSalon">
                  <select class="form-select" id="selectSalon" disabled>
                    <?php foreach ($salones as $salon): ?>
                      <option value="<?= $salon->getIdSalon(); ?>"><?= $salon->getNombre(); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label text-muted mb-1">Especialista</label>
                  <select class="form-select idEspecilista" name="idEspecilista" id="idEspecilista" required>
                    <option value="">Seleccione un profesional</option>
                    <?php foreach ($personas as $perso): ?>
                      <option value="<?= $perso->getIdPersona(); ?>"><?= $perso->NombreCompleto(); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label text-muted mb-1">Fecha Agendada</label>
                  <input type="date" class="form-control" id="inputFecha" name="fecha" required>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label text-muted mb-1">Hora</label>
                  <select class="form-select hora" id="editHora" name="hora" required>
                    <option value="">Seleccione una hora</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-success">Guardar cambios</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <!-- Modal Cancelar Cita -->
    <div class="modal fade" id="modalCancelarCita" tabindex="-1" aria-labelledby="modalCancelarCitaLabel" aria-hidden="true">
      <div class="modal-dialog">
        <form id="formCancelarCita"> <!-- ¡Formulario agregado! -->
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalCancelarCitaLabel">Cancelar Cita</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
              <input type="hidden" id="cancelar_id_cita" name="cancelar_id_cita">

              <p>¿Estás seguro que deseas cancelar esta cita?</p>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-danger">Sí, cancelar</button>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- Modal  facturar Cita-->
    <div class="modal fade" id="modalFacturarCita" tabindex="-1" aria-labelledby="modalCitaLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0 rounded-4">

          <!-- Encabezado -->
          <div class="modal-header bg-verde-personalizado text-white p-4 rounded-top-4">
            <h5 class="modal-title fw-bold" id="modalCitaLabel">
              <i class="bi bi-calendar-check-fill me-2"></i>Realizar factura
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>

          <!-- Formulario -->
          <form id="formSeleccionCitas">
            <div class="modal-body px-3 px-md-4 py-4">

              <!-- Buscar cliente y medio de pago -->
              <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                  <label for="buscador2" class="form-label text-muted mb-1">Buscar cliente</label>
                  <input type="text" id="buscador2" name="buscador2" class="form-control" placeholder="Buscar por nombre, apellido, identificación o número" autocomplete="off">
                </div>

                <div class="col-12 col-md-6">
                  <label for="asignarMedioPago" class="form-label text-muted mb-1">Medio de pago</label>
                  <select class="form-select" id="asignarMedioPago" name="asignarMedioPago" required>
                    <option value="">Seleccione un medio de pago</option>
                    <?php foreach ($mediosPago as $medios): ?>
                      <option value="<?= $medios->getIdMedioPago(); ?>">
                        <?= $medios->getDescripcion(); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Resultados búsqueda -->
              <div class="row mb-4">
                <div class="col-12">
                  <div id="resultadosBusqueda2" class="list-group shadow-sm rounded">
                    <!-- Resultados aparecerán aquí -->
                  </div>
                  <input type="hidden" id="id_cliente2" name="id_cliente2">
                </div>
              </div>

              <!-- Totales -->
              <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                  <label for="totalSeleccionado" class="form-label fw-bold">Total seleccionado:</label>
                  <input type="text" class="form-control" id="totalSeleccionado" name="totalSeleccionado" readonly value="0">
                </div>

                <div class="col-12 col-md-4">
                  <label for="inputAbono" class="form-label fw-bold">Abonos previos:</label>
                  <input type="number" class="form-control" id="inputAbono" name="inputAbono" placeholder="Valor del abono" disabled>
                </div>

                <div class="col-12 col-md-4">
                  <label for="totalFinal" class="form-label fw-bold text-success">💰 Total a pagar:</label>
                  <input type="text"
                    class="form-control fw-bold text-success border-2 border-success bg-light"
                    id="totalFinal"
                    name="totalFinal"
                    readonly>
                </div>
              </div>

              <!-- Tabla de servicios -->
              <div class="row">
                <div class="col-12">
                  <h6 class="text-success mb-3">Servicios Agendados</h6>
                  <div id="tablaClienteFacturar" class="table-responsive">
                    <p class="text-muted text-center">Cargando servicios del cliente...</p>
                  </div>
                </div>
              </div>

            </div>

            <!-- Footer -->
            <div class="modal-footer d-flex justify-content-end flex-wrap gap-2 p-3 border-top-0">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                <i class="bi bi-x-circle me-1"></i> Cerrar
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>

  </div>


  <script>
    //envia el perfil al js para quitar el permiso al perfil 2
    const perfilUsuario = <?= $_SESSION["perfil"]; ?>;
  </script>
  <script src="js/agenda.js"></script>

<?php } else {
  echo "paailaaa";
} ?>