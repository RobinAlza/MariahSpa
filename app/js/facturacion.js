
   // facturacion.js (sin fetch)
const nombres = window.nombresServicios;
const cantidades = window.cantidadesServicios;

const ctx = document.getElementById('graficaVentas').getContext('2d');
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

const selectFiltro = document.getElementById("selectFiltro");
  const panes = {
    dias: document.getElementById("pane-dias"),
    mes: document.getElementById("pane-mes"),
    fecha: document.getElementById("pane-fecha"),
    salon: document.getElementById("pane-global"),

  };

  selectFiltro.addEventListener("change", function () {
    const value = this.value;

    // Oculta todos los paneles
    Object.values(panes).forEach(p => p.classList.add("d-none"));

    // Muestra el panel correspondiente
    if (panes[value]) {
      panes[value].classList.remove("d-none");
    }
  });


// Buscar por día
document.getElementById('btn-buscar').addEventListener('click', function () {
    const fecha = document.getElementById('input-dia').value.trim();
    const salon = document.getElementById('select-salon-dia').value.trim();

    // Validaciones con SweetAlert2
    if (!fecha) {
        Swal.fire({
            icon: 'warning',
            title: 'Fecha requerida',
            text: 'Por favor seleccione una fecha.',
            confirmButtonColor: '#3085d6'
        });
        return;
    }

    if (!salon || salon === "0") {
        Swal.fire({
            icon: 'warning',
            title: 'Salón requerido',
            text: 'Por favor seleccione un salón válido.',
            confirmButtonColor: '#3085d6'
        });
        return;
    }

    // Realiza la consulta si los datos son válidos
    fetch('ajax/consultarTotalDias.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `fecha=${encodeURIComponent(fecha)}&salon=${encodeURIComponent(salon)}`
    })
    .then(response => response.text())
    .then(html => {
        const contenedorCards = document.getElementById('contenedor-cards');
        contenedorCards.innerHTML = html;

        // Mostrar el contenedor si estaba oculto
        const resultadoBody = document.getElementById('resultado-dia-salon-body');
        resultadoBody.classList.remove('d-none');
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error de conexión',
            text: 'Ocurrió un problema al cargar los datos.',
            confirmButtonColor: '#d33'
        });
    });
});

// Cierre buscar día

// Buscar por mes
  document.getElementById('btn-buscar-mes').addEventListener('click', function () {
    const fecha = document.getElementById('select-mes').value;
    const salon = document.getElementById('select-salon-mes').value;

    fetch('ajax/consultarTotalMes.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `fecha=${encodeURIComponent(fecha)}&salon=${encodeURIComponent(salon)}`
    })
    .then(response => response.text())
    .then(html => {
      const contenedorCards = document.getElementById('contenedor-cards-mes');
      contenedorCards.innerHTML = html;

      // Mostrar el contenedor si estaba oculto
      const resultadoBody = document.getElementById('resultado-mes-salon-body');
      resultadoBody.classList.remove('d-none');
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('contenedor-cards-mes').innerHTML = `
        <div class="alert alert-danger">Error al cargar los datos</div>`;
    });
  });
// cierre buscar mes

// Buscar por fechas
   document.getElementById('btn-buscar-fechas').addEventListener('click', function () {
    const fecha = document.getElementById('fecha-inicio').value;
    const fechaFin = document.getElementById('fecha-fin').value;
    const salon = document.getElementById('select-salon-fechas').value;

    fetch('ajax/consultarPorFechas.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `fecha=${encodeURIComponent(fecha)}&fechaFin=${encodeURIComponent(fechaFin)}&salon=${encodeURIComponent(salon)}`
    })
    .then(response => response.text())
    .then(html => {
      const contenedorCards = document.getElementById('contenedor-cards-fechas');
      contenedorCards.innerHTML = html;

      // Mostrar el contenedor si estaba oculto
      const resultadoBody = document.getElementById('resultado-fechas-salon-body');
      resultadoBody.classList.remove('d-none');
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('contenedor-cards').innerHTML = `
        <div class="alert alert-danger">Error al cargar los datos</div>`;
    });
  });
// Cierre buscar fechas
document.getElementById('btn-buscar-fechas-global').addEventListener('click', function () {
    const fecha = document.getElementById('fecha-inicio-global').value;
    const fechaFin = document.getElementById('fecha-fin-global').value;

    fetch('ajax/consultarPorFechasGlobal.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `fecha=${encodeURIComponent(fecha)}&fechaFin=${encodeURIComponent(fechaFin)}`
    })
    .then(response => response.text())
    .then(html => {
      const contenedorCards = document.getElementById('contenedor-cards-fechas-global');
      contenedorCards.innerHTML = html;

      // Mostrar el contenedor si estaba oculto
      const resultadoBody = document.getElementById('resultado-fechas-global-body');
      resultadoBody.classList.remove('d-none');
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('contenedor-cards').innerHTML = `
        <div class="alert alert-danger">Error al cargar los datos</div>`;
    });
  });

