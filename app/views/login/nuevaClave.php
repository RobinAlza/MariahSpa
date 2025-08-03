<?php
require_once(__DIR__ . '/../../config/mailConfig.php');

if (isset($_POST['claveButton'])) {
    $nuevaClave = $_POST["nuevaClave"];
    $confirmarClave = $_POST["confirmarClave"];

    if ($nuevaClave !== $confirmarClave) {
        $error = true;
        $mensajeError = "Las contraseñas no coinciden.";
    } else {
        $cliente = new Cliente(null, null, null, null, null, null, null, null, $nuevaClave);

        if ($cliente->restablecerClave()) {
            // Limpia la sesión después de actualizar la contraseña
            unset($_SESSION["codigo_recuperacion"]);
            unset($_SESSION["codigo_expira"]);

            // Mostrar alerta y redirigir con JavaScript
            echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Contraseña actualizada!',
            text: 'Ahora puedes iniciar sesión con tu nueva clave.',
            confirmButtonText: 'Ir al login',
        }).then(() => {
            window.location.href = '?pid=" . base64_encode("views/login/login.php") . "';
        });
    </script>
    ";
            exit();
        } else {
            $error = true;
            $mensajeError = "No se pudo actualizar la contraseña.";
        }
    }
}
?>

<!-- navbar -->
<?php include("components/navbarLanding.php") ?>

<section class="h-100">
    <div class="container h-100">
        <div class="row justify-content-sm-center h-100">
            <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <?php if (isset($error) && $error): ?>
                            <div class="alert alert-danger mt-3" role="alert" id="alertContainer">
                                <p id="alert"><?= $mensajeError ?></p>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="?pid=<?= base64_encode("views/login/nuevaClave.php") ?>" class="needs-validation" novalidate autocomplete="on">
                            <h1 class="fs-4 card-title fw-bold mb-4">Crear Nueva Contraseña</h1>

                            <div class="mb-3">
                                <label for="nuevaClave" class="form-label is-valid is-invalid">Nueva Contraseña *</label>
                                <input type="password" class="form-control" name="nuevaClave" id="nuevaClave" required>
                            </div>

                            <div class="mb-3">
                                <label for="confirmarClave" class="form-label">Confirmar Contraseña *</label>
                                <input type="password" class="form-control is-valid is-invalid" name="confirmarClave" id="confirmarClave" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="claveButton" class="btn btn-primary max-width">
                                    Guardar Contraseña
                                </button>
                            </div>

                            <div class="mt-4 text-center">
                                <a href='index.php?pid=<?= base64_encode("views/login/login.php"); ?>' class="fs-6">Volver al inicio de sesión</a>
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
    document.addEventListener("DOMContentLoaded", function() {
        const nuevaClave = document.getElementById("nuevaClave");
        const confirmarClave = document.getElementById("confirmarClave");

        confirmarClave.addEventListener("input", function() {
            if (confirmarClave.value === "") {
                confirmarClave.classList.remove("is-valid", "is-invalid");
            } else if (confirmarClave.value === nuevaClave.value) {
                confirmarClave.classList.add("is-valid");
                confirmarClave.classList.remove("is-invalid");
            } else {
                confirmarClave.classList.add("is-invalid");
                confirmarClave.classList.remove("is-valid");
            }
        });
    });
</script>