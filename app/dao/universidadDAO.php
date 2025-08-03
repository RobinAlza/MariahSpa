<?php
class UniversidadDAO
{
    private $idUniversidad;
    private $nombreUniversidad;

    public function __construct($idUniversidad = 0, $nombreUniversidad = "")
    {
        $this->idUniversidad = $idUniversidad;
        $this->nombreUniversidad = $nombreUniversidad;
    }
    public function consultarPorId()
    {
        return "SELECT nombre
                FROM universidad
                WHERE id_universidad = $this->idUniversidad ";
    }

    public function consultarTodos()
    {
        return "SELECT id_universidad, nombre
                FROM universidad ";
    }
}
