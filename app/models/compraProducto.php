<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/compraProductoDAO.php');

class CompraProducto
{
    protected $idCompraProducto;
    protected $idProducto;
    protected $idProveedor;
    protected $valorUnitario;
    protected $cantidad;
    protected $total;
    protected $fechaCompra;
    protected $observacion;

    public function __construct(
        $idCompraProducto = 0,
        $idProducto = 0,
        $idProveedor = 0,
        $valorUnitario = 0.0,
        $cantidad = 0,
        $total = 0.0,
        $fechaCompra = '',
        $observacion = ''
    ) {
        $this->idCompraProducto = $idCompraProducto;
        $this->idProducto = $idProducto;
        $this->idProveedor = $idProveedor;
        $this->valorUnitario = $valorUnitario;
        $this->cantidad = $cantidad;
        $this->total = $total;
        $this->fechaCompra = $fechaCompra;
        $this->observacion = $observacion;
    }

    // Getters
    public function getIdCompraProducto()
    {
        return $this->idCompraProducto;
    }
    public function getIdProducto()
    {
        return $this->idProducto;
    }
    public function getIdProveedor()
    {
        return $this->idProveedor;
    }
    public function getValorUnitario()
    {
        return $this->valorUnitario;
    }
    public function getCantidad()
    {
        return $this->cantidad;
    }
    public function getTotal()
    {
        return $this->total;
    }
    public function getFechaCompra()
    {
        return $this->fechaCompra;
    }
    public function getObservacion()
    {
        return $this->observacion;
    }

    // Setters
    public function setIdCompraProducto($id)
    {
        $this->idCompraProducto = $id;
    }
    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
    }
    public function setIdProveedor($idProveedor)
    {
        $this->idProveedor = $idProveedor;
    }
    public function setValorUnitario($valor)
    {
        $this->valorUnitario = $valor;
    }
    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
    }
    public function setTotal($total)
    {
        $this->total = $total;
    }
    public function setFechaCompra($fecha)
    {
        $this->fechaCompra = $fecha;
    }
    public function setObservacion($obs)
    {
        $this->observacion = $obs;
    }

    // Métodos de operación
    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new CompraProductoDAO();
        $compras = [];

        $resultado = $conexion->ejecutarConsulta($dao->consultarTodos());

        // Armar nombres completos

        while ($registro = $conexion->siguienteRegistro()) {
            $compra = new CompraProducto(
                $registro[0], // id_compra_producto
                $registro[8], // id_producto
                $registro[9], // id_proveedor
                $registro[3], // valor_unitario
                $registro[4], // cantidad
                $registro[5], // total
                $registro[6], // fecha_compra
                $registro[7]  // observacion
            );
            $compras[] = $compra;
        }

        $conexion->cerrarConexion();
        return $compras;
    }

    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $dao = new CompraProductoDAO(
            null,
            $this->idProducto,
            $this->idProveedor,
            $this->valorUnitario,
            $this->cantidad,
            $this->total,
            $this->fechaCompra,
            $this->observacion
        );

        $conexion->ejecutarConsulta($dao->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }
}
