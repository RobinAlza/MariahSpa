<?php
// Mostrar errores durante desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('UTC');
require_once(__DIR__ . '/../models/cita.php');
require_once(__DIR__ . '/../config/mailConfig.php');
require_once(__DIR__ . '/../models/cliente.php'); // Asegúrate de tener acceso al DAO
require_once(__DIR__ . '/../models/servicio.php');

$fechaAgendamiento = date("Y-m-d H:i:s");
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fecha = $_POST['fechaSeleccionada'] ?? null;
    $salon = $_POST['asignarSalon'] ?? null;
    $idCliente = $_POST['id_cliente'] ?? null;
    $servicios = $_POST['tipoServicioEditar'] ?? null;
    $usuarios = $_POST['usuarioP'] ?? [];
    $horas = $_POST['hora'] ?? [];
    $observacion = $_POST['observacion'] ?? '';
    $abono = $_POST['inputAbonoCita'] ?? null;
    $medioPagoCita = $_POST['asignarMedioPagoCita'] ;

    if (empty($abono)) {
        $abono = 0;
    }
    if (empty($medioPagoCita)){
        $medioPagoCita = 4;
    }
    if(empty($observacion))
    {
        $observacion = "N/A";
    }
    if (!$fecha || !$salon || !$idCliente || empty($servicios) || empty($usuarios) || empty($horas)) {
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
        exit;
    }

    $cantidad = count($servicios);
    $resultados = [];
    $citasResumen = [];

    for ($i = 0; $i < $cantidad; $i++) {
        $idServicio = $servicios[$i];
        $usuario = $usuarios[$i];
        $hora = $horas[$i];

        // Buscar y agregar color, título, hora final
        $servicio = new Servicio();
        $servicio->setIdServicio($idServicio); 
        $datos = $servicio->consultarPorIdCita();

        if ($datos) {
            $titulo = $datos['descripcion'];
            $minutos = $datos['minutos'];
            $color = $datos['color'];
        } else {
            echo json_encode(["success" => false, "message" => "Error al obtener datos del servicio."]);
            exit;
        }

        $fechaHoraStr = $fecha . ' ' . $hora;
        $fechaHora = DateTime::createFromFormat('Y-m-d H:i', $fechaHoraStr);
        if (!$fechaHora) {
            echo json_encode(["success" => false, "message" => "Error en formato de fecha: $fechaHoraStr"]);
            exit;
        }

        $fechaHoraSumada = clone $fechaHora;
        $fechaHoraSumada->add(new DateInterval('PT' . $minutos . 'M')); // se suman minutos

        $cita = new Cita();
        $cita->setIdSalon($salon);
        $cita->setObservacion($observacion);
        $cita->setTitulo($titulo);
        $cita->setIdCliente($idCliente);
        $cita->setIdServicio($idServicio); 
        $cita->setIdUsuario($usuario);
        $cita->setFechaInicial($fechaHora);
        $cita->setFechaFinal($fechaHoraSumada);
        $cita->setIdEstadoCita(1);
        $cita->setAbono($abono);
        $cita->setFechaAgendamiento($fechaAgendamiento);
        $cita->setIdMedioPagoAbono($medioPagoCita);
        $cita->setColor($color);

        $resultado = $cita->guardarCita(); // ahora devuelve true/false o el id
        $resultados[] = $resultado;


        //envio de correo
        if (!empty($resultados[$i])) { // cita guardada correctamente
            $horaMostrar = $horas[$i];
            $servicioId = $servicios[$i];

            $servicio = new Servicio($servicioId);
            $servicio->consultarPorId1();
            $nombreServicio = $servicio->getDescripcion();

            $citasResumen[] = [
                'fecha' => $fecha,
                'hora' => $horaMostrar,
                'servicio' => $nombreServicio
            ];
        }
    }



    // Solo tomamos la primera cita para mostrar en el correo
    if (!empty($citasResumen)) {

        $cliente = new Cliente($idCliente);
        $cliente->consultarPorId();
        $correoCliente = $cliente->getCorreo();
        $nombreCliente = $cliente->NombreCompleto(); // ajusta según tus getters
        enviarConfirmacionCita($correoCliente, $nombreCliente, $citasResumen);
    }

    $todoOk = !in_array(false, $resultados, true);

    echo json_encode([
        "success" => $todoOk,
        "message" => $todoOk
            ? "Todas las citas fueron registradas correctamente."
            : "Algunas citas no se pudieron registrar.",
        "ids_generados" => $resultados
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}
