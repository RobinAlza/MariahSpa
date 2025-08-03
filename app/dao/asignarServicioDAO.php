<?php

    class AsignarServicioDAO
    {
        protected $idServicio;
        protected $idUsuario;

       public function __construct($idServicio = null, $idUsuario = null)
        {
            $this->idServicio = $idServicio;
            $this->idUsuario = $idUsuario;
        }


        public function getIdServicio()
        {   
            return $this->idServicio;
        }
        public function setIdServicio($idServicio)
        {
            $this->idServicio = $idServicio;
        }
        public function getIdUsuario()
        {
            return $this->idUsuario;
        }
        public function setIdUsuario($idUsuario){
            $this->idUsuario = $idUsuario;
        }

        public function guardar(){
            return "INSERT INTO servicio_permiso (id_servicio,id_usuario) VALUES ($this->idServicio,$this->idUsuario)";
        }
        public function consultarTodos() {
            return "SELECT sp.id_servicio,s.descripcion,sp.id_usuario,u.nombre_1,u.apellido_1,ts.tipo_servicio FROM servicio_permiso AS sp JOIN servicio AS s ON sp.id_servicio = s.id_servicio JOIN tipo_servicio AS ts ON s.id_tipo_servicio = ts.id_tipo_servicio JOIN usuario AS u ON sp.id_usuario = u.id_usuario ORDER BY u.nombre_1 ASC";
        }


    }
?>