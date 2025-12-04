<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles_register.css">
</head>
<body>
    <div class="form-container">
        <h2>Registrar Nuevo Usuario</h2>
        <form action="guardar_usuario.php" method="POST">
            <label for="documento">Documento:</label>
            <input type="text" name="documento" required>

            <label for="nombre">Nombre completo:</label>
            <input type="text" name="nombre" required>

            <label for="telefono">Teléfono:</label>
            <input type="text" name="telefono">

            <label for="correo">Correo electrónico:</label>
            <input type="email" name="correo">

            <label for="direccion">Dirección:</label>
            <input type="text" name="direccion">

            <label for="contrasena">Contraseña:</label>
            <input type="password" name="contrasena" required>

            <input type="submit" value="Registrar">
        </form>

        <p><a href="index.php">Volver al login</a></p>
    </div>
</body>
</html>
