<?php

require_once(__DIR__ . '/../dao/tiempoServicioDAO.php');
require_once(__DIR__ . '/../dao/tipoServicioDAO.php');
require_once(__DIR__ . '/../config/conexion.php');

class tipoServicio
{
    protected $idTipoServicio;
    protected $descripcion;

    public function __construct($idTipoServicio = 0, $descripcion = "")
    {
        $this->idTipoServicio = $idTipoServicio;
        $this->descripcion = $descripcion;
    }

    public function getIdTipoServicio()
    {
        return $this->idTipoServicio;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setIdTipoServicio($idTipoServicio)
    {
        $this->idTipoServicio = $idTipoServicio;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $dao = new tipoServicioDAO();
        $sql = $dao->consultarPorId($this->idTipoServicio);
        $conexion->ejecutarConsulta($sql);

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->idTipoServicio = $registro[0];
        $this->descripcion = $registro[1];

        $conexion->cerrarConexion();
        return true;
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $dao = new tipoServicioDAO();
        $tipos = array();

        $conexion->ejecutarConsulta($dao->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            $tipo = new tipoServicio($registro[0], $registro[1]);
            array_push($tipos, $tipo);
        }

        $conexion->cerrarConexion();
        return $tipos;
    }
}
?>
