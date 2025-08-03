<?php

if (isset($_POST['verificarCodigo'])) {
    $codigoIngresado = $_POST['codigoIngresado'];

    if (
        isset($_SESSION['codigo_recuperacion']) &&
        $codigoIngresado == $_SESSION['codigo_recuperacion'] &&
        time() < $_SESSION['codigo_expira']
    ) {
        // Código válido
        unset($_SESSION['codigo_recuperacion'], $_SESSION['codigo_expira']);
        header("Location: ?pid=" . base64_encode("views/login/nuevaClave.php"));
        exit();
    } else {
        $error = "Código incorrecto o expirado.";
    }
}
?>
<!-- navbar -->
<?php include("components/navbarLanding.php") ?>
<section class="h-100 mt-5 d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f7fdfb;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow rounded-4 border-0" style="border-top: 5px solid #6dd1a4;">
                    <div class="card-body p-5">
                        <h4 class="card-title text-center mb-4" style="color: #333; font-weight: 700;">Verificación de Código de recupracion</h4>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger mt-2"><?= $error ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-4">
                                <label for="codigoIngresado" class="form-label" style="font-weight: 600;">Código recibido por correo *</label>
                                <input type="text" class="form-control rounded-3 border border-success-subtle" name="codigoIngresado" required>
                            </div>
                            <button type="submit" name="verificarCodigo" class="btn w-100 py-2 text-white" style="background-color: #6dd1a4; font-weight: 600;">
                                Verificar
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<?php include("components/footer.php") ?>