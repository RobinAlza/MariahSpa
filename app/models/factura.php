<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/facturaDAO.php');
require_once(__DIR__ . '/../models/medioPago.php');
    class Factura{
       private $idFactura;
       private $consecutivo;
       private $valorTotal; 
       private $idMedioPago;
       private $fechaFactura;
       private $medioPagoObj;

        // Constructor
       public function __construct($idFactura=0,$consecutivo="" ,$valorTotal=0, $idMedioPago=0, $fechaFactura="") {
            $this->idFactura = $idFactura;
            $this->consecutivo = $consecutivo;
            $this->valorTotal = $valorTotal;
            $this->idMedioPago = $idMedioPago;
            $this->fechaFactura = $fechaFactura;
        }

        public function getIdFactura() {
            return $this->idFactura;
        }

        public function getConsecutivo() {
            return $this->consecutivo;
        }

        public function getValorTotal() {
            return $this->valorTotal;
        }

        public function getIdMedioPago() {
            return $this->idMedioPago;
        }

        public function getFechaFactura() {
            return $this->fechaFactura;
        }

        public function setIdFactura($idFactura) {
            $this->idFactura = $idFactura;
        }

        public function setConsecutivo($consecutivo) {
            $this->consecutivo = $consecutivo;
        }

        public function setValorTotal($valorTotal) {
            $this->valorTotal = $valorTotal;
        }
        public function setIdMedioPago($idMedioPago) {
            $this->idMedioPago = $idMedioPago;
        }
        public function setFechaFactura($fechaFactura) {
            $this->fechaFactura = $fechaFactura;
        }
        public function setMedioPagoObj($medioPagoObj) {
            $this->medioPagoObj = $medioPagoObj;
        }

        public function getMedioPagoObj() {
            return $this->medioPagoObj;
        }
        
        public function consultarTodos() 
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();

            $facturaDAO = new FacturaDAO();
            $facturas = array();
            $medioPagoCache = array();

            $resultado = $conexion->ejecutarConsulta($facturaDAO->consultarTodos());

            while ($registro = $conexion->siguienteRegistro()) {
                $idMedioPago = $registro[3];

                // Cache para evitar consultas repetidas
                if (array_key_exists($idMedioPago, $medioPagoCache)) {
                    $medioDePago = $medioPagoCache[$idMedioPago];
                } else {
                    // Instanciar el modelo MedioPago, no el DAO
                    $medioDePago = new MedioPago($idMedioPago);
                    $medioDePago->consultarPorId(); // esto debe poblar la descripción
                    $medioPagoCache[$idMedioPago] = $medioDePago;
                }

                // Ahora $medioDePago es un objeto MedioPago válido
                $factura = new Factura($registro[0], $registro[1], $registro[2], $idMedioPago, $registro[4]);
                $factura->setMedioPagoObj($medioDePago); // aquí sí le asignas el objeto
                $facturas[] = $factura;
            }

            $conexion->cerrarConexion();
            return $facturas;
        }

        public function consultarPorId() 
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new facturaDAO($this->idFactura);
            $resultado = $conexion->ejecutarConsulta($facturaDAO->consultarPorId());
            if ($registro = $conexion->siguienteRegistro()) {
                $this->idFactura = $registro[0];
                $this->consecutivo = $registro[1]; // Assuming the 4th index is the consecutivo
                $this->valorTotal = $registro[2];
                $this->idMedioPago = $registro[3];
                $this->fechaFactura = $registro[4];
                return true;
            }
            $conexion->cerrarConexion();
            return false;
        }
        public function guardar() 
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new facturaDAO(null, $this->consecutivo, $this->valorTotal, $this->idMedioPago, $this->fechaFactura);
            $conexion->ejecutarConsulta($facturaDAO->guardar());
            $resultado = $conexion->obtenerLlaveAutonumerica();
            $conexion->cerrarConexion();
            return $resultado;
        }
        public function consultarPorConsecutivo() 
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new facturaDAO(null, $this->consecutivo);
            $conexion->ejecutarConsulta($facturaDAO->consultarPorConsecutivo());
            if ($registro = $conexion->siguienteRegistro()) {
                $this->idFactura = $registro[0];
                $this->consecutivo = $registro[1];
                $this->valorTotal = $registro[2];
                $this->idMedioPago = $registro[3];
                $this->fechaFactura = $registro[4];
                return true;
            }
            $conexion->cerrarConexion();
            return false;
        }
        public static function obtenerUltimoConsecutivo() 
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();

            $facturaDAO = new facturaDAO();
            $sql = $facturaDAO->obtenerUltimoConsecutivo();
            $conexion->ejecutarConsulta($sql);

            $ultimoConsecutivo = 0;
            while ($registro = $conexion->siguienteRegistro()) {
                $ultimoConsecutivo = isset($registro['ultimo']) ? $registro['ultimo'] : (isset($registro[0]) ? $registro[0] : 0);
            }

            $conexion->cerrarConexion();
            return $ultimoConsecutivo;
        }

        public function obtenerServiciosConCantidad()
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();

            $facturaDAO = new FacturaDAO();
            $sql = $facturaDAO->obtenerServicioMasSolicitado(); 
            $conexion->ejecutarConsulta($sql);
            $servicios = [];

            while ($registro = $conexion->siguienteRegistro()) {
                $servicios[] = [
                    'descripcion' => $registro[0], 
                    'cantidad' => $registro[1]     
                ];
            }
            $conexion->cerrarConexion();
            return $servicios; // Este será un array completo para la gráfica
        }

        public function obtenerTotalDelMes($mes, $id_salon)
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new FacturaDAO();
            $sql = $facturaDAO->obtenerTotalDelMes($mes, $id_salon);
            $conexion->ejecutarConsulta($sql);
            $totales = [];

            while ($registro = $conexion->siguienteRegistro()) {
                $totales[] = [
                    'medio_pago' => isset($registro[0]) ? $registro[0] : 'Desconocido',
                    'origen' => isset($registro[1]) ? $registro[1] : 'Desconocido',
                    'total_recibido' => isset($registro[2]) ? $registro[2] : 0
                ];
            }

            $conexion->cerrarConexion();
            return $totales;
        }
        public function obtenerTotalDelDia($dia, $salon)
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new FacturaDAO();
            $sql = $facturaDAO->obtenerTotalDelDia($dia, $salon);
            $conexion->ejecutarConsulta($sql);
            $totales = [];

            while ($registro = $conexion->siguienteRegistro()) {
                $totales[] = [
                    'medio_pago' => isset($registro[0]) ? $registro[0] : 'Desconocido',
                    'origen' => isset($registro[1]) ? $registro[1] : 'Desconocido',
                    'total_recibido' => isset($registro[2]) ? $registro[2] : 0
                ];
            }

            $conexion->cerrarConexion();
            return $totales;
        }

        public function obtenerTotalPorFechas($fecha_inicio, $fecha_fin, $id_salon)
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new FacturaDAO();
            $sql = $facturaDAO->obtenerTotalPorFechas($fecha_inicio, $fecha_fin, $id_salon);
            $conexion->ejecutarConsulta($sql);
            $totales = [];

            while ($registro = $conexion->siguienteRegistro()) {
                $totales[] = [
                    'medio_pago' => isset($registro[0]) ? $registro[0] : 'Desconocido',
                    'origen' => isset($registro[1]) ? $registro[1] : 'Desconocido',
                    'total_recibido' => isset($registro[2]) ? $registro[2] : 0
                ];
            }

            $conexion->cerrarConexion();
            return $totales;
        }
        public function obtenerTotalPorFechasGlobal($fecha_inicio, $fecha_fin)
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $facturaDAO = new FacturaDAO();
            $sql = $facturaDAO->obtenerTotalPorFechasGlobal ($fecha_inicio, $fecha_fin);
            $conexion->ejecutarConsulta($sql);
            $totales = [];

            while ($registro = $conexion->siguienteRegistro()) {
                $totales[] = [
                    'medio_pago' => isset($registro[0]) ? $registro[0] : 'Desconocido',
                    'origen' => isset($registro[1]) ? $registro[1] : 'Desconocido',
                    'total_recibido' => isset($registro[2]) ? $registro[2] : 0
                ];
            }

            $conexion->cerrarConexion();
            return $totales;
        }
        public function consultarNominaPorSalonYFecha($fecha, $fechaFin,$id_salon)
{
    $conexion = new Conexion();
    $conexion->abrirConexion();
    $facturaDAO = new FacturaDAO();
    $sql = $facturaDAO->consultarNominaPorSalonYFecha($fecha, $fechaFin,$id_salon);
    $conexion->ejecutarConsulta($sql);
    $totales = [];

    while ($registro = $conexion->siguienteRegistro()) {
        $totales[] = [
            'id_usuario' => $registro[0],
            'especialista' => $registro[1],
            'servicios_realizados' => $registro[2],
            'total_nomina' => $registro[3]
        ];
    }

    $conexion->cerrarConexion();
    return $totales;
}

    } 
?>