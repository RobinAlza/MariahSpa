<?php
class PerfilDAO {
    private $idPerfil;
    private $descripcion;

    public function __construct($idPerfil=0, $descripcion =null) {
        $this->idPerfil = $idPerfil;
        $this->descripcion = $descripcion;
    }

    public function consultarPorId(){
        return "SELECT perfil
                FROM perfil
                WHERE id_perfil =".$this->idPerfil;
    }
    public function consultarPorPerfil(){
        return "SELECT id_perfil, perfil FROM perfil";
    }
}
?>