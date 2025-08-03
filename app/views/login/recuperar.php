<?php
require_once(__DIR__ . '/../../config/mailConfig.php');

if (isset($_POST['recuperarButton'])) {
    $correo = $_POST["recuperarCorreo"];

    $cliente = new Cliente(
        null,
        null,
        null,
        null,
        null,
        null,
        null,
        $correo
    );

    if ($cliente->RecuperarContraseña()) {

        // Generar código de verificación temporal
        $codigo2FA = rand(100000, 999999);
        $_SESSION["codigo_recuperacion"] = $codigo2FA;
        $_SESSION["codigo_expira"] = time() + 300; // 5 minutos

        // Enviar correo
        if (enviarCodigoRecuperar($correo, $codigo2FA)) {
            header("Location: ?pid=" . base64_encode("views/login/verificarRecuperar.php"));
            exit();
        } else {
            $error = true;
            $mensajeError = "No se pudo enviar el correo de verificación.";
        }
    } else {
        $error = true;
        $mensajeError = "Correo no encontrado en el sistema.";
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
                        <form method="post" action="?pid=<?= base64_encode("views/login/recuperar.php") ?>" class="needs-validation" novalidate autocomplete="on">
                            <h1 class="fs-4 card-title fw-bold mb-4">Recuperar Contraseña</h1>

                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico *</label>
                                <input type="email" class="form-control" name="recuperarCorreo" id="recuperarCorreo" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="recuperarButton" class="btn btn-primary max-width">
                                    Recuperar Contraseña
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