document.getElementById('btn-buscar-nomina').addEventListener('click', function () {
  const fecha = document.getElementById('input-fecha-inicio-nomina').value;
  const fechaFin = document.getElementById('input-fecha-fin-nomina').value;
  const salon = document.getElementById('select-salon-nomina').value;

  fetch('ajax/consultarNominaPorSalonYFecha.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `fecha=${encodeURIComponent(fecha)}&fechaFin=${encodeURIComponent(fechaFin)}&salon=${encodeURIComponent(salon)}`
  })
    .then(response => response.json())
    .then(data => {
      const contenedor = document.getElementById('contenedor-cards-nomina');

      // Validación si no hay datos
      if (!data.length || data.every(f => !f.especialista)) {
        contenedor.innerHTML = `
          <div class="alert alert-warning text-center rounded-3 shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            No se encontraron resultados para el rango de fechas seleccionado.
          </div>
        `;
        return;
      }

      // Calcular totales generales
      const totalGeneral = data.reduce((sum, fila) => sum + parseInt(fila.total_nomina ?? 0), 0);
      const totalServicios = data.reduce((sum, fila) => sum + parseInt(fila.servicios_realizados ?? 0), 0);

      // Renderizar tabla
      contenedor.innerHTML = `
        <div class="table-responsive rounded-4 shadow-sm border p-3 bg-white">
          <table id="tablaNomina" class="table table-striped table-hover align-middle text-center mb-0">
            <thead class="table-dark text-uppercase">
              <tr>
                <th>id usuario</th>
                <th>Especialista</th>
                <th>Servicios Realizados</th>
                <th>Total Nómina</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              ${data.map(fila => `
                <tr>
                  <td class="text-nowrap">${fila.id_usuario}</td>
                  <td class="text-nowrap fw-semibold">${fila.especialista || '-'}</td>
                  <td class="text-primary fw-bold">${fila.servicios_realizados ?? 0}</td>
                  <td>
                    <span class="badge bg-success fs-6 fw-semibold shadow-sm px-3 py-2">
                      $${parseInt(fila.total_nomina ?? 0).toLocaleString('es-CO')}
                    </span>
                  </td>
                  <td>
                    <button class="btn btn-info btn-sm ver-detalles"
                            data-id="${fila.id_usuario}" 
                            data-nombre="${fila.especialista}"
                            data-fecha1="${fecha}"
                            data-fecha2="${fechaFin}">
                      Detalles
                    </button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
            <tfoot class="table-light fw-bold">
              <tr>
                <td colspan="2" class="text-end text-uppercase">Totales:</td>
                <td class="text-primary">${totalServicios}</td>
                <td>
                  <span class="badge bg-primary fs-6 shadow-sm px-3 py-2">
                    $${totalGeneral.toLocaleString('es-CO')}
                  </span>
                </td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      `;

      // Mostrar contenedor si estaba oculto
      document.getElementById('resultado-nomina-salon-body').classList.remove('d-none');

      // Inicializar DataTable
      if ($.fn.DataTable.isDataTable('#tablaNomina')) {
        $('#tablaNomina').DataTable().destroy();
      }

      $('#tablaNomina').DataTable({
        responsive: true,
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-CO.json'
        },
        pageLength: 5,
        lengthMenu: [5, 10, 20],
        order: [[1, 'desc']]
      });
    })
    .catch(error => {
      console.error('Error:', error);
      document.getElementById('contenedor-cards-nomina').innerHTML = `
        <div class="alert alert-danger text-center rounded-3 shadow-sm">
          <i class="bi bi-x-octagon-fill me-2"></i>
          Error al cargar los datos. Intenta nuevamente.
        </div>
      `;
    });
});

document.addEventListener("click", function (e) {
  if (e.target.classList.contains("ver-detalles")) {
    const btn = e.target;
    const id = btn.dataset.id;
    const fechaInicio = btn.dataset.fecha1;
    const fechaFin = btn.dataset.fecha2;

    fetch("ajax/detalleNomina.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: `id_usuario=${encodeURIComponent(id)}&fecha_inicio=${encodeURIComponent(fechaInicio)}&fecha_fin=${encodeURIComponent(fechaFin)}`
    })
    .then(res => res.text())
    .then(data => {
      document.getElementById("contenidoServicios").innerHTML = data;

      // Mostrar el modal correctamente
      const modalElement = document.getElementById("modalDetalles");
      const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
      modal.show();
    })
    .catch(err => {
      console.error("Error cargando detalles:", err);
    });
  }
});
