<?php
session_start();
include '../conexion.php';
include '../modelos/usuarios.modelos.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    if (agregarUsuario($conn, $nombre, $email, $contraseña)) {
        header("Location: ../vistas/listar_usuarios.php");
    } else {
        echo "Error al agregar usuario.";
    }
}
?>