<?php
$numeroClientes = ControladorClientes::ctrContarClientes();
$numeroProfesores = ControladorProfesores::ctrContarProfesores();
$numeroEspecialidades = ControladorEspecialidades::ctrContarEspecialidades();
$numeroPlanes = ControladorPlanes::ctrContarPlanes();
$numeroPagos = ControladorPagos::ctrContarPagos();
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-2 col-sm-4 col-6 mb-4">
            <a href="clientes" class="card-link">
                <div class="card shadow mb-3 d-flex flex-column" style="height: 80%;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">Clientes</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800 text-center"><?php echo $numeroClientes; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-2 col-sm-4 col-6 mb-4">
            <a href="profesores" class="card-link">
                <div class="card shadow mb-4 d-flex flex-column" style="height: 80%;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">Profesores</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800 text-center"><?php echo $numeroProfesores; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-2 col-sm-4 col-6 mb-4">
            <a href="especialidades" class="card-link">
                <div class="card shadow mb-4 d-flex flex-column" style="height: 80%;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">Especialidades</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800 text-center"><?php echo $numeroEspecialidades; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-2 col-sm-4 col-6 mb-4">
            <a href="planes" class="card-link">
                <div class="card shadow mb-4 d-flex flex-column" style="height: 80%;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">Planes</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800 text-center"><?php echo $numeroPlanes; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-2 col-sm-4 col-6 mb-4">
            <a href="pagos" class="card-link">
                <div class="card shadow mb-4 d-flex flex-column" style="height: 80%;">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">Pagos</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800 text-center"><?php echo $numeroPagos; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
