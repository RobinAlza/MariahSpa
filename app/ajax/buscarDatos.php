<?php
require_once(__DIR__ . '/../models/cliente.php');

if (isset($_POST['texto']) && strlen(trim($_POST['texto'])) >= 3) {
    $texto = trim($_POST['texto']);

    // Buscamos por teléfono
    $cliente = new Cliente();
    $cliente->setTelefono($texto);
    $cliente->setNombre1($texto);
    $cliente->setApellido1($texto);

    // Ejecutamos la función filtrada
    $clientes = $cliente->filtrarCliente();

    // Mostramos los resultados
    if (!empty($clientes)) {
        foreach ($clientes as $c) {
            $id = $c->getIdPersona();
            $nombreCompleto = $c->getNombre1() . " " . $c->getNombre2() . " " . $c->getApellido1() . " " . $c->getApellido2();
            echo "<div class='list-group-item cliente-item' data-id='$id'>$nombreCompleto</div>";
        }
    } else {
        echo "<div class='list-group-item'>No se encontraron resultados</div>";
    }
} else {
    echo "<div class='list-group-item'>Ingrese al menos 3 caracteres</div>";
}

?>
