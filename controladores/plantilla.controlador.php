<?php

class ControladorPlantilla{

    public function mostrarPlantilla(){

        include 'vistas/plantilla.php';
    }  
    
    static public function url(){

        return "http://localhost/proyecto_final_noche/";
    }
}
