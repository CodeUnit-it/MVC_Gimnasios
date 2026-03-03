<?php

$clientes = ControladorClientes::ctrMostrarClientes(null, null);

?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="agregar_cliente" class="btn btn-dark"><i class="fas fa-plus"></i> Agregar cliente</a>

            <?php if (is_array($clientes) && count($clientes) > 0) { ?>

                <div class="card mt-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Clientes</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">DNI</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Apellido</th>
                                        <th scope="col">Fecha de Nacimiento</th>
                                        <th scope="col">Dirección</th>
                                        <th scope="col">Telefono</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Fecha de Inscripción</th>
                                        <th scope="col">Plan de Entrenamiento</th>
                                        <th scope="col">Estado</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <input type="hidden" value="<?php echo $url; ?>" id="url">

                                    <?php foreach ($clientes as $key => $value) { ?>

                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td><?php echo $value["dni"]; ?></td>
                                            <td><?php echo $value["nombre"]; ?></td>
                                            <td><?php echo $value["apellido"]; ?></td>
                                            <td><?php echo $value["fecha_nacimiento"]; ?></td>
                                            <td><?php echo $value["direccion"]; ?></td>
                                            <td><?php echo $value["telefono"]; ?></td>
                                            <td><?php echo $value["email"]; ?></td>
                                            <td><?php echo $value["fecha_inscripcion"]; ?></td>
                                            <td><?php echo $value["nombre_plan"]; ?></td>
                                            <td><?php echo $value["estado_membresia"] ==  1 ? "Activo" : "Inactivo"; ?></td>
                                            <td class="d-flex justify-content-start gap-1">
    <a href="editar_cliente/<?php echo $value["id_cliente"]; ?>" class="btn btn-info">
        <i class="fas fa-edit"></i>
    </a> 
    <button class="btn btn-danger btnEliminarCliente" id_cliente="<?php echo $value["id_cliente"]; ?>">
        <i class="fas fa-trash"></i>
    </button>
</td>

                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <h2 class="mt-4">No hay clientes disponibles</h2>
            <?php } ?>

        </div>
    </div>
</div>

<?php

$eliminar = new ControladorClientes();
$eliminar->ctrEliminarCliente();

?>
