<?php

class ControladorClientes
{
    static public function ctrMostrarClientes($item, $valor)
    {
        $tabla = "clientes";
        $respuesta = ModeloClientes::mdlMostrarClientes($tabla, $item, $valor);
        return $respuesta;
    }

    static public function ctrContarClientes() {
        $respuesta = ModeloClientes::mdlContarClientes();
        return $respuesta;
    }

    public function ctrAgregarCliente()
    {
        if (isset($_POST["nombre"])) {
            $tabla = "clientes";

            $datos = array(
                "dni" => $_POST["dni"],
                "nombre" => $_POST["nombre"],
                "apellido" => $_POST["apellido"],
                "telefono" => $_POST["telefono"],
                "email" => $_POST["email"],
                "fecha_nacimiento" => $_POST["fecha_nacimiento"],
                "direccion" => $_POST["direccion"],
                "fecha_inscripcion" => $_POST["fecha_inscripcion"],
                "plan_entrenamiento_id" => $_POST["id_plan"],
                "estado_membresia" => $_POST["estado_membresia"]
            );

            $url = ControladorPlantilla::url() . "clientes";
            $respuesta = ModeloClientes::mdlAgregarCliente($tabla, $datos);

            print_r($respuesta);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El cliente se agregó correctamente", "' . $url . '");
                </script>';
            }
            if ($respuesta == "error") {
                echo '<script>
                fncSweetAlert("error", "El cliente ya existe", "' . $url . '");
                </script>';
            }
        }
    }

    public function ctrEditarCliente()
    {
        if (isset($_POST["id_cliente"])) {
            $tabla = "clientes";

            $datos = array(
                "dni" => $_POST["dni"],
                "nombre" => $_POST["nombre"],
                "apellido" => $_POST["apellido"],
                "fecha_nacimiento" => $_POST["fecha_nacimiento"],
                "direccion" => $_POST["direccion"],
                "telefono" => $_POST["telefono"],
                "email" => $_POST["email"],
                "fecha_inscripcion" => $_POST["fecha_inscripcion"],
                "plan_entrenamiento_id" => $_POST["id_plan"],
                "estado_membresia" => $_POST["estado_membresia"],
                "id_cliente" => $_POST["id_cliente"]
            );

            $url = ControladorPlantilla::url() . "clientes";
            $respuesta = ModeloClientes::mdlEditarCliente($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El cliente se actualizó correctamente", "' . $url . '");
                </script>';
            }
        }
    }

    static public function ctrEliminarCliente()
    {
        if (isset($_GET["id_cliente_eliminar"])) {
            $tabla = "clientes";
            $dato = $_GET["id_cliente_eliminar"];
            $url = ControladorPlantilla::url() . "clientes";
            $respuesta = ModeloClientes::mdlEliminarCliente($tabla, $dato);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El cliente se eliminó correctamente", "' . $url . '");
                </script>';
            }
        }
    }
}

?>
