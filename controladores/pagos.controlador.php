<?php

class ControladorPagos {

    static public function ctrMostrarPagos($item, $valor)
    {
        $tabla = "pagos";
        $respuesta = ModeloPagos::mdlMostrarPagos($tabla, $item, $valor);
        return $respuesta;
    }

    static public function ctrCrearPago()
    {
        if (isset($_POST["monto_pagado"])) {
            $tabla = "pagos";

            $datos = array(
                "monto_pagado" => $_POST["monto_pagado"],
                "fecha_pago" => $_POST["fecha_pago"],
                "metodo_pago" => $_POST["metodo_pago"],
                "estado_pago" => $_POST["estado_pago"],
                "cliente_id" => $_POST["cliente_id"]
            );

            $url = ControladorPlantilla::url() . "pagos";
            $respuesta = ModeloPagos::mdlIngresarPago($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El pago ha sido registrado correctamente", "' . $url . '");
                </script>';
            } else {
                echo '<script>
                fncSweetAlert("error", "Error al registrar el pago", "' . $url . '");
                </script>';
            }
        }
    }

    static public function ctrContarPagos() {
        $respuesta = ModeloPagos::mdlContarPagos();
        return $respuesta;
    }

    public function ctrEditarPago()
    {
        if (isset($_POST["id_pago"])) {
            $tabla = "pagos";
            
            $datos = array(
                "id_pago" => $_POST["id_pago"],
                "monto_pagado" => $_POST["monto_pagado"],
                "fecha_pago" => $_POST["fecha_pago"],
                "metodo_pago" => $_POST["metodo_pago"],
                "estado_pago" => $_POST["estado_pago"],
                "cliente_id" => $_POST["cliente_id"]
            );
            
            $url = ControladorPlantilla::url() . "pagos";
            $respuesta = ModeloPagos::mdlEditarPago($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El pago se actualizó correctamente", "' . $url . '");
                </script>';
            } else {
                echo '<script>
                fncSweetAlert("error", "No se puede editar el pago", "' . $url . '");
                </script>';
            }
        }
    }


    static public function ctrEliminarPago()
    {
        if (isset($_GET["id_pago_eliminar"])) {
            $tabla = "pagos";
            $dato = $_GET["id_pago_eliminar"];

            $url = ControladorPlantilla::url() . "pagos";
            $respuesta = ModeloPagos::mdlEliminarPago($tabla, $dato);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El pago se eliminó correctamente", "' . $url . '");
                </script>';
            } else {
                echo '<script>
                fncSweetAlert("error", "Hubo un error al eliminar el pago", "' . $url . '");
                </script>';
            }
        }
    }
}


