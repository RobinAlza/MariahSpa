<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/estadoDAO.php');
class Estado {
    private $idEstado;
    private $descripcion;

    public function __construct($idEstado=0, $descripcion=null) {
        $this->idEstado = $idEstado;
        $this->descripcion = $descripcion;
    }

    //Getters
    public function getIdEstado(){
        return $this->idEstado;
    }

    public function getDescripcion(){
        return $this->descripcion;
    }

    //Setters
    public function setIdEstado($idEstado){
        $this->idEstado = $idEstado;
    }

    public function setDescripcion($descripcion){
        $this->descripcion = $descripcion;
    }

    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $estadoDAO = new EstadoDAO($this->idEstado);
        $conexion->ejecutarConsulta($estadoDAO->consultarPorId());

        if ($conexion->numeroFilas() == 0) {
            $this->descripcion = null; // evita error posterior
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->descripcion = $registro[0]; // Asegúrate de que este índice contiene la descripción

        $conexion->cerrarConexion();
        return true;
    }
        public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $dao = new EstadoDAO();
        $tipos = array();

        $conexion->ejecutarConsulta($dao->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            $tipo = new Estado($registro[0], $registro[1]);
            array_push($tipos, $tipo);
        }

        $conexion->cerrarConexion();
        return $tipos;
    }

}
?>