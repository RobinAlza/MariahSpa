<?php

class ProductoDAO
{
    private $idProducto;
    private $nombre;
    private $descripcion;

    public function __construct($idProducto = 0, $nombre = "", $descripcion = "")
    {
        $this->idProducto = $idProducto;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    public function guardar()
    {
        return "INSERT INTO producto (
                    nombre, 
                    descripcion
                ) VALUES (
                    '$this->nombre', 
                    '$this->descripcion'
                )";
    }

    public function consultarTodos()
    {
        return "SELECT 
                    id_producto, 
                    nombre, 
                    descripcion 
                FROM producto";
    }
}
