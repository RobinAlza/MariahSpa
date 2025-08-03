<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/usuarioDAO.php');
require_once(__DIR__ . '/../models/persona.php');

class Usuario extends Persona
{

    protected $perfil;
    protected $estado_usuario;
    protected $idSalon;

    public function __construct(
        $idPersona = null,
        $nombre_1 = null,
        $nombre_2 = null,
        $apellido_1 = null,
        $apellido_2 = null,
        $direccion = null,
        $correo = null,
        $clave = null,
        $perfil = null,
        $estado_usuario = null,
        $idSalon = null,
    ) {
        parent::__construct($idPersona, $nombre_1, $nombre_2, $apellido_1, $apellido_2, $direccion, $correo, $clave);
        $this->perfil = $perfil;
        $this->estado_usuario = $estado_usuario;
        $this->idSalon = $idSalon;
    }

    public function getPerfil()
    {
        return $this->perfil;
    }

    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
    }

    public function getEstadoUsuario()
    {
        return $this->estado_usuario;
    }

    public function setEstadoUsuario($estado_usuario)
    {
        $this->estado_usuario = $estado_usuario;
    }

    public function getIdSalon()
    {
        return $this->idSalon;
    }

    public function setIdSalon($idSalon)
    {
        $this->idSalon = $idSalon;
    }

    public function autenticar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO(null, null, null, null, null, null, $this->correo, $this->clave, null, null);
        $conexion->ejecutarConsulta($usuarioDAO->autenticar());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->idPersona = $registro[0];
        $conexion->cerrarConexion();
        return true;
    }

    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO($this->idPersona);
        $conexion->ejecutarConsulta($usuarioDAO->consultarPorId());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->nombre_1 = $registro[0];
        $this->nombre_2 = $registro[1];
        $this->apellido_1 = $registro[2];
        $this->apellido_2 = $registro[3];
        $this->direccion = $registro[4];
        $this->correo = $registro[5];
        $this->perfil = $registro[6];
        $this->estado_usuario = $registro[7];
        $conexion->cerrarConexion();
        return true;
    }

    public function NombreCompleto()
    {
        return trim($this->nombre_1 . ' ' . $this->nombre_2 . ' ' . $this->apellido_1 . ' ' . $this->apellido_2);
    }


    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO(null, $this->nombre_1, $this->nombre_2, $this->apellido_1, $this->apellido_2, $this->direccion, $this->correo, $this->clave, $this->perfil, null);
        $conexion->ejecutarConsulta($usuarioDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }

    public function actualizar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO($this->idPersona, $this->nombre_1, $this->nombre_2, $this->apellido_1, $this->apellido_2, $this->direccion, $this->correo, $this->clave, $this->perfil, $this->estado_usuario);
        $resultado = $conexion->ejecutarConsulta($usuarioDAO->actualizar());
        $conexion->cerrarConexion();
        return $resultado;
    }


    public function actualizarPerfil()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO($this->idPersona, $this->nombre_1, $this->nombre_2, $this->apellido_1, $this->apellido_2, $this->direccion, $this->correo, $this->clave);
        $resultado = $conexion->ejecutarConsulta($usuarioDAO->actualizarPerfil());
        $conexion->cerrarConexion();
        return $resultado;
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO();
        $clientes = array();
        $perfiles = array();
        $estados = array();
        $resultado = $conexion->ejecutarConsulta($usuarioDAO->consultarTodos());
        while ($registro = $conexion->siguienteRegistro()) {
            if (array_key_exists($registro[7], $perfiles)) {
                $perfil = $perfiles[$registro[7]];
            } else {
                $perfil = new Perfil($registro[7]);
                $perfil->consultarPorId();
                $perfiles[$registro[7]] = $perfil;
            }
            if (array_key_exists($registro[8], $estados)) {

                $estado = $estados[$registro[8]];
            } else {
                $estado = new Estado($registro[8]);
                if (!$estado->consultarPorId()) {
                    $estado = null;
                }
                $estados[$registro[8]] = $estado;
            }
            $cliente = new Usuario($registro[0], $registro[1], $registro[2], $registro[3], $registro[4], $registro[5], $registro[6], null, $perfil, $estado);
            array_push($clientes, $cliente);
        }
        $conexion->cerrarConexion();
        return $clientes;
    }
    public function consultarTodosT()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO();
        $clientes = array();
        $perfiles = array();
        $estados = array();
        $resultado = $conexion->ejecutarConsulta($usuarioDAO->consultarTodosT());
        while ($registro = $conexion->siguienteRegistro()) {
            if (array_key_exists($registro[7], $perfiles)) {
                $perfil = $perfiles[$registro[7]];
            } else {
                $perfil = new Perfil($registro[7]);
                $perfil->consultarPorId();
                $perfiles[$registro[7]] = $perfil;
            }
            if (array_key_exists($registro[8], $estados)) {

                $estado = $estados[$registro[8]];
            } else {
                $estado = new Estado($registro[8]);
                if (!$estado->consultarPorId()) {
                    $estado = null;
                }
                $estados[$registro[8]] = $estado;
            }
            $cliente = new Usuario($registro[0], $registro[1], $registro[2], $registro[3], $registro[4], $registro[5], $registro[6], null, $perfil, $estado);
            array_push($clientes, $cliente);
        }
        $conexion->cerrarConexion();
        return $clientes;
    }

    public function especialistaPorSalon()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $usuarioDAO = new UsuarioDAO(
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            $this->idSalon
        );

        $clientes = array();

        $resultado = $conexion->ejecutarConsulta($usuarioDAO->especialistaPorSalon());

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = new Usuario($registro[0], $registro[1], $registro[2], $registro[3], $registro[4]);
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }

    public function consultarPorIdUsuario()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $usuarioDAO = new UsuarioDAO($this->idPersona);
        $conexion->ejecutarConsulta($usuarioDAO->consultarPorIdUsuario());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->nombre_1 = $registro[0];
        $this->nombre_2 = $registro[1];
        $this->apellido_1 = $registro[2];
        $this->apellido_2 = $registro[3];
        $this->direccion = $registro[4];
        $this->correo = $registro[5];
        $this->clave = $registro[6];

        $conexion->cerrarConexion();
        return true;
    }
}
