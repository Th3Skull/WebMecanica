<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Solicitar Cita</title>
</head>
<body>
<h2>Bienvenido, <?php echo htmlspecialchars($user['nombre']); ?> 👋</h2>
<p>Aquí podrás solicitar una cita en el taller.</p>

<a href="misCitas.php">Mis Citas</a> |
<a href="logout.php">Cerrar Sesión</a>
</body>
</html>
