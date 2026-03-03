<?php

$valor = $pagina[1];
$especialidades = ControladorEspecialidades::ctrMostrarEspecialidades(null, null);
$profesores = ControladorProfesores::ctrMostrarProfesores("id_profesor", $valor);

?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>profesores" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a profesores</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Editar Profesor</h1>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>                                
                            <input type="text" name="dni" class="form-control" placeholder="DNI" value="<?php echo isset($profesores[0]["dni"]) ? $profesores[0]["dni"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?php echo isset($profesores[0]["nombre"]) ? $profesores[0]["nombre"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?php echo isset($profesores[0]["apellido"]) ? $profesores[0]["apellido"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?php echo isset($profesores[0]["telefono"]) ? $profesores[0]["telefono"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email" value="<?php echo isset($profesores[0]["email"]) ? $profesores[0]["email"] : ''; ?>" required>
                        </div>
                        <input type="hidden" name="id_profesor" value="<?php echo isset($profesores[0]["id_profesor"]) ? $profesores[0]["id_profesor"] : ''; ?>">
                        <div class="mb-3">
                            <label for="id_especialidad" class="form-label">Especialidad</label>
                            <select name="id_especialidad" class="form-control" required>
                                <option value="">Seleccione una opción</option>
                                <?php foreach ($especialidades as $key => $value) { ?>
                                    <option
                                    <?php if (isset($profesores[0]["especialidad"]) && $value["id_especialidad"] == $profesores[0]["especialidad"]) { ?>
                                        selected
                                    <?php } ?>
                                    value="<?php echo $value["id_especialidad"]; ?>"><?php echo $value["nombre"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                            <input type="date" value="<?php echo isset($profesores[0]["fecha_contratacion"]) ? $profesores[0]["fecha_contratacion"] : ''; ?>" name="fecha_contratacion" class="form-control" required>
                        </div>


                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select name="estado" class="form-control" required>
                                <option value="1" <?php echo (isset($profesores[0]["estado"]) && $profesores[0]["estado"] == 1) ? "selected" : ""; ?>>Activo</option>
                                <option value="0" <?php echo (isset($profesores[0]["estado"]) && $profesores[0]["estado"] == 0) ? "selected" : ""; ?>>Inactivo</option>
                            </select>
                        </div>

                        <?php
                        $editar = new ControladorProfesores();
                        $editar->ctrEditarProfesor();
                        ?>

                        <button class="btn btn-dark" type="submit">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>