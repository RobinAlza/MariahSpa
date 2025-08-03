var modalEvento = null;
var modalCargarCita = null;

document.addEventListener('DOMContentLoaded', function () {
    // Asegúrate que los elementos existen
    const modalCitaEl = document.getElementById('modalCita');
    const modalCargarCitaEl = document.getElementById('modalCargarCita');

    if (modalCitaEl) modalEvento = new bootstrap.Modal(modalCitaEl, { keyboard: false });
    if (modalCargarCitaEl) modalCargarCita = new bootstrap.Modal(modalCargarCitaEl, { keyboard: false });

    var calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next,today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: 'ajax/cargarEventos.php',
        eventClick: function (info) {
            if (!modalCargarCita) return;

            modalCargarCita.show();
            document.getElementById('idCita').value = info.event.id;
            document.getElementById('servicioSolicitado').value = info.event.extendedProps.servicioSolicitado ?? '';
            document.getElementById('nombreCliente').value = info.event.extendedProps.nombreCliente ?? '';
            document.getElementById('nombreUsuario').value = info.event.extendedProps.nombreUsuario ?? '';
            document.getElementById('observacionCitaAgendada').value = info.event.extendedProps.observacion ?? '';
            const fecha = new Date(info.event.start);

            const hora = fecha.getHours().toString().padStart(2, '0') + ':' + fecha.getMinutes().toString().padStart(2, '0');
            document.getElementById('hora').value = hora;
            document.getElementById('abonoCita').value = info.event.extendedProps.abono ?? '';
            document.getElementById('medioPagoAbono').value = info.event.extendedProps.descripcion ?? '';
            document.getElementById('fechaAgendamiento').value = info.event.extendedProps.fecha_agendamiento ?? '';
        },

        dateClick: function (informacion) {
            // Obtener fecha actual en formato 'YYYY-MM-DD'
            const hoy = new Date();
            const hoyStr = hoy.toISOString().split('T')[0]; // Esto da '2025-07-29'

            // Fecha seleccionada
            const fechaSeleccionada = informacion.dateStr; // También en formato 'YYYY-MM-DD'

            if (fechaSeleccionada < hoyStr) {
                Swal.fire({
                    icon: 'error',
                    title: '¡FECHA INVALIDA!',
                    text: 'La fecha para agendar es invalida',
                    confirmButtonColor: '#ea0d0dff',
                    confirmButtonText: 'Okey',
                    allowOutsideClick: false  //  evita el cierre fuera del alert
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload(); // Recarga la página solo si el usuario confirma
                    }
                });
                return;
            }
            if (typeof perfilUsuario === 'undefined') return;

            if (perfilUsuario != 2 && modalEvento) {
                modalEvento.show();
                const fechaInput = document.getElementById('fechaSeleccionada');
                if (fechaInput) fechaInput.value = informacion.dateStr;
            }

        }
    });
    calendar.render();
});

$(document).ready(function () {
    $(document).on('change', '.asignarTipoServicio', function () {
        var $this = $(this); // el select que cambió
        var id = $this.val();
        var $bloque = $this.closest('.servicio-bloque');
        var $selectServicio = $bloque.find('.tipoServicioEditar');

        if (id !== "") {
            $.ajax({
                url: 'ajax/obtenerTipoServicio.php',
                type: 'POST',
                dataType: 'json',
                data: { id: id },
                success: function (respuesta) {
                    if (!respuesta.error) {
                        let opciones = '<option value="">Seleccione una opción</option>';
                        respuesta.forEach(function (item) {
                            opciones += `<option value="${item.idServicio}">${item.descripcion}</option>`;
                        });
                        $selectServicio.html(opciones);
                    } else {
                        $selectServicio.html('<option value="">No hay servicios</option>');
                    }
                },
                error: function () {
                    alert('Error al consultar los servicios.');
                }
            });
        } else {
            $selectServicio.html('<option value="">Seleccione un tipo primero</option>');
        }
    });
});
// restablece los valores predeterminados del bloque al cambiar de salon
document.addEventListener('DOMContentLoaded', () => {
    const salonSelect = document.getElementById('asignarSalon');
    const serviciosContainer = document.getElementById('serviciosContainer');

    salonSelect.addEventListener('change', () => {
        // Encuentra todos los bloques de servicio
        const bloques = serviciosContainer.querySelectorAll('.servicio-bloque');

        bloques.forEach((bloque, index) => {
            // Desmarca el checkbox de abono y deshabilita el input
            const abonoCheck = bloque.querySelector(`#activarAbono1`);
            const abonoInput = bloque.querySelector('#inputAbonoCita');
            if (abonoCheck) abonoCheck.checked = false;
            if (abonoInput) {
                abonoInput.value = '';
                abonoInput.disabled = true;
            }

            // Restablece selects
            const selects = bloque.querySelectorAll('select');
            selects.forEach(select => select.selectedIndex = 0);

            // Restablece textarea
            const textarea = bloque.querySelector('textarea');
            if (textarea) textarea.value = '';

        });
    });
});
//

