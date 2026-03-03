<?php

class ControladorPlanes {


    static public function ctrMostrarPlanes($item, $valor)
    {

        $tabla = "planes_entrenamiento";

        $respuesta = ModeloPlanes::mdlMostrarPlanesConProfesores($tabla, $item, $valor);

        return $respuesta;
    }


    static public function ctrCrearPlan(){

        if(isset($_POST["codigo_plan"])){

            $tabla = "planes_entrenamiento";

            $datos = array(
                "codigo_plan" => $_POST["codigo_plan"],
                "nombre_plan" => $_POST["nombre_plan"],
                "descripcion" => $_POST["descripcion"],
                "duracion_semanas" => $_POST["duracion_semanas"],
                "sesiones_por_semana" => $_POST["sesiones_por_semana"],
                "profesor_id" => $_POST["profesor_id"]
            );

            $url = ControladorPlantilla::url() . "planes";
            $respuesta = ModeloPlanes::mdlIngresarPlan($tabla, $datos);

             
            if ($respuesta == "ok") {
                echo '<script>
                fncSweetAlert("success", "El plan ha sido guardado correctamente", "' . $url . '");
                </script>';
            }
            if ($respuesta == "error") {
                echo '<script>
                fncSweetAlert("error", "Error al guardar el plan", "' . $url . '");
                </script>';
            }

        }
    }


    public function ctrEditarPlan()
    {
        if (isset($_POST["id_plan"])) {
        
            $tabla = "planes_entrenamiento";
            
            $datos = array(
                "id_plan" => $_POST["id_plan"],
                "codigo_plan" => $_POST["codigo_plan"],
                "nombre_plan" => $_POST["nombre_plan"],
                "descripcion" => $_POST["descripcion"],
                "duracion_semanas" => $_POST["duracion_semanas"],
                "sesiones_por_semana" => $_POST["sesiones_por_semana"],
                "profesor_id" => $_POST["profesor_id"]
            );
                        
            $url = ControladorPlantilla::url() . "planes";
            $respuesta = ModeloPlanes::mdlEditarPlan($tabla, $datos);
            

            if ($respuesta == "ok"){

                echo '<script>
                fncSweetAlert("success", "El plan se actualizó correctamente", "' . $url . '");
                </script>';

            } else {

                echo '<script>
                fncSweetAlert("error", "No se puede editar el plan", "' . $url . '");
                </script>';

            }

        }
    }

    
    static public function ctrContarPlanes() {
        $respuesta = ModeloPlanes::mdlContarPlanes();
        return $respuesta;
    }


    static public function ctrEliminarPlan()
    {

        if(isset($_GET["id_plan_eliminar"])) {
            $tabla = "planes_entrenamiento";
            $dato = $_GET["id_plan_eliminar"];

            $url = ControladorPlantilla::url() . "planes";
            $respuesta = ModeloPlanes::mdlEliminarPlan($tabla, $dato);

            if($respuesta == "ok"){
                echo '<script>
                fncSweetAlert("success", "El plan se eliminó correctamente", "' . $url . '");
                </script>';
            }else {
                echo '<script>
                    fncSweetAlert("error", "Hubo un error al eliminar el plan", "' . $url . '");
                </script>';
            }

        }
    }
}

?>
