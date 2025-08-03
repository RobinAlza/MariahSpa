 <?php
    include("components/navbarLanding.php")
    ?>
    <!-- Masthead-->
<!-- Botón antes del carrusel -->
</div>
<a class="btn btn-primary btn-xl text-uppercase" href="#services">CONOCE NUESTRA EXPERIENCIA</a>
</div>

<!-- Carrusel Bootstrap -->
<div id="carruselPretti" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
  <!-- Indicadores -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carruselPretti" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carruselPretti" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carruselPretti" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <div class="carousel-item active fondo1">
      <div class="carousel-caption d-none d-md-block text-white">
           <a class="btn btn-primary btn-xl text-uppercase" href="#services">CONOCE NUESTRA EXPERIENCIA</a>
      </div>
    </div>
    <div class="carousel-item fondo2">
      <div class="carousel-caption d-none d-md-block text-white">
           <a class="btn btn-primary btn-xl text-uppercase" href="#services">CONOCE NUESTRA EXPERIENCIA</a>
      </div>
    </div>
    <div class="carousel-item fondo3">
      <div class="carousel-caption d-none d-md-block text-white">
           <a class="btn btn-primary btn-xl text-uppercase" href="#services">CONOCE NUESTRA EXPERIENCIA</a>
      </div>
    </div>
  </div>

  <!-- Controles -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carruselPretti" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carruselPretti" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Siguiente</span>
  </button>
</div>

<!-- Asegúrate de que el header se cierre fuera del carrusel -->
</header>

    <!-- Services-->
    <section class="page-section" id="services">
      <div class="container">
        <!-- Título -->
        <div class="text-center mb-5">
<h2 class="section-heading text-uppercase text-center mb-5">NUESTRAS ESPECIALIDADES </h2>
          <hr class="w-25 mx-auto">
        </div>

              <!-- Servicios -->
          <div class="row gy-4 text-center">
            
            <!-- Servicio 1 -->
            <div class="col-12 col-md-4 mb-4">
              <div class="servicio-box position-relative text-center p-4 border rounded-4 shadow-sm"
                  style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                  onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.2)'"
                  onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">

                <img src="assets/img/landing/corazon.png" alt="corazon decorativo" class="corazon">
                <img src="assets/img/landing/pesta1.jpg" class="img-fluid rounded-circle mb-3"
                    style="width: 170px; height: 180px; object-fit: cover;" alt="Extensiones de pestañas">
                <h4 class="section-heading">Pestañas</h4>
                <p class="text-muted px-3">¿Sueñas con una mirada cautivadora? Nuestras expertas en pestañas transformarán tus ojos...</p>
                <div class="stars" style="color: #28a745; font-size: 1.2rem;">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                </div>
              </div>
            </div>

            <!-- Servicio 2 -->
            <div class="col-12 col-md-4 mb-4">
              <div class="servicio-box position-relative text-center p-4 border rounded-4 shadow-sm"
                  style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                  onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.2)'"
                  onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">

                <img src="assets/img/landing/corazon.png" alt="corazon decorativo" class="corazon">
                <img src="https://content.clara.es/medio/2025/05/13/diseno-de-unas-decoradas-con-margaritas-primavera-2025_5fcccea2_250513173151_800x1000.webp"
                    class="img-fluid rounded-circle mb-3"
                    style="width: 170px; height: 180px; object-fit: cover;" alt="Uñas decoradas">
                <h4 class="section-heading">Uñas y Pies</h4>
                <p class="text-muted px-3">¡Transforma tus manos y pies en obras de arte! Te ofrecemos servicios de uñas de lujo con higiene impecable, técnicas innovadoras y un ambiente relajante.</p>
                <div class="stars" style="color: #28a745; font-size: 1.2rem;">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                </div>
              </div>
            </div>

            <!-- Servicio 3 -->
            <div class="col-12 col-md-4 mb-4">
              <div class="servicio-box position-relative text-center p-4 border rounded-4 shadow-sm"
                  style="transition: transform 0.3s ease, box-shadow 0.3s ease;"
                  onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.2)'"
                  onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.1)'">

                <img src="assets/img/landing/corazon.png" alt="corazon decorativo" class="corazon">
                <img src="assets/img/landing/micropigmentacion.jpg"
                    class="img-fluid rounded-circle mb-3"
                    style="width: 170px; height: 180px; object-fit: cover;" alt="Micropigmentación de cejas">
                <h4 class="section-heading">Micropigmentación de Cejas</h4>
                <p class="text-muted px-3">¿Cansada de dibujar tus cejas cada mañana? Imagina despertar con unas cejas perfectamente definidas...</p>
                <div class="stars"  style="color: #28a745; font-size: 1.2rem;">
                  <i class="fas fa-star">        </i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
              </div>
            </div>

          </div>


        <!-- Botón de WhatsApp -->
      

    <a href="https://wa.me/573103375279" target="_blank" class="btn-wsp">
  <i class="fa-brands fa-whatsapp"></i> Quiero agendar mi cita
