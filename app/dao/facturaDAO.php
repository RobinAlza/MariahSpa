<?php

class FacturaDAO
{
    private $idFactura;
    private $consecutivo;
    private $valorTotal;
    private $idMedioPago;
    private $fechaFactura;


    public function __construct($idFactura = null, $consecutivo = null, $valorTotal = null, $idMedioPago = null, $fechaFactura = null)
    {
        $this->idFactura = $idFactura;
        $this->consecutivo = $consecutivo;
        $this->valorTotal = $valorTotal;
        $this->idMedioPago = $idMedioPago;
        $this->fechaFactura = $fechaFactura;
    }
    public function consultarTodos()
    {
        return "SELECT id_factura, consecutivo, valor_total, id_medio_pago, fecha_factura FROM factura";
    }
    public function consultarPorConsecutivo()
    {
        return "SELECT id_factura, consecutivo, valor_total, id_medio_pago, fecha_factura FROM factura WHERE consecutivo = '{$this->consecutivo}'";
    }
    public function consultarPorId()
    {
        return "SELECT id_factura, consecutivo, valor_total, id_medio_pago, fecha_factura FROM factura WHERE id_factura = {$this->idFactura}";
    }
    public function guardar()
    {
        return "INSERT INTO factura (consecutivo, valor_total, id_medio_pago, fecha_factura) VALUES ('{$this->consecutivo}', {$this->valorTotal}, {$this->idMedioPago}, '{$this->fechaFactura}')";
    }
    public function obtenerUltimoConsecutivo()
    {
        return "SELECT MAX(id_factura) AS ultimo FROM factura";
    }
    public function obtenerServicioMasSolicitado()
    {
        return "SELECT s.descripcion, COUNT(*) AS cantidad FROM detalle_factura df JOIN cita c ON df.id_cita = c.id_cita JOIN servicio s ON c.id_servicio = s.id_servicio GROUP BY s.id_servicio ORDER BY cantidad DESC LIMIT 3";
    }
    public function obtenerTotalDelMes($mes, $id_salon)
    {

        return "SELECT agrupado.medio_pago, agrupado.origen, SUM(agrupado.valor) AS total_recibido FROM ( SELECT mp.descripcion AS medio_pago, 'abono' AS origen, c.abono AS valor FROM cita c JOIN medio_pago mp ON mp.id_medio_pago = c.id_medio_pago_abono WHERE MONTH(c.fecha_agendamiento) = '$mes' AND YEAR(c.fecha_agendamiento) = YEAR(CURDATE()) AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT mp.descripcion AS medio_pago, 'factura' AS origen, f.valor_total AS valor FROM factura f JOIN medio_pago mp ON mp.id_medio_pago = f.id_medio_pago WHERE MONTH(f.fecha_factura) = '$mes' AND YEAR(f.fecha_factura) = YEAR(CURDATE()) UNION ALL SELECT 'Total Abonos' AS medio_pago, 'abono' AS origen, IFNULL(SUM(c.abono), 0) AS valor FROM cita c WHERE MONTH(c.fecha_agendamiento) = '$mes' AND YEAR(c.fecha_agendamiento) = YEAR(CURDATE()) AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT 'Total Factura' AS medio_pago, 'factura' AS origen, IFNULL(SUM(f.valor_total), 0) AS valor FROM factura f WHERE MONTH(f.fecha_factura) = '$mes' AND YEAR(f.fecha_factura) = YEAR(CURDATE()) UNION ALL SELECT 'Total General' AS medio_pago, 'todos' AS origen, abonos + facturas AS valor FROM ( SELECT IFNULL(SUM(abono), 0) AS abonos FROM cita WHERE MONTH(fecha_agendamiento) = '$mes' AND YEAR(fecha_agendamiento) = YEAR(CURDATE()) AND id_salon = $id_salon ) AS t1 CROSS JOIN ( SELECT IFNULL(SUM(valor_total), 0) AS facturas FROM factura WHERE MONTH(fecha_factura) = '$mes' AND YEAR(fecha_factura) = YEAR(CURDATE()) ) AS t2 ) AS agrupado GROUP BY agrupado.medio_pago, agrupado.origen ORDER BY CASE WHEN agrupado.medio_pago = 'Total General' THEN 1 WHEN agrupado.medio_pago = 'Total Factura' THEN 2 WHEN agrupado.medio_pago = 'Total Abonos' THEN 3 ELSE 4 END, FIELD(agrupado.origen, 'todos', 'factura', 'abono'), agrupado.medio_pago";
    }

