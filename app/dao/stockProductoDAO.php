<?php

class StockProductoDAO
{
    private $idProducto;
    private $cantidadActual;

    public function __construct($idProducto = 0, $cantidadActual = 0)
    {
        $this->idProducto = $idProducto;
        $this->cantidadActual = $cantidadActual;
    }

    public function guardar()
    {
        return "INSERT INTO stock_producto (
                    id_producto, cantidad_actual
                ) VALUES (
                    '$this->idProducto', '$this->cantidadActual'
                )";
    }

    public function actualizar()
    {
        return "UPDATE stock_producto 
                SET cantidad_actual = '$this->cantidadActual' 
                WHERE id_producto = '$this->idProducto'";
    }

    public function consultarTodos()
    {
        return "SELECT id_producto, cantidad_actual FROM stock_producto";
    }

    public function consultarPorID()
    {
        return "SELECT id_producto, cantidad_actual 
                FROM stock_producto 
                WHERE id_producto = '$this->idProducto'";
    }
}
