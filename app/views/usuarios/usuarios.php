<?php


if (isset($_SESSION["perfil"])) {
    $perfil = $_SESSION["perfil"];

    require_once __DIR__ . '/../../models/Perfil.php';
    require_once __DIR__ . '/../../models/Estado.php';
    require_once __DIR__ . '/../../models/Usuario.php';

    $perf = new Perfil();
    $perfiles = $perf->consultarPorPerfil();

    $esta = new Estado();
    $estados = $esta->consultarTodos();

    $cliente = new Usuario();
    $clientes = $cliente->consultarTodos();
?>
    <div class="container mt-4">
        <?php if ($perfil == 1): ?>
            <h3 class="text-center">Usuarios</h3>
            <hr style="border: 2px solid #80EF80;">

            <div class="mb-3">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#portfolioModal2">
                    Agregar usuario
                </button>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Lista de Usuarios
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped nowrap tabla-clientes" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Correo</th>
                                    <th>Perfil</th>
                                    <th>Estado</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes as $clienteActual): ?>
                                    <tr data-id="<?= $clienteActual->getIdPersona(); ?>">
                                        <td><?= $clienteActual->NombreCompleto(); ?></td>
                                        <td><?= $clienteActual->getDireccion(); ?></td>
                                        <td><?= $clienteActual->getCorreo(); ?></td>
                                        <td><?= $clienteActual->getPerfil()->getDescripcion(); ?></td>
                                        <td><?= $clienteActual->getEstadoUsuario()->getDescripcion(); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-editar"
                                                data-id="<?= $clienteActual->getIdPersona(); ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#portfolioModal3">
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

        <?php elseif ($perfil == 2): ?>
            <h1>Hola User</h1>
        <?php elseif ($perfil == 3): ?>
            <h1>Hola Cliente</h1>
        <?php endif; ?>
    </div>

    <!-- Modal Crear Usuario -->
    <div class="portfolio-modal modal fade" id="portfolioModal2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content position-relative">
                <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" aria-label="Cerrar" style="top: 10px; right: 10px; z-index: 1051;"></button>
                <div class="modal-body p-4">
                    <h3 align="center">Creando usuario</h3>
                    <br>
                    <form id="formCrearUsuario">
                        <div class="row g-3">
                            <!-- Campos del formulario -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarNombre1" class="form-label">Primer Nombre</label>
                                <input type="text" class="form-control" id="agregarNombre1" name="agregarNombre1" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarNombre2" class="form-label">Segundo Nombre</label>
                                <input type="text" class="form-control" id="agregarNombre2" name="agregarNombre2" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarApellido1" class="form-label">Primer Apellido</label>
                                <input type="text" class="form-control" id="agregarApellido1" name="agregarApellido1" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarApellido2" class="form-label">Segundo Apellido</label>
                                <input type="text" class="form-control" id="agregarApellido2" name="agregarApellido2" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarDireccion" class="form-label">Direccion</label>
                                <input type="text" class="form-control" id="agregarDireccion" name="agregarDireccion" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="agregarCorreo" class="form-label">Correo </label>
                                <input type="email" class="form-control" id="agregarCorreo" name="agregarCorreo" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="perfil" class="form-label">Perfil</label>
                                <select id="add_perfil" name="add_perfil" class="form-select">

                                    <option value="">Seleccione Perfil</option>
                                    <?php foreach ($perfiles as $p): ?>
                                        <option value="<?= $p->getId(); ?>"><?= $p->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="contraseña" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="agregarContrasena" name="agregarContrasena" required>
                                    <button class="btn btn-outline-secondary" type="button" id="seeButtonA">
                                        <span class="material-symbols-rounded" id="icon">visibility</span>
                                    </button>
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer mt-4 px-0">
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Crear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Usuario -->
    <div class="portfolio-modal modal fade" id="portfolioModal3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content position-relative">
                <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" aria-label="Cerrar" style="top: 10px; right: 10px; z-index: 1051;"></button>
                <div class="modal-body p-4">
                    <h3 align="center">Editando usuario</h3>
                    <br>
                    <form id="formActualizarDatos">
                        <input type="hidden" id="idPersona" name="idPersona">
                        <div class="row g-3">
                            <!-- Campos del formulario de edición -->
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarNombre1" class="form-label">Primer Nombre</label>
                                <input type="text" class="form-control" id="editarNombre1" name="editarNombre1" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarNombre2" class="form-label">Segundo Nombre</label>
                                <input type="text" class="form-control" id="editarNombre2" name="editarNombre2" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarApellido1" class="form-label">Primer Apellido</label>
                                <input type="text" class="form-control" id="editarApellido1" name="editarApellido1" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarApellido2" class="form-label">Segundo Apellido</label>
                                <input type="text" class="form-control" id="editarApellido2" name="editarApellido2" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarDireccion" class="form-label">Direccion</label>
                                <input type="text" class="form-control" id="editarDireccion" name="editarDireccion" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarCorreo" class="form-label">Correo </label>
                                <input type="email" class="form-control" id="editarCorreo" name="editarCorreo" required>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarEstado" class="form-label">Estado</label>
                                <select id="editarEstado" name="editarEstado" class="form-select">

                                    <option value="">Seleccione Estado</option>
                                    <?php foreach ($estados as $e): ?>
                                        <option value="<?= $e->getIdEstado(); ?>"><?= $e->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="editarPerfil" class="form-label">Perfil</label>
                                <select id="editarPerfil" name="editarPerfil" class="form-select">

                                    <option value="">Seleccione Perfil</option>
                                    <?php foreach ($perfiles as $p): ?>
                                        <option value="<?= $p->getId(); ?>"><?= $p->getDescripcion(); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="editarClave" class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="editarClave" name="editarClave" required>
                                    <button class="btn btn-outline-secondary" type="button" id="seeButton">
                                        <span class="material-symbols-rounded" id="icon">visibility</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4 px-0">
                            <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="js/usuarios.js"></script>

<?php } ?>