    public function obtenerTotalDelDia($fecha, $id_salon)
    {
        return "SELECT agrupado.medio_pago, agrupado.origen, SUM(agrupado.valor) AS total_recibido FROM ( SELECT mp.descripcion AS medio_pago, 'abono' AS origen, c.abono AS valor FROM cita c JOIN medio_pago mp ON mp.id_medio_pago = c.id_medio_pago_abono WHERE DATE(c.fecha_agendamiento) = '$fecha' AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT mp.descripcion AS medio_pago, 'factura' AS origen, f.valor_total AS valor FROM factura f JOIN medio_pago mp ON mp.id_medio_pago = f.id_medio_pago WHERE DATE(f.fecha_factura) = '$fecha' UNION ALL SELECT 'Total Abonos' AS medio_pago, 'abono' AS origen, IFNULL(SUM(c.abono), 0) AS valor FROM cita c WHERE DATE(c.fecha_agendamiento) = '$fecha' AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT 'Total Factura' AS medio_pago, 'factura' AS origen, IFNULL(SUM(f.valor_total), 0) AS valor FROM factura f WHERE DATE(f.fecha_factura) = '$fecha' UNION ALL SELECT 'Total General' AS medio_pago, 'todos' AS origen, abonos + facturas AS valor FROM ( SELECT IFNULL(SUM(abono), 0) AS abonos FROM cita WHERE DATE(fecha_agendamiento) = '$fecha' AND id_salon = $id_salon ) AS t1 CROSS JOIN ( SELECT IFNULL(SUM(valor_total), 0) AS facturas FROM factura WHERE DATE(fecha_factura) = '$fecha' ) AS t2 ) AS agrupado GROUP BY agrupado.medio_pago, agrupado.origen ORDER BY CASE WHEN agrupado.medio_pago = 'Total General' THEN 1 WHEN agrupado.medio_pago = 'Total Factura' THEN 2 WHEN agrupado.medio_pago = 'Total Abonos' THEN 3 ELSE 4 END, FIELD(agrupado.origen, 'todos', 'factura', 'abono'), agrupado.medio_pago";
    }

    public function obtenerTotalPorFechas($fecha_inicio, $fecha_fin, $id_salon)
    {

        return "SELECT agrupado.medio_pago, agrupado.origen, SUM(agrupado.valor) AS total_recibido FROM ( SELECT mp.descripcion AS medio_pago, 'abono' AS origen, c.abono AS valor FROM cita c JOIN medio_pago mp ON mp.id_medio_pago = c.id_medio_pago_abono WHERE c.fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT mp.descripcion AS medio_pago, 'factura' AS origen, f.valor_total AS valor FROM factura f JOIN medio_pago mp ON mp.id_medio_pago = f.id_medio_pago WHERE f.fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' UNION ALL SELECT 'Total Abonos' AS medio_pago, 'abono' AS origen, IFNULL(SUM(c.abono), 0) AS valor FROM cita c WHERE c.fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' AND c.abono > 0 AND c.id_salon = $id_salon UNION ALL SELECT 'Total Factura' AS medio_pago, 'factura' AS origen, IFNULL(SUM(f.valor_total), 0) AS valor FROM factura f WHERE f.fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' UNION ALL SELECT 'Total General' AS medio_pago, 'todos' AS origen, abonos + facturas AS valor FROM ( SELECT IFNULL(SUM(abono), 0) AS abonos FROM cita WHERE fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' AND id_salon = $id_salon ) AS t1 CROSS JOIN ( SELECT IFNULL(SUM(valor_total), 0) AS facturas FROM factura WHERE fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' ) AS t2 ) AS agrupado GROUP BY agrupado.medio_pago, agrupado.origen ORDER BY CASE WHEN agrupado.medio_pago = 'Total General' THEN 1 WHEN agrupado.medio_pago = 'Total Factura' THEN 2 WHEN agrupado.medio_pago = 'Total Abonos' THEN 3 ELSE 4 END, FIELD(agrupado.origen, 'todos', 'factura', 'abono'), agrupado.medio_pago";
    }

