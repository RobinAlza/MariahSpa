<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/productoDAO.php');

class Producto
{
    protected $idProducto;
    protected $nombre;
    protected $descripcion;

    public function __construct($idProducto = 0, $nombre = "", $descripcion = "")
    {
        $this->idProducto = $idProducto;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
    }

    // Getters
    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    // Setters
    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    // Métodos de operación
    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $productoDAO = new ProductoDAO();
        $productos = [];

        $resultado = $conexion->ejecutarConsulta($productoDAO->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            $producto = new Producto($registro[0], $registro[1], $registro[2]);
            $productos[] = $producto;
        }

        $conexion->cerrarConexion();
        return $productos;
    }

    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $productoDAO = new ProductoDAO(
            null,
            $this->nombre,
            $this->descripcion
        );
        $conexion->ejecutarConsulta($productoDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }
}
