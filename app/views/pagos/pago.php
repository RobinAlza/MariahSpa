<?php
if (isset($_SESSION["perfil"])) {
    $perfil = $_SESSION["perfil"];

    $admin = new Usuario($_SESSION["id"]);


    $vale = new Vale();
    $vales = $vale->consultarTodos();

    $compra = new CompraProducto();
    $compras = $compra->consultarTodos();

    $traba = new Usuario();
    $trabas = $traba->consultarTodosT();
    echo  $admin->getIdPersona();

    $produc = new Producto();
    $prodcutos = $produc->consultarTodos();

    $produc = new Proveedor();
    $proveedores = $produc->consultarTodos();


?>

    <div class="container mt-4">
        <div class="container my-5">
            <div class="row justify-content-center">
                <!-- Navegación de pestañas -->
                <div class="col-12 mb-4">
                    <div class="nav nav-pills flex-column flex-md-row justify-content-center gap-2" id="miTab" role="tablist">
                        <button class="nav-link active" id="servicios-tab" data-bs-toggle="pill"
                            data-bs-target="#servicios" type="button" role="tab"
                            aria-controls="servicios" aria-selected="true">
                            <i class="bi bi-credit-card me-1"></i> Pago de Insumos
                        </button>
                        <button class="nav-link" id="otra-tab" data-bs-toggle="pill"
                            data-bs-target="#otra" type="button" role="tab"
                            aria-controls="otra" aria-selected="false">
                            <i class="bi bi-receipt-cutoff me-1"></i> Vales
                        </button>
                    </div>
                </div>


                <!-- Contenido de pestañas -->
                <div class="col-12 col-lg-11">
                    <div class="tab-content border rounded shadow-sm p-4 bg-white" id="miTabContent">

                        <!-- Pago de Insumos -->
                        <div class="tab-pane fade show active" id="servicios" role="tabpanel" aria-labelledby="servicios-tab">
                            <h3 class="text-center mb-3">PAGOS</h3>
                            <div class="text-end mb-3">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearPago">Crear Pago</button>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-table me-1"></i> Servicios
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="datatablesSimple" class="table table-striped nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>id</th>
                                                    <th>Producto</th>
                                                    <th>Proveedor</th>
                                                    <th>Valor Unitario</th>
                                                    <th>Cantidad</th>
                                                    <th>Total</th>
                                                    <th>Fecha Compra</th>
                                                    <th>Observacion</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($compras as $c): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($c->getIdCompraProducto()); ?></td>
                                                        <td><?= htmlspecialchars($c->getIdProducto()); ?></td>
                                                        <td><?= htmlspecialchars($c->getIdProveedor()); ?></td>
                                                        <td><?= htmlspecialchars(number_format($c->getValorUnitario(), 2)); ?></td>
                                                        <td><?= htmlspecialchars($c->getCantidad()); ?></td>
                                                        <td><?= htmlspecialchars(number_format($c->getTotal(), 2)); ?></td>
                                                        <td><?= htmlspecialchars($c->getFechaCompra()); ?></td>
                                                        <td><?= htmlspecialchars($c->getObservacion()); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vales -->
                        <div class="tab-pane fade" id="otra" role="tabpanel" aria-labelledby="otra-tab">
                            <h3 class="text-center mb-3">VALES</h3>
                            <div class="text-end mb-3">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#crearVale">Crear Vale</button>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-table me-2"></i> Vales
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="datatablesServiciosAsignados" class="table table-striped table-bordered nowrap w-100">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>id Vale</th>
                                                    <th>Fecha creacion</th>
                                                    <th>Valor</th>
                                                    <th>Observacion</th>
                                                    <th>Usuario Solicita</th>
                                                    <th>Usuario Autoriza</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($vales as $v): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($v->getIdVale()); ?></td>
                                                        <td><?= htmlspecialchars($v->getFechaHora()); ?></td>
                                                        <td><?= htmlspecialchars(number_format($v->getValor(), 2)); ?></td>
                                                        <td><?= htmlspecialchars($v->getObservacion()); ?></td>
                                                        <td><?= htmlspecialchars($v->getUsuarioSolicita()); ?></td>
                                                        <td><?= htmlspecialchars($v->getUsuarioAutoriza()); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>



    <?php
} else {
    echo "<h1>Acceso denegado. Sesión no iniciada.</h1>";
}
    ?>

    <!-- Modal para Crear Vale -->
    <div class="modal fade" id="crearVale" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Creando Vale</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="formCrearVale">
                    <div class="modal-body">
                        <div class="container-fluid">
                            <input type="hidden" name="userA" id="userA" value="<?= $admin->getIdPersona() ?>">

                            <div class="row g-4 mb-4">
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="userT" class="form-label">Colaborador</label>
                                    <select class="form-select" id="userT" name="userT" required>
                                        <option value="">Seleccione Usuario del Vale</option>
                                        <?php foreach ($trabas as $trabaActual): ?>
                                            <option value="<?= $trabaActual->getIdPersona(); ?>">
                                                <?= $trabaActual->NombreCompleto(); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <label for="valor" class="form-label">Valor</label>
                                    <input type="number" class="form-control" id="valor" name="valor" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="descripcion" class="form-label">Descripción</label>
                                    <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column flex-md-row justify-content-between">
                        <button type="button" class="btn btn-secondary  mb-2 mb-md-0 me-md-2" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary ">Crear Vale</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Crear Pago -->
    <div class="modal fade" id="crearPago" tabindex="-1" aria-labelledby="modalTituloEditar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center" id="modalTituloEditar">Crear Pago</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form id="formCrearPago">
                    <div class="modal-body">
                        <div class="container-fluid">
                            <hr class="my-4">

                            <div id="serviciosContainer">
                                <div class="row g-4 servicio-bloque border p-4 rounded position-relative mb-4 bg-light shadow-sm mt-4">
                                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 eliminar-bloque" aria-label="Eliminar"></button>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-muted mb-1">Tipo de servicio</label>
                                        <select class="form-select" id="proveedor" name="proveedor[]" required>
                                            <option value="">Seleccione Proveedor...</option>
                                            <?php foreach ($proveedores as $trabaProveedor): ?>
                                                <option value="<?= $trabaProveedor->getIdProveedor(); ?>">
                                                    <?= $trabaProveedor->getNombreProvedor(); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-muted mb-1">Tipo de servicio</label>
                                        <select class="form-select" id="producto" name="producto[]" required>
                                            <option value="">Seleccione Producto...</option>
                                            <?php foreach ($prodcutos as $trabaProdcutos): ?>
                                                <option value="<?= $trabaProdcutos->getIdProducto(); ?>">
                                                    <?= $trabaProdcutos->getNombre(); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-muted mb-1">Valor Unitario</label>
                                        <input type="number" class="form-control" id="valor" name="valor[]" required>

                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="cantidad" class="form-label text-muted mb-1">Cantidad</label>
                                        <input type="number" class="form-control" id="cantidad" name="cantidad[]" required>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="observacion" class="form-label text-muted mb-1">Observacion</label>
                                            <textarea class="form-control" name="observacion[]" rows="3" placeholder="Añade cualquier observación relevante aquí"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center mt-3">
                                <button type="button" class="btn btn-outline-primary btn-lg rounded-pill px-4" id="agregarPago">
                                    <i class="bi bi-plus-circle-fill me-2"></i> Añadir otro Pago
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-end p-3 border-top-0">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-save-fill me-2"></i>Guardar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/pago.js"></script>