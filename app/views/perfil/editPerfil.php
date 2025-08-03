<?php
if (isset($_SESSION["perfil"]) && $_SESSION["perfil"] == 3) {
    $perfil = $_SESSION["perfil"];

    $cliente = new Cliente($_SESSION['id']);
    $clientes = $cliente->consultarPorIdCliente();
} else {
    $cliente = new Usuario($_SESSION['id']);
    $clientes = $cliente->consultarPorIdUsuario();
}
?>

<body id="body-pd">
    <!--Container Main-->
    <!--Container Main-->
    <div class="container my-5">
        <h3 class="mb-4 text-center fw-bold text-success-emphasis">Editar Perfil</h3>

        <div class="card border-0 shadow rounded-4">
            <div class="card-header text-center fw-semibold text-white" style="background-color: #6dd1a4;">
                ✨ Actualizar Información Personal
            </div>

            <form class="row g-4 p-4" id="formPerfil" method="post">
                <input type="hidden" class="form-control" id="idPersona" name="idPersona" value="<?= $cliente->getIdPersona(); ?>">

                <!-- Nombres -->
                <div class="col-md-6">
                    <label for="inputNombres1" class="form-label">Primer Nombre</label>
                    <input type="text" class="form-control form-control-lg" id="inputNombres1" name="inputNombres1" value="<?= $cliente->getNombre1(); ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label for="inputNombres2" class="form-label">Segundo Nombre</label>
                    <input type="text" class="form-control form-control-lg" id="inputNombres2" name="inputNombres2" value="<?= $cliente->getNombre2(); ?>" readonly>
                </div>

                <!-- Apellidos -->
                <div class="col-md-6">
                    <label for="inputApellido1" class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control form-control-lg" id="inputApellido1" name="inputApellido1" value="<?= $cliente->getApellido1(); ?>" readonly>
                </div>
                <div class="col-md-6">
                    <label for="inputApellido2" class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control form-control-lg" id="inputApellido2" name="inputApellido2" value="<?= $cliente->getApellido2(); ?>" readonly>
                </div>

                <!-- Solo si es cliente -->
                <?php if ($_SESSION["perfil"] == 3) { ?>
                    <div class="col-md-6">
                        <label for="inputFecha" class="form-label">Fecha Nacimiento</label>
                        <input type="date" class="form-control form-control-lg" id="inputFecha" name="inputFecha" value="<?= $cliente->getFechaNacimiento(); ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="inputTelefono" class="form-label">Teléfono</label>
                        <input type="number" class="form-control form-control-lg" id="inputTelefono" name="inputTelefono" value="<?= $cliente->getTelefono(); ?>" readonly>
                    </div>
                <?php } ?>

                <div class="col-md-6">
                    <label for="inputDireccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control form-control-lg" id="inputDireccion" name="inputDireccion" value="<?= $cliente->getDireccion(); ?>" readonly>
                </div>

                <div class="col-md-6">
                    <label for="inputEmail" class="form-label">Correo Electrónico</label>
                    <input type="email" class="form-control form-control-lg" id="inputEmail" name="inputEmail" value="<?= $cliente->getCorreo(); ?>" readonly>
                </div>
                <!-- Cambio contraseña -->
                <div class="col-md-12">
                    <div class="form-check form-switch d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" id="checkActualizarContrasena" disabled>
                        <label class="form-check-label me-4" for="checkActualizarContrasena">¿Actualizar contraseña?</label>
                        <span class="text-muted small">(Marca si deseas cambiar tu contraseña)</span>
                    </div>
                </div>

                <div class="col-md-12" id="grupoContrasena" style="display: none;">
                    <label for="inputPassword" class="form-label">Nueva Contraseña</label>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-lg" id="inputPassword" name="inputPassword" placeholder="Actualiza tu contraseña" value="<?= $cliente->getClave(); ?>" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="seeButton">
                            <span class="material-symbols-rounded" id="icon">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Botones -->
                <div class="col-12 text-center">
                    <button type="button" class="btn btn-outline-primary col-md-4 me-2" id="btnEditar">
                        ✏️ Editar
                    </button>
                    <button type="submit" class="btn col-md-4 text-white" style="background-color: #6dd1a4;" id="btnGuardar" disabled>
                        💾 Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>


    <script>
        // Mostrar/ocultar campo contraseña según el checkbox
        document.getElementById('checkActualizarContrasena').addEventListener('change', function() {
            const grupo = document.getElementById('grupoContrasena');
            const input = document.getElementById('inputPassword');

            if (this.checked) {
                grupo.style.display = 'flex';
                input.removeAttribute('readonly');
            } else {
                grupo.style.display = 'none';
                input.setAttribute('readonly', true);
                input.value = ''; // Limpiar si deseas
            }
        });

        // Alternar visibilidad del input contraseña
        document.getElementById('seeButton').addEventListener("click", () => {
            const passwordInput = document.getElementById('inputPassword');
            const icon = document.getElementById('icon');

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });

        document.getElementById('btnEditar').addEventListener('click', function() {
            // Habilitar todos los inputs del formulario (excepto campos ocultos)
            const formInputs = document.querySelectorAll('#formPerfil input');
            formInputs.forEach(input => {
                if (input.type !== 'hidden') {
                    input.removeAttribute('readonly');
                    input.removeAttribute('disabled'); // <-- Esto habilita el checkbox si estaba deshabilitado
                }
            });

            // Habilitar el checkbox específicamente si lo tienes deshabilitado
            const checkbox = document.getElementById('checkActualizarContrasena');
            if (checkbox) {
                checkbox.disabled = false;
            }

            // Habilitar el botón de guardar
            document.getElementById('btnGuardar').disabled = false;
        });


        // Manejo del botón "Guardar"
        // Manejo del botón "Guardar"
        $("#formPerfil").on("submit", function(e) {
            e.preventDefault(); // Evita recarga

            $.ajax({
                type: "POST",
                url: "ajax/actualizarPerfil.php",
                data: $(this).serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Actualizado',
                            text: 'Información actualizada correctamente.',
                            confirmButtonColor: '#198754'
                        }).then(() => {
                            // Bloquear todos los inputs (readonly)
                            $("#formPerfil input").each(function() {
                                if (this.type !== 'hidden') {
                                    $(this).prop("readonly", true);
                                    $(this).prop("disabled", this.id === "checkActualizarContrasena"); // Deshabilitar solo el checkbox
                                }
                            });

                            // Deshabilitar botón de guardar
                            $("#btnGuardar").prop("disabled", true);

                            // Restaurar el estado del checkbox de contraseña
                            const checkbox = document.getElementById('checkActualizarContrasena');
                            checkbox.checked = false;
                            checkbox.disabled = true;

                            // Ocultar y limpiar grupo de contraseña
                            const grupo = document.getElementById('grupoContrasena');
                            const input = document.getElementById('inputPassword');
                            grupo.style.display = 'none';
                            input.setAttribute('readonly', true);
                            input.type = 'password'; // Asegura que vuelva a modo password
                            document.getElementById('icon').textContent = 'visibility'; // Restablece ícono
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error al actualizar la información.',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo completar la petición.',
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });
    </script>
</body>