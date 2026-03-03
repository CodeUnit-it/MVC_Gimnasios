<?php
$clientes = ControladorClientes::ctrMostrarClientes(null, null); 
?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>pagos" class="btn btn-dark">
                <i class="fa-solid fa-arrow-left"></i> Volver a Pagos
            </a>

            <div class="card mt-2">
                <div class="card-header">
                    <h5 class="card-title mb-0">Agregar Pago</h5>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="monto_pagado" class="form-label">Monto</label>
                            <input type="number" name="monto_pagado" class="form-control" placeholder="Monto del Pago" required>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_pago" class="form-label">Fecha del Pago</label>
                            <input type="date" name="fecha_pago" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago</label>
                            <select name="metodo_pago" class="form-control" required>
                            <option value="">Seleccione Opción</option>
                            <option value="1">Efectivo</option>
                            <option value="2">Tarjeta de Crédito</option>
                            <option value="3">Transferencia Bancaria</option>
                        </select>

                        </div>

                        <div class="mb-3">
                            <label for="estado_pago" class="form-label">Estado del Pago</label>
                            <select name="estado_pago" class="form-control" required>
                                <option value="">Seleccione Estado</option>
                                <option value="Completado">Completado</option>
                                <option value="Pendiente">Pendiente</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="cliente_id" class="form-label">Cliente</label>
                            <select name="cliente_id" class="form-control" required>
                                <option value="">Seleccione Cliente</option>
                                <?php foreach ($clientes as $cliente) { ?>
                                    <option value="<?php echo $cliente["id_cliente"]; ?>"><?php echo $cliente["nombre"] . ' ' . $cliente["apellido"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-dark">Guardar Pago</button>
                        <?php
                        $Pago = new ControladorPagos();
                        $Pago->ctrCrearPago();
                        ?>
                    </form> 
                </div>
            </div>
        </div>
    </div>

</div> 
