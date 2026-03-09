<?php
require_once 'conexion.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);
    $recordar = isset($_POST['recordar']) ? true : false;

    if (empty($usuario) || empty($contrasena)) {
        header('Location: login.html?error=campos_vacios');
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($contrasena, $usuarioData['contrasena'])) {
            $_SESSION['usuario_id'] = $usuarioData['id'];
            $_SESSION['usuario'] = $usuarioData['usuario'];
            $_SESSION['correo'] = $usuarioData['correo'];

            if ($recordar) {
                $sqlUpdate = "UPDATE usuarios SET recordar_usuario = 1 WHERE id = :id";
                $stmtUpdate = $conexion->prepare($sqlUpdate);
                $stmtUpdate->bindParam(':id', $usuarioData['id']);
                $stmtUpdate->execute();

                setcookie('usuario_recordado', $usuario, time() + (86400 * 30), "/");
            }
            
            echo "¡Login exitoso!";
        } else {
            header('Location: login.html?error=contrasena_incorrecta');
            exit();
        }
    } else {
        header('Location: login.html?error=usuario_no_existe');
        exit();
    }
} else {
    header('Location: login.html');
    exit();
}
?>s