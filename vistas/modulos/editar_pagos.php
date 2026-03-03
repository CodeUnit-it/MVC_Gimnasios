<?php

$valor = $pagina[1];
$clientes = ControladorClientes::ctrMostrarClientes(null, null);  
$pago = ControladorPagos::ctrMostrarPagos("id_pago", $valor);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>pagos" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a pagos</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Editar Pago</h1>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="id_pago" value="<?php echo isset($pago[0]['id_pago']) ? $pago[0]['id_pago'] : ''; ?>">

                        <div class="mb-3">
                            <label for="monto_pagado" class="form-label">Monto</label>
                            <input type="number" name="monto_pagado" class="form-control" value="<?php echo isset($pago[0]['monto_pagado']) ? $pago[0]['monto_pagado'] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_pago" class="form-label">Fecha de Pago</label>
                            <input type="date" name="fecha_pago" class="form-control" value="<?php echo isset($pago[0]['fecha_pago']) ? $pago[0]['fecha_pago'] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago</label>
                            <select name="metodo_pago" class="form-control" required>
                                <option value="1" <?php echo (isset($pago[0]['metodo_pago']) && $pago[0]['metodo_pago'] == 1) ? 'selected' : ''; ?>>Efectivo</option>
                                <option value="0" <?php echo (isset($pago[0]['metodo_pago']) && $pago[0]['metodo_pago'] == 0) ? 'selected' : ''; ?>>Tarjeta credito</option>
                                <option value="2" <?php echo (isset($pago[0]['metodo_pago']) && $pago[0]['metodo_pago'] == 2) ? 'selected' : ''; ?>>Transferencia bancaria</option>
                            </select>
                        </div>
    
                        <div class="mb-3">
                            <label for="estado_pago" class="form-label">Estado del Pago</label>
                            <select name="estado_pago" class="form-control" required>
                                <option value="1" <?php echo (isset($pago[0]['estado_pago']) && $pago[0]['estado_pago'] == 1) ? 'selected' : ''; ?>>Completado</option>
                                <option value="0" <?php echo (isset($pago[0]['estado_pago']) && $pago[0]['estado_pago'] == 0) ? 'selected' : ''; ?>>Pendiente</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="cliente_id" class="form-label">Cliente</label>
                            <select name="cliente_id" class="form-control" required>
                                <option value="">Seleccione un Cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?php echo $cliente['id_cliente']; ?>" <?php echo (isset($pago[0]['cliente_id']) && $pago[0]['cliente_id'] == $cliente['id_cliente']) ? 'selected' : ''; ?>>
                                        <?php echo $cliente['nombre'] . ' ' . $cliente['apellido']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php
                        $editar = new ControladorPagos();
                        $editar->ctrEditarPago();
                        ?>

                        <button class="btn btn-dark" type="submit">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
