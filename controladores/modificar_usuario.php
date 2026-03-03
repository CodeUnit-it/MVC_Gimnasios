<?php
session_start();
include '../conexion.php';
include '../modelos/usuarios.modelos.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $usuario = obtenerUsuarioPorId($conn, $id);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") 