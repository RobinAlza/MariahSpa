<?php

require_once(__DIR__ . '/../models/tipoServicio.php');
class tipoServicioDAO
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
    //Metodos
    public function consultarPorId($id)
    {
        return "SELECT id_tipo_servicio, tipo_servicio FROM tipo_servicio WHERE id_tipo_servicio = $id";
    }

    public function consultarTodos()
    {
        return "SELECT id_tipo_servicio, tipo_servicio FROM tipo_servicio";
    }
}
?>