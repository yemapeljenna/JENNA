<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (empty($usuario) || empty($correo) || empty($contrasena)) {
        header('Location: registro.html?error=campos_vacios');
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header('Location: registro.html?error=correo_invalido');
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        header('Location: registro.html?error=usuario_existe');
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE correo = :correo";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':correo', $correo);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        header('Location: registro.html?error=correo_existe');
        exit();
    }

    $hashContrasena = password_hash($contrasena, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, correo, contrasena) VALUES (:usuario, :correo, :contrasena)";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':contrasena', $hashContrasena);

    if ($stmt->execute()) {
        header('Location: login.html?success=registro_exitoso');
        exit();
    } else {
        header('Location: registro.html?error=error_servidor');
        exit();
    }
} else {
    header('Location: registro.html');
    exit();
}
?>