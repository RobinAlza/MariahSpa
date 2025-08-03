<style>
  /* Estilo general de pestañas */
  .tab-content {
    background-color: #f8f9fa;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border-radius: 0.5rem;
  }

  .nav-pills .nav-link {
    border-radius: 50rem;
    transition: all 0.3s;
    color: #495057;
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

  /* Botón de pestañas personalizado */
  .btn-tab-custom {
    background-color: #6dd1a4;
    color: #fff;
    border: none;
  }

  .btn-tab-custom.active,
  .btn-tab-custom:hover,
  .btn-tab-custom:focus {
    background-color: #5bc197;
    color: #fff;
  }

  /* Encabezado modal */
  .modal-header-custom {
    background-color: #6dd1a4;
    color: white;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
  }

  /* Botones personalizados */
  .btn-custom {
    background-color: #6dd1a4;
    color: white;
    border: none;
  }

  .btn-custom:hover {
    background-color: #58b98f;
    color: white;
  }

  /* Contenido modal */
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

  /* Tablas */
  .table th {
    background-color: #e9f7ef;
    color: #333;
  }

  .table td,
  .table th {
    vertical-align: middle;
  }
</style>



<?php
if (isset($_SESSION["perfil"])) {
    $perfil = $_SESSION["perfil"];

    require_once __DIR__ . '/../../models/usuario.php';
    require_once __DIR__ . '/../../models/Servicio.php';
    require_once __DIR__ . '/../../models/tiempoServicio.php';
    require_once __DIR__ . '/../../models/tipoServicio.php';
    require_once __DIR__ . '/../../models/asignarServicio.php';
    
    $perso = new Usuario();
    $personas = $perso->consultarTodos();
    $servicio = new Servicio();
    $servicios = $servicio->consultarTodos();
    $tempo = new tiempoServicio();
    $tiempos = $tempo->consultarTodos();
    $tipos = new tipoServicio();
    $tipoServicio = $tipos->consultarTodos();
    $servicioUsuario = new AsignarServicio();
    $servicioUsuarios = $servicioUsuario->consultarTodos();
?>
<div class="container mt-4"> 
    <?php if ($perfil == 1): //administrador?> 
        <!-- Navegación de pestañas -->
<div class="container my-5">
         <div class="row justify-content-center">
            <h3 class="text-center">SERVICIOS</h3>
    <hr style="border: 2px solid #80EF80;">
  <div class="col-12 mb-4">
      <div class="nav nav-pills flex-column flex-md-row justify-content-center gap-2" id="v-pills-tab" role="tablist">
        <button class="nav-link active" id="servicios-tab" data-bs-toggle="pill"
            data-bs-target="#servicios" type="button" role="tab"
            aria-controls="servicios" aria-selected="true">
            <i class="bi bi-clipboard2-heart-fill"></i>     Servicios
        </button>
        <button class="nav-link" id="otra-tab" data-bs-toggle="pill"
                data-bs-target="#otra" type="button" role="tab"
                aria-controls="otra" aria-selected="false">
            <i class="bi bi-person-fill-add"></i>     Asignar servicios
        </button>
      </div>
    </div>

<!-- Contenido de pestañas -->
<div class="tab-content" id="miTabContent">
  <!-- Pestaña Servicios -->
  <div class="tab-pane fade show active p-3" id="servicios" role="tabpanel" aria-labelledby="servicios-tab">
    

    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearServcio">
            Crear servicio
        </button>
        
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            servicios
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatablesSimple" class="table table-striped nowrap" style="width:100%">
                    <thead>
                        <tr>                                
                            <th>Tipo servicio</th>
                            <th>Servicio</th>
                            <th>Valor</th>
                            <th>Tiempo</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($servicios as $serviciosA): ?>
                            <tr>
                                <td><?= $serviciosA->getTipoServicio()->getDescripcion(); ?></td>
                                <td><?= $serviciosA->getDescripcion(); ?></td>
                                <td><?= $serviciosA->getValor(); ?></td>
                                <?php
                                    $tiempoObj = $serviciosA->getTiempoServicio();
                                    $duracion = $tiempoObj->getDescripcion();
                                ?>
                                <td><?= $duracion == 1 ? '1 hora' : $duracion . ' horas'; ?></td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-editar" 
                                            data-id="<?= $serviciosA->getIdServicio(); ?>" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#ModalEditarServicio">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>

  <!-- Pestaña en blanco -->
  <div class="tab-pane fade p-3" id="otra" role="tabpanel" aria-labelledby="otra-tab">
    <h3 class="text-center">SERVICIOS ASIGNADOS</h3>
    <hr style="border: 2px solid #80EF80;">

    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#asignarServicio">
            Asignar servicio
        </button>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-2"></i>
            Servicios asignados
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatablesServiciosAsignados" class="table table-striped table-bordered nowrap w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Tipo servicio</th>
                            <th>Servicio</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($servicioUsuarios as $serviciosAsignados): ?>
                        <tr>
                            <td><?= htmlspecialchars($serviciosAsignados->descripcionTipoServicio); ?></td>
                            <td><?= htmlspecialchars($serviciosAsignados->descripcionServicio); ?></td>
                            <td><?= htmlspecialchars($serviciosAsignados->nombreUsuario . ' ' . $serviciosAsignados->apellidoUsuario); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

                            
    <?php elseif ($perfil == 2): ?>
        <h1>Hola User</h1>
    <?php elseif ($perfil == 3): ?>
        <h1>Hola Cliente</h1>
    <?php else: ?>
        <h1>Perfil no autorizado</h1>
    <?php endif; ?>
</div>
</div>
</div>
<?php
} else {
    echo "<h1>Acceso denegado. Sesión no iniciada.</h1>";
}
?>
<div class="modal fade" id="crearServcio" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Creando servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formCrearServicio">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="tipoServicio" class="form-label">Tipo de servicio</label>
                                <select class="form-select" id="tipoServicio" name="tipoServicio" required>
                                    <option value="">Seleccione un tipo de servicio</option>
                                    <?php foreach ($tipos->consultarTodos() as $tipo): ?>
                                        <option value="<?= $tipo->getIdTipoServicio(); ?>"><?= $tipo->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="tiempoServicio" class="form-label">Tiempo</label>
                                <select class="form-select" id="tiempoServicio" name="tiempoServicio" required>
                                    <option value="">Seleccione un tiempo de servicio (Horas)</option>
                                    <?php foreach ($tiempos as $tiempo): ?>
                                        <option value="<?= $tiempo->getIdTiempoServicio(); ?>"><?= $tiempo->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="valor" class="form-label">Valor</label>
                                <input type="number" class="form-control" id="valor" name="valor" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column flex-md-row justify-content-between">
                    <button type="button" class="btn btn-secondary  mb-2 mb-md-0 me-md-2" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary ">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal para editar servicio -->
 <div class="modal fade" id="ModalEditarServicio" name="ModalEditarServicio" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Editando servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formEditarServicio">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <input type="hidden" id="idServicio" name="idServicio">
                            <div class="col-12 col-md-6 mb-3">
                                <label for="tipoServicio" class="form-label">Tipo de servicio</label>
                                <select class="form-select" id="editarTipoServicio" name="editarTipoServicio" required>
                                    <option value="">Seleccione un tipo de servicio</option>
                                    <?php foreach ($tipos->consultarTodos() as $tipo): ?>
                                        <option value="<?= $tipo->getIdTipoServicio(); ?>"><?= $tipo->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="tiempoServicio" class="form-label">Tiempo</label>
                                <select class="form-select" id="editarTiempoServicio" name="editarTiempoServicio" required>
                                    <option value="">Seleccione un tiempo de servicio (Horas)</option>
                                    <?php foreach ($tiempos as $tiempo): ?>
                                        <option value="<?= $tiempo->getIdTiempoServicio(); ?>"><?= $tiempo->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="editarDescripcion" name="editarDescripcion" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="valor" class="form-label">Valor</label>
                                <input type="number" class="form-control" id="editarValor" name="editarValor" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column flex-md-row justify-content-between">
                    <button type="button" class="btn btn-secondary  mb-2 mb-md-0 me-md-2" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary ">editar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="asignarServicio" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-center w-100" id="modalTituloEditar">Asignar Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <form id="formAsignarServicio">
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row gy-3">
                            <div class="col-12 col-md-6"> 
                                <label for="asignarUsuario" class="form-label">Usuario</label>
                                <select class="form-select" id="asignarUsuario" name="asignarUsuario" required>
                                    <option value="">Seleccione un usuario</option>
                                    <?php foreach ($personas as $persona): ?>
                                        <option value="<?= $persona->getIdPersona(); ?>">
                                            <?= $persona->NombreCompleto(); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Tipo de servicio -->
                            <div class="col-12 col-md-6">
                                <label for="" class="form-label">Tipo de servicio</label>
                                <select class="form-select" id="asignarTipoServicio" name="asignarTipoServicio" required>
                                    <option value="">Seleccione un tipo de servicio</option>
                                    <?php foreach ($tipos->consultarTodos() as $tipo): ?>
                                        <option value="<?= $tipo->getIdTipoServicio(); ?>">
                                            <?= $tipo->getDescripcion(); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <label for="servicioMostrar" class="form-label">Servicio</label>
                            <select class="form-select" id="servicioMostrar" name="servicioMostrar" required>
                                <option value="">Seleccione un servicio</option>
                                <?php foreach ($servicios as $servicio): ?>
                                    <option value="<?= $servicio->getIdServicio(); ?>">
                                    <?= $servicio->getDescripcion(); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>


                            
                        </div>
                    </div>
                </div>

                <div class="modal-footer d-flex flex-column flex-md-row justify-content-between">
                    <button type="button" class="btn btn-secondary w-md-auto mb-2 mb-md-0 me-md-2" data-bs-dismiss="modal">
                        Cerrar
                    </button>
                    <button type="submit" class="btn btn-primary w-md-auto">
                        Crear
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/servicios.js"></script>