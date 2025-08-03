<?php
require_once(__DIR__ . '/../models/cita.php');

if (isset($_POST['id_cliente'])) {
    $id = intval($_POST['id_cliente']);
    $cliente = new Cita();
    $cliente->setIdCliente($id);
    $datos = $cliente->filtrarClienteFacturar();

    if (!empty($datos)) {
        echo "
        <form id='formSeleccionCitas'>
            <table class='table table-bordered'>
                <thead>
                    <tr>
                        <th>Seleccionar</th>                        
                        <th>Observación</th>
                        <th>Valor</th>
                        <th>Servicio</th>
                        <th>Especialista</th>
                        <th>Abono</th>
                    </tr>
                </thead>
                <tbody>";
        foreach ($datos as $dato) {
            echo "<tr>
                    <td><input type='checkbox' name='citas[]' value='{$dato['id_cita']}' data-valor='{$dato['valor']}' data-abono='{$dato['abono']}' class='check-cita'></td>
                    <td>{$dato['observacion']}</td>
                    <td>{$dato['valor']}</td>
                    <td>{$dato['servicio']}</td>
                    <td>{$dato['especialista']}</td>
                    <td>{$dato['abono']}</td>
                </tr>";
        }
        echo "</tbody>
            </table>
            <button type='submit' class='btn btn-primary mt-2'>Facturar</button>
        </form>";
    } else {
        echo "<div class='alert alert-warning'>No se encontraron citas para este cliente.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>No se recibió ID de cliente.</div>";
}
?>