document.addEventListener("DOMContentLoaded", function () {
    const btnAgregar = document.getElementById("agregarServicio");
    const container = document.getElementById("serviciosContainer");

    btnAgregar.addEventListener("click", function () {
        const bloques = container.querySelectorAll(".servicio-bloque");
        const clon = bloques[0].cloneNode(true);

        clon.querySelectorAll("select, input").forEach(el => {
            el.value = "";
        });

        container.appendChild(clon);
    });
});

$(document).on('click', '.eliminar-bloque', function () {
    const total = $('.servicio-bloque').length;
    if (total > 1) {
        $(this).closest('.servicio-bloque').remove();
    } else {
        alert("Debe haber al menos un bloque de servicio.");
    }
});
//buscador para crear cita
$(function () {

    $('#buscador').on('keyup', function () {
        let query = $(this).val();

        if (query.length > 1) {
            $.ajax({
                url: 'ajax/buscarDatos.php',
                method: 'POST',
                data: { texto: query },
                success: function (data) {
                    $('#resultadosBusqueda').html(data);
                },
                error: function (xhr, status, error) {
                    console.error("Error en AJAX:", error);
                }
            });
        } else {
            $('#resultadosBusqueda').html('');
        }
    });

    $(document).on('click', '.cliente-item', function () {
        const idCliente = $(this).attr('data-id');
        const nombreCliente = $(this).text();

        $('#id_cliente').val(idCliente);

    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Delegamos el evento click a los elementos dentro de #resultadosBusqueda
    const resultados = document.getElementById('resultadosBusqueda');
    const inputBuscador = document.getElementById('buscador');

    resultados.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('list-group-item')) {
            // Establecer el texto del clic en el input
            inputBuscador.value = e.target.textContent.trim();

            // Limpiar los resultados
            resultados.innerHTML = '';
        }
    });
});
// buscador para editar cita
$(function () {
    // Búsqueda inicial por texto
    $('#buscador1').on('keyup', function () {
        let query = $(this).val();

        if (query.length > 1) {
            $.ajax({
                url: 'ajax/buscarDatos.php',
                method: 'POST',
                data: { texto: query },
                success: function (data) {
                    $('#resultadosBusqueda1').html(data);
                },
                error: function (xhr, status, error) {
                    console.error("Error en AJAX:", error);
                }
            });
        } else {
            $('#resultadosBusqueda1').html('');
        }
    });

    // Al hacer clic en un resultado
    $(document).on('click', '.cliente-item', function () {
        const idCliente = $(this).attr('data-id');
        $('#id_cliente1').val(idCliente);
        buscarClienteReagendar(); // <-- ejecuta el segundo AJAX
    });




    // Función para cargar la tabla con datos del cliente
    function buscarClienteReagendar() {
        let idCliente = $('#id_cliente1').val();
        if (idCliente !== '') {
            $.ajax({
                url: 'ajax/buscarDatosClienteReagendarCita.php',
                method: 'POST',
                data: { id_cliente: idCliente },
                success: function (response) {
                    $('#tablaCliente').html(response);
                },
                error: function (xhr, status, error) {
                    console.error("Error al cargar cliente:", error);
                }
            });
        }
    }
});
//Funcion para buscar para factura
// buscador para editar cita
$(function () {
    // Búsqueda inicial por texto
    $('#buscador2').on('keyup', function () {
        let query = $(this).val();

        if (query.length > 1) {
            $.ajax({
                url: 'ajax/buscarDatos.php',
                method: 'POST',
                data: { texto: query },
                success: function (data) {
                    $('#resultadosBusqueda2').html(data);
                },
                error: function (xhr, status, error) {
                    console.error("Error en AJAX:", error);
                }
            });
        } else {
            $('#resultadosBusqueda2').html('');
        }
    });

    // Al hacer clic en un resultado
    $(document).on('click', '.cliente-item', function () {
        const idCliente = $(this).attr('data-id');
        $('#id_cliente2').val(idCliente);
        buscarCliente(); // <-- ejecuta el segundo AJAX
    });

});

