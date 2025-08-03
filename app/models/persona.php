<?php

class Persona
{
    protected $idPersona;
    protected $nombre_1;
    protected $nombre_2;
    protected $apellido_1;
    protected $apellido_2;
    protected $direccion;
    protected $correo;
    protected $clave;
    protected $perfil;
    protected $estado_usuario;

    public function __construct($idPersona = 0, $nombre_1 = "", $nombre_2 = "", $apellido_1 = "", $apellido_2 = "", $direccion = "", $correo = "", $clave = "", $perfil = null, $estado_usuario = null)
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
    }

        // Getters y setters corregidos
    public function getIdPersona() {
        return $this->idPersona;
    }

    public function setIdPersona($idPersona) {
        $this->idPersona = $idPersona;
    }

    public function getNombre1() {
        return $this->nombre_1;
    }

    public function setNombre1($nombre_1) {
        $this->nombre_1 = $nombre_1;
    }

    public function getNombre2() {
        return $this->nombre_2;
    }

    public function setNombre2($nombre_2) {
        $this->nombre_2 = $nombre_2;
    }

    public function getApellido1() {
        return $this->apellido_1;
    }

    public function setApellido1($apellido_1) {
        $this->apellido_1 = $apellido_1;
    }

    public function getApellido2() {
        return $this->apellido_2;
    }

    public function setApellido2($apellido_2) {
        $this->apellido_2 = $apellido_2;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getCorreo() {
        return $this->correo;
    }

    public function setCorreo($correo) {
        $this->correo = $correo;
    }

    public function getClave() {
        return $this->clave;
    }

    public function setClave($clave) {
        $this->clave = $clave;
    }

    public function getPerfil() {
        return $this->perfil;
    }

    public function setPerfil($perfil) {
        $this->perfil = $perfil;
    }

    public function getEstadoUsuario() {
        return $this->estado_usuario;
    }

    public function setEstadoUsuario($estado_usuario) {
        $this->estado_usuario = $estado_usuario;
    }

     
}
