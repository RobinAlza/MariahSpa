document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("header-toggle");
    const nav = document.getElementById("nav-bar");
    const bodypd = document.getElementById("body-pd");
    const headerpd = document.getElementById("header");

    const showNavbar = () => {
        if (toggle && nav && bodypd && headerpd) {
            toggle.addEventListener("click", () => {
                // Toggle menu visibility
                nav.classList.toggle("mostrar");

                // Toggle icon class (requires bx bx-menu by default)
                toggle.classList.toggle("bx-x");

                // Add or remove body/header padding
                bodypd.classList.toggle("body-pd");
                headerpd.classList.toggle("body-pd");
            });
        }
    };

    showNavbar();

    // ===== LINK ACTIVE =====
    const linkColor = document.querySelectorAll(".nav_link");

    function colorLink() {
        linkColor.forEach((l) => l.classList.remove("active"));
        this.classList.add("active");
    }

    linkColor.forEach((l) => l.addEventListener("click", colorLink));

    // ===== CERRAR MENÚ AL HACER CLIC FUERA =====
    document.addEventListener("click", function (e) {
        if (
            nav.classList.contains("mostrar") &&
            !nav.contains(e.target) &&
            !toggle.contains(e.target)
        ) {
            nav.classList.remove("mostrar");
            toggle.classList.remove("bx-x");
            bodypd.classList.remove("body-pd");
            headerpd.classList.remove("body-pd");
        }
    });
});

const nombres = window.nombresServicios;
const cantidades = window.cantidadesServicios;
//Grafica para la profesional mas solicitada
const ctx = document.getElementById('graficaEstilistaMasSolicitada').getContext('2d');
  const grafico = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: nombres,
      datasets: [{
        label: 'Cantidad de servicios',
        data: cantidades,
        backgroundColor: '#6dd1a4',
        borderRadius: 5
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: { enabled: true }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      }
    }
  });

  const nombresS = window.nombresSalones;
const cantidadesS = window.cantidadesSalones;
//Grafica para la profesional mas solicitada
const ctx1 = document.getElementById('graficaSalonMasSolicitado').getContext('2d');
  const grafico1 = new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: nombresS,
      datasets: [{
        label: 'Cantidad de servicios',
        data: cantidadesS,
        backgroundColor: '#6dd1a4',
        borderRadius: 5
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: { enabled: true }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      }
    }
  });