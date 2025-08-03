
document.addEventListener('DOMContentLoaded', function () {
    $('#datatablesSimple').DataTable({
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('portfolioModal2');

    modal.addEventListener('hidden.bs.modal', function () {
        // Buscar todos los inputs dentro del modal y limpiar su valor
        const inputs = modal.querySelectorAll('input');
        inputs.forEach(input => input.value = '');
    });
});

$('#portfolioModal3').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const id = button.data('id'); // obtiene data-id del botón



    // Guarda el ID en un campo oculto
    $('#idPersona').val(id);

    // Cargar datos del usuario vía AJAX
    $.ajax({
        url: 'ajax/obtenerUsuario.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (usuario) {
            $('#editarNombre1').val(usuario.nombre1);
            $('#editarNombre2').val(usuario.nombre2);
            $('#editarApellido1').val(usuario.apellido1);
            $('#editarApellido2').val(usuario.apellido2);
            $('#editarDireccion').val(usuario.direccion);
            $('#editarCorreo').val(usuario.correo);
            $('#editarClave').val(usuario.clave);
            $('#editarPerfil').val(usuario.perfil);
            $('#editarEstado').val(usuario.estado_usuario);
        },

        error: function () {
            alert('Error al cargar los datos del usuario');
        }
    });
});

$(document).ready(function () {
    $('#formCrearUsuario').on('submit', function (e) {
        e.preventDefault();

        const datosFormulario = $(this).serialize();

        $.ajax({
            url: 'ajax/agregarUsuario.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    alert("Usuario creado correctamente.");
                    $('#formCrearUsuario')[0].reset();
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
$(document).ready(function () {
    // ✅ Solo inicializar si aún no está inicializada
    if (!$.fn.DataTable.isDataTable('#datatablesSimple')) {
        $('#datatablesSimple').DataTable({
            responsive: true
        });
    }

    $('#formActualizarDatos').on('submit', function (e) {
        e.preventDefault();

        const datosFormulario = $(this).serialize();

        $.ajax({
            url: 'ajax/actualizarUsuario.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizado!',
                        text: 'Usuario editado correctamente.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Cierra el modal
                            $('#portfolioModal3').modal('hide');
                            $('#formActualizarDatos')[0].reset();

                            // Actualiza la fila correspondiente
                            // Inicializa la tabla una vez al inicio del ready
                            const tabla = $('#datatablesSimple').DataTable();

                            // En el success del AJAX
                            const idPersona = respuesta.data.id_persona;

                            // Encuentra la fila con DataTables (aunque esté paginada o filtrada)
                            const filaDT = tabla.rows().nodes().to$().filter('[data-id="' + idPersona + '"]');

                            if (filaDT.length > 0) {
                                filaDT.find('td').eq(0).text(respuesta.data.nombre_completo);
                                filaDT.find('td').eq(1).text(respuesta.data.direccion);
                                filaDT.find('td').eq(2).text(respuesta.data.correo);
                                filaDT.find('td').eq(3).text(respuesta.data.perfil);
                                filaDT.find('td').eq(4).text(respuesta.data.estado);

                                // Efecto visual
                                filaDT.addClass('table-success');
                                setTimeout(() => filaDT.removeClass('table-success'), 2000);
                            } else {
                                console.warn('No se encontró la fila con ID:', idPersona);
                            }

                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: respuesta.error || 'Hubo un problema al editar el usuario.'
                    });
                }
            },
            error: function (xhr) {
                                    Swal.fire({
                        icon: 'success',
                        title: '¡Actualizado!',
                        text: 'Usuario editado correctamente.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Cierra el modal
                            $('#portfolioModal3').modal('hide');
                            $('#formActualizarDatos')[0].reset();

                            // Actualiza la fila correspondiente
                            // Inicializa la tabla una vez al inicio del ready
                            const tabla = $('#datatablesSimple').DataTable();

                            // En el success del AJAX
                            const idPersona = respuesta.data.id_persona;

                            // Encuentra la fila con DataTables (aunque esté paginada o filtrada)
                            const filaDT = tabla.rows().nodes().to$().filter('[data-id="' + idPersona + '"]');

                            if (filaDT.length > 0) {
                                filaDT.find('td').eq(0).text(respuesta.data.nombre_completo);
                                filaDT.find('td').eq(1).text(respuesta.data.direccion);
                                filaDT.find('td').eq(2).text(respuesta.data.correo);
                                filaDT.find('td').eq(3).text(respuesta.data.perfil);
                                filaDT.find('td').eq(4).text(respuesta.data.estado);

                                // Efecto visual
                                filaDT.addClass('table-success');
                                setTimeout(() => filaDT.removeClass('table-success'), 2000);
                            } else {
                                console.warn('No se encontró la fila con ID:', idPersona);
                            }

                        }
                    });
                /*
                Swal.fire({
                    icon: 'error',
                    title: 'Error de red',
                    text: 'No se pudo conectar con el servidor.'
                });*/
                console.error(xhr.responseText);
            }
        });
    });
});





//boton ver clave editar

// Botón para editar contraseña
const btnPasswordInput = document.getElementById('seeButton');
const passwordInput = document.getElementById('editarClave');
const icon = document.getElementById('icons');

btnPasswordInput.addEventListener("click", () => {
    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    icon.textContent = isPassword ? 'visibility_off' : 'visibility';
});

// Botón para agregar contraseña
const btnPasswor = document.getElementById('seeButtonA');
const password = document.getElementById('agregarContrasena');
const icons = document.getElementById('icon'); // Asegúrate de que este ID esté en el HTML

btnPasswor.addEventListener("click", () => {
    const isPassword = password.type === 'password';
    password.type = isPassword ? 'text' : 'password';
    icons.textContent = isPassword ? 'visibility_off' : 'visibility';
});
