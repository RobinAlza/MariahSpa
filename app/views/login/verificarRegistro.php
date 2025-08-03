<!-- navbar -->
<?php include("components/navbarLanding.php") ?>

<!-- Sección de verificación -->
<section class="h-100 mt-5 d-flex justify-content-center align-items-center" style="min-height: 100vh; background-color: #f7fdfb;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow rounded-4 border-0" style="border-top: 5px solid #6dd1a4;">
                    <div class="card-body p-5">
                        <h4 class="card-title text-center mb-4" style="color: #333; font-weight: 700;">Verificación de Código</h4>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger mt-2"><?= $error ?></div>
                        <?php endif; ?>

                        <!-- Formulario con ID correcto -->
                        <form method="post" id="verificarCodigoForm">
                            <div class="mb-4">
                                <label for="codigo" class="form-label" style="font-weight: 600;">Código recibido por correo</label>
                                <input type="text" class="form-control rounded-3 border border-success-subtle" name="codigo" id="codigo" required>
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


<!-- Script de verificación -->
<script>
    $('#verificarCodigoForm').on('submit', function(e) {
        e.preventDefault(); // Evita recargar la página

        const codigo = $('#codigo').val();

        $.ajax({
            url: 'ajax/verificarRegistrar.php',
            type: 'POST',
            dataType: 'json',
            data: {
                codigo
            },
            success: function(resp) {
                if (resp.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Código verificado!',
                        text: resp.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'Continuar'
                    }).then(() => {
                        window.location.href = '?pid=<?= base64_encode("views/login/login.php"); ?>';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: resp.message || "Código incorrecto.",
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error del servidor',
                    text: "No se pudo verificar el código. Intenta más tarde.",
                    footer: `<small>${error}</small>`,
                    confirmButtonColor: '#d33'
                });
            }
        });
    });
</script>