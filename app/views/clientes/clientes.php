<?php
if (isset($_SESSION["perfil"])) {
    $perfil = $_SESSION["perfil"];

    require_once __DIR__ . '/../../models/estado.php';
    require_once __DIR__ . '/../../models/cliente.php';

    $esta = new Estado();
    $estados = $esta->consultarTodos();

    $cliente = new Cliente();
    $clientes = $cliente->consultarTodos();
?>
    <div class="container mt-4">
        <?php if ($perfil == 1): ?>
            <h3 class="text-center">Clientes</h3>
            <hr style="border: 2px solid #80EF80;">

            <div class="mb-3">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearCliente">
                    Agregar Cliente
                </button>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Lista de Clientes
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-striped nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Telefono</th>
                                    <th>Correo</th>
                                    <th>Fecha Nacimiento</th>
                                    <th>Estado</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clientes as $clienteActual): ?>
                                    <tr>
                                        <td><?= $clienteActual->NombreCompleto(); ?></td>
                                        <td><?= $clienteActual->getDireccion(); ?></td>
                                        <td><?= $clienteActual->getTelefono(); ?></td>
                                        <td><?= $clienteActual->getCorreo(); ?></td>
                                        <td><?= $clienteActual->getFechaNacimiento(); ?></td>
                                        <td><?= $clienteActual->getEstadoUsuario()->getDescripcion(); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-editar"
                                                data-id="<?= $clienteActual->getIdPersona(); ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalEditarCliente">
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
    <div class="modal fade" id="crearCliente" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Creando Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="formCrearCliente">
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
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
                                    <label for="agregarTelefono" class="form-label">Telefono</label>
                                    <input type="number" class="form-control" id="agregarTelefono" name="agregarTelefono" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="agregarCorreo" class="form-label">Correo </label>
                                    <input type="email" class="form-control" id="agregarCorreo" name="agregarCorreo" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="agregarFechaNacimiento" class="form-label">Fecha Nacieminto</label>
                                    <input type="Date" class="form-control" id="agregarFechaNacimiento" name="agregarFechaNacimiento" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select id="id_estado_usuario" name="id_estado_usuario" class="form-select">

                                        <option value="">Seleccione un tipo de servicio</option>
                                        <?php foreach ($estados as $e): ?>
                                            <option value="<?= $e->getIdEstado(); ?>"><?= $e->getDescripcion(); ?></option>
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
                        </div>
                    </div>
                    <div class="modal-footer mt-4 px-0">
                        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Usuario -->

    <div class="modal fade" id="ModalEditarCliente" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Editando Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="formEditarCliente">
                    <div class="modal-body">
                        <input type="hidden" id="idPersona" name="idPersona">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="nombre1" class="form-label">Primer Nombre</label>
                                    <input type="text" class="form-control" id="nombre1" name="nombre1" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="nombre2" class="form-label">Segundo Nombre</label>
                                    <input type="text" class="form-control" id="nombre2" name="nombre2" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="apellido1" class="form-label">Primer Nombre</label>
                                    <input type="text" class="form-control" id="apellido1" name="apellido1" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="apellido2" class="form-label">Segundo Apellido</label>
                                    <input type="text" class="form-control" id="apellido2" name="apellido2" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="direccion" class="form-label">Direccion</label>
                                    <input type="text" class="form-control" id="direccion" name="direccion" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Telefono</label>
                                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="correo" class="form-label">Correo </label>
                                    <input type="email" class="form-control" id="correo" name="correo" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="fechaNacimiento" class="form-label">Fecha Nacieminto</label>
                                    <input type="Date" class="form-control" id="fechaNacimiento" name="fechaNacimiento" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="id_estado_editar" class="form-label">Estado</label>
                                    <select id="id_estado_editar" name="id_estado_editar" class="form-select">

                                        <option value="">Seleccione un tipo de servicio</option>
                                        <?php foreach ($estados as $e): ?>
                                            <option value="<?= $e->getIdEstado(); ?>"><?= $e->getDescripcion(); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="contraseña" class="form-label">Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                                        <button class="btn btn-outline-secondary" type="button" id="seeButtonE">
                                            <span class="material-symbols-rounded" id="icon">visibility</span>
                                        </button>
                                    </div>
                                </div>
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
    <script src="js/clientes.js">
    </script>
    <script>
        const btnPasswordInput = document.getElementById('seeButtonE');
        btnPasswordInput.addEventListener("click", () => {
            const passwordInput = document.getElementById('contrasena');
            const icon = document.getElementById('icon');

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });

        const btnPasswordAdd = document.getElementById('seeButtonA');
        btnPasswordAdd.addEventListener("click", () => {
            const passwordInput = document.getElementById('agregarContrasena');
            const icon = document.getElementById('icon');

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
    </script>

<?php } ?>