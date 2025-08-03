<?php

require_once __DIR__ . '/../models/compraProducto.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $proveedores = $_POST["proveedor"];
    $productos = $_POST["producto"];
    $valores = $_POST["valor"];
    $cantidades = $_POST["cantidad"];
    $observaciones = $_POST["observacion"];

    $fecha = date("Y-m-d H:i:s");

    $success = true;
    foreach ($proveedores as $index => $prov) {
        $producto = $productos[$index];
        $valor = $valores[$index];
        $cantidad = $cantidades[$index];
        $observacion = $observaciones[$index];
        $total = $cantidad * $valor;

        $compra = new CompraProducto(null, $producto, $prov, $valor, $cantidad, $total, $fecha, $observacion);
        $resultado = $compra->guardar();

        if (!$resultado) {
            $success = false;
            break;
        }
    }

    echo json_encode([
        "success" => $success,
        "message" => $success ? "Pagos registrados correctamente." : "Error al guardar uno de los pagos."
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido."]);
}
