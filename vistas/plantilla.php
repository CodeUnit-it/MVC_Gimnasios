<?php
session_start();
$url = ControladorPlantilla::url();

?>
<!DOCTYPE html>
<html lang="es">
    <head>
        

        <meta charset="utf-8" />
        <title>Administrador</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc."/>
        <meta name="author" content="Zoyothemes"/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <link rel="shortcut icon" href="vistas/assets/images/favicon.ico">

        <link href="<?php echo $url; ?>vistas/assets/css/app.css" rel="stylesheet" type="text/css" id="app-style" />

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

        <script src="<?php echo $url; ?>vistas/assets/libs/jquery/jquery.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/simplebar/simplebar.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/node-waves/waves.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/jquery.counterup/jquery.counterup.min.js"></script>
        <script src="<?php echo $url; ?>vistas/assets/libs/feather-icons/feather.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="<?php echo $url; ?>vistas/assets/js/app.js"></script>
          
        <script src="<?php echo $url; ?>vistas/assets/js/scripts.js"></script>

    </head>

    <?php if(isset($_SESSION["sesion"])){ ?>

    <body data-menu-color="dark" data-sidebar="default">

        <div id="app-layout">

            <?php include 'vistas/modulos/header.php' ?>

            <?php include 'vistas/modulos/menu.php' ?>

            <div class="content-page">
                <div class="content">                    

                  <?php

                    if (isset($_GET["pagina"])) {

                        $pagina = explode("/", $_GET["pagina"]);


                        if ($pagina[0] == "usuarios_sistema" ||                    
                            $pagina[0] == "clientes" ||                    
                            $pagina[0] == "profesores" ||
                            $pagina[0] == "salir" ||
                            $pagina[0] == "agregar_cliente" ||
                            $pagina[0] == "editar_cliente"  ||
                            $pagina[0] == "profesores" ||
                            $pagina[0] == "especialidades" ||
                            $pagina[0] == "planes" ||
                            $pagina[0] == "pagos" ||
                            $pagina[0] == "agregar_profesores" ||  
                            $pagina[0] == "editar_profesores" ||  
                            $pagina[0] == "agregar_especialidades" ||  
                            $pagina[0] == "editar_especialidades"  ||  
                            $pagina[0] == "agregar_planes_entrenamiento" ||  
                            $pagina[0] == "editar_planes_entrenamiento"  ||
                            $pagina[0] == "agregar_pagos" ||  
                            $pagina[0] == "editar_pagos"
                        ) {
                        include "vistas/modulos/" . $pagina[0] . ".php";
                        }
                    }
                  
                  ?>

                </div> 

                <?php include 'vistas/modulos/footer.php' ?>

            </div>

        </div>
        
    </body>

    <?php } else {

        include 'vistas/modulos/login.php';

     } ?>
</html>