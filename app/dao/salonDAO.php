<?php
class salonDAO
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

    public function guardar()
    {
        return "INSERT INTO salon (nombre,direccion,telefono) VALUES ('$this->nombre',$this->direccion,$this->telefono)";
    }
    public function consultarTodos()
    {
        return "SELECT id_salon,nombre,direccion,telefono FROM salon";
    }
    public function consultarPorId()
    {
        return "SELECT nombre, direccion, telefono FROM salon WHERE id_salon = '$this->idSalon'";
    }
}
