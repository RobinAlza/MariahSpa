<?php

require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../models/cita.php');
require_once(__DIR__ . '/../models/cliente.php');
require_once(__DIR__ . '/../models/Servicio.php');
require_once(__DIR__ . '/../models/usuario.php');
require_once(__DIR__ . '/../dao/citaDAO.php');

class Cita
{

    protected $idCita;
    protected $observacion;
    protected $titulo;
    protected $idCliente;
    protected $idServicio;
    protected $idUsuario;
    protected $idEstadoCita;
    protected $fechaInicial;
    protected $fechaFinal;
    protected $idSalon;
    protected $abono;
    protected $color;

    protected $id_medio_pago_abono;
    protected $fecha_agendamiento;
    public function __construct($idCita = null, $observacion = null, $titulo = null, $idCliente = null, $idServicio = null, $idUsuario = null, $idEstadoCita = null, $fechaInicial = null, $fechaFinal = null, $idSalon = null, $abono = null, $id_medio_pago_abono = null, $fecha_agendamiento = null, $color = null)
    {
        $this->idCita = $idCita;
        $this->observacion = $observacion;
        $this->titulo = $titulo;
        $this->idCliente = $idCliente;
        $this->idServicio = $idServicio;
        $this->idUsuario = $idUsuario;
        $this->idEstadoCita = $idEstadoCita;
        $this->fechaInicial = $fechaInicial;
        $this->fechaFinal = $fechaFinal;
        $this->idSalon = $idSalon;
        $this->abono = $abono;
        $this->id_medio_pago_abono = $id_medio_pago_abono;
        $this->fecha_agendamiento = $fecha_agendamiento;
        $this->color = $color;
    }
    public function setIdServicio($idServicio)
    {
        $this->idServicio = $idServicio;
    }
    public function getIdServicio()
    {
        return $this->idServicio;
    }
    public function setIdCliente($idCliente)
    {
        $this->idCliente = $idCliente;
    }
    public function getIdCita()
    {
        return $this->idCita;
    }
    public function getObservacion()
    {
        return $this->observacion;
    }
    public function getTitulo()
    {
        return $this->titulo;
    }
    public function getIdCliente()
    {
        return $this->idCliente;
    }
    public function getIdEstadoCita()
    {
        return $this->idEstadoCita;
    }
    public function getFechaInicial()
    {
        return $this->fechaInicial;
    }
    public function getFechaFinal()
    {
        return $this->fechaFinal;
    }
    public function getIdSalon()
    {
        return $this->idSalon;
    }
    public function setIdCita($idCita)
    {
        $this->idCita = $idCita;
    }
    public function setObservacion($observacion)
    {
        $this->observacion = $observacion;
    }
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }
    public function getIdUsuario()
    {
        return $this->idUsuario;
    }
    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }
    public function setFechaInicial($fechaInicial)
    {
        $this->fechaInicial = $fechaInicial;
    }
    public function setFechaFinal($fechaFinal)
    {
        $this->fechaFinal = $fechaFinal;
    }
    public function setIdSalon($idSalon)
    {
        $this->idSalon = $idSalon;
    }
    public function setIdEstadoCita($idEstadoCita)
    {
        $this->idEstadoCita = $idEstadoCita;
    }
    public function setAbono($abono)
    {
        $this->abono = $abono;
    }
    public function getAbono()
    {
        return $this->abono;
    }
    public function getIdMedioPagoAbono()
    {
        return $this->id_medio_pago_abono;
    }
    public function setIdMedioPagoAbono($id_medio_pago_abono)
    {
        $this->id_medio_pago_abono = $id_medio_pago_abono;
    }
    public function setFechaAgendamiento($fecha_agendamiento)
    {
        $this->fecha_agendamiento = $fecha_agendamiento;
    }
    public function getFechaAgendamiento()
    {
        return $this->fecha_agendamiento;
    }
    public function getColor()
    {
        return $this->color;
    }
    public function setColor($color)
    {
        $this->color = $color;
    }
    public function guardarCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        // Formatear las fechas
        $fechaInicialStr = $this->fechaInicial->format('Y-m-d H:i:s');
        $fechaFinalStr = $this->fechaFinal->format('Y-m-d H:i:s');

        // Crear el DAO con los datos ya listos
        $citaDAO = new citaDAO(
            $this->idCita,
            $this->observacion,
            $this->titulo,
            $this->idCliente,
            $this->idServicio,
            $this->idUsuario,
            $this->idEstadoCita,
            $fechaInicialStr,
            $fechaFinalStr,
            $this->idSalon,
            $this->abono,
            $this->id_medio_pago_abono,
            $this->fecha_agendamiento,
            $this->color
        );
        $conexion->ejecutarConsulta($citaDAO->guardarCita());
        $resultado = $conexion->obtenerLlaveAutonumerica();
        $conexion->cerrarConexion();
        return $resultado;
    }


    public function consultarCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $citaDAO = new citaDAO();
        $clientes = array();
        $servicios = array();
        $usuarios = array();
        $citas = array();

        $resultado = $conexion->ejecutarConsulta($citaDAO->consultarCita());
        while ($registro = $conexion->siguienteRegistro()) {
            if (array_key_exists($registro[2], $clientes)) {
                $cliente = $clientes[$registro[2]];
            } else {
                $cliente = new Cliente($registro[2]);
                $cliente->consultarPorId();
                $clientes[$registro[2]] = $cliente;
            }
            if (array_key_exists($registro[3], $servicios)) {
                $servicio = $servicios[$registro[3]];
            } else {
                $servicio = new Servicio($registro[3]);
                if (!$servicio->consultarPorId1()) {
                    $servicio = null;
                }
                $servicios[$registro[4]] = $servicio;
            }
            if (array_key_exists($registro[4], $usuarios)) {
                $usuario = $usuarios[$registro[4]];
            } else {
                $usuario = new Usuario($registro[4]);
                if (!$usuario->consultarPorId()) {
                    $usuario = null;
                }
                $usuarios[$registro[4]] = $usuario;
            }
            $cita = new Cita($registro[0], $registro[1], $cliente, $servicio, $usuario, $registro[5], $registro[6], $registro[7]);
            array_push($citas, $cita);
        }
        $conexion->cerrarConexion();
        return $citas;
    }
    public function filtrarClienteFacturar()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new citaDAO(
            $this->idCliente,
        );
        $clientes = array();
        $resultado = $conexion->ejecutarConsulta($clienteDAO->filtrarClienteFacturar());

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = [
                'id_cita'      => $registro[0],
                'observacion'   => $registro[1],
                'valor'        => $registro[2],
                'servicio'        => $registro[3],
                'especialista' => $registro[4],
                'abono' => $registro[5]
            ];
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }
    public function cambiarEstadoCitaRealizada()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO($this->idCita);
        $resultado = $conexion->ejecutarConsulta($citaDAO->cambiarEstadoCitaRealizada());
        $conexion->cerrarConexion();
        return $resultado;
    }


    public function cambiarEstadoCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new CitaDAO();
        $sql = $citaDAO->cambiarEstadoCita();
        $resultado = $conexion->ejecutarConsulta($sql);
        return $resultado;
    }
    public function filtrarDetalleCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $clienteDAO = new citaDAO(

            null,
            null,
            null,
            null,
            null,
            $this->idUsuario,
            null,
            $this->fechaInicial,
            $this->fechaFinal
        );

        $clientes = array();
        $resultado = $conexion->ejecutarConsulta($clienteDAO->filtrarDetalleCita());

        while ($registro = $conexion->siguienteRegistro()) {
            $cliente = [
                'tipo_servicio'      => $registro[0],
                'total_servicios'   => $registro[1]
            ];
            array_push($clientes, $cliente);
        }

        $conexion->cerrarConexion();
        return $clientes;
    }
    public function obtenerProfesionalMasSolicitadaMes()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO();
        $resultado = $conexion->ejecutarConsulta($citaDAO->obtenerProfesionalMasSolicitadaMes());
        $servicios = [];

        while ($registro = $conexion->siguienteRegistro()) {
            $servicios[] = [
                'nombre_completo' => $registro[0],
                'cantidad_citas' => $registro[1]
            ];
        }
        $conexion->cerrarConexion();
        return $servicios;
    }
    public function obtenerSalonMasSolicitadoMes()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO();
        $resultado = $conexion->ejecutarConsulta($citaDAO->obtenerSalonMasSolicitadoMes());
        $servicios = [];

        while ($registro = $conexion->siguienteRegistro()) {
            $servicios[] = [
                'salon' => $registro[0],
                'cantidad' => $registro[1]
            ];
        }
        $conexion->cerrarConexion();
        return $servicios;
    }


    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new CitaDAO($this->idCita);
        $conexion->ejecutarConsulta($citaDAO->consultarPorId());

        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }

        $registro = $conexion->siguienteRegistro();
        $this->observacion     = $registro[0];
        $this->titulo          = $registro[1];
        $this->idCliente       = $registro[2];
        $this->idServicio      = $registro[3];
        $this->idUsuario       = $registro[4];
        $this->idEstadoCita    = $registro[5];
        $this->fechaInicial    = $registro[6];
        $this->fechaFinal      = $registro[7];
        $this->idSalon         = $registro[8];
        $this->abono           = $registro[9];

        $conexion->cerrarConexion();
        return true;
    }



    public function consultarCitaRealizadaEnElMes()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO();
        $resultado = $conexion->ejecutarConsulta($citaDAO->consultarCitaRealizadaEnElMes());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
    public function consultarCitaPendiente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO();
        $resultado = $conexion->ejecutarConsulta($citaDAO->consultarCitaPendiente());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }



    public function consultarPorCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $citaDAO = new CitaDAO(null, null, null, $this->idCliente);
        $clientes = array();
        $usuarios = array();
        $citas = array();
        $salones = array();
        $servicios = array();



        $resultado = $conexion->ejecutarConsulta($citaDAO->consultarPorCliente());
        while ($registro = $conexion->siguienteRegistro()) {
            $idCita = $registro[0];
            $fechaInicial = $registro[1]; // start
            $titulo = $registro[2];       // title
            $idUsuario = $registro[3];

            // Instanciar o reutilizar cliente (ya tenemos el ID en this->idCliente)
            if (array_key_exists($this->idCliente, $clientes)) {
                $cliente = $clientes[$this->idCliente];
            } else {
                $cliente = new Cliente($this->idCliente);
                $cliente->consultarPorId();
                $clientes[$this->idCliente] = $cliente;
            }

            // Instanciar o reutilizar usuario (especialista)
            if (array_key_exists($idUsuario, $usuarios)) {
                $usuario = $usuarios[$idUsuario];
            } else {
                $usuario = new Usuario($idUsuario);
                if (!$usuario->consultarPorId()) {
                    $usuario = null;
                }
                $usuarios[$idUsuario] = $usuario;
            }
            if (array_key_exists($registro[8], $salones)) {
                $salon = $salones[$registro[8]];
            } else {
                $salon = new Salon($registro[8]);
                if (!$salon->consultarPorId()) {
                    $salon = null;
                }
                $salones[$registro[8]] = $salon;
            }

            if (array_key_exists($registro[9], $servicios)) {
                $servi = $servicios[$registro[9]];
            } else {
                $servi = new Servicio($registro[9]);
                if (!$servi->consultarPorId1()) {
                    $servi = null;
                }
                $servicios[$registro[9]] = $servi;
            }
            // Crear objeto Cita
            $cita = new Cita(
                $idCita,
                null,
                $titulo,
                $cliente,
                $servi,
                $usuario,
                null,
                $fechaInicial,
                null,
                $salon
            );

            $citas[] = $cita;
        }

        $conexion->cerrarConexion();
        return $citas;
    }

    public function consultarRecordatorioCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $citaDAO = new CitaDAO();
        $citas = [];

        $resultado = $conexion->ejecutarConsulta($citaDAO->consultarRecordatorioCita());

        while ($registro = $conexion->siguienteRegistro($resultado)) {
            $citas[] = [
                'id' => $registro[0],
                'start' => $registro[1],
                'end' => $registro[2],
                'cliente' => $registro[3] . ' ' . $registro[4],
                'correo' => $registro[5],
                'servicio' => $registro[6]
            ];
        }

        $conexion->cerrarConexion();
        return $citas;
    }

    public function CancelarCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $citaDAO = new CitaDAO($this->idCita);
        $conexion->ejecutarConsulta($citaDAO->CancelarCita());
        $conexion->cerrarConexion();
        return $this->idCita;
    }

    public function reagendarCita()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();

        $citaDAO = new CitaDAO(
            $this->idCita,
            null,
            null,
            $this->idCliente,
            null,
            $this->idUsuario,
            null,
            $this->fechaInicial,
            null,
            $this->idSalon
        );

        $resultado = $conexion->ejecutarConsulta($citaDAO->reagendarCita());

        $conexion->cerrarConexion();

        // Si la consulta se ejecutó correctamente retorna true, si no, false
        return $resultado ? true : false;
    }

    public function contarCitaFinalizadasPorCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, $this->idCliente);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaFinalizadasPorCliente());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
    public function contarCitaPendientePorCliente()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, $this->idCliente);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaPendientePorCliente());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }

    public function contarCitaFinalizadasPorClienteMes()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, $this->idCliente);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaFinalizadasPorClienteMes());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
    public function contarCitaPendientePorClienteMes()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, $this->idCliente);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaPendientePorClienteMes());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }


    public function contarCitaFinalizadasPorUsuario()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, null, null, $this->idUsuario);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaFinalizadasPorUsuario());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
    public function contarCitaPendientePorUsuario()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, null, null, $this->idUsuario);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaPendientePorUsuario());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }

    public function contarCitaFinalizadasPorUsuarioDia()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, null, null, $this->idUsuario);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaFinalizadasPorUsuarioDia());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
    public function contarCitaPendientePorUsuarioDia()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $citaDAO = new citaDAO(null, null, null, null, null, $this->idUsuario);
        $resultado = $conexion->ejecutarConsulta($citaDAO->contarCitaPendientePorUsuarioDia());
        $cantidad = 0;
        if ($registro = $conexion->siguienteRegistro()) {
            $cantidad = $registro[0];
        }
        $conexion->cerrarConexion();
        return $cantidad;
    }
}
