<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Usuario</title>
</head>
<body>
<h2>Registrar Usuario</h2>
<form action="../Controlador/usuarioController.php" method="POST">
    <input type="hidden" name="accion" value="registrar">
    Nombre: <input type="text" name="nombre" required><br><br>
    Correo: <input type="email" name="correo" required><br><br>
    Teléfono: <input type="text" name="telefono" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Registrar</button>
</form>
<a href="login.php">Iniciar Sesión</a>
</body>
</html>
