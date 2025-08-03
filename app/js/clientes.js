

document.addEventListener('DOMContentLoaded', function () {
    $('#datatablesSimple').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('crearCliente');

    modal.addEventListener('hidden.bs.modal', function () {
        // Buscar todos los inputs dentro del modal y limpiar su valor
        const inputs = modal.querySelectorAll('input');
        inputs.forEach(input => input.value = '');
    });
});

$(document).ready(function () {
    $('#formEditarCliente').on('submit', function (e) {
        e.preventDefault();

        const datosFormulario = $(this).serialize();

        $.ajax({
            url: 'ajax/actualizarCliente.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    alert("Cliente editado correctamente.");
                    $('#formEditarCliente')[0].reset();
                } else {
                    alert("Error: " + respuesta.error);
                }
            },
            error: function (xhr) {
                alert("Error al enviar la solicitud.");
                console.log(xhr.responseText);
            }
        });
    });
});
$('#ModalEditarCliente').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const id = button.data('id'); // obtiene data-id del botón
    // Guarda el ID en un campo oculto
    $('#idPersona').val(id);

    // Cargar datos del usuario vía AJAX
    $.ajax({
        url: 'ajax/obtenerCliente.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (usuario) {
            console.log("Datos recibidos:", usuario);

            $('#nombre1').val(usuario.nombre1);
            $('#nombre2').val(usuario.nombre2);
            $('#apellido1').val(usuario.apellido1);
            $('#apellido2').val(usuario.apellido2);
            $('#direccion').val(usuario.direccion);
            $('#telefono').val(usuario.telefono);
            $('#correo').val(usuario.correo);
            $('#fechaNacimiento').val(usuario.fechaNacimiento);
            $('#id_estado_editar').val(usuario.estado_usuario);
            $('#contrasena').val(usuario.contrasena);
        },

        error: function (xhr, status, error) {
            alert('Error al cargar los datos del usuario');
            console.log("XHR:", xhr);
            console.log("Estado:", status);
            console.log("Error:", error);
            console.log("Respuesta:", xhr.responseText);
        }

    });
});

$(document).ready(function () {
    $('#formCrearCliente').on('submit', function (e) {
        e.preventDefault();

        const datosFormulario = $(this).serialize();

        $.ajax({
            url: 'ajax/agregarCliente.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    alert("Cliente creado correctamente.");
                    $('#formCrearCliente')[0].reset();
                } else {
                    alert("Error: " + respuesta.error);
                }
            },
            error: function (xhr) {
                alert("Error al enviar la solicitud.");
                console.log(xhr.responseText);
            }
        });
    });
});