<?php
$especialidades = ControladorEspecialidades::ctrMostrarEspecialidades(null, null);
?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="agregar_especialidades" class="btn btn-dark"><i class="fas fa-plus"></i> Agregar especialidad</a>
            <?php if (is_array($especialidades) && count($especialidades) > 0) { ?>

                <div class="card mt-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Especialidades</h5>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Descripción</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <input type="hidden" value="<?php echo $url; ?>" id="url">

                                    <?php foreach ($especialidades as $key => $value) { ?>

                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td><?php echo $value["nombre"]; ?></td>
                                            <td><?php echo $value["descripcion"]; ?></td>
                                            <td>
                                                <a href="editar_especialidades/<?php echo $value["id_especialidad"]; ?>" class="btn btn-info"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-danger btnEliminarEspecialidad" id_especialidad="<?php echo $value["id_especialidad"]; ?>"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <h2 class="mt-4">No hay especialidades disponibles</h2>
            <?php } ?>

        </div>
    </div>
</div>

<?php

$eliminar = new ControladorEspecialidades();
$eliminar->ctrEliminarEspecialidad();

?>
