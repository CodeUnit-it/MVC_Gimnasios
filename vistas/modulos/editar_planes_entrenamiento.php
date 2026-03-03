<?php
$valor = $pagina[1];
$profesores = ControladorProfesores::ctrMostrarProfesores(null,null);
$plan = ControladorPlanes::ctrMostrarPlanes("id_plan", $valor);
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>planes" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a planes</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Editar Plan de Entrenamiento</h1>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="id_plan" value="<?php echo isset($plan[0]['id_plan']) ? $plan[0]['id_plan'] : ''; ?>">
                       
                        <div class="mb-3">
                            <label for="codigo_plan" class="form-label">Código del Plan</label>
                            <input type="text" name="codigo_plan" class="form-control" placeholder="Código del Plan" value="<?php echo isset($plan[0]["codigo_plan"]) ? $plan[0]["codigo_plan"] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="nombre_plan" class="form-label">Nombre del Plan</label>
                            <input type="text" name="nombre_plan" class="form-control" placeholder="Nombre del Plan" value="<?php echo isset($plan[0]["nombre_plan"]) ? $plan[0]["nombre_plan"] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" placeholder="Descripción" required><?php echo isset($plan[0]["descripcion"]) ? $plan[0]["descripcion"] : ''; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="duracion_semanas" class="form-label">Duración en Semanas</label>
                            <input type="number" name="duracion_semanas" class="form-control" value="<?php echo isset($plan[0]['duracion_semanas']) ? $plan[0]['duracion_semanas'] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="sesiones_por_semana" class="form-label">Sesiones por Semana</label>
                            <input type="number" name="sesiones_por_semana" class="form-control" value="<?php echo isset($plan[0]['sesiones_por_semana']) ? $plan[0]['sesiones_por_semana'] : ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="profesor_id" class="form-label">Profesor</label>
                            <select name="profesor_id" class="form-control" required>
                                <option value="">Seleccione un Profesor</option>
                                <?php foreach ($profesores as $profesor): ?>
                                    <option value="<?php echo $profesor['id_profesor']; ?>" <?php echo (isset($plan[0]['profesor_id']) && $plan[0]['profesor_id'] == $profesor['id_profesor']) ? 'selected' : ''; ?>>
                                        <?php echo $profesor['nombre'] . ' ' . $profesor['apellido']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php
                        
                        $editar = new ControladorPlanes();
                        $editar ->ctrEditarPlan()
                        ?>
                        <button class="btn btn-dark" type="submit">Enviar</button>
                    </form>

                    
                </div>
            </div>
        </div>
    </div>
</div>
