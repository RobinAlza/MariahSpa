<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/valeDAO.php');

class Vale
{
    protected $idVale;
    protected $valor;
    protected $fechaHora;
    protected $observacion;
    protected $usuarioSolicita;
    protected $usuarioAutoriza;

    public function __construct($idVale = 0, $valor = 0.0, $fechaHora = "", $observacion = "", $usuarioSolicita = 0, $usuarioAutoriza = 0)
    {
        $this->idVale = $idVale;
        $this->valor = $valor;
        $this->fechaHora = $fechaHora;
        $this->observacion = $observacion;
        $this->usuarioSolicita = $usuarioSolicita;
        $this->usuarioAutoriza = $usuarioAutoriza;
    }

    // Getters
    public function getIdVale()
    {
        return $this->idVale;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function getFechaHora()
    {
        return $this->fechaHora;
    }

    public function getObservacion()
    {
        return $this->observacion;
    }

    public function getUsuarioSolicita()
    {
        return $this->usuarioSolicita;
    }

    public function getUsuarioAutoriza()
    {
        return $this->usuarioAutoriza;
    }

    // Setters
    public function setIdVale($idVale)
    {
        $this->idVale = $idVale;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function setFechaHora($fechaHora)
    {
        $this->fechaHora = $fechaHora;
    }

    public function setObservacion($observacion)
    {
        $this->observacion = $observacion;
    }

    public function setUsuarioSolicita($usuarioSolicita)
    {
        $this->usuarioSolicita = $usuarioSolicita;
    }

    public function setUsuarioAutoriza($usuarioAutoriza)
    {
        $this->usuarioAutoriza = $usuarioAutoriza;
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $valeDAO = new ValeDAO();
        $vales = array();

        $resultado = $conexion->ejecutarConsulta($valeDAO->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            // Armar nombres completos
            $nombreSolicita = $registro[4] . " " . $registro[5] . " " . $registro[6] . " " . $registro[7];
            $nombreAutoriza = $registro[8] . " " . $registro[9] . " " . $registro[10] . " " . $registro[11];

            // Crear el objeto Vale
            $vale = new Vale(
                $registro[0], // id_vale
                $registro[1], // valor
                $registro[2], // fecha_hora
                $registro[3], // observacion
                $nombreSolicita,
                $nombreAutoriza
            );

            $vales[] = $vale;
        }
        $conexion->cerrarConexion();
        return $vales;
    }


    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $valeDAO = new ValeDAO(
            null,
            $this->valor,
            $this->fechaHora,
            $this->observacion,
            $this->usuarioSolicita,
            $this->usuarioAutoriza

        );
        $conexion->ejecutarConsulta($valeDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }
}
