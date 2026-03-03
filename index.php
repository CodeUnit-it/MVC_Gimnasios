<?php

require_once 'controladores/plantilla.controlador.php';

require_once 'controladores/usuarios.controlador.php';
require_once 'modelos/usuarios.modelo.php';

require_once 'controladores/tipo.controlador.php';
require_once 'modelos/tipo.modelo.php';

require_once 'controladores/clientes.controlador.php';
require_once 'modelos/clientes.modelo.php';

require 'controladores/profesores.controlador.php';
require 'modelos/profesores.modelo.php';

require 'controladores/especialidades.controlador.php';
require 'modelos/especialidades.modelo.php';

require 'controladores/planes.controlador.php';
require 'modelos/planes.modelo.php';

require 'controladores/pagos.controlador.php';
require 'modelos/pagos.modelo.php';

$plantilla = new ControladorPlantilla();

$plantilla->mostrarPlantilla();
?>
