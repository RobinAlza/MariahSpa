<?php
require_once(__DIR__ . '/../../config/mailConfig.php');

if (isset($_POST['sendButton'])) {
    $correo = $_POST["email"];
    $clave = ($_POST["password"]);

    $persona = new Usuario(
        null,
        null,
        null,
        null,
        null,
        null,
        $correo,
        $clave
    );

    if ($persona->autenticar()) {
        $_SESSION["id"] = $persona->getIdPersona();
        $persona->consultarPorId($_SESSION["id"]);
        $_SESSION["perfil"] = $persona->getPerfil();
        // Generar código 2FA
        $codigo2FA = rand(100000, 999999);
        $_SESSION["codigo_2fa"] = $codigo2FA;
        $_SESSION["codigo_expira"] = time() + 300; // 5 minutos

        // Enviar correo con PHPMailer
        if (enviarCodigo2FA($correo, $codigo2FA)) {
            header("Location: ?pid=" . base64_encode("views/login/verificarCodigo.php"));
            exit();
        } else {
            $error = true;
            $mensajeError = "No se pudo enviar el correo de verificación.";
        }
    } else {
        $cliente = new Cliente(
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            $correo,
            $clave
        );
        if ($cliente->autenticar()) {
            $_SESSION["id"] = $cliente->getIdPersona();
            $cliente->consultarPorId($_SESSION["id"]);
            $_SESSION["perfil"] = 3;

            // Generar código 2FA
            $codigo2FA = rand(100000, 999999);
            $_SESSION["codigo_2fa"] = $codigo2FA;
            $_SESSION["codigo_expira"] = time() + 300; // 5 minutos

            // Enviar correo con PHPMailer
            if (enviarCodigo2FA($correo, $codigo2FA)) {
                header("Location: ?pid=" . base64_encode("views/login/verificarCodigo.php"));
                exit();
            } else {
                $error = true;
                $mensajeError = "No se pudo enviar el correo de verificación.";
            }
        } else {
            echo "no autenticado";

            $error = true;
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
                <div class="text-center">
                    <!-- <img src="./img/" alt="logo" width="150">-->
                </div>
                <div class="card shadow-lg">
                    <div class="card-body p-5">

<!--Thomas -->
<div class=" mt-3 d-flex align-items-center justify-content-end">
    <a href="index.php" class="navbar-logoLogin"></a>
</div>


<!--Thomas -->
                        <form method="post" action="?pid=<?= base64_encode("views/login/login.php") ?>" class="needs-validation" novalidate="" autocomplete="on">
                            <h1 class="titulo">Inicio Sesion</h1>
                            <?php if (isset($error) && $error): ?>
                                <div class="alert alert-danger mt-3" role="alert" id="alertContainer">
                                    <p id="alert">Error en el inicio de sesión. Verifique credenciales</p>
                                </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="mb-3 text-muted" for="email">Correo Electrónico</label>
                                <input name="email" type="email" class="form-control" required autofocus>
                            </div>
                            <label class="mb-3 text-muted" for="passwordInput">Contraseña</label>
                            <div class="input-group mb-3">
                                <input id="passwordInput" name="password" type="password" class="form-control">
                                <button class="btn btn-outline-secondary" type="button" id="seeButton">
                                    <span class="material-symbols-rounded" id="icon">visibility</span>
                                </button>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="sendButton" class="btn btn-primary max-width">
                                    Iniciar Sesion
                                </button>
                            </div>
                            <div class="mt-4 text-center">
                                <a href='index.php?pid=<?php echo base64_encode("views/login/recuperar.php"); ?>' class="titulo">Recuperar contraseña</a>
                                <a href='index.php?pid=<?php echo base64_encode("views/login/registro.php"); ?>' class="titulo">Registrarme</a>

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
    const btnPasswordInput = document.getElementById('seeButton');
    btnPasswordInput.addEventListener("click", () => {
        const passwordInput = document.getElementById('passwordInput');
        const icon = document.getElementById('icon');

        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        icon.textContent = isPassword ? 'visibility_off' : 'visibility';
    });
</script>