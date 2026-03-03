<?php

$planes = ControladorPlanes::ctrMostrarPlanes(null, null);

?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="agregar_planes_entrenamiento" class="btn btn-dark"><i class="fas fa-plus"></i> Agregar Plan de Entrenamiento</a>

            <?php if (is_array($planes) && count($planes) > 0) { ?>

                <div class="card mt-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Planes de Entrenamiento</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Código del Plan</th>
                                        <th scope="col">Nombre del Plan</th>
                                        <th scope="col">Descripcion</th>
                                        <th scope="col">Duración (Semanas)</th>
                                        <th scope="col">Sesiones por Semana</th>
                                        <th scope="col">Profesor a Cargo</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <input type="hidden" value="<?php echo $url; ?>" id="url">

                                    <?php foreach ($planes as $key => $value) { ?>

                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td><?php echo $value["codigo_plan"]; ?></td>
                                            <td><?php echo $value["nombre_plan"]; ?></td>
                                            <td><?php echo $value["descripcion"]; ?></td>
                                            <td><?php echo $value["duracion_semanas"]; ?></td>
                                            <td><?php echo $value["sesiones_por_semana"]; ?></td>
                                            <td><?php echo $value["profesor_nombre"] . " " . $value["profesor_apellido"]; ?></td>
                                            
                                            <td>
                                                <a href="editar_planes_entrenamiento/<?php echo $value["id_plan"]; ?>" class="btn btn-info"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-danger btnEliminar_Plan" id_plan="<?php echo $value["id_plan"]; ?>"><i class="fas fa-trash"></i></button>                                            
                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <h2 class="mt-4">No hay planes de entrenamiento disponibles</h2>
            <?php } ?>

        </div>
    </div>
</div>

<?php

$eliminar = new ControladorPlanes();
$eliminar->ctrEliminarPlan();

?>
