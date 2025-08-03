<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/tiempoServicioDAO.php');

    class tiempoServicio
    {
        protected $idTiempoServicio;
        protected $descripcion;

        public function __construct($idTiempoServicio = 0,$descripcion="")
        {
            $this->idTiempoServicio = $idTiempoServicio;
            $this->descripcion = $descripcion;
        }

        public function getidTiempoServicio()
        {
            return $this->idTiempoServicio;
        }
        public function getDescripcion()
        {
            return $this->descripcion;
        }
        public function setidTiempoServicio($idTiempoServicio)
        {
            $this->idTiempoServicio = $idTiempoServicio;
        }
        public function setDescripcion($descripcion)
        {
            $this->descripcion = $descripcion;
        }

        // metods 
        public function consultarPorId()
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $tiempoServicioDAO = new tiempoServicioDAO($this->idTiempoServicio);
            $conexion->ejecutarConsulta($tiempoServicioDAO->consultarPorId());
            if ($conexion->numeroFilas() == 0)
            {
                $conexion->cerrarConexion();
                return false;
            }
            $registro = $conexion->siguienteRegistro();
            $this->idTiempoServicio = $registro[0];
            $this->descripcion = $registro[1];
            $conexion->cerrarConexion();
            return true;
        }
        public function consultarTodos()
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $tiempoServicioDAO = new tiempoServicioDAO();
            $tiempos = array();
            $conexion->ejecutarConsulta($tiempoServicioDAO->consultarTodos());
            while ($registro = $conexion->siguienteRegistro()) {
                $tiempo = new tiempoServicio($registro[0], $registro[1]);
                array_push($tiempos, $tiempo);
            }
            $conexion->cerrarConexion();
            return $tiempos;
        }
    }
?>