document.addEventListener('DOMContentLoaded', function () {
    // Delegamos el evento click a los elementos dentro de #resultadosBusqueda
    const resultados = document.getElementById('resultadosBusqueda2');
    const inputBuscador = document.getElementById('buscador2');

    resultados.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('list-group-item')) {
            // Establecer el texto del clic en el input
            inputBuscador.value = e.target.textContent.trim();

            // Limpiar los resultados
            resultados.innerHTML = '';
        }
    });
});


function buscarCliente() {
    let idCliente = $('#id_cliente2').val();

    if (idCliente !== '') {
        $.ajax({
            url: 'ajax/buscarDatosClienteFacturarCita.php',
            method: 'POST',
            data: { id_cliente: idCliente },
            success: function (response) {
                // Insertar la tabla en el contenedor
                $('#tablaClienteFacturar').html(response);

                // Asegurar que el contenido esté en el DOM
                setTimeout(() => {
                    const form = document.getElementById('formSeleccionCitas');
                    if (form) {
                        form.addEventListener('submit', async function (e) {
                            e.preventDefault();

                            const checkboxes = form.querySelectorAll('input[name="citas[]"]:checked');
                            const seleccionadas = Array.from(checkboxes).map(cb => cb.value);

                            if (seleccionadas.length === 0) {
                                alert("Debes seleccionar al menos una cita.");
                                return;
                            }

                            const medioPago = document.getElementById('asignarMedioPago').value;
                            if (!medioPago) {
                                alert("Selecciona un medio de pago.");
                                return;
                            }

                            const abono = parseFloat(document.getElementById('inputAbono').value) || 0;
                            const totalSeleccionado = parseFloat(document.getElementById('totalFinal').value) || 0;

                            try {
                                const response = await fetch('ajax/facturarCitas.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({
                                        citas: seleccionadas,
                                        medio_pago: medioPago,
                                        id_cliente: idCliente,
                                        abono: abono,
                                        total: totalSeleccionado
                                    })
                                });

                                const text = await response.text();
                                console.log("Respuesta cruda del servidor:", text);

                                try {
                                    const data = JSON.parse(text);
                                    if (data.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: '¡Todo salió bien!',
                                            text: 'La factura se ha creado correctamente',
                                            confirmButtonColor: '#28a745',
                                            confirmButtonText: 'Genial',
                                            allowOutsideClick: false  //  evita el cierre fuera del alert
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                location.reload(); // Recarga la página solo si el usuario confirma
                                            }
                                        });
                                        $('#tablaClienteFacturar').empty();

                                        const form = document.getElementById("formSeleccionCitas");
                                        if (form) form.reset();

                                        $('#totalSeleccionado').val('0');
                                        $('#inputAbono').val('').prop('disabled', true);
                                        $('#totalFinal').val('');
                                        $('#resultadosBusqueda2').empty();
                                        $('#asignarMedioPago').val('');
                                        $('#id_cliente2').val('');
                                        $('#modalFacturarCita').modal('hide');

                                    } else {
                                        alert("Error: " + data.message);
                                    }

                                } catch (e) {
                                    console.error("Respuesta no es JSON válido:", e);
                                    alert("Error inesperado al procesar respuesta.");
                                }
                            } catch (e) {
                                console.error("Error en fetch:", e);
                                alert("Ocurrió un error al enviar los datos.");
                            }
                        });

                        // Agregar eventos solo si hay checkboxes
                        const checkboxes = document.querySelectorAll('.check-cita');
                        if (checkboxes.length > 0) {
                            checkboxes.forEach(cb => {
                                cb.addEventListener('change', actualizarTotal);
                                cb.addEventListener('change', actualizarAbonoCita);
                            });
                        } else {
                            console.warn("No se encontraron checkboxes con clase .check-cita");
                        }
                    } else {
                        console.warn("No se encontró el formulario #formSeleccionCitas");
                    }
                }, 100); // Espera mínima para que el DOM cargue correctamente
            },
            error: function (xhr, status, error) {
                console.error("Error al cargar cliente:", error);
                alert("No se pudo cargar la información del cliente.");
            }
        });
    }
}
//limpiar los campos del modal facturarCita
$('#modalFacturarCita').on('hidden.bs.modal', function () {
    // Resetear formulario
    const form = document.getElementById("formSeleccionCitas");
    if (form) form.reset();

    // Limpiar manualmente campos especiales
    $('#totalSeleccionado').val('0');
    $('#inputAbono').val('').prop('disabled', true);
    $('#totalFinal').val('');
    $('#resultadosBusqueda2').empty();
    $('#asignarMedioPago').val('');
    $('#tablaClienteFacturar').empty();
    $('#id_cliente2').val('');
});
//limpiar los campos del modal ReagendarCita
$('#modalReagendarCita').on('hidden.bs.modal', function () {
    // Resetear el formulario completo
    const form = document.getElementById('formReagendarCita');
    if (form) form.reset();

    // Limpiar manualmente campos especialesF
    $('#resultadosBusqueda1').empty();      // Limpia resultados del buscador
    $('#tablaCliente').empty();             // Limpia tabla de servicios agendados
});

