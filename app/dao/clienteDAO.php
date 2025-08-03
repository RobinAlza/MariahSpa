<?php
require_once(__DIR__ . '/../config/conexion.php');
class ClienteDAO
{
    private $idPersona;
    private $nombre_1;
    private $nombre_2;
    private $apellido_1;
    private $apellido_2;
    private $direccion;
    private $telefono;
    private $correo;
    private $clave;
    private $fechaNacimiento;
    private $estado_usuario;

    public function __construct(
        $idPersona = 0,
        $nombre_1 = "",
        $nombre_2 = "",
        $apellido_1 = "",
        $apellido_2 = "",
        $direccion = "",
        $telefono = "",
        $correo = "",
        $clave = "",
        $fechaNacimiento = "",
        $estado_usuario = ""
    ) {
        $this->idPersona = $idPersona;
        $this->nombre_1 = $nombre_1;
        $this->nombre_2 = $nombre_2;
        $this->apellido_1 = $apellido_1;
        $this->apellido_2 = $apellido_2;
        $this->direccion = $direccion;
        $this->telefono = $telefono;
        $this->correo = $correo;
        $this->clave = $clave;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->estado_usuario = $estado_usuario;
    }

    public function autenticar()
    {
        return "SELECT id_cliente
                FROM cliente
                WHERE correo = '$this->correo' AND clave = '$this->clave'";
    }

    public function consultarCliente($id)
    {
        return "SELECT id_cliente, nombre_1, nombre_2, apellido_1, apellido_2, direccion, telefono, correo, clave, fecha_nacimiento, id_estado_usuario
                FROM cliente
                WHERE id_cliente = $id";
    }
    public function consultarPorId()
    {

        return "SELECT nombre_1, nombre_2, apellido_1, apellido_2, direccion, telefono, correo, fecha_nacimiento, id_estado_usuario
                FROM cliente
                WHERE id_cliente = $this->idPersona";
    }

    public function consultarPorIdCliente()
    {
        return "SELECT nombre_1, nombre_2, apellido_1, apellido_2, direccion, telefono, correo, clave, fecha_nacimiento, id_estado_usuario
                FROM cliente
                WHERE id_cliente = $this->idPersona";
    }

    public function guardar()
    {
        return "INSERT INTO cliente (

                    nombre_1, nombre_2, apellido_1, apellido_2, telefono, correo, clave, fecha_nacimiento, id_estado_usuario, direccion
                ) VALUES (
                    '$this->nombre_1', '$this->nombre_2', '$this->apellido_1', '$this->apellido_2',
                     '$this->telefono', '$this->correo', '$this->clave',
                    '$this->fechaNacimiento', '$this->estado_usuario','$this->direccion'
                )";
    }

    public function RegistrarCliente()
    {
        return "INSERT INTO cliente (
                    nombre_1, nombre_2, apellido_1, apellido_2, telefono, correo, clave, fecha_nacimiento, id_estado_usuario, direccion
                ) VALUES (
                    '$this->nombre_1', '$this->nombre_2', '$this->apellido_1', '$this->apellido_2',
                     '$this->telefono', '$this->correo', '$this->clave',
                    '$this->fechaNacimiento', 1,'$this->direccion')";
    }

    public function actualizar()
    {
        return "UPDATE cliente SET
                    nombre_1 = '$this->nombre_1',
                    nombre_2 = '$this->nombre_2',
                    apellido_1 = '$this->apellido_1',
                    apellido_2 = '$this->apellido_2',
                    telefono = '$this->telefono',
                    correo = '$this->correo',
                    clave = '$this->clave',
                    fecha_nacimiento = '$this->fechaNacimiento',
                    direccion = '$this->direccion'
                WHERE id_cliente = $this->idPersona";
    }

    public function consultarPorNombre()
    {
        return "SELECT id_cliente, nombre_1, apellido_1, correo
                FROM cliente
                WHERE nombre_1 LIKE '%" . $this->nombre_1 . "%'";
    }

    public function consultarTodos()
    {
        return "SELECT id_cliente, nombre_1, nombre_2, apellido_1, apellido_2, direccion, telefono, correo, clave, fecha_nacimiento, id_estado_usuario
                FROM cliente";
    }


    public function filtrarCliente()
    {
        $telefono = addslashes($this->telefono);
        $nombre1 = addslashes($this->nombre_1);
        $apellido1 = addslashes($this->apellido_1);

        $sql = "SELECT id_cliente, nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, fecha_nacimiento 
                FROM cliente 
                WHERE telefono LIKE '%$telefono%' OR nombre_1 LIKE '%$nombre1%' OR apellido_1 LIKE '%$apellido1%'";

        return $sql;
    }
    public function filtrarClienteReagendar()
    {
        $idCliente = addslashes($this->idPersona);
        $sql = "SELECT c.id_cita,c.id_cliente,c.start,c.title,CONCAT(u.nombre_1,' ',u.apellido_1)AS especialista,s.nombre, sv.descripcion FROM cita as c JOIN usuario AS u ON c.id_usuario = u.id_usuario JOIN salon s ON c.id_salon = s.id_salon JOIN servicio sv ON c.id_servicio = sv.id_servicio WHERE c.id_cliente=$idCliente AND c.id_estado_cita = 1";

        return $sql;
    }

    public function RecuperarContraseña()
    {
        return "SELECT id_cliente
                FROM cliente
                WHERE correo = '$this->correo'";
    }
    public function restablecerClave()
    {
        return "UPDATE cliente
                SET clave = '$this->clave'
                WHERE id_cliente = 1";
    }
}
