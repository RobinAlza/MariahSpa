<?php

class EstadoDAO
{
    private $idEstado;
    private $descripcion;

    public function __construct($idEstado = 0, $descripcion = null)
    {
        $this->idEstado = $idEstado;
        $this->descripcion = $descripcion;
    }

    public function consultarPorId()
    {
        return "SELECT descripcion
                FROM estado_usuario
                WHERE id_estado_usuario =" . $this->idEstado;
    }
    public function consultarTodos()
    {
        return "SELECT id_estado_usuario, descripcion FROM estado_usuario";
    }
}
