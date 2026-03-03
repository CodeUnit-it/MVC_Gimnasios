<?php
$profesores = ControladorProfesores::ctrMostrarProfesores(null, null); 
?>

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>planes" class="btn btn-dark">
                <i class="fa-solid fa-arrow-left"></i> Volver a Planes de Entrenamiento
            </a>

            <div class="card mt-2">
                <div class="card-header">
                    <h5 class="card-title mb-0">Agregar Plan de Entrenamiento</h5>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="codigo_plan" class="form-label">Código del Plan</label>
                            <input type="text" name="codigo_plan" class="form-control" placeholder="Código del Plan" required>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_plan" class="form-label">Nombre del Plan</label>
                            <input type="text" name="nombre_plan" class="form-control" placeholder="Nombre del Plan" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción del Plan</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Descripción del Plan"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="duracion_semanas" class="form-label">Duración en Semanas</label>
                            <input type="number" name="duracion_semanas" class="form-control" placeholder="Duración en Semanas" required>
                        </div>

                        <div class="mb-3">
                            <label for="sesiones_por_semana" class="form-label">Sesiones por Semana</label>
                            <input type="number" name="sesiones_por_semana" class="form-control" placeholder="Sesiones por Semana" required>
                        </div>

                        <div class="mb-3">
                            <label for="profesor_id" class="form-label">Profesor a Cargo</label>
                            <select name="profesor_id" class="form-control" required>
                                <option value="">Seleccione Profesor</option>
                                <?php foreach ($profesores as $profesor) { ?>
                                    <option value="<?php echo $profesor["id_profesor"]; ?>"><?php echo $profesor["nombre"] . ' ' . $profesor["apellido"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-dark">Guardar Plan</button>
                        <?php
                        $Plan = new ControladorPlanes();
                        $Plan->ctrCrearPlan();

                        ?>
                    </form> 
                </div>
            </div>
        </div>
    </div>

</div>
