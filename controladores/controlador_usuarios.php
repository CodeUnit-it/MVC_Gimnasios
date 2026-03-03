<?php
require_once 'modelos/usuarios.modelo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'],
        'apellido' => $_POST['apellido'],
        'email' => $_POST['email'],
        'contraseña' => $_POST['contraseña']
    ];

    if (ModeloUsuarios::mdlRegistrarUsuario($data)) {
        echo "Usuario registrado exitosamente.";
    } else {
        echo "Error al registrar el usuario.";
    }
}
?>