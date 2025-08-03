<?php
class UsuarioDAO
{
    private $idPersona;
    private $nombre_1;
    private $nombre_2;
    private $apellido_1;
    private $apellido_2;
    private $direccion;
    private $correo;
    private $clave;
    private $perfil;
    private $estado_usuario;
    private $idSalon;


    public function __construct($idPersona = 0, $nombre_1 = "", $nombre_2 = "", $apellido_1 = "", $apellido_2 = "", $direccion = "", $correo = "", $clave = "", $perfil = 0, $estado_usuario = 0, $idSalon = 0)
    {
        $this->idPersona = $idPersona;
        $this->nombre_1 = $nombre_1;
        $this->nombre_2 = $nombre_2;
        $this->apellido_1 = $apellido_1;
        $this->apellido_2 = $apellido_2;
        $this->direccion = $direccion;
        $this->correo = $correo;
        $this->clave = $clave;
        $this->perfil = $perfil;
        $this->estado_usuario = $estado_usuario;
        $this->idSalon = $idSalon;
    }

    public function autenticar()
    {
        return "SELECT id_usuario,id_perfil
                FROM usuario
                WHERE correo = '$this->correo' AND clave = '$this->clave'";
    }

    public function consultarPorId()
    {
        return "SELECT nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, id_perfil, id_estado_usuario
                FROM usuario
                WHERE id_usuario = $this->idPersona";
    }

    public function consultarUsuarios()
    {
        return "SELECT id_usuario,nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, clave, id_perfil, id_estado_usuario
                FROM usuario
                WHERE id_usuario = $this->idPersona";
    }

    public function guardar()
    {
        return "INSERT INTO usuario (nombre_1,nombre_2,apellido_1, apellido_2,direccion,correo,clave,id_perfil,id_estado_usuario)
                VALUES ('$this->nombre_1','$this->nombre_2','$this->apellido_1' ,'$this->apellido_2','$this->direccion','$this->correo', '$this->clave',$this->perfil, 1)";
    }

    public function actualizar()
    {
        return "UPDATE usuario 
        SET nombre_1 = '$this->nombre_1', nombre_2 = '$this->nombre_2',apellido_1='$this->apellido_1',apellido_2 = '$this->apellido_2',direccion = '$this->direccion',correo='$this->correo',clave='$this->clave',id_perfil=$this->perfil,id_estado_usuario=$this->estado_usuario
        WHERE id_usuario = $this->idPersona";
    }


    public function actualizarPerfil()
    {
        return "UPDATE usuario 
        SET nombre_1 = '$this->nombre_1', nombre_2 = '$this->nombre_2',apellido_1='$this->apellido_1',apellido_2 = '$this->apellido_2',direccion = '$this->direccion',correo='$this->correo',clave='$this->clave'
        WHERE id_usuario = $this->idPersona";
    }
    public function consultarPorNombre()
    {
        return "SELECT id_usuario, nombres, apellidos, correo
                FROM usuario
                WHERE nombres LIKE '%" . $this->nombres . "%'";
    }

    public function consultarTodos()
    {
        return "SELECT id_usuario, nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, id_perfil, id_estado_usuario
        FROM usuario";
    }
    // UsuarioDAO.php

    public function consultarTodosT()
    {
        return "SELECT id_usuario, nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, id_perfil, id_estado_usuario
        FROM usuario WHERE id_estado_usuario = 1 AND id_perfil = 2";
    }
    public function especialistaPorSalon()
    {
        return "SELECT u.id_usuario ,u.nombre_1, u.nombre_2, u.apellido_1, u.apellido_2
                 FROM usuario u
                 WHERE u.id_salon = '$this->idSalon' AND u.id_estado_usuario = 1 ";
    }
    public function consultarPorIdUsuario()
    {
        return "SELECT nombre_1, nombre_2, apellido_1, apellido_2, direccion, correo, clave
                FROM usuario
                WHERE id_usuario  = $this->idPersona";
    }
}
