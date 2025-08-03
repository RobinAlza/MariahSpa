<?php
    class MedioPagoDAO{
        private $idMedioPago;
        private $descripcion;
        public function __construct($idMedioPago = null, $descripcion = null) {
            $this->idMedioPago = $idMedioPago;
            $this->descripcion = $descripcion;
        }
        public function consultarTodos() {
            return "SELECT id_medio_pago,descripcion FROM medio_pago";
        }
        public function consultarPorId() {
            return "SELECT id_medio_pago,descripcion FROM medio_pago WHERE id_medio_pago = " . $this->idMedioPago;
        }
    }
?>