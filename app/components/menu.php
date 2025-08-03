<?php
$route = base64_decode($_GET['pid']);
?>
<html lang="es">

</html>
<header class="header" id="header">
    <div class="header_toggle" id="header-toggle">
        <span class="material-symbols-rounded">Menu</span>
    </div>
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle d-flex align-items-center justify-content-center" type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="header_img d-flex align-items-center">
                <!--<img src="" alt="User Image" id="userImage" class="rounded-circle me-2" style="width: 40px; height: 40px;">-->
            </div>
            <?php
            if ($_SESSION["perfil"] == 3) {
                // Es cliente
                $cliente = new Cliente($_SESSION["id"]);
                $cliente->consultarPorId();
                echo '<p class="user-name m-0 ms-2 text-center">' . $cliente->NombreCompleto() . '</p>';
            } else {
                // Es usuario
                $usuario = new Usuario($_SESSION["id"]);
                $usuario->consultarPorId();
                echo '<p class="user-name m-0 ms-2 text-center">' . $usuario->NombreCompleto() . '</p>';
            }
            ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="dropdownMenuButton2">
            <li><a class="dropdown-item d-flex align-items-center justify-content-center" href="?pid=<?= base64_encode("views/perfil/editPerfil.php") ?>">Edit Perfil</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item d-flex align-items-center justify-content-center" href="?pid=<?= base64_encode("views/landing/landingPage.php") ?>">Logout</a></li>
        </ul>
    </div>
</header>
<div class="l-navbar" id="nav-bar">
    <nav class="nav">
        <div>
            <a href="?pid=<?= base64_encode("views/home.php") ?>" class="nav_logo">
                <span class="material-symbols-rounded nav_logo-icon">layers</span>
                <span class="nav_logo-name">MARIAH</span>
            </a>
            <div class="nav_list">
                <!-- Home -->
                <a href="?pid=<?= base64_encode("views/home.php") ?>" class="nav_link <?= ($route == "views/home.php") ? "active" : "" ?>">
                    <span class="material-symbols-rounded nav_icon">Home</span>
                    <span class="nav_name">Home</span>
                </a>
                <?php
                if ($_SESSION["perfil"] == 3 || $_SESSION["perfil"] == 2 ) {

                    // Es cliente
                    $cliente = new Cliente($_SESSION["id"]);
                    $cliente->consultarPorId();
                ?>
                    <a href="?pid=<?= base64_encode("views/perfil/editPerfil.php") ?>" class="nav_link <?= ($route == "views/perfil/editPerfil.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">manage_accounts</span>
                        <span class="nav_name">Perfil Personal</span>
                    </a>
                <?php
                } else {
                    // Es usuario
                    $usuario = new Usuario($_SESSION["id"]);
                    $usuario->consultarPorId();
                ?>
                    <a href="?pid=<?= base64_encode("views/usuarios/usuarios.php") ?>" class="nav_link <?= ($route == "views/usuarios/usuarios.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">person</span>
                        <span class="nav_name">Usuarios</span>
                    </a>
                    <a href="?pid=<?= base64_encode("views/clientes/clientes.php") ?>" class="nav_link <?= ($route == "views/clientes/clientes.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">patient_list</span>
                        <span class="nav_name">Clientes</span>
                    </a>
                    <a href="?pid=<?= base64_encode("views/servicios/servicios.php") ?>" class="nav_link <?= ($route == "views/servicios/servicios.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">spa</span>
                        <span class="nav_name">Servicios</span>
                    </a>
                    <a href="?pid=<?= base64_encode("views/pagos/pago.php") ?>" class="nav_link <?= ($route == "views/pagos/pago.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">paid</span>
                        <span class="nav_name">Pagos</span>
                    </a>
                    <!-- Facturación -->
                    <a href="?pid=<?= base64_encode("views/facturacion/facturacion.php") ?>" class="nav_link <?= ($route == "views/facturacion/facturacion.php") ? "active" : "" ?>">
                        <span class="material-symbols-rounded nav_icon">payments</span>
                        <span class="nav_name">Facturación</span>
                    </a>

                <?php
                }
                ?>
                <a href="?pid=<?= base64_encode("views/agenda/agenda.php") ?>" class="nav_link <?= ($route == "views/agenda/agenda.php") ? "active" : "" ?>">
                    <span class="material-symbols-rounded nav_icon">content_paste</span>
                    <span class="nav_name">Agenda</span>
                </a>

            </div>

        </div>
    </nav>
</div>

<script>
    function toggleSubmenu() {
        const submenu = document.getElementById("submenuServicios");
        const arrow = document.getElementById("arrowServicios");

        const isVisible = submenu.style.display === "flex";
        submenu.style.display = isVisible ? "none" : "flex";
        arrow.classList.toggle("rotate", !isVisible);
    }
</script>