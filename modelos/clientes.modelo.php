<?php

require_once 'conexion.php';

class ModeloClientes
{
    static public function mdlMostrarClientes($tabla, $item, $valor)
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
                $stmt = Conexion::conectar()->prepare("SELECT C.id_cliente, C.dni, C.nombre, C.apellido, C.fecha_nacimiento, C.direccion, C.telefono, C.email, C.fecha_inscripcion, P.nombre_plan, C.estado_membresia FROM clientes AS C JOIN planes_entrenamiento P ON C.plan_entrenamiento_id = P.id_plan");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        }
    }

    public static function mdlContarClientes() {
        $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM clientes");
        $stmt->execute();
        return $stmt->fetchColumn(); 
    }

    static public function mdlAgregarCliente($tabla, $datos)
    {
        try {

            $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(dni, nombre, apellido, fecha_nacimiento, direccion, telefono, email, fecha_inscripcion, plan_entrenamiento_id, estado_membresia)
            VALUES (:dni, :nombre, :apellido, :fecha_nacimiento, :direccion, :telefono, :email, :fecha_inscripcion, :plan_entrenamiento_id, :estado_membresia)");

            $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_nacimiento", $datos["fecha_nacimiento"], PDO::PARAM_STR);
            $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
            $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
            $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_inscripcion", $datos["fecha_inscripcion"], PDO::PARAM_STR);
            $stmt->bindParam(":plan_entrenamiento_id", $datos["plan_entrenamiento_id"], PDO::PARAM_STR);
            $stmt->bindParam(":estado_membresia", $datos["estado_membresia"], PDO::PARAM_STR);


            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
            
    }

    static public function mdlEditarCliente($tabla, $datos)
    {
        try {
            $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET dni = :dni, nombre = :nombre, apellido = :apellido, telefono = :telefono, email = :email, fecha_nacimiento = :fecha_nacimiento, direccion = :direccion, fecha_inscripcion = :fecha_inscripcion, plan_entrenamiento_id = :plan_entrenamiento_id, estado_membresia = :estado_membresia WHERE id_cliente = :id_cliente");
            $stmt->bindParam(":dni", $datos["dni"], PDO::PARAM_STR);
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
            $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
            $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_nacimiento", $datos["fecha_nacimiento"], PDO::PARAM_STR);
            $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_inscripcion", $datos["fecha_inscripcion"], PDO::PARAM_STR);
            $stmt->bindParam(":plan_entrenamiento_id", $datos["plan_entrenamiento_id"], PDO::PARAM_STR);
            $stmt->bindParam(":estado_membresia", $datos["estado_membresia"], PDO::PARAM_STR);
            $stmt->bindParam(":id_cliente", $datos["id_cliente"], PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return print_r(Conexion::conectar()->errorInfo());
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    static public function mdlEliminarCliente($tabla, $dato)
    {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id_cliente = :id_cliente");
            $stmt->bindParam(":id_cliente", $dato, PDO::PARAM_INT);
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