function actualizarTotal() {
    let total = 0;

    document.querySelectorAll('input[name="citas[]"]:checked').forEach(cb => {
        total += parseFloat(cb.dataset.valor);
    });

    document.getElementById('totalSeleccionado').value = total.toFixed(2);
    actualizarTotalFinal();
}
function actualizarAbonoCita() {
    let totalAbono = 0;

    document.querySelectorAll('input[name="citas[]"]:checked').forEach(cb => {
        totalAbono += parseFloat(cb.dataset.abono);
    });
    document.getElementById('inputAbono').value = totalAbono.toFixed(2);
    actualizarTotalFinal();
}

function actualizarTotalFinal() {
    let total = parseFloat(document.getElementById('totalSeleccionado').value) || 0;
    let abono = parseFloat(document.getElementById('inputAbono').value) || 0;

    let totalFinal = total - abono;
    if (totalFinal < 0) totalFinal = 0;

    document.getElementById('totalFinal').value = totalFinal.toFixed(2);
}


// Activar/desactivar input de abono

document.getElementById('activarAbono1').addEventListener('change', function () {
    const inputAbono = document.getElementById('inputAbonoCita');
    const inputMedioPagoAbono = document.getElementById('asignarMedioPagoCita');
    inputAbono.disabled = !this.checked;
    inputMedioPagoAbono.disabled = !this.checked;
    if (!this.checked) {
        inputAbono.value = '';
        inputMedioPagoAbono = '';
    }
    actualizarTotalFinal();
});
// Escuchar cambios en abono manual
document.getElementById('inputAbono').addEventListener('input', actualizarTotalFinal);

// Escuchar cambios en checkboxes de citas
document.querySelectorAll('.check-cita').forEach(cb => {
    cb.addEventListener('change', actualizarTotal);
})
// Prueba:
$(document).on('change', '.asignarSalon', function () {
    // Si el select de salón está fuera del bloque, y quieres resetear los selects dentro del bloque
    $('.servicio-bloque').find('select').val('').trigger('change');
});


$('#modalCita').on('hidden.bs.modal', function () {
    // 1. Resetear el formulario completo dentro del modal (si lo tienes)
    $(this).find('form')[0]?.reset();

    // 2. Resetear manualmente todos los selects si es necesario
    $(this).find('select').val('').trigger('change');

    // 3. Limpiar otros campos dinámicos (si aplica)
    $(this).find('.resultado-ajax, .mensaje-error').html('');
});


//Listar el usuario
$(document).ready(function () {
    $(document).on('change', '.tipoServicioEditar', function () {
        var $this = $(this); // el select que cambió
        var id = $this.val();

        // Primero define el bloque
        var $bloque = $this.closest('.servicio-bloque');

        // Ahora puedes buscar elementos dentro del bloque
        var idExtra = $('#asignarSalon').val();// Este es el segundo ID que quieres enviar
        var $selectServicio = $bloque.find('.usuarioP');

        if (id !== "") {
            $.ajax({
                url: 'ajax/obtenerServicioUsuario.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    otroID: idExtra // enviamos el segundo ID
                },
                success: function (respuesta) {
                    if (!respuesta.error) {
                        let opciones = '<option value="">Seleccione una opción</option>';
                        respuesta.forEach(function (item) {
                            opciones += `<option value="${item.idUsuario}">${item.nombre}</option>`;
                        });
                        $selectServicio.html(opciones);
                    } else {
                        $selectServicio.html('<option value="">No hay servicios</option>');
                    }
                },
                error: function () {
                    alert('Error al consultar los servicios.');
                }
            });
        } else {
            $selectServicio.html('<option value="">Seleccione un tipo primero</option>');
        }
    });
});