    public function obtenerTotalPorFechasGlobal($fecha_inicio, $fecha_fin)
    {
        return "SELECT agrupado.medio_pago, agrupado.origen, SUM(agrupado.valor) AS total_recibido FROM ( SELECT mp.descripcion AS medio_pago, 'abono' AS origen, c.abono AS valor FROM cita c JOIN medio_pago mp ON mp.id_medio_pago = c.id_medio_pago_abono WHERE c.fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' AND c.abono > 0 UNION ALL SELECT mp.descripcion AS medio_pago, 'factura' AS origen, f.valor_total AS valor FROM factura f JOIN medio_pago mp ON mp.id_medio_pago = f.id_medio_pago WHERE f.fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' UNION ALL SELECT 'Total Abonos' AS medio_pago, 'abono' AS origen, IFNULL(SUM(c.abono), 0) AS valor FROM cita c WHERE c.fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' AND c.abono > 0 UNION ALL SELECT 'Total Factura' AS medio_pago, 'factura' AS origen, IFNULL(SUM(f.valor_total), 0) AS valor FROM factura f WHERE f.fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' UNION ALL SELECT 'Total General' AS medio_pago, 'todos' AS origen, abonos + facturas AS valor FROM ( SELECT IFNULL(SUM(abono), 0) AS abonos FROM cita WHERE fecha_agendamiento BETWEEN '$fecha_inicio' AND '$fecha_fin' ) AS t1 CROSS JOIN ( SELECT IFNULL(SUM(valor_total), 0) AS facturas FROM factura WHERE fecha_factura BETWEEN '$fecha_inicio' AND '$fecha_fin' ) AS t2 ) AS agrupado GROUP BY agrupado.medio_pago, agrupado.origen ORDER BY CASE WHEN agrupado.medio_pago = 'Total General' THEN 1 WHEN agrupado.medio_pago = 'Total Factura' THEN 2 WHEN agrupado.medio_pago = 'Total Abonos' THEN 3 ELSE 4 END, FIELD(agrupado.origen, 'todos', 'factura', 'abono'), agrupado.medio_pago;";
    }
    public function consultarNominaPorSalonYFecha($fecha1, $fecha2, $id_salon)
    {
        return "SELECT u.id_usuario AS id_usuario, CONCAT(u.nombre_1, ' ', u.apellido_1) AS especialista, COUNT(c.id_cita) AS servicios_realizados, IFNULL(SUM(s.valor / 2), 0) AS total_nomina FROM usuario u LEFT JOIN cita c ON c.id_usuario = u.id_usuario AND c.id_estado_cita = 2 AND DATE(c.start) BETWEEN '$fecha1' AND '$fecha2' LEFT JOIN servicio s ON c.id_servicio = s.id_servicio WHERE u.id_salon = '$id_salon' GROUP BY u.id_usuario ORDER BY total_nomina DESC
            ";
    }
    public function consultarDetalleNomina()
    {
        return "SELECT s.nombre_servicio, COUNT(*) AS cantidad_realizada, COUNT(*) * 0.5 AS ganancia_aproximada FROM cita c INNER JOIN servicio s ON c.id_servicio = s.id_servicio WHERE c.id_usuario = ? AND c.id_estado_cita = 2 AND DATE(c.start) BETWEEN ? AND ? GROUP BY s.id_servicio ORDER BY cantidad_realizada DESC";
    }
}
