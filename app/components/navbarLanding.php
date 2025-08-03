<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-verde" id="mainNav">
    <div class="container">
        <div class="navbar-logo"></div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars ms-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php?pid=<?php echo base64_encode("views/landing/landingPage.php"); ?>">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?pid=<?php echo base64_encode("views/landing/sobreNosotros.php"); ?>">Sobre Nosotros</a></li>

                <li class="nav-item"><a class="nav-link" href='index.php?pid=<?php echo base64_encode("views/login/registro.php"); ?>'>Registro</a></li>
                            
                 <li class="nav-sesion">
                    <a class="navbar-sesion" href="index.php?pid=<?php echo base64_encode('views/login/login.php'); ?>">
                        <i class="fa-solid fa-circle-user" href="index.php" ></i> Iniciar Sesión
                    </a>
                </li>


            </ul>
        </div>
    </div>
</nav>