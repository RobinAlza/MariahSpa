<?php

    class DetalleFacturaDAO
    {
        private $idCita;
        private $idFactura;

        public function __construct($idCita, $idFactura) {
            $this->idCita = $idCita;
            $this->idFactura = $idFactura;
        }

        public function guardar() {
            return "INSERT INTO detalle_factura (id_cita, id_factura) VALUES ({$this->idCita}, {$this->idFactura})";
        }

    }
?>