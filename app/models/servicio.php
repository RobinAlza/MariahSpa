<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/servicioDAO.php');
require_once(__DIR__ . '/../models/tiempoServicio.php');
    require_once(__DIR__ . '/../models/servicio.php');

class Servicio
{
    protected $idServicio;
    protected $descripcion;
    protected $valor;
    protected $tiempoServicio;
    protected $tipoServicio;

    public function __construct($idServicio = 0, $descripcion = "", $valor = 0, $tiempoServicio = 0, $tipoServicio = 0)
    {
        $this->idServicio = $idServicio;
        $this->descripcion = $descripcion;
        $this->valor = $valor;
        $this->tiempoServicio = $tiempoServicio;
        $this->tipoServicio = $tipoServicio;
    }

    public function getIdServicio()
    {
        return $this->idServicio;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function getTipoServicio()
    {
        return $this->tipoServicio;
    }

    public function getTiempoServicio()
    {
        return $this->tiempoServicio;
    }

    public function setIdServicio($idServicio)
    {
        $this->idServicio = $idServicio;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function setTipoServicio($tipoServicio)
    {
        $this->tipoServicio = $tipoServicio;
    }

    public function setTiempoServicio($tiempoServicio)
    {
        $this->tiempoServicio = $tiempoServicio;
    }
    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $servicioDAO = new servicioDAO(
            null,
            $this->descripcion,
            $this->valor,
            $this->tiempoServicio,
            $this->tipoServicio
        );
        $conexion->ejecutarConsulta($servicioDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }
    public function consultarPorId1()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new ServicioDAO($this->idServicio);
        $conexion->ejecutarConsulta($usuarioDAO->consultarPorId1());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->idServicio = $registro[0];
        $this->descripcion = $registro[1];
        $this->valor = $registro[2];
        $this->tiempoServicio = $registro[3];
        $this->tipoServicio = $registro[4];
        $conexion->cerrarConexion();
        return true;
    }
    public function consultarPorIdCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new ServicioDAO($this->idServicio);
        $conexion->ejecutarConsulta($usuarioDAO->consultarPorIdCita());

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $conexion->cerrarConexion();

        // Retornas los datos como un array sin usar atributos
        return [
            'descripcion' => $registro[0],
            'minutos'     => $registro[1],
            'color'       => $registro[2],
        ];
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $servicioDAO = new servicioDAO();
        $servicios = array();
        $tiempoServicio = array();
        $tipoServicio = array();
        $resultado = $conexion->ejecutarConsulta($servicioDAO->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            // Obtener tiempoServicio
            if (isset($registro[3])) {
                if (array_key_exists($registro[3], $tiempoServicio)) {
                    $tiempo = $tiempoServicio[$registro[3]];
                } else {
                    $tiempo = new tiempoServicio($registro[3]);
                    $tiempo->consultarPorId();
                    $tiempoServicio[$registro[3]] = $tiempo;
                }
            } else {
                $tiempo = null;
            }

            // Obtener tipoServicio
            if (isset($registro[4])) {
                if (array_key_exists($registro[4], $tipoServicio)) {
                    $estado = $tipoServicio[$registro[4]];
                } else {
                    $estado = new tipoServicio($registro[4]);
                    if (!$estado->consultarPorId()) {
                        $estado = null;
                    }
                    $tipoServicio[$registro[4]] = $estado;
                }
            } else {
                $estado = null;
            }

            // Crear el objeto Servicio y agregarlo al array
            $servicio = new Servicio($registro[0], $registro[1], $registro[2], $tiempo, $estado);
            $servicios[] = $servicio;
        } 

        $conexion->cerrarConexion();
        return $servicios;
    }
}
?>
