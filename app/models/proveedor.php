<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/proveedorDAO.php');

class Proveedor
{
    protected $idProveedor;
    protected $nombreProvedor;

    public function __construct($idProveedor = 0, $nombreProvedor = "")
    {
        $this->idProveedor = $idProveedor;
        $this->nombreProvedor = $nombreProvedor;
    }

    // Getters
    public function getIdProveedor()
    {
        return $this->idProveedor;
    }

    public function getNombreProvedor()
    {
        return $this->nombreProvedor;
    }


    // Setters
    public function setIdProveedor($idProveedor)
    {
        $this->idProveedor = $idProveedor;
    }

    public function setNombreProvedor($nombreProvedor)
    {
        $this->nombreProvedor = $nombreProvedor;
    }

    // Métodos de operación
    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $proveedorDAO = new ProveedorDAO();
        $proveedores = [];

        $resultado = $conexion->ejecutarConsulta($proveedorDAO->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            $proveedor = new Proveedor($registro[0], $registro[1]);
            $proveedores[] = $proveedor;
        }

        $conexion->cerrarConexion();
        return $proveedores;
    }

    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $proveedorDAO = new ProveedorDAO(
            null,
            $this->nombreProvedor
        );
        $conexion->ejecutarConsulta($proveedorDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }
}
