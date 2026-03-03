<?php

class ControladorUsuarios
{

    static public function ctrIngresoUsuario()
    {
        if (isset($_POST["email"])) {

            if (preg_match('/^[^0-9][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/', $_POST["email"])) {
                
                $correoCorrecto = "hola@gmail.com";
                $claveCorrecta = "clave1";

                if ($_POST["email"] === $correoCorrecto && $_POST["password"] === $claveCorrecta) {
                    echo '<script>
                        fncSweetAlert("loading", "Ingresando..", "")
                    </script>';

                    $_SESSION["sesion"] = "ok";
                    $_SESSION["id_usuario"] = 1; 
                    $_SESSION["nombre"] = "Usuario de prueba"; 

                    echo '<script>
                    window.location = "clientes";
                    </script>';

                } else {
                    echo "<div class='alert alert-danger mt-3' role='alert'>
                        Usuario o contraseña incorrectos
                    </div>";
                }
            } else {
                echo '<script>
                    fncSweetAlert("error", "Error al intentar acceder, pruebe nuevamente", "' . ControladorPlantilla::url() . '")
                </script>';
            }
        }
    }
}