</a>


    <!-- Portfolio Grid-->
    <section class="page-section bg-light" id="portfolio">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">NUESTROS SERVICIOS</h2>
                <hr>
            </div>
            <div class="row">
                <div class="col-lg-4 col-sm-6 mb-4">
                    <!-- Portfolio item 1-->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal1">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/landing/micro1.PNG" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Micropigmentacion</div>
                            <div class="portfolio-caption-subheading text-muted">(cejas, ojos, labios)</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <!-- Portfolio item 2 -->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal5">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/landing/pesta2.PNG" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Lifting de pestañas</div>
                            <div class="portfolio-caption-subheading text-muted">Pestañas de otro nivel!</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4">
                    <!-- Portfolio item 3-->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal6">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/landing/una1.PNG" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Manicure</div>
                            <div class="portfolio-caption-subheading text-muted">Manos irresistibles  </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4 mb-lg-0">
                    <!-- Portfolio item 4-->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal4">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/Limpieza/Limpieza1.jpg" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Limpieza facial</div>
                            <div class="portfolio-caption-subheading text-muted">(Rostro angelical)</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 mb-4 mb-sm-0">
                    <!-- Portfolio item 5-->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal3">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/landing/depi1.png" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Depilacion</div>
                            <div class="portfolio-caption-subheading text-muted">(Cejas y bigote)</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <!-- Portfolio item 6-->
                    <div class="portfolio-item">
                        <a class="portfolio-link" data-bs-toggle="modal" href="#modal2">
                            <div class="portfolio-hover">
                                <div class="portfolio-hover-content">
                                    <i class="fas fa-plus fa-3x"></i>
                                </div>
                            </div>
                            <img 
                                class="img-fluid w-100" 
                                src="assets/img/Hidralips/Hidra1.png" 
                                alt="Imagen de portafolio" 
                                style="height: 400px; object-fit: cover; border-top-left-radius: 8px; border-top-right-radius: 8px;" 
                            />
                        </a>
                        <div class="portfolio-caption" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <div class="section-heading text-uppercase">Hidralips</div>
                            <div class="portfolio-caption-subheading text-muted">Labios irresistibles</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Sección de ubicación -->
    <section id="ubicacion" class="py-5 bg-custom">
      <div class="container">
        <h2 class="section-heading text-uppercase">¿Donde nos podras encontrar?</h2>
          <p class="text-center">Ubicanos en el barrio xxx En la calle 33 Sur # 41 - 10</p>
        <div class="card shadow-lg rounded overflow-hidden">
          <div class="row g-0 flex-column flex-md-row">
            <!-- Imagen de referencia (arriba en móvil, izquierda en escritorio) -->
            <div class="col-md-6">
              <img src="assets/img/mapa.png" 
                  class="img-fluid w-100 h-100 object-fit-cover" 
                  alt="Foto de referencia" 
                  style="object-fit: cover; min-height: 250px;">
            </div>

            <!-- Mapa (abajo en móvil, derecha en escritorio) -->
            <div class="col-md-6">
              <div class="ratio ratio-16x9 h-100">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d994.2438139514747!2d-74.12373866059534!3d4.598455302590267!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f996d8ff461eb%3A0x3490314163fc5f77!2sandrea%20pinto%20estudio!5e0!3m2!1ses-419!2sco!4v1754154913436!5m2!1ses-419!2sco" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>

          <!-- Botón centrado debajo -->
          <div class="card-body text-center">
            <a href="https://maps.app.goo.gl/hMzVqe5WHGU6EVB2A" 
              target="_blank" 
              class="btn btn-primary d-inline-flex align-items-center ">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-geo-alt-fill me-2" viewBox="0 0 16 16">
                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zM8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"/>
              </svg>
              ¿Cómo llegar?
            </a>
          </div>
        </div>
      </div>
    </section>




    <!-- Team-->
   <section class="page-section bg-light" id="redes">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-heading text-uppercase">REDES SOCIALES</h2>
          <h3 class="section-subheading text-muted">
            ¡Conéctate con nosotros en redes sociales! Síguenos y descubre contenido exclusivo, novedades, tips y mucho más. ¡No te lo pierdas!
          </h3>
        </div>

        <div class="row text-center justify-content-center">
          <!-- Instagram -->
          <div class="col-6 col-md-4 mb-5">
            <div class="team-member">
              <a href="https://www.instagram.com/la_pretti_spa/" target="_blank" rel="noopener noreferrer">
                <img class="mx-auto rounded-circle img-fluid mb-3" src="assets/img/landing/instagram.png" alt="Instagram" style="width: 140px; height: 140px; object-fit: cover;" />
              </a>
              <h5 class="fw-bold">Instagram</h5>
            </div>
          </div>

          <!-- WhatsApp -->
          <div class="col-6 col-md-4 mb-5">
            <div class="team-member">
              <a href="https://wa.me/573103375279?text=Hola%2C%20quiero%20agendar%20mi%20cita" target="_blank" rel="noopener noreferrer">
                <img class="mx-auto rounded-circle img-fluid mb-3" src="assets/img/logos/whatsapp.png" alt="WhatsApp" style="width: 140px; height: 140px; object-fit: cover;" />
              </a>
              <h5 class="fw-bold">WhatsApp</h5>
            </div>
          </div>

          <!-- TikTok -->
          <div class="col-6 col-md-4 mb-5">
            <div class="team-member">
              <a href="https://www.tiktok.com/@lapretti" target="_blank" rel="noopener noreferrer">
                <img class="mx-auto rounded-circle img-fluid mb-3" src="assets/img/landing/tik-tok.png" alt="TikTok" style="width: 140px; height: 140px; object-fit: cover;" />
              </a>
              <h5 class="fw-bold">TikTok</h5>
            </div>
          </div>
        </div>
      </div>
    </section>


    <?php include("components/footer.php") ?>
    <!-- MODAL 1 -->
