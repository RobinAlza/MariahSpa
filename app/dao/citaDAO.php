<?php
class CitaDAO
{
    protected $idCita;
    protected $observacion;
    protected $titulo; // Added title property
    protected $idCliente;
    protected $idServicio;
    protected $idUsuario;
    protected $idEstadoCita;
    protected $fechaInicial;
    protected $fechaFinal;
    protected $idSalon;
    protected $abono;
    protected $id_medio_pago_abono;
    protected $fecha_agendamiento;

    protected $color;
    public function __construct($idCita = null, $observacion = "", $titulo = "", $idCliente = 0, $idServicio = 0, $idUsuario = 0, $idEstadoCita = 0, $fechaInicial = "", $fechaFinal = "", $idSalon = 0, $abono = 0, $id_medio_pago_abono = 0, $fecha_agendamiento = "", $color = "")
    {
        $this->idCita = $idCita;
        $this->observacion = $observacion;
        $this->titulo = $titulo; // Initialize title
        $this->idCliente = $idCliente;
        $this->idServicio = $idServicio;
        $this->idUsuario = $idUsuario;
        $this->idEstadoCita = $idEstadoCita;
        $this->fechaInicial = $fechaInicial;
        $this->fechaFinal = $fechaFinal;
        $this->idSalon = $idSalon;
        $this->abono = $abono;
        $this->id_medio_pago_abono = $id_medio_pago_abono;
        $this->fecha_agendamiento = $fecha_agendamiento;
        $this->color = $color;
    }


    public function consultarPorId()
    {
        return "SELECT 
                observacion, 
                title, 
                id_cliente, 
                id_servicio, 
                id_usuario, 
                id_estado_cita, 
                start, 
                end, 
                id_salon, 
                abono 
            FROM cita 
            WHERE id_cita = '$this->idCita'";
    }



