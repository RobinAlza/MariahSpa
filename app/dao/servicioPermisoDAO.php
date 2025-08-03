<?php

    class servicioPermisoDAO{
        private $idServicio;
        private $idUsuario;

        public function __construct($idServicio=0,$idUsuario=0){
            $this->idServicio = $idServicio;
            $this->idUsuario = $idUsuario;
        }

        public function consultarPorIdPorServicio($id,$idSalon){
            $id = (int) $id; // Sanear el valor
            $idSalon = (int) $idSalon;

            return "SELECT DISTINCT sp.id_usuario, CONCAT(u.nombre_1, ' ', u.apellido_1) AS nombre FROM servicio_permiso AS sp JOIN usuario u ON sp.id_usuario = u.id_usuario WHERE sp.id_servicio = $id AND u.id_salon = $idSalon";
        }


    }

?>