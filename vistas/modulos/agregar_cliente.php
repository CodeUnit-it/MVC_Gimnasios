<?php

$valor = $pagina[1];
$planes = ControladorPlanes::ctrMostrarPlanes(null, null);
$clientes = ControladorClientes::ctrMostrarClientes("id_cliente", $valor);

?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <a href="<?php echo $url; ?>clientes" class="btn btn-dark"><i class="fa-solid fa-arrow-left"></i> Volver a clientes</a>

            <div class="card mt-2">
                <div class="card-header">
                    <h1 class="card-title mb-0">Editar Cliente</h1>
                </div>

                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" name="dni" class="form-control" placeholder="DNI" value="<?php echo isset($clientes[0]["dni"]) ? $clientes[0]["dni"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?php echo isset($clientes[0]["nombre"]) ? $clientes[0]["nombre"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?php echo isset($clientes[0]["apellido"]) ? $clientes[0]["apellido"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo isset($clientes[0]["fecha_nacimiento"]) ? $clientes[0]["fecha_nacimiento"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" name="direccion" class="form-control" placeholder="Dirección" value="<?php echo isset($clientes[0]["direccion"]) ? $clientes[0]["direccion"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?php echo isset($clientes[0]["telefono"]) ? $clientes[0]["telefono"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email" value="<?php echo isset($clientes[0]["email"]) ? $clientes[0]["email"] : ''; ?>" required>
                        </div>
                        <input type="hidden" name="id_cliente" value="<?php echo isset($clientes[0]["id_cliente"]) ? $clientes[0]["id_cliente"] : ''; ?>">
                        <div class="mb-3">
                            <label for="fecha_inscripcion" class="form-label">Fecha de Inscripción</label>
                            <input type="date" name="fecha_inscripcion" class="form-control" value="<?php echo isset($clientes[0]["fecha_inscripcion"]) ? $clientes[0]["fecha_inscripcion"] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_plan" class="form-label">Plan de Entrenamiento</label>
                            <select name="id_plan" class="form-control" required>
                                <option value="">Seleccione una opción</option>
                                <?php foreach ($planes as $key => $value) { ?>
                                    <option
                                    <?php if (isset($clientes[0]["id_plan"]) && $value["id_plan"] == $clientes[0]["id_plan"]) { ?>
                                        selected
                                    <?php } ?>
                                    value="<?php echo $value["id_plan"]; ?>"><?php echo $value["nombre_plan"]; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="estado_membresia" class="form-label">Estado de Membresía</label>
                            <select name="estado_membresia" class="form-control" required>
                                <option value="1" <?php echo (isset($clientes[0]["estado_membresia"]) && $clientes[0]["estado_membresia"] == 1) ? "selected" : ""; ?>>Activo</option>
                                <option value="0" <?php echo (isset($clientes[0]["estado_membresia"]) && $clientes[0]["estado_membresia"] == 0) ? "selected" : ""; ?>>Inactivo</option>
                                
                            </select>
                        </div>

                        <?php
                        $editar = new ControladorClientes();
                        $editar->ctrEditarCliente();
                        ?>

                        <button class="btn btn-dark" type="submit">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
