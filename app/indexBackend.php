<?php
require("models/persona.php");
require("models/estado.php");
require("models/cliente.php");
require("models/usuario.php");
require("models/perfil.php");
require("models/servicio.php");
require("models/vale.php");
require("models/cita.php");
require("models/proveedor.php");
require("models/producto.php");
require("models/compraProducto.php");
require("models/stockProducto.php");
require("models/salon.php");



$pid = base64_decode($_GET["pid"]);
include($pid);
