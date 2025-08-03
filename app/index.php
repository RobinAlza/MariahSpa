<?php
session_start();
if (isset($_GET["CerrarSesion"])) {
    session_destroy();
    header("Location: index.php"); // o donde corresponda
    exit();
}

require("models/persona.php");
require("models/estado.php");
require("models/cliente.php");
require("models/usuario.php");
require("models/perfil.php");
require("models/vale.php");
require("models/cita.php");
require("models/producto.php");
require("models/proveedor.php");
require("models/compraProducto.php");
require("models/stockProducto.php");
require("models/salon.php");

$pagesWithOutSession = array(
    "views/landing/landingPage.php",
    "views/landing/sobreNosotros.php",
    "views/landing/proyecto.php",
    "views/login/login.php",
    "views/login/registro.php",
    "views/login/verificarCodigo.php",
    "views/login/recuperar.php",
    "views/login/verificarRegistro.php",
    "views/login/verificarRecuperar.php",
    "views/login/nuevaClave.php",

);;

$pagesWithSession = array(
    "views/home.php",
    "views/perfil/editPerfil.php",
    "views/clientes/clientes.php",
    "views/usuarios/usuarios.php",
    "views/servicios/servicios.php",
    "views/agenda/agenda.php",
    "views/calendario/calendario.php",
    "views/pagos/pago.php",
    "views/facturacion/facturacion.php",
    "views/inventario/inventario.php",
    "views/reportes/reportes.php",

);

// Detecta si la página que se va a cargar es sin sesión o con sesión 
$pid = isset($_GET["pid"]) ? base64_decode($_GET["pid"]) : "views/landing/landingPage.php";
$isLanding = in_array($pid, $pagesWithOutSession) || $pid === "views/landing/landingPage.php";

?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pretti SPA</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/hoja.png" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <!-- Bootstrap 5.3.3 CSS (solo una vez) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- FullCalendar 5.11.5 -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/locales-all.min.js"></script>

    <!--SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <?php if ($isLanding): ?>
        <link rel="stylesheet" href="assets/css/styleLanding.css" />
    <?php else: ?>
        <link rel="stylesheet" href="assets/css/style.css" />
    <?php endif; ?>

    <!-- jQuery (una sola versión actualizada) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>


    <!-- iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Bootstrap Bundle JS (incluye Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
</head>


<body>
    <div id="body-pd">
        <?php
        error_reporting();
        if (!isset($_GET["pid"])) {
            include("views/landing/landingPage.php");
        } else {
            $pid = base64_decode($_GET["pid"]);
            if (in_array($pid, $pagesWithOutSession)) {
                include($pid);
            } else if (in_array($pid, $pagesWithSession)) {
                if (isset($_SESSION["id"])) {
                    include("components/menu.php");
                    include($pid);
                } else {
                    include("views/landing/landingPage.php");
                }
            } else {
                echo "<h1>Error 404</h1>";
            }
        }
        ?>
    </div>
</body>
<script src="js/home.js"></script>

</html>