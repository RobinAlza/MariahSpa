<?php
require_once(__DIR__ . '/../models/cita.php');
require_once(__DIR__ . '/../models/salon.php');


if (isset($_POST['id_cliente'])) {
    $id = intval($_POST['id_cliente']);

    $cita = new Cita(null, null, null, $id); // Pasar idCliente en el constructor
    $datos = $cita->consultarPorCliente();   // Llama a la función que retorna objetos Cita

    if (!empty($datos)) {
        echo "<table class='table table-bordered'>
                <thead>
                    <tr>
                        <th>ID Cita</th>
                        <th>Fecha</th>
                        <th>Título</th>
                        <th>Servicio</th>
                        <th>Especialista</th>
                        <th>Salón</th>
                        <th>Editar</th>
                        <th>Cancelar</th>
                    </tr>
                </thead>
                <tbody>";

        foreach ($datos as $c) {
            $idCita = $c->getIdCita();
            $fecha = $c->getFechaInicial();
            $titulo = $c->getTitulo();
            $servicio = $c->getIdServicio();
            $especialista = $c->getIdUsuario();
            $salon = $c->getIdSalon();

            echo "<tr id='fila-cita-$idCita'>
                    <td>$idCita</td>
                    <td>$fecha</td>
                    <td>$titulo</td>
                    <td>" . ($servicio ? $servicio->getDescripcion() : 'No disponible') . "</td>
                    <td>" . ($especialista ? $especialista->NombreCompleto() : 'No disponible') . "</td>
                    <td>" . ($salon ? $salon->getNombre() : 'No disponible') . "</td>
                    <td>
                        <button class='btn btn-primary btn-sm editar-cita'
                            data-id='$idCita'
                            data-title='$titulo'
                            data-start='$fecha'
                            data-servi='" . ($servicio ? $servicio->getIdServicio() : '') . "'
                            data-especialista='" . ($especialista ? $especialista->getIdPersona() : '') . "'
                            data-salon='" . ($salon ? $salon->getIdSalon() : '') . "'>
                            Editar
                        </button>
                    </td>
                    <td>
                        <button class='btn btn-danger btn-sm cancelar-cita' data-id='$idCita'>
                            Cancelar
                        </button>
                    </td>
                </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<div class='alert alert-warning'>No se encontraron citas para este cliente.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>No se recibió ID de cliente.</div>";
}
