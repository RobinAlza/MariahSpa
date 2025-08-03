<?php
require_once __DIR__ . '/../models/usuario.php';

if (isset($_POST['id_salon']) && !empty($_POST['id_salon'])) {
    $idSalon = $_POST['id_salon'];

    // Instanciar el modelo
    $usuario = new Usuario(null, null, null, null, null, null, null, null, null, null, $idSalon);

    // Llamar al método que obtiene los especialistas por salón
    $especialistas = $usuario->especialistaPorSalon();

    echo '<option value="">Seleccione un profesional</option>';
    foreach ($especialistas as $esp) {
        echo '<option value="' . $esp->getIdPersona() . '">' . $esp->getNombre1() . ' ' . $esp->getApellido1() . '</option>';
    }
} else {
    echo '<option value="">No hay especialistas disponibles</option>';
}
