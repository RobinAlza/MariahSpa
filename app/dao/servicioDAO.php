<?php

class servicioDAO
{
    protected $idServicio;
    protected $descripcion;
    protected $valor;
    protected $tiempoServicio;
    protected $tipoServicio;

    public function __construct($idServicio = 0, $descripcion = "", $valor = 0, $tiempoServicio = 0, $tipoServicio = 0)
    {
        $this->idServicio = $idServicio;
        $this->descripcion = $descripcion;
        $this->valor = $valor;
        $this->tiempoServicio = $tiempoServicio;
        $this->tipoServicio = $tipoServicio;
    }

    public function guardar()
    {
        return "INSERT INTO servicio (descripcion,valor,id_tiempo_servicio,id_tipo_servicio) VALUES ('$this->descripcion',$this->valor,$this->tiempoServicio,$this->tipoServicio)";
    }
    public function actualizar()
    {
        return "UPDATE servicio SET descripcion='$this->descripcion', valor=$this->valor, id_tiempo_servicio=$this->tiempoServicio, id_tipo_servicio=$this->tipoServicio WHERE id_servicio=$this->idServicio";
    }
    public function consultarTodos()
    {
        return "SELECT id_servicio,descripcion,valor,id_tiempo_servicio,id_tipo_servicio FROM servicio";
    }
    public function consultarPorId($id)
    {
        return "SELECT id_servicio, descripcion, valor, id_tiempo_servicio, id_tipo_servicio FROM servicio WHERE id_servicio = $id";
    }
    public function consultarPorId1()
    {
        return "SELECT id_servicio, descripcion, valor, id_tiempo_servicio, id_tipo_servicio FROM servicio WHERE id_servicio = $this->idServicio";
    }
    public function consultarPorTipo($id)
    {
        return "SELECT id_servicio,descripcion FROM servicio WHERE id_tipo_servicio = $id";
    }
    public function consultarPorIdCita()
    {
        return "select s.descripcion, ts.minutos, tps.color from servicio AS s JOIN tiempo_servicio AS ts ON s.id_tiempo_servicio = ts.id_tiempo_servicio JOIN tipo_servicio AS tps ON s.id_tipo_servicio = tps.id_tipo_servicio WHERE s.id_servicio = $this->idServicio";
    }
}
