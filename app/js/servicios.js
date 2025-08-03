document.addEventListener('DOMContentLoaded', function () {
    $('#datatablesSimple').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
});
document.addEventListener('DOMContentLoaded', function () {
    $('#datatablesServiciosAsignados').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
});


$(document).ready(function () {
    $('#formEditarServicio').on('submit', function (e) {
        e.preventDefault();

        const datosFormulario = $(this).serialize();

        $.ajax({
            url: 'ajax/actualizarServicio.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Todo salió bien!',
                        text: 'El servicio ha sido actualizado correctamente',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Genial',
                        allowOutsideClick: false  //  evita el cierre fuera del alert
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // Recarga la página solo si el usuario confirma
                        }
                    });
                    $('#formEditarServicio')[0].reset();
                    $('#ModalEditarServicio').modal('hide');
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "No se pudo editar el servicio, comunicarse con soporte"
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Error al enviar la solicitud"
                });
            }
        });
    });
});
$(document).ready(function () {
    $('#formCrearServicio').on('submit', function (e) {
        e.preventDefault();
        const datosFormulario = $(this).serialize();
        $.ajax({
            url: 'ajax/agregarServicio.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Todo salió bien!',
                        text: 'El servicio ha sido creado correctamente',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Genial',
                        allowOutsideClick: false  //  evita el cierre fuera del alert
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // Recarga la página solo si el usuario confirma
                        }
                    });
                    $('#formCrearServicio')[0].reset();
                    $('#crearServcio').modal('hide');
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: respuesta.error
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Error al enviar la solicitud"
                });
            }
        });
    });
});
$('#ModalEditarServicio').on('show.bs.modal', function (event) {

    const button = $(event.relatedTarget);
    const id = button.data('id'); // obtiene data-id del botón
    $('#idServicio').val(id);

    $.ajax({
        url: 'ajax/obtenerServicio.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (servicio) {
            $('#editarDescripcion').val(servicio.descripcion);
            $('#editarValor').val(servicio.valor);
            $('#editarTiempoServicio').val(servicio.tiempoServicio);
            $('#editarTipoServicio').val(servicio.tipoServicio);
        },
        error: function () {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Error al cargar los datos del servicio"
            });
        }
    });
});

$('#asignarTipoServicio').change(function () {
    var id = $(this).val();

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
                    $('#servicioMostrar').html(opciones);
                } else {
                    $('#servicioMostrar').html('<option value="">No hay servicios</option>');
                }
            },

            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Error al consultar los servicios"
                });
            }
        });
    } else {
        $('#servicioMostrar').html('<option value="">Seleccione un tipo primero</option>');
    }
});

$(document).ready(function () {
    $('#formAsignarServicio').on('submit', function (e) {
        e.preventDefault();
        const datosFormulario = $(this).serialize();
        $.ajax({
            url: 'ajax/asignarServicio.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Todo salió bien!',
                        text: 'El servicio ha sido asignado correctamente',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'Genial',
                        allowOutsideClick: false  //  evita el cierre fuera del alert
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // Recarga la página solo si el usuario confirma
                        }
                    });
                    $('#formAsignarServicio')[0].reset();
                    $('#asignarServicio').modal('hide');
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: respuesta.error
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Error al enviar la solicitud"
                });
            }
        });
    });
});