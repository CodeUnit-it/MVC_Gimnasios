<?php

require_once 'conexion.php';

class ModeloProfesores
{

    static public function mdlMostrarProfesores($tabla, $item, $valor)
    {
        if ($item != null) {
            try {
                $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");
                $stmt->bindParam(":" . $item, $valor, PDO::PARAM_INT);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    return $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    return [];
                }

                
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        } else {
            try {
                $stmt = Conexion::conectar()->prepare("SELECT p.id_profesor, p.dni, p.nombre, p.apellido, p.telefono, p.email, p.fecha_contratacion, e.nombre AS especialidades, p.estado FROM profesores AS p INNER JOIN especialidades AS e ON p.especialidad = e.id_especialidad");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        }
    }

    static public function mdlAgregarProfesor($tabla, $datos)
    {
        try {
            $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(dni, nombre, apellido, telefono, email, especialidad, fecha_contratacion, estado) VALUES (:dni, :nombre, :apellido, :telefono, :email, :especialidad, :fecha_contratacion, :estado)");
            $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
            $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
            $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
            $stmt->bindParam(":especialidad", $datos["especialidad"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_contratacion", $datos["fecha_contratacion"], PDO::PARAM_STR);
            $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    static public function mdlEditarProfesor($tabla, $datos)                                                                 
    {
        try {
            $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET dni = :dni, nombre = :nombre, apellido = :apellido, telefono = :telefono, email = :email, especialidad = :especialidad, fecha_contratacion = :fecha_contratacion, estado = :estado WHERE id_profesor = :id_profesor");
            $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
            $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
            $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
            $stmt->bindParam(":especialidad", $datos["especialidad"], PDO::PARAM_INT);
            $stmt->bindParam(":fecha_contratacion", $datos["fecha_contratacion"], PDO::PARAM_STR);         
            $stmt->bindParam(":estado", $datos["estado"], PDO::PARAM_STR);
            $stmt->bindParam(":id_profesor", $datos["id_profesor"], PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return print_r(Conexion::conectar()->errorInfo());
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public static function mdlContarProfesores() {
        $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM profesores");
        $stmt->execute();
        return $stmt->fetchColumn(); 
    }

    static public function mdlEliminarProfesor($tabla, $dato)
    {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id_profesor = :id_profesor");
            $stmt->bindParam(":id_profesor", $dato, PDO::PARAM_INT);
            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
?>
