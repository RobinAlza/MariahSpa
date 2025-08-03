<?php

require_once(__DIR__ . '/../models/tiempoServicio.php');

class TiempoServicioDAO
{
    protected $idTiempoServicio;
    protected $descripcion;

    public function __construct($idTiempoServicio = 0, $descripcion = "")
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
    // Metodos

    public function consultarPorId()
    {
        return "SELECT id_tiempo_servicio, descripcion FROM tiempo_servicio WHERE id_tiempo_servicio = " . $this->idTiempoServicio;
    }
    public function consultarTodos()
    {
        return "SELECT id_tiempo_servicio, descripcion FROM tiempo_servicio";
    }
}

?>