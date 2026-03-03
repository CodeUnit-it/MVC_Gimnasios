<?php

require_once "conexion.php";

class ModeloPagos {

    static public function mdlMostrarPagos($tabla, $item, $valor)
    {
        if ($item != null) {
            try {
                $stmt = Conexion::conectar()->prepare(
                    "SELECT p.id_pago, p.monto_pagado, p.fecha_pago, p.metodo_pago, p.estado_pago, 
                            c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
                    FROM $tabla AS p
                    INNER JOIN clientes AS c ON p.cliente_id = c.id_cliente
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
                    "SELECT p.id_pago, p.monto_pagado, p.fecha_pago, p.metodo_pago, p.estado_pago, 
                            c.nombre AS cliente_nombre, c.apellido AS cliente_apellido
                    FROM $tabla AS p
                    INNER JOIN clientes AS c ON p.cliente_id = c.id_cliente"
                );
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                return "Error: " . $e->getMessage();
            }
        }
    }

    static public function mdlIngresarPago($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(monto_pagado, fecha_pago, metodo_pago, estado_pago, cliente_id) 
                                              VALUES (:monto_pagado, :fecha_pago, :metodo_pago, :estado_pago, :cliente_id)");

        $stmt->bindParam(":monto_pagado", $datos["monto_pagado"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha_pago", $datos["fecha_pago"], PDO::PARAM_STR);
        $stmt->bindParam(":metodo_pago", $datos["metodo_pago"], PDO::PARAM_INT);
        $stmt->bindParam(":estado_pago", $datos["estado_pago"], PDO::PARAM_INT);
        $stmt->bindParam(":cliente_id", $datos["cliente_id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }

        $stmt = null;
    }
    public static function mdlContarPagos() {
        $stmt = Conexion::conectar()->prepare("SELECT COUNT(*) FROM pagos");
        $stmt->execute();
        return $stmt->fetchColumn(); 
    }
    
    public static function mdlEditarPago($tabla, $datos) {
        try {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE $tabla SET monto_pagado = :monto_pagado, fecha_pago = :fecha_pago, metodo_pago = :metodo_pago, 
                estado_pago = :estado_pago, cliente_id = :cliente_id WHERE id_pago = :id_pago"
            );

            $stmt->bindParam(":monto_pagado", $datos["monto_pagado"], PDO::PARAM_STR);
            $stmt->bindParam(":fecha_pago", $datos["fecha_pago"], PDO::PARAM_STR);
            $stmt->bindParam(":metodo_pago", $datos["metodo_pago"], PDO::PARAM_INT);
            $stmt->bindParam(":estado_pago", $datos["estado_pago"], PDO::PARAM_INT);
            $stmt->bindParam(":cliente_id", $datos["cliente_id"], PDO::PARAM_INT);
            $stmt->bindParam(":id_pago", $datos["id_pago"], PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    static public function mdlEliminarPago($tabla, $dato)
    {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id_pago = :id_pago");
            $stmt->bindParam(":id_pago", $dato, PDO::PARAM_INT);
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
