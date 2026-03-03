<?php
session_start();
include '../conexion.php';
include '../modelos/usuarios.modelos.php';

$usuarios = obtenerUsuarios($conn);
include '../vistas/listar_usuarios.php';
?>