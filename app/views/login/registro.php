<!-- navbar -->
<?php
include("components/navbarLanding.php");
?>
<style>
    .campo-error {
        border: 2px solid red !important;
        background-color: #ffe6e6;
    }
</style>

<section class="h-100">
    <div class="container h-100">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-12 col-lg-10">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h1 class="fs-4 card-title fw-bold mb-4 text-center">Registro de Usuario</h1>
                        <form method="post" action="?pid=<?= base64_encode("views/login/registro.php") ?>" class="needs-validation" novalidate autocomplete="on" id="formRegistrarUsuario">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre1" class="form-label">Primer Nombre</label>
                                    <input type="text" class="form-control" name="nombre1" id="nombre1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nombre2" class="form-label">Segundo Nombre</label>
                                    <input type="text" class="form-control" name="nombre2" id="nombre2" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="apellido1" class="form-label">Primer Apellido</label>
                                    <input type="text" class="form-control" name="apellido1" id="apellido1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="apellido2" class="form-label">Segundo Apellido</label>
                                    <input type="text" class="form-control" name="apellido2" id="apellido2" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="correo" class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control" name="correo" id="correo" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="number" class="form-control" name="telefono" id="telefono" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                    <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" name="direccion" id="direccion" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password1" class="form-label">Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password1" id="password1" required>
                                        <button class="btn btn-outline-secondary" type="button" id="seeButton1">
                                            <span class="material-symbols-rounded" id="icon1">visibility</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password2" class="form-label">Confirmar Contraseña</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password2" id="password2" required>
                                        <button class="btn btn-outline-secondary" type="button" id="seeButton2">
                                            <span class="material-symbols-rounded" id="icon2">visibility</span>
                                        </button>
                                    </div>
                                </div>
                                <!--
                                <div class="col-md-12 my-3 d-flex justify-content-center">
                                    <div class="d-flex flex-column flex-sm-row align-items-center gap-2">
                                        <label class="form-check-label mb-0" for="checkMadreR">¿Eres Madre?</label>
                                        <input class="form-check-input" type="checkbox" id="checkMadreR" style="margin-top: 2px;">
                                        <span class="text-muted small">(Marca si tienes hijos)</span>
                                    </div>
                                </div> -->
                            </div>

                            <!-- Mensaje de error -->
                            <div id="error-message" class="text-danger mb-3" style="display: none;">Las contraseñas no coinciden</div>

                            <!-- Botones -->
                            <div class="d-flex justify-content-center">
                                <button type="button" name="registerButton" class="btn btn-primary btn-lg" onclick="registrarse()">Agregar</button>
                            </div>

                            <!-- Enlace inferior -->
                            <div class="mt-4 text-center">
                                <a href='index.php?pid=<?= base64_encode("views/login/login.php"); ?>' class="fs-6">¿Ya tienes cuenta? Inicia sesión</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include("components/footer.php") ?>
<script>
    // Mostrar/ocultar contraseña 1
    const btnPassword1 = document.getElementById('seeButton1');
    btnPassword1.addEventListener("click", () => {
        const passwordInput = document.getElementById('password1');
        const icon = document.getElementById('icon1');
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    });

    // Mostrar/ocultar contraseña 2
    const btnPassword2 = document.getElementById('seeButton2');
    btnPassword2.addEventListener("click", () => {
        const passwordInput = document.getElementById('password2');
        const icon = document.getElementById('icon2');
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
    });


    function registrarse() {
        const nombre1Input = document.getElementById("nombre1");
        const nombre2Input = document.getElementById("nombre2");

        const apellido1Input = document.getElementById("apellido1");
        const apellido2Input = document.getElementById("apellido2");

        const emailInput = document.getElementById("correo");
        const telefonoInput = document.getElementById("telefono");
        const direccionInput = document.getElementById("direccion");
        const fechaInput = document.getElementById("fecha_nacimiento");
        const password1Input = document.getElementById("password1");
        const password2Input = document.getElementById("password2");

        const campos = [nombre1Input, nombre2Input, apellido1Input, apellido2Input, emailInput, telefonoInput, direccionInput, fechaInput, password1Input, password2Input];
        campos.forEach(campo => {
            campo.classList.remove("campo-error");
            campo.placeholder = "";
        });

        let error = false;

        if (nombre1Input.value.trim() === "") {
            nombre1Input.classList.add("campo-error");
            nombre1Input.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (nombre2Input.value.trim() === "") {
            nombre2Input.classList.add("campo-error");
            nombre2Input.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (apellido1Input.value.trim() === "") {
            apellido1Input.classList.add("campo-error");
            apellido1Input.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (apellido2Input.value.trim() === "") {
            apellido2Input.classList.add("campo-error");
            apellido2Input.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (emailInput.value.trim() === "" || !emailInput.value.includes("@")) {
            emailInput.classList.add("campo-error");
            emailInput.placeholder = "Correo inválido";
            error = true;
        }
        if (telefonoInput.value.trim() === "") {
            telefonoInput.classList.add("campo-error");
            telefonoInput.placeholder = "el numero de ceular es requerido";
            error = true;
        }
        if (fechaInput.value.trim() === "") {
            fechaInput.classList.add("campo-error");
            fechaInput.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (direccionInput.value.trim() === "") {
            direccionInput.classList.add("campo-error");
            direccionInput.placeholder = "Este campo es obligatorio";
            error = true;
        }
        if (password1Input.value.trim() === "") {
            password1Input.classList.add("campo-error");
            password1Input.placeholder = "Contraseña requerida";
            error = true;
        }
        if (password2Input.value.trim() === "") {
            password2Input.classList.add("campo-error");
            password2Input.placeholder = " Confirmacion Contraseña requerida";
            error = true;
        }


        // Validación: si las contraseñas no coinciden
        if (password1Input.value.trim() !== "" && password2Input.value.trim() !== "") {
            if (password1Input.value !== password2Input.value) {
                document.getElementById("error-message").style.display = "block";
                password2Input.classList.add("campo-error"); // marca el campo de confirmación
                error = true;
            } else {
                document.getElementById("error-message").style.display = "none";
            }
        }


        if (error) return false;
        const formulario = $("#formRegistrarUsuario").serialize();
        $.ajax({
            url: 'ajax/registrarUsuario.php',
            type: 'POST',
            data: formulario,
            success: function(resp) {
                if (resp.success) {
                    // Redirige a vista de verificación de código
                    window.location.href = '?pid=<?= base64_encode("views/login/verificarRegistro.php"); ?>';
                } else {
                    alert(resp.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX:", error);
                alert("Error al enviar código.");
            }
        });
    }
</script>