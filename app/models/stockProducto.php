<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/stockProductoDAO.php');

class StockProducto
{
    protected $idProducto;
    protected $cantidadActual;

    public function __construct($idProducto = 0, $cantidadActual = 0)
    {
        $this->idProducto = $idProducto;
        $this->cantidadActual = $cantidadActual;
    }

    // Getters
    public function getIdProducto() { return $this->idProducto; }
    public function getCantidadActual() { return $this->cantidadActual; }

    // Setters
    public function setIdProducto($id) { $this->idProducto = $id; }
    public function setCantidadActual($cantidad) { $this->cantidadActual = $cantidad; }

    // Consultar todos los registros
    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new StockProductoDAO();
        $stocks = [];

        $resultado = $conexion->ejecutarConsulta($dao->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            $stock = new StockProducto($registro[0], $registro[1]);
            $stocks[] = $stock;
        }

        $conexion->cerrarConexion();
        return $stocks;
    }

    // Guardar nuevo stock
    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new StockProductoDAO($this->idProducto, $this->cantidadActual);
        $resultado = $conexion->ejecutarConsulta($dao->guardar());
        $conexion->cerrarConexion();
        return $resultado;
    }

    // Actualizar stock existente
    public function actualizar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new StockProductoDAO($this->idProducto, $this->cantidadActual);
        $resultado = $conexion->ejecutarConsulta($dao->actualizar());
        $conexion->cerrarConexion();
        return $resultado;
    }

    // Consultar stock por ID de producto
    public function consultarPorID()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new StockProductoDAO($this->idProducto);
        $resultado = $conexion->ejecutarConsulta($dao->consultarPorID());

        $stock = null;
        if ($registro = $conexion->siguienteRegistro()) {
            $stock = new StockProducto($registro[0], $registro[1]);
        }

        $conexion->cerrarConexion();
        return $stock;
    }
}
