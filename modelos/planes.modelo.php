<?php

require_once "conexion.php";

class ModeloPlanes {

    static public function mdlMostrarPlanesConProfesores($tabla, $item, $valor)
    {
        if ($item != null) {
            try {
                $stmt = Conexion::conectar()->prepare(
                    "SELECT pe.id_plan, pe.codigo_plan, pe.nombre_plan, pe.descripcion, pe.duracion_semanas, 
                    pe.sesiones_por_semana, p.nombre AS profesor_nombre, p.apellido AS profesor_apellido
                    FROM $tabla AS pe 
                    INNER JOIN profesores AS p ON pe.profesor_id = p.id_profesor
                    WHERE $item = :$item"
                );
                $stmt->bindParam(":" . $item, $valor, PDO::PARAM_INT);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    return [];
                }
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        } else {
            try {
                $stmt = Conexion::conectar()->prepare(
                    "SELECT pe.id_plan, pe.codigo_plan, pe.nombre_plan, pe.descripcion, pe.duracion_semanas, 
                    pe.sesiones_por_semana, p.nombre AS profesor_nombre, p.apellido AS profesor_apellido
                    FROM $tabla AS pe 
                    INNER JOIN profesores AS p ON pe.profesor_id = p.id_profesor"
                );
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        }
    }

    static public function mdlIngresarPlan($tabla, $datos){

        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(codigo_plan, nombre_plan, descripcion, duracion_semanas, sesiones_por_semana, profesor_id) VALUES (:codigo_plan, :nombre_plan, :descripcion, :duracion_semanas, :sesiones_por_semana, :profesor_id)");

        $stmt->bindParam(":codigo_plan", $datos["codigo_plan"], PDO::PARAM_STR);
        $stmt->bindParam(":nombre_plan", $datos["nombre_plan"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":duracion_semanas", $datos["duracion_semanas"], PDO::PARAM_INT);
        $stmt->bindParam(":sesiones_por_semana", $datos["sesiones_por_semana"], PDO::PARAM_INT);
        $stmt->bindParam(":profesor_id", $datos["profesor_id"], PDO::PARAM_INT);

        if($stmt->execute()){
            return "ok";
        }else{
            return "error";
        }

        $stmt = null;

    }

    public static function mdlContarPlanes() {
        $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM planes_entrenamiento");
        $stmt->execute();
        return $stmt->fetchColumn(); 
    }

    public static function mdlEditarPlan($tabla, $datos) {
        try {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE $tabla SET codigo_plan = :codigo_plan, nombre_plan = :nombre_plan, descripcion = :descripcion, duracion_semanas = :duracion_semanas, sesiones_por_semana = :sesiones_por_semana, profesor_id = :profesor_id WHERE id_plan = :id_plan"
            );
    
            $stmt->bindParam(":codigo_plan", $datos["codigo_plan"], PDO::PARAM_STR);
            $stmt->bindParam(":nombre_plan", $datos["nombre_plan"], PDO::PARAM_STR);
            $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
            $stmt->bindParam(":duracion_semanas", $datos["duracion_semanas"], PDO::PARAM_INT);
            $stmt->bindParam(":sesiones_por_semana", $datos["sesiones_por_semana"], PDO::PARAM_INT);
            $stmt->bindParam(":profesor_id", $datos["profesor_id"], PDO::PARAM_INT);
            $stmt->bindParam(":id_plan", $datos["id_plan"], PDO::PARAM_INT);
    
            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
    static public function mdlEliminarPlan($tabla, $dato)
    {
        try{
            $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET profesor_id = NULL WHERE id_plan = :id_plan");
            $stmt->bindParam(":id_plan", $dato, PDO::PARAM_INT);
            $stmt->execute();

            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id_plan = :id_plan");
            $stmt->bindParam(":id_plan", $dato, PDO::PARAM_INT);
            if($stmt ->execute()){
                return "ok";
            }else{
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }

    }
}

?>


