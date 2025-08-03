<?php
require_once(__DIR__ . '/../config/conexion.php');
require_once(__DIR__ . '/../dao/medioPagoDAO.php');
class MedioPago {
    private ?int $idMedioPago;
    private ?string $descripcion;

    public function __construct(?int $idMedioPago = null, ?string $descripcion = null) {
        $this->idMedioPago = $idMedioPago;
        $this->descripcion = $descripcion;
    }

    public function getIdMedioPago(): ?int {
        return $this->idMedioPago;
    }

    public function setIdMedioPago(int $idMedioPago): void {
        $this->idMedioPago = $idMedioPago;
    }

    public function getDescripcion(): ?string {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function consultarTodos()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $medioPagoDAO = new MedioPagoDAO();
        $mediosDePago = array();
        $conexion->ejecutarConsulta($medioPagoDAO->consultarTodos());
        while ($registro = $conexion->siguienteRegistro()) {
            $medio = new MedioPago($registro[0], $registro[1]);
            array_push($mediosDePago, $medio);
        }
        $conexion->cerrarConexion();
        return $mediosDePago;
    }
    public function consultarPorId()
    {
        $conexion = new Conexion();
        $conexion->abrirConexion();
        $medioPagoDAO = new MedioPagoDAO($this->idMedioPago);
        $conexion->ejecutarConsulta($medioPagoDAO->consultarPorId());
        if ($conexion->numeroFilas() == 0) {
            $conexion->cerrarConexion();
            return false;
        }
        $registro = $conexion->siguienteRegistro();
        $this->idMedioPago = $registro[0];
        $this->descripcion = $registro[1];
        $conexion->cerrarConexion();
        return true;
    }
}

?>


