<?php

$pagos = ControladorPagos::ctrMostrarPagos(null, null);

?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="agregar_pagos" class="btn btn-dark"><i class="fas fa-plus"></i> Agregar Pago</a>

            <?php if (is_array($pagos) && count($pagos) > 0) { ?>

                <div class="card mt-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Pagos</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Nombre del Cliente</th>
                                        <th scope="col">Monto</th>
                                        <th scope="col">Fecha de Pago</th>
                                        <th scope="col">Método de Pago</th>
                                        <th scope="col">Estado de Pago</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <input type="hidden" value="<?php echo $url; ?>" id="url">

                                    <?php foreach ($pagos as $key => $value) { ?>

                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td><?php echo $value["cliente_nombre"] . " " . $value["cliente_apellido"]; ?></td>
                                            <td><?php echo "$" . number_format($value["monto_pagado"], 2); ?></td>
                                            <td><?php echo $value["fecha_pago"]; ?></td>
                                           
                                          
                                            <td>
                                                <?php
                                                    if ($value["metodo_pago"] == 1) {
                                                        echo "Efectivo";
                                                    } elseif ($value["metodo_pago"] == 0) {
                                                        echo "Tarjeta de Crédito";
                                                    } else {
                                                        echo "Transferencia Bancaria";
                                                    }
                                                ?>
                                            </td>




                                            <td><?php echo $value["estado_pago"] ==  1 ? "Completado" : "Pendiente"; ?></td>
                                           
                                            <td>
                                                <a href="editar_pagos/<?php echo $value["id_pago"]; ?>" class="btn btn-info"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-danger btnEliminarPago" id_pago="<?php echo $value["id_pago"]; ?>"><i class="fas fa-trash"></i></button>                                                
                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <h2 class="mt-4">No hay pagos registrados</h2>
            <?php } ?>

        </div>
    </div>
</div>

<?php

$eliminar = new ControladorPagos();
$eliminar->ctrEliminarPago();

?>