//lista las citas del cliente para editar:

$(document).on('click', '.editar-cita', function () {
    const id = $(this).data('id');
    const title = $(this).data('title');
    const fechaCompleta = $(this).data('start'); // "2025-07-03 08:00:00"
    const fechaSolo = fechaCompleta.split(' ')[0];
    const horaSolo = fechaCompleta.split(' ')[1].substring(0, 5); // "08:00"
    const especialista = $(this).data('especialista');
    const servicio = $(this).data('servi');
    const salon = $(this).data('salon');

    // Llenar campos
    $('#idEditCita').val(id);
    $('#tituloCita').val(title);
    $('#inputFecha').val(fechaSolo);
    $('#idServicio').val(servicio);

    // Profesional
    $('#idEspecilista option').each(function () {
        $(this).prop('selected', $(this).val() == especialista);
    });

    // Salón
    $('#selectSalon option').each(function () {
        $(this).prop('selected', $(this).val() == salon);
    });

    // ✅ Copiar valor al input oculto
    $('#inputSalon').val(salon);

    // Guardar la hora original como atributo para usar después
    $('#editHora').data('hora-original', horaSolo);

    // Mostrar el modal
    const modal = new bootstrap.Modal(document.getElementById('modalEditarCita'));
    modal.show();
});

$('#formCrearCita').on('submit', function (e) {
    e.preventDefault();

    const datosFormulario = $(this).serialize();

    $.ajax({
        url: 'ajax/crearCita.php',
        type: 'POST',
        data: datosFormulario,
        success: function (data) {
            try {
                let respuesta = (typeof data === 'object') ? data : JSON.parse(data);

                if (respuesta.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Todo salió bien!',
                        text: 'La factura se ha creado correctamente',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Genial',
                        allowOutsideClick: false  //  evita el cierre fuera del alert
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // Recarga la página solo si el usuario confirma
                        }
                    });
                    $('#formCrearCita')[0].reset();
                    let modal = bootstrap.Modal.getInstance(document.getElementById('modalCita'));
                    if (modal) modal.hide();
                } else {
                    alert("Error: " + (respuesta.message || "Ocurrió un problema"));
                }
            } catch (e) {
                console.error("Respuesta no es JSON válido:", data);
                alert("Error inesperado en la respuesta del servidor.");
            }
        },
        error: function (xhr) {
            alert("Error AJAX: no se pudo enviar la solicitud.");
            console.log("responseText:", xhr.responseText);
        }
    });
});
//



