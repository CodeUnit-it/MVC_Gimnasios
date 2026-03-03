<?php

$profesores = ControladorProfesores::ctrMostrarProfesores(null, null);

?>
<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="agregar_profesores" class="btn btn-dark"><i class="fas fa-plus"></i> Agregar profesor</a>



            <?php if (is_array($profesores) && count($profesores) > 0) { ?>

                <div class="card mt-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Profesores</h5>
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
                                        <th scope="col">Teléfono</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Especialidad</th>
                                        <th scope="col">fecha_contratacion</th>
                                        <th scope="col">Estado</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <input type="hidden" value="<?php echo $url; ?>" id="url">

                                    <?php foreach ($profesores as $key => $value) { ?>

                                        <tr>
                                            <td><?php echo $key + 1; ?></td>
                                            <td><?php echo $value["dni"]; ?></td>
                                            <td><?php echo $value["nombre"]; ?></td>
                                            <td><?php echo $value["apellido"]; ?></td>
                                            <td><?php echo $value["telefono"]; ?></td>
                                            <td><?php echo $value["email"]; ?></td>
                                            <td><?php echo $value["especialidades"]; ?></td>
                                            <td><?php echo $value["fecha_contratacion"]; ?></td>
                                            <td><?php echo $value["estado"] ==  1 ? "Activo" : "Inactivo"; ?></td>
                                            <td>
                                                <a href="editar_profesores/<?php echo $value["id_profesor"]; ?>" class="btn btn-info"><i class="fas fa-edit"></i></a> 
                                                <button class="btn btn-danger btnEliminarProfesor" id_profesor="<?php echo $value["id_profesor"]; ?>"><i class="fas fa-trash"></i>                                     </button>


                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } else { ?>
                <h2 class="mt-4">No hay profesores disponibles</h2>
            <?php } ?>

        </div>
    </div>
</div>

<?php

$eliminar = new ControladorProfesores();
$eliminar->ctrEliminarProfesor();

?>
