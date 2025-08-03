<?php

class CompraProductoDAO
{
    private $idCompraProducto;
    private $idProducto;
    protected $idProveedor;
    private $valorUnitario;
    private $cantidad;
    private $total;
    private $fechaCompra;
    private $observacion;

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

    public function guardar()
    {
        return "INSERT INTO compra_producto (
                    id_producto,
                    id_proveedor,
                    valor_unitario,
                    cantidad,
                    total,
                    fecha_compra,
                    observacion
                ) VALUES (
                    $this->idProducto,
                    $this->idProveedor,
                    $this->valorUnitario,
                    $this->cantidad,
                    $this->total,
                    '$this->fechaCompra',
                    '$this->observacion'
                )";
    }

    public function consultarTodos()
    {
        return "SELECT 
                    cp.id_compra_producto,
                    cp.id_producto,
                    cp.id_proveedor,
                    cp.valor_unitario,
                    cp.cantidad,
                    cp.total,
                    cp.fecha_compra,
                    cp.observacion,
                    p.nombre,
                    pr.nombre_provedor
                FROM compra_producto cp
                JOIN producto p ON cp.id_producto = p.id_producto
                JOIN proveedor pr ON cp.id_proveedor = pr.id_proveedor";
    }
}
