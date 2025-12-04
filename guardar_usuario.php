<?php
include 'conexion.php';

$documento = $_POST['documento'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$direccion = $_POST['direccion'];
$contrasena = $_POST['contrasena'];

$sql = "INSERT INTO usuarios (documento, nombre, telefono, correo, direccion, contrasena)
        VALUES ('$documento', '$nombre', '$telefono', '$correo', '$direccion', '$contrasena')";

if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente. <a href='index.php'>Iniciar sesión</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
