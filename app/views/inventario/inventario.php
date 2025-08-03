<?php
if ($_SESSION["perfil"] == "1") {
?>

<body id="body-pd">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow rounded-4 text-center">
                    <div class="card-body">
                        <h2 class="card-title mb-3">
                            <i class="bi bi-hourglass-split me-2 text-warning"></i> Sprint pendiente a realizar
                        </h2>
                        <p class="card-text text-muted">Estamos trabajando en ello. ¡Muy pronto tendrás acceso a esta sección!</p>
                        <img src="https://i.blogs.es/16d609/workaholic/450_1000.gif" alt="En progreso" class="img-fluid rounded mt-3">
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<?php
} else if ($_SESSION["perfil"] == "2") {
    
} else {
    header("Location: ?pid=" . base64_encode("views/login/login.php"));
}
?>
