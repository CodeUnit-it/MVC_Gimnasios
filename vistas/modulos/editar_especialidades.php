<?php
$valor = $pagina[1]; 
$especialidad = ControladorEspecialidades::ctrMostrarEspecialidades("id_especialidad", $valor);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>especialidades" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a especialidades</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Editar Especialidad</h1>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>                                                
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre de la especialidad" value="<?php echo isset ($especialidad[0]["nombre"]) ? $especialidad[0]["nombre"] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Descripción de la especialidad" value="<?php echo isset ($especialidad[0]["descripcion"]) ? $especialidad[0]["descripcion"] : ''; ?>" required>
                        </div>

                        <input type="hidden" name="id_especialidad" value="<?php echo isset ($especialidad[0]["id_especialidad"]) ? $especialidad[0]["id_especialidad"] : ' '?>">


                        <?php
                        $editar = new ControladorEspecialidades();
                        $editar->ctrEditarEspecialidad();
                        ?>

                        <button class="btn btn-dark" type="submit">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