//Listar las horas disponibles
$(document).ready(function () {
    $(document).on('change', '.usuarioP', function () {
        var $this = $(this);
        var id = $this.val();
        var $bloque = $this.closest('.servicio-bloque');
        var idExtra = $('#fechaSeleccionada').val();// Este es el segundo ID que quieres enviar
        //var $selectServicio = $bloque.find('.usuarioP');

        var $selectServicio = $bloque.find('.hora');

        if (id !== "") {
            $.ajax({
                url: 'ajax/obtenerHorarioCita.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    otroID: idExtra

                },
                success: function (ocupadas) {


                    let opciones = '<option value="">Seleccione una hora</option>';

                    // Jornada de trabajo: 08:00 a 22:00
                    let horaInicio = new Date('1970-01-01T08:00:00');
                    let horaFin = new Date('1970-01-01T22:00:00');
                    let intervalo = 30;

                    while (horaInicio < horaFin) {
                        let inicioBloque = new Date(horaInicio);
                        let finBloque = new Date(horaInicio);
                        finBloque.setMinutes(finBloque.getMinutes() + intervalo);

                        let ocupado = false;

                        // Comparar con cada cita ocupada
                        if (Array.isArray(ocupadas)) {
                            for (let cita of ocupadas) {
                                let inicioCita = new Date('1970-01-01T' + cita.start.substring(11, 16) + ':00');
                                let finCita = new Date('1970-01-01T' + cita.end.substring(11, 16) + ':00');

                                // Ver si hay cruce
                                if (
                                    (inicioBloque >= inicioCita && inicioBloque < finCita) ||
                                    (finBloque > inicioCita && finBloque <= finCita)
                                ) {
                                    ocupado = true;
                                    break;
                                }
                            }
                        }

                        if (!ocupado) {
                            let hora = inicioBloque.getHours().toString().padStart(2, '0');
                            let minuto = inicioBloque.getMinutes().toString().padStart(2, '0');
                            let horaFormateada = `${hora}:${minuto}`;
                            opciones += `<option value="${horaFormateada}">${horaFormateada}</option>`;
                        }

                        horaInicio.setMinutes(horaInicio.getMinutes() + intervalo);
                    }

                    $selectServicio.html(opciones);
                },
                error: function () {
                    alert('Error al cargar horarios.');
                    $selectServicio.html('<option value="">Error al cargar</option>');
                }
            });
        } else {
            $selectServicio.html('<option value="">Seleccione un usuario primero</option>');
        }
    });
});
/*

//funcion que unifica el funcionamineto del modal agregagar e ditar cita 
$(document).ready(function () {
    function cargarHorarioDisponible(contexto) {
        const $modal = $(contexto).closest('.modal');

        let idProfesional = '';
        let fechaSeleccionada = '';
        let $selectHora;

        if ($modal.attr('id') === 'modalCita') {
            idProfesional = $modal.find('.usuarioP').val();
            fechaSeleccionada = $modal.find('#fechaSeleccionada').val();
            $selectHora = $modal.find('.hora');
        } else if ($modal.attr('id') === 'modalEditarCita') {
            idProfesional = $modal.find('#idEspecilista').val();
            fechaSeleccionada = $modal.find('#inputFecha').val();
            $selectHora = $modal.find('.hora');
        }

        const horaOriginal = $selectHora.data('hora-original'); // ✅ ahora ya existe $selectHora

        if (idProfesional && fechaSeleccionada) {
            $.ajax({
                url: 'ajax/obtenerHorarioCita.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: idProfesional,
                    otroID: fechaSeleccionada
                },
                success: function (ocupadas) {
                    let opciones = '<option value="">Seleccione una hora</option>';
                    let horaInicio = new Date('1970-01-01T08:00:00');
                    let horaFin = new Date('1970-01-01T22:00:00');
                    const intervalo = 120; // minutos

                    while (horaInicio < horaFin) {
                        let bloque = new Date(horaInicio);
                        let hora = bloque.getHours().toString().padStart(2, '0');
                        let minuto = bloque.getMinutes().toString().padStart(2, '0');
                        let horaFormateada = `${hora}:${minuto}`;

                        let ocupado = false;

                        if (Array.isArray(ocupadas)) {
                            for (let cita of ocupadas) {
                                let inicioCita = new Date('1970-01-01T' + cita.start.substring(11, 16) + ':00');
                                let finCita = new Date('1970-01-01T' + cita.end.substring(11, 16) + ':00');

                                if (
                                    (bloque >= inicioCita && bloque < finCita) ||
                                    (new Date(bloque.getTime() + intervalo * 60000) > inicioCita && new Date(bloque.getTime() + intervalo * 60000) <= finCita)
                                ) {
                                    ocupado = true;
                                    break;
                                }
                            }
                        }

                        if (!ocupado || (horaOriginal && horaOriginal === horaFormateada)) {
                            let selected = (horaOriginal === horaFormateada) ? 'selected' : '';
                            opciones += `<option value="${horaFormateada}" ${selected}>${horaFormateada}</option>`;
                        }

                        horaInicio.setMinutes(horaInicio.getMinutes() + intervalo);
                    }

                    $selectHora.html(opciones);
                },
                error: function () {
                    $selectHora.html('<option value="">Error al cargar</option>');
                    alert('Error al cargar horarios.');
                }
            });
        } else {
            $selectHora.html('<option value="">Seleccione profesional y fecha</option>');
        }
    }

    // Detectar cambios en fecha/profesional
    $(document).on('change', '.usuarioP, #idEspecilista, #fechaSeleccionada, #inputFecha', function () {
        cargarHorarioDisponible(this);
    });

    // Cargar horario al abrir el modal de edición
    $('#modalEditarCita').on('shown.bs.modal', function () {
        cargarHorarioDisponible($(this).find('#idEspecilista'));
    });
});*/


