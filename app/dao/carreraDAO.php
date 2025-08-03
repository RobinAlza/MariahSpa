<?php
class CarreraDAO
{
    private $idCarrera;
    private $nombreCarrera;
    private $idUniversidad;

    public function __construct($idCarrera = 0, $nombreCarrera = "", $idUniversidad = 0)
    {
        $this->idCarrera = $idCarrera;
        $this->nombreCarrera = $nombreCarrera;
        $this->idUniversidad = $idUniversidad;
    }

    public function consultarPorId()
    {
        return "SELECT c.nombre, c.id_universidad
                FROM carrera c
                WHERE c.id_carrera = $this->idCarrera ";
    }

    public function consultarTodos()
    {
        return"SELECT id_carrera, nombre
                FROM carrera ";
    }
}

?>
