<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/detalleFacturaDAO.php');

    class DetalleFactura
    {
        private $idCita;
        private $idFactura;

        public function __construct($idCita, $idFactura) {
            $this->idCita = $idCita;
            $this->idFactura = $idFactura;
        }
        public function getIdCita() {
            return $this->idCita;
        }
        public function getIdFactura() {
            return $this->idFactura;
        }
        public function setIdCita($idCita) {
            $this->idCita = $idCita;
        }
        public function setIdFactura($idFactura) {
            $this->idFactura = $idFactura;
        }

        public function guardar()
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $detalleFacturaDAO = new DetalleFacturaDAO($this->idCita, $this->idFactura);
            $resultado = $conexion->ejecutarConsulta($detalleFacturaDAO->guardar());
            $conexion->cerrarConexion();
            return $resultado;
        }
    }
?>