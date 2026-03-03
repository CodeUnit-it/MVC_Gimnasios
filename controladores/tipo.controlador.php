<?php

class ControladorTipo{

    static public function ctrMostrarTipo($item, $valor) {

        $tabla = "tipo_cliente";

        $respuesta = ModeloTipo::mdlMostrarTipo($tabla, $item, $valor);

        return $respuesta;
    }

   

}