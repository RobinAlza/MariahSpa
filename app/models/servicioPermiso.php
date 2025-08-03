<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/servicioPermisoDAO.php');
class ServicioPermiso
{

    private $idServicio;
    private $idUsuario;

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
    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function consultarPorIdPorServicio()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $servicioPermisoDAO = new servicioPermisoDAO($this->idServicio);
        $conexion->ejecutarConsulta($servicioPermisoDAO->consultarPorIdPorServicio());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->idServicio = $registro[0];
        $this->idUsuario = $registro[1];
        $conexion->cerrarConexion();
        return true;
    }
}
