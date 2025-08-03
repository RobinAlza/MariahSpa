<?php
class AdministradorDAO
{
    private $idPersona;
    private $nombres;
    private $apellidos;
    private $correo;
    private $password;

    public function __construct($idPersona = 0, $nombres = "", $apellidos = "", $correo = "", $password = "")
    {
        $this->idPersona = $idPersona;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
        $this->correo = $correo;
        $this->password = $password;
    }

    public function autentication() 
    {
        return "SELECT id_administrador
                FROM administrador
                WHERE correo = '$this->correo' AND password = '$this->password'";
    }

    public function consultarPorId()
    {
        return "SELECT nombres, apellidos, correo, password
                FROM administrador
                WHERE id_administrador = $this->idPersona";
    }
}
