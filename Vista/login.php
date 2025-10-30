<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Iniciar Sesión</title>
</head>
<body>
<h2>Login</h2>
<form action="../Controlador/usuarioController.php" method="POST">
    <input type="hidden" name="accion" value="login">
    Correo: <input type="email" name="correo" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Entrar</button>
</form>
<a href="registrarUsuario.php">Registrarse</a>
</body>
</html>
