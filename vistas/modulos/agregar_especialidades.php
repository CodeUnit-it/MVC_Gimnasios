<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-md-12">

            <a href="<?php echo $url; ?>especialidades" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a especialidades</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Agregar Especialidad</h1>
                </div>
                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre de la Especialidad</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre de la especialidad" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" placeholder="Descripción de la especialidad" rows="3" required></textarea>
                        </div>

                        <button class="btn btn-dark" type="submit">Enviar</button>

                        <?php
                           $especialidad = new ControladorEspecialidades();
                           $especialidad->ctrAgregarEspecialidad();
                        ?>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
