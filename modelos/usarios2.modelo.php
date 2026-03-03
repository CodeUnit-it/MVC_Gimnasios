<?php
function agregarUsuario($conn, $nombre, $email, $contraseña) {
    $contraseña = password_hash($contraseña, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (nombre, email, contraseña) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $contraseña);
    return $stmt->execute();
}

function obtenerUsuarios($conn) {
    $sql = "SELECT * FROM usuarios";
    return $conn->query($sql);
}

function obtenerUsuarioPorId($conn, $id) {
    $sql = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function modificarUsuario($conn, $id, $nombre, $email, $contraseña) {
    $contraseña = password_hash($contraseña, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET nombre = ?, email = ?, contraseña = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $email, $contraseña, $id);
    return $stmt->execute();
}

function eliminarUsuario($conn, $id) {
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>

