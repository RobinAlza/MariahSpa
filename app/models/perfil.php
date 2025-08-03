<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/perfilDAO.php');
class Perfil
{
    protected $id;
    protected $descripcion;

    public function __construct($id = null, $descripcion = "")
    {
        $this->id = $id;
        $this->descripcion = $descripcion;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $perfilDAO = new PerfilDAO($this->id);
        $conexion->ejecutarConsulta($perfilDAO->consultarPorId());

        if ($conexion->numeroFilas() > 0) {
            $registro = $conexion->siguienteRegistro();
            $this->descripcion = $registro[0]; // <-- Esto es clave
        } else {
            $this->descripcion = null; // evita error si no existe el perfil
        }

        $conexion->cerrarConexion();
    }
    public function consultarPorPerfil()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $perfilDAO = new PerfilDAO();
        $conexion->ejecutarConsulta($perfilDAO->consultarPorPerfil());

        $perfiles = [];

        while ($registro = $conexion->siguienteRegistro()) {
            $perfil = new Perfil($registro[0], $registro[1]);
            array_push($perfiles, $perfil);
        }

        $conexion->cerrarConexion();
        return $perfiles;
    }
}
