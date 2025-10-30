<?php
require_once "../Modelo/Usuario.php";

if (isset($_POST['accion'])) {
    $usuario = new Usuario();

    if ($_POST['accion'] == "registrar") {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $password = $_POST['password'];

        if ($usuario->registrar($nombre, $correo, $telefono, $password)) {
            header("Location: ../Vista/login.php");
        } else {
            echo "❌ Error al registrar el usuario.";
        }
    }

    if ($_POST['accion'] == "login") {
        $correo = $_POST['correo'];
        $password = $_POST['password'];
        $user = $usuario->login($correo, $password);

        if ($user) {
            session_start();
            $_SESSION['usuario'] = $user;
            header("Location: ../Vista/solicitarCita.php");
        } else {
            echo "❌ Correo o contraseña incorrectos.";
        }
    }
}
?>
