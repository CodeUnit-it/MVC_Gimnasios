<?php

class ControladorEspecialidades
{
    static public function ctrMostrarEspecialidades($item, $valor)
    {
      
        $tabla = "especialidades";
        $respuesta = ModeloEspecialidades::mdlMostrarEspecialidades($tabla, $item, $valor);
        return $respuesta;
    }

    public function ctrAgregarEspecialidad()
    {
        if (isset($_POST["nombre"])) {
            $tabla = "especialidades";

            $datos = array(
                "nombre" => $_POST["nombre"],
                "descripcion" => $_POST["descripcion"],
            );

            $url = ControladorPlantilla::url() . "especialidades";
            $respuesta = ModeloEspecialidades::mdlAgregarEspecialidad($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "La especialidad se agregó correctamente", "' . $url . '");
                </script>';
            }
        }
    }

    
    static public function ctrContarEspecialidades() {
        $respuesta = ModeloEspecialidades::mdlContarEspecialidades();
        return $respuesta;
    }

    public function ctrEditarEspecialidad()
    {
        if (isset($_POST["id_especialidad"])) {
            $tabla = "especialidades";

            $datos = array(
                "nombre" => $_POST["nombre"],
                "descripcion" => $_POST["descripcion"],
                "id_especialidad" => $_POST["id_especialidad"]
            );

            $url = ControladorPlantilla::url() . "especialidades";
            $respuesta = ModeloEspecialidades::mdlEditarEspecialidad($tabla, $datos);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "La especialidad se actualizó correctamente", "' . $url . '");
                </script>';
            }
        }
    }

    static public function ctrEliminarEspecialidad()
    {
        if (isset($_GET["id_especialidad_eliminar"])) {
            $tabla = "especialidades";
            $dato = $_GET["id_especialidad_eliminar"];
            $url = ControladorPlantilla::url() . "especialidades";
            $respuesta = ModeloEspecialidades::mdlEliminarEspecialidad($tabla, $dato);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "La especialidad se eliminó correctamente", "' . $url . '");
                </script>';
            }
        }
    }
}

?>