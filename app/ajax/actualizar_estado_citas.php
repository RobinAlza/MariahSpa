<?php
// Conexión a la base de datos
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../models/cita.php');

// Crear instancia de la clase
$cita = new Cita();

// Ejecutar la función que actualiza el estado de las citas
$resultado = $cita->cambiarEstadoCita();

// Verificar si la operación fue exitosa
if ($resultado) {
    echo "Citas actualizadas correctamente.\n";
} else {
    echo "No se actualizaron citas o hubo un error.\n";
}
?>
