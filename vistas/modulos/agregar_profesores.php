<?php

$especialidades = ControladorEspecialidades::ctrMostrarEspecialidades(null, null); 
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>profesores" class="btn btn-dark">
                <i class="fa-solid fa-arrow-left"></i> Volver a profesores
            </a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Agregar profesor</h1>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" name="dni" class="form-control" placeholder="DNI" required>
                        </div>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                        </div>

                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Teléfono" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <label for="especialidad" class="form-label">Especialidad</label>
                            <select name="id_especialidad" class="form-control" required>
                                <option value="">Seleccione</option>
                             
                           
                                <?php foreach ($especialidades as $key => $value) { ?>
                                    <option value="<?php echo $value["id_especialidad"] ?>"><?php echo $value["nombre"] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="fecha_contratacion" class="form-label">Fecha de Contratación</label>
                            <input type="date" name="fecha_contratacion" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado</label>
                            <select name="estado" class="form-control" required>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>

                        <button class="btn btn-dark" type="submit">Enviar</button>
                                
                        <?php

                        $profesor = new ControladorProfesores();
                        $profesor->ctrAgregarProfesor();

                        ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
