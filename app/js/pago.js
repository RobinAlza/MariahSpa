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
    $('#formCrearVale').on('submit', function (e) {
        e.preventDefault();
        const datosFormulario = $(this).serialize();
        $.ajax({
            url: 'ajax/agregarVale.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    alert("Vale creado correctamente.");
                    $('#formCrearVale')[0].reset();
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
    $('#formCrearPago').on('submit', function (e) {
        e.preventDefault();
        const datosFormulario = $(this).serialize();
        $.ajax({
            url: 'ajax/agregarPago.php',
            type: 'POST',
            data: datosFormulario,
            dataType: 'json',
            success: function (respuesta) {
                if (respuesta.success) {
                    alert("Pago creado correctamente.");
                    $('#formCrearPago')[0].reset();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('crearPagoModal'));
                    modal.hide();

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


document.addEventListener("DOMContentLoaded", function () {
    const btnAgregar = document.getElementById("agregarPago");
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