<div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="modalTitleId1" aria-hidden="true" data-bs-backdrop="static"data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId1">Conoce Nuestro Talento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Micro/Micro1.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro2.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro3.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro4.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro6.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro7.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Micro/Micro8.jp  g" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal1" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal1" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20Micropigmentación" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 2 -->
<div class="modal fade" id="modal2" tabindex="-1" aria-labelledby="modalTitleId2" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId1">Conoce Nuestro Talento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Hidralips/Hidra2.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Hidralips/Hidra3.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Hidralips/Hidra4.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal2" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal2" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20Hidralips" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 3 -->
<div class="modal fade" id="modal3" tabindex="-1" aria-labelledby="modalTitleId3" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId1">Conoce Nuestro Talento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal3" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Depilacion/Depi1.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Depilacion/Depi2.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Depilacion/Depi3.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal3" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal3" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20Depilación" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 4 -->
<div class="modal fade" id="modal4" tabindex="-1" aria-labelledby="modalTitleId4" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId1">Conoce Nuestro Talento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal4" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Limpieza/Limpieza2.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Limpieza/Limpieza3.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Limpieza/Limpieza4.jpg" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal4" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal4" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20Limpieza%20facial" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 5 -->
<div class="modal fade" id="modal5" tabindex="-1" aria-labelledby="modalTitleId5" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId1">Conoce Nuestro Talento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal5" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Lifting/Lifting1.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Lifting/Lifting2.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Lifting/Lifting3.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal5" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal5" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20lifting%20de%20pestañas" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL 6 -->
<div class="modal fade" id="modal6" tabindex="-1" aria-labelledby="modalTitleId6" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg modal-fullscreen-sm-down">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitleId6">Galería de Imágenes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="carouselModal6" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/Uñas/Uñas1.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 1">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Uñas/Uñas2.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 2">
            </div>
            <div class="carousel-item">
              <img src="assets/img/Uñas/Uñas3.png" class="d-block w-100 img-fluid rounded shadow" alt="Imagen 3">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal6" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselModal6" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
      <div class="modal-footer d-flex flex-wrap justify-content-between gap-2">
        <a href="https://wa.me/573103375279?text=Hola%2C%20me%20interesa%20el%20servicio%20de%20Manicure" class="btn btn-success d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" target="_blank" rel="noopener noreferrer">
          <i class="fab fa-whatsapp fa-lg"></i> Quiero agendar mi cita
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

    
    <!-- Optional: Place to the bottom of scripts -->


    <script src="js/scriptsLandingPage.js"></script>