// Mostrar el modal y asignar el ID
$(document).on('click', '.cancelar-cita', function () {
    const id = $(this).data('id');
    $('#cancelar_id_cita').val(id);

    const modalCancelar = new bootstrap.Modal(document.getElementById('modalCancelarCita'));
    modalCancelar.show();
});

// Enviar el ID por AJAX al servidor
$('#formCancelarCita').submit(function (e) {
    e.preventDefault();

    const idCita = $('#cancelar_id_cita').val();

    // Confirmación con SweetAlert2 antes de cancelar
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción cancelará la cita seleccionada.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, cancelar',
        cancelButtonText: 'No, mantener',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/cancelarCita.php',
                method: 'POST',
                data: { cancelar_id_cita: idCita },
                dataType: 'json',
                success: function (respuesta) {
                    Swal.fire({
                        icon: respuesta.success ? 'success' : 'error',
                        title: respuesta.success ? 'Cancelada' : 'Error',
                        text: respuesta.message,
                        confirmButtonColor: respuesta.success ? '#198754' : '#d33'
                    });

                    if (respuesta.success) {
                        $('#fila-cita-' + idCita).remove(); // Elimina la fila de la tabla
                        $('#modalCancelarCita').modal('hide');
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo completar la petición: ' + error,
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});




// Generar fechas desde hoy
document.addEventListener('DOMContentLoaded', function () {
    const inputFecha = document.getElementById('inputFecha');
    const hoy = new Date();
    const yyyy = hoy.getFullYear();
    const mm = String(hoy.getMonth() + 1).padStart(2, '0');
    const dd = String(hoy.getDate()).padStart(2, '0');
    const minDate = `${yyyy}-${mm}-${dd}`;
    inputFecha.min = minDate;
    inputFecha.value = minDate; // Opcional: preselecciona hoy
});


$(document).ready(function () {
    $('#formEditarCita').on('submit', function (e) {
        e.preventDefault(); // Evitar el envío normal del formulario

        const formData = $(this).serialize(); // Serializa todos los campos del formulario

        $.ajax({
            url: 'ajax/reagendarCita.php',
            type: 'POST',
            data: formData,
            beforeSend: function () {
                $('#formEditarCita button[type="submit"]')
                    .prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Guardando...');
            },
            success: function (response) {
                try {
                    const res = JSON.parse(response);

                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Cita actualizada',
                            text: res.message,
                            confirmButtonColor: '#198754'
                        }).then(() => {
                            $('#modalEditarCita').modal('hide');
                            // Puedes recargar la tabla aquí si no usas DataTables:
                            // location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: res.message,
                            confirmButtonColor: '#d33'
                        });
                    }
                } catch (error) {
                    console.error('Respuesta no válida:', response);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error inesperado',
                        text: 'La respuesta del servidor no es válida.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX error:', status, error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de servidor',
                    text: 'No se pudo completar la petición.',
                    confirmButtonColor: '#d33'
                });
            },
            complete: function () {
                $('#formEditarCita button[type="submit"]')
                    .prop('disabled', false)
                    .html('Guardar cambios');
            }
        });
    });
});

//activar y desactivar el check
$('#activarSalon').on('change', function () {
    const activado = this.checked;
    $('#selectSalon').prop('disabled', !activado);

    if (!activado) {
        $('#inputSalon').val('');
    } else {
        // ✅ Copia el valor actual del select al input oculto
        const valorSelect = $('#selectSalon').val();
        $('#inputSalon').val(valorSelect);
    }
});

// ✅ También actualiza el input cuando el usuario cambia el select
$('#selectSalon').on('change', function () {
    $('#inputSalon').val(this.value);
});

// Cargar dinámicamente especialistas según el salón seleccionado
$('#selectSalon').on('change', function () {
    const idSalon = $(this).val();

    if ($('#activarSalon').is(':checked') && idSalon !== '') {
        $.ajax({
            url: 'ajax/obtenerProfesionalesPorSalon.php',
            type: 'POST',
            data: { id_salon: idSalon },
            success: function (response) {
                $('#idEspecilista').html(response); // Aquí actualizas el select
            },
            error: function () {
                alert('Error al cargar especialistas');
            }
        });
    } else {
        $('#idEspecialista').html('<option value="">Seleccione un profesional</option>');
    }
});
//
setInterval(() => {
    fetch('ajax/actualizar_estado_citas.php')
        .then(response => console.log('Estado actualizado'));
}, 2 * 60 * 60 * 1000); // cada 2 horas
