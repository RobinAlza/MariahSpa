<?php

class ProveedorDAO
{
    protected $idProveedor;
    protected $nombreProvedor;

    public function __construct($idProveedor = 0, $nombreProvedor = "")
    {
        $this->idProveedor = $idProveedor;
        $this->nombreProvedor = $nombreProvedor;
    }

    public function guardar()
    {
        return "INSERT INTO proveedor (
                    nombre_provedor)
                     VALUES ('$this->nombreProvedor')";
    }

    public function consultarTodos()
    {
        return "SELECT 
                    id_proveedor, 
                    nombre_provedor
                FROM proveedor";
    }
}
