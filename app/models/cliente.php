<?php


require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/clienteDAO.php');
require_once(__DIR__ . '/../models/persona.php');
class Cliente extends Persona
{
    protected $telefono;
    protected $fecha_nacimiento;
    protected $estado_usuario;

    public function __construct(
        $idPersona = null,
        $nombre_1 = null,
        $nombre_2 = null,
        $apellido_1 = null,
        $apellido_2 = null,
        $direccion = null,
        $telefono = null,
        $correo = null,
        $clave = null,
        $fecha_nacimiento = null,
        $estado_usuario = null


    ) {
        parent::__construct($idPersona, $nombre_1, $nombre_2, $apellido_1, $apellido_2, $direccion, $correo, $clave);

        $this->telefono = $telefono;
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->estado_usuario = $estado_usuario;
    }

    // Métodos getters y setters
    public function getTelefono()
    {
        return $this->telefono;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function getFechaNacimiento()
    {
        return $this->fecha_nacimiento;
    }

    public function SetFechaNacimiento($fecha_nacimiento)
    {
        $this->fecha_nacimiento = $fecha_nacimiento;
    }

    public function getEstadoUsuario()
    {
        return $this->estado_usuario;
    }

    public function setEstadoUsuario($estado_usuario)
    {
        $this->estado_usuario = $estado_usuario;
    }
    public function NombreCompleto()
    {
        return trim($this->nombre_1 . ' ' . $this->nombre_2 . ' ' . $this->apellido_1 . ' ' . $this->apellido_2);
    }

    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO($this->idPersona);
        $conexion->ejecutarConsulta($clienteDAO->consultarPorId());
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
        $this->telefono = $registro[5];
        $this->correo = $registro[6];
        $this->fecha_nacimiento = $registro[7];
        $this->estado_usuario = $registro[8];


        $conexion->cerrarConexion();
        return true;
    }
    public function consultarPorIdCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO($this->idPersona);
        $conexion->ejecutarConsulta($clienteDAO->consultarPorIdCliente());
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
        $this->telefono = $registro[5];
        $this->correo = $registro[6];
        $this->clave = $registro[7];
        $this->fecha_nacimiento = $registro[8];
        $this->estado_usuario = $registro[9];

        $conexion->cerrarConexion();
        return true;
    }
    public function autenticar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(null, null, null, null, null, null, null, $this->correo, $this->clave, null, null);
        $conexion->ejecutarConsulta($clienteDAO->autenticar());

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->idPersona = $registro[0];
        $conexion->cerrarConexion();
        return true;
    }
    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO();
        $clientes = array();
        $estados = array();

        $resultado = $conexion->ejecutarConsulta($clienteDAO->consultarTodos());

        while ($registro = $conexion->siguienteRegistro()) {
            if (isset($registro[10])) {
                if (array_key_exists($registro[10], $estados)) {
                    $estado = $estados[$registro[10]];
                } else {
                    $estado = new Estado($registro[10]);
                    $estado->consultarPorId();
                    $estados[$registro[10]] = $estado;
                }
            } else {
                $estado = null;
            }
            $cliente = new Cliente(
                $registro[0],  // idPersona
                $registro[1],  // nombre_1
                $registro[2],  // nombre_2
                $registro[3],  // apellido_1
                $registro[4],  // apellido_2
                $registro[5],  // direccion
                $registro[6],  // telefono
                $registro[7],  // correo
                $registro[8],  // clave
                $registro[9],  // fechaNacimiento
                $estado,   // estado_usuario

            );
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }

    public function guardar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(
            null,
            $this->nombre_1,
            $this->nombre_2,
            $this->apellido_1,
            $this->apellido_2,
            $this->direccion,
            $this->telefono,
            $this->correo,
            $this->clave,
            $this->fecha_nacimiento,
            $this->estado_usuario
        );
        $conexion->ejecutarConsulta($clienteDAO->guardar());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }


    public function RegistrarCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(
            null,
            $this->nombre_1,
            $this->nombre_2,
            $this->apellido_1,
            $this->apellido_2,
            $this->direccion,
            $this->telefono,
            $this->correo,
            $this->clave,
            $this->fecha_nacimiento
        );
        $conexion->ejecutarConsulta($clienteDAO->RegistrarCliente());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }

    public function actualizar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(
            $this->idPersona,
            $this->nombre_1,
            $this->nombre_2,
            $this->apellido_1,
            $this->apellido_2,
            $this->direccion,
            $this->telefono,
            $this->correo,
            $this->clave,
            $this->fecha_nacimiento,
            null
        );
        $conexion->ejecutarConsulta($clienteDAO->actualizar());

        $conexion->cerrarConexion();

        return $this->idPersona;
    }
    public function filtrarCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(
            $this->idPersona,
            $this->nombre_1,
            $this->nombre_2,
            $this->apellido_1,
            $this->apellido_2,
            null,
            $this->telefono,
            null,
            null,
            null
        );
        $clientes = array();
        $resultado = $conexion->ejecutarConsulta($clienteDAO->filtrarCliente());

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = new Cliente(
                $registro[0],  // idPersona
                $registro[1],  // nombre_1
                $registro[2],  // nombre_2
                $registro[3],  // apellido_1
                $registro[4],  // apellido_2
                $registro[5],  // direccion
                $registro[6],  // telefono
                $registro[7],  // correo
                // fechaNacimiento
            );
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }
    public function filtrarClienteReagendar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(
            $this->idPersona,
        );
        $clientes = array();
        $resultado = $conexion->ejecutarConsulta($clienteDAO->filtrarClienteReagendar());

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = [
                'id_cita'      => $registro[0],
                'id_cliente'   => $registro[1],
                'start'        => $registro[2],
                'title'        => $registro[3],
                'especialista' => $registro[4],
                'nombre' => $registro[5],
                'descripcion' => $registro[6]

            ];
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }
    public function RecuperarContraseña()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(null, null, null, null, null, null, null, $this->correo, null, null, null);
        $conexion->ejecutarConsulta($clienteDAO->RecuperarContraseña());

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->idPersona = $registro[0];
        $conexion->cerrarConexion();
        return true;
    }

    public function restablecerClave()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new ClienteDAO(null, null, null, null, null, null, null, null, $this->clave, null, null);
        $resultado = $conexion->ejecutarConsulta($clienteDAO->restablecerClave());

        if (!$resultado) {
            // Falló la ejecución de la consulta
            $conexion->cerrarConexion();
            return false;
        }
        $conexion->cerrarConexion();
        return true;
    }
}
