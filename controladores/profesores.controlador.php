<?php

class ControladorProfesores
{

    static public function ctrMostrarProfesores($item, $valor)
    {       

        $tabla = "profesores";
        $respuesta = ModeloProfesores::mdlMostrarProfesores($tabla, $item, $valor);
        return $respuesta;
    }

    public function ctrAgregarProfesor()
    {
        if (isset($_POST["nombre"])) {
            $tabla = "profesores";

            $datos = array(
                "dni" => $_POST["dni"],
                "nombre" => $_POST["nombre"],
                "apellido" => $_POST["apellido"],
                "telefono" => $_POST["telefono"],
                "email" => $_POST["email"],
                "especialidad" => $_POST["id_especialidad"],
                "fecha_contratacion" => $_POST["fecha_contratacion"],
                "estado" => $_POST["estado"]
            );

        
            $url = ControladorPlantilla::url() . "profesores";
            $respuesta = ModeloProfesores::mdlAgregarProfesor($tabla, $datos);


            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El profesor se agregó correctamente", "' . $url . '");
                </script>';
            }
            if ($respuesta == "error") {
                echo '<script>
                fncSweetAlert("error", "El profesor ya existe", "' . $url . '");
                </script>';
            }
        }
    }

    static public function ctrContarProfesores() {
        $respuesta = ModeloProfesores::mdlContarProfesores();
        return $respuesta;
    }

    public function ctrEditarProfesor()
    {
        if (isset($_POST["id_profesor"])) {
            $tabla = "profesores";

            $datos = array(
                "dni" => $_POST["dni"],
                "nombre" => $_POST["nombre"],
                "apellido" => $_POST["apellido"],
                "telefono" => $_POST["telefono"],
                "email" => $_POST["email"],
                "especialidad" => $_POST["id_especialidad"],
                "fecha_contratacion" => $_POST["fecha_contratacion"],
                "estado" => $_POST["estado"],
                "id_profesor" => $_POST["id_profesor"]
            );

            $url = ControladorPlantilla::url() . "profesores";
            $respuesta = ModeloProfesores::mdlEditarProfesor($tabla, $datos);


            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El profesor se actualizó correctamente", "' . $url . '");
                </script>';
            }
        }
    }

    static public function ctrEliminarProfesor()
    {
        if (isset($_GET["id_profesor_eliminar"])) {
            $tabla = "profesores";
            $dato = $_GET["id_profesor_eliminar"];
            $url = ControladorPlantilla::url() . "profesores";
            $respuesta = ModeloProfesores::mdlEliminarProfesor($tabla, $dato);

            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El profesor se eliminó correctamente", "' . $url . '");
                </script>';
            }
        }
    }
}



