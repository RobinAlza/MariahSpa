<?php
class ValeDAO
{
    protected $idVale;
    protected $valor;
    protected $fechaHora;
    protected $observacion;
    protected $usuarioSolicita;
    protected $usuarioAutoriza;

    public function __construct($idVale = 0, $valor = 0.0, $fechaHora = "", $observacion = "", $usuarioSolicita = 0, $usuarioAutoriza = 0)
    {
        $this->idVale = $idVale;
        $this->valor = $valor;
        $this->fechaHora = $fechaHora;
        $this->observacion = $observacion;
        $this->usuarioSolicita = $usuarioSolicita;
        $this->usuarioAutoriza = $usuarioAutoriza;
    }


    public function consultarTodos()
    {
        return "SELECT 
    v.id_vale,
    v.valor,
    v.fecha_hora,
    v.observacion,
    us.nombre_1,
    us.nombre_2,
    us.apellido_1,
    us.apellido_2,
    ua.nombre_1,
    ua.nombre_2, 
    ua.apellido_1,
    ua.apellido_2
FROM vale v
JOIN usuario us ON v.usuario_solicita = us.id_usuario
JOIN usuario ua ON v.usuario_autoriza = ua.id_usuario;
";
    }

    public function guardar()
    {
        return"INSERT INTO vale (valor, fecha_hora, observacion, usuario_solicita, usuario_autoriza) VALUES ('$this->valor', '$this->fechaHora','$this->observacion', '$this->usuarioSolicita', '$this->usuarioAutoriza')";
    }
}
