<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-box">
            <h2>Iniciar Sesión</h2>
            <form action="validar_login.php" method="POST">
                <div class="form-group">
                    <label for="usuario">Documento</label>
                    <input type="text" name="usuario" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" name="contrasena" required>
                </div>
                <input type="submit" value="Ingresar" class="btn-login">
            </form>
            <p class="registro-link">¿No tienes una cuenta? <a href="registrar.php">Regístrate aquí</a></p>
        </div>
    </div>
</body>
</html>