    public function consultarCita()
    {
        return "SELECT id_cita,observacion,titulo,id_cliente,id_servicio,id_usuario,id_estado_cita,start,end FROM cita";
    }
    public function consultarCitaPorUsuario($idUsuario)
    {
        return "SELECT start, end FROM cita WHERE id_usuario = $idUsuario AND DATE(start) = '2025-06-17'";
    }
    public function guardarCita()
    {
        return "INSERT INTO cita (
                        observacion, title, id_cliente, id_servicio, id_usuario, id_estado_cita, start, end, color, id_salon,abono, id_medio_pago_abono, fecha_agendamiento
                    ) VALUES (
                        '$this->observacion',
                        '$this->titulo',
                        $this->idCliente,
                        $this->idServicio,
                        $this->idUsuario,
                        $this->idEstadoCita,
                        '$this->fechaInicial',
                        '$this->fechaFinal',
                        '$this->color',
                        $this->idSalon,
                        $this->abono,
                        $this->id_medio_pago_abono,
                        '$this->fecha_agendamiento'
                    )";
    }

    public function consultarPorCliente()
    {
        return "SELECT 
    c.id_cita, 
    c.start, 
    c.title,  
    c.id_usuario, 
    cu.nombre_1, 
    cu.nombre_2, 
    cu.apellido_1, 
    cu.apellido_2,
    c.id_salon,
    c.id_servicio
FROM cita c
JOIN cliente cl ON c.id_cliente = cl.id_cliente 
JOIN usuario cu ON c.id_usuario = cu.id_usuario
JOIN salon s ON c.id_salon = s.id_salon
JOIN servicio sv ON c.id_servicio = sv.id_servicio
WHERE c.id_cliente = '$this->idCliente' 
  AND c.id_estado_cita = 1";
    }

    public function consultarRecordatorioCita()
    {
        return "SELECT cm.id_cita, cm.start, cm.end, c.nombre_1, c.apellido_1, c.correo, s.descripcion AS servicio FROM cita cm JOIN cliente c ON cm.id_cliente = c.id_cliente JOIN servicio s ON cm.id_servicio = s.id_servicio WHERE cm.start BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR) AND cm.id_estado_cita = 1";
    }


    public function filtrarClienteReagendar()
    {
        $idCliente = addslashes($this->idCita);
        return "SELECT  c.id_cita,c.observacion,s.valor,CONCAT(ts.tipo_servicio,' ',s.descripcion)AS servicio,CONCAT(u.nombre_1,' ',u.apellido_1) AS especialista,c.abono FROM cita AS c JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio JOIN usuario as u ON u.id_usuario = c.id_usuario WHERE c.id_cliente=$idCliente AND c.id_estado_cita = 1";
    }

    public function actualizarCita()
    {
        return "UPDATE cita SET
                        observacion = '$this->observacion',
                        title = '$this->titulo',
                        id_cliente = $this->idCliente,
                        id_servicio = $this->idServicio,
                        id_usuario = $this->idUsuario,
                        id_estado_cita = $this->idEstadoCita,
                        start = '$this->fechaInicial',
                        end = '$this->fechaFinal',
                        id_salon = $this->idSalon
                    WHERE id_cita = $this->idCita";
    }

    public function eliminarCita()
    {
        return "DELETE FROM cita WHERE id_cita = $this->idCita";
    }
    public function filtrarClienteFacturar()
    {
        $idCliente = addslashes($this->idCita);
        return "SELECT  c.id_cita,c.observacion,s.valor,CONCAT(ts.tipo_servicio,' ',s.descripcion)AS servicio,CONCAT(u.nombre_1,' ',u.apellido_1) AS especialista,c.abono FROM cita AS c JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio JOIN usuario as u ON u.id_usuario = c.id_usuario WHERE c.id_cliente=$idCliente AND c.id_estado_cita = 1";
    }
    public function cambiarEstadoCitaRealizada()
    {
        return "UPDATE cita SET id_estado_cita = 2 WHERE id_cita = $this->idCita";
    }
    public function consultarCitaRealizadaEnElMes()
    {
        return "SELECT COUNT(*) FROM factura WHERE MONTH(fecha_factura) = MONTH(CURRENT_DATE) AND YEAR(fecha_factura) = YEAR(CURRENT_DATE)";
    }
    public function consultarCitaPendiente()
    {
        return "SELECT COUNT(*) FROM cita WHERE id_estado_cita = 1 AND MONTH(start) = MONTH(CURRENT_DATE) AND YEAR(start) = YEAR(CURRENT_DATE)";
    }

    public function CancelarCita()
    {
        return "UPDATE cita SET id_estado_cita = 2 WHERE id_cita  = $this->idCita";
    }

    public function reagendarCita()
    {
        return "UPDATE cita SET id_usuario = $this->idUsuario, start = '$this->fechaInicial', id_salon = $this->idSalon
                WHERE id_cita = $this->idCita";
    }
    public function contarCitaFinalizadasPorCliente()
    {
        return "SELECT COUNT(*) FROM cita
        WHERE id_estado_cita = 2 AND id_cliente = '$this->idCliente'";
    }
    public function contarCitaPendientePorCliente()
    {
        return "SELECT COUNT(*) FROM cita
        WHERE id_estado_cita = 1 AND id_cliente = '$this->idCliente'";
    }

    public function contarCitaFinalizadasPorClienteMes()
    {
        return "SELECT COUNT(*) FROM cita
            WHERE id_estado_cita = 2
              AND id_cliente = '$this->idCliente'
              AND MONTH(start) = MONTH(CURRENT_DATE)
              AND YEAR(start) = YEAR(CURRENT_DATE)";
    }
    public function contarCitaPendientePorClienteMes()
    {
        return "SELECT COUNT(*) FROM cita
            WHERE id_estado_cita = 1
              AND id_cliente = '$this->idCliente'
              AND MONTH(start) = MONTH(CURRENT_DATE)
              AND YEAR(start) = YEAR(CURRENT_DATE)";
    }

    public function contarCitaFinalizadasPorUsuario()
    {
        return "SELECT COUNT(*) FROM cita
        WHERE id_estado_cita = 2 AND id_usuario = '$this->idUsuario'";
    }
    public function contarCitaPendientePorUsuario()
    {
        return "SELECT COUNT(*) FROM cita
        WHERE id_estado_cita = 1 AND id_usuario = '$this->idUsuario'";
    }

    public function contarCitaFinalizadasPorUsuarioDia()
    {
        return "SELECT COUNT(*) FROM cita
            WHERE id_estado_cita = 2
              AND id_usuario = '$this->idUsuario'
             AND DATE(start) = CURRENT_DATE";
    }

    public function contarCitaPendientePorUsuarioDia()
    {
        return "SELECT COUNT(*) FROM cita
            WHERE id_estado_cita = 1
              AND id_usuario = '$this->idUsuario'
              AND DATE(start) = CURRENT_DATE";
    }




    public function cambiarEstadoCita()
    {
        return "UPDATE cita SET id_estado_cita = 3 WHERE id_estado_cita = 1 AND end < NOW()";
    }
    public function filtrarDetalleCita()
    {
        return "SELECT ts.tipo_servicio, COUNT(c.id_servicio) AS total_servicios FROM CITA AS c JOIN servicio AS s ON c.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio WHERE c.id_estado_cita = 2 AND c.start >= '$this->fechaInicial' AND c.end <= '$this->fechaFinal' AND c.id_usuario = $this->idUsuario GROUP BY ts.id_tipo_servicio ORDER BY ts.id_tipo_servicio ASC";
    }
    public function obtenerProfesionalMasSolicitadaMes()
    {
        return "SELECT CONCAT(u.nombre_1, ' ', u.apellido_1) AS nombre_completo, COUNT(*) AS cantidad_citas FROM cita AS c JOIN usuario AS u ON c.id_usuario = u.id_usuario WHERE MONTH(c.start) = MONTH(CURDATE()) AND YEAR(c.start) = YEAR(CURDATE()) AND c.id_estado_cita = 2 GROUP BY c.id_usuario ORDER BY cantidad_citas DESC LIMIT 3";
    }
    public function obtenerSalonMasSolicitadoMes()
    {
        return "SELECT nombre AS salon, COUNT(*) AS cantidad FROM cita AS c JOIN salon AS s ON c.id_salon = s.id_salon WHERE MONTH(c.start) = MONTH(CURDATE()) AND YEAR(c.start) = YEAR(CURDATE()) AND c.id_estado_cita = 2 GROUP BY c.id_salon";
    }
}
