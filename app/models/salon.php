<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/salonDAO.php');
class Salon
{
    protected $idSalon;
    protected $nombre;
    protected $direccion;
    protected $telefono;

    public function __construct($idSalon = null, $nombre = null, $direccion = null, $telefono = null)
    {
        $this->idSalon = $idSalon;
        $this->nombre = $nombre;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
    }
    public function getIdSalon()
    {
        return $this->idSalon;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getDireccion()
    {
        return $this->direccion;
    }
    public function getTelefono()
    {
        return $this->telefono;
    }

    public function setIdSalon($idSalon)
    {
        $this->idSalon = $idSalon;
    }
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;
    }
    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }
    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $salonDAO = new SalonDAO($this->idSalon);
        $conexion->ejecutarConsulta($salonDAO->consultarPorId());

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->nombre = $registro[0];
        $this->direccion = $registro[1];
        $this->telefono = $registro[2];

        $conexion->cerrarConexion();
        return true;
    }


    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $salonDAO = new SalonDAO(null, $this->nombre, $this->direccion, $this->telefono);
        $conexion->ejecutarConsulta($salonDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        
        $conexion->cerrarConexion();
        return $resultado;
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $salonDAO = new salonDAO();

        $resultado = $conexion->ejecutarConsulta($salonDAO->consultarTodos());

        $clientes = []; // ← Aquí inicializas el arreglo correctamente

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = new Salon($registro[0], $registro[1], $registro[2], $registro[3]);
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }
}
