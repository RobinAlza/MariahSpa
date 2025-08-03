<?php
    require_once(__DIR__ . '/../config/conexion.php');
    require_once(__DIR__ . '/../dao/asignarServicioDAO.php');  
    require_once(__DIR__ . '/../models/usuario.php'); 
    require_once(__DIR__ . '/../models/tipoServicio.php'); 

    class AsignarServicio{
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
        public function getIdUsuarios()
        {
            return $this->idUsuario;
        }
        public function setIdServicio($idServicio)
        {
            $this->idServicio = $idServicio;
        }
        public function setIdUsuarios($idUsuario)
        {
            $this->idUsuario = $idUsuario;
        }

        public function guardar()
        {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $asignarServicioDAO = new AsignarServicioDAO($this->idServicio, $this->idUsuario);            
            // Ejecutar y guardar el resultado (true o false)
            $resultado = $conexion->ejecutarConsulta($asignarServicioDAO->guardar());
            
            $conexion->cerrarConexion();
            return $resultado;
        }
        
        public function consultarTodos() {
            $conexion = new Conexion();
            $conexion->abrirConexion();
            $asignarServicioDAO = new AsignarServicioDAO();

            $resultado = $conexion->ejecutarConsulta($asignarServicioDAO->consultarTodos());
            $asignaciones = [];

            if (!$resultado) {
                $conexion->cerrarConexion();
                return [];
            }

            while ($registro = $conexion->siguienteRegistro()) {
                $asignacion = new AsignarServicio();
                $asignacion->setIdServicio($registro[0]);           // id_servicio
                $asignacion->descripcionServicio = $registro[1];     // descripcion
                $asignacion->setIdUsuarios($registro[2]);           // id_usuario
                $asignacion->nombreUsuario = $registro[3];           // nombre_1
                $asignacion->apellidoUsuario = $registro[4];         // apellido_1
                $asignacion->descripcionTipoServicio = $registro[5];
                $asignaciones[] = $asignacion;
            }

            $conexion->cerrarConexion();
            return $asignaciones;
        }
        
    }

?>

