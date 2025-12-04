<?php
// Iniciar la sesión (esto es como decir "el usuario ya se identificó y vamos a recordarlo")
session_start();

// Si el usuario NO ha iniciado sesión, lo mandamos pa' la página de login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php"); // redirigir a login
    exit(); // parar todo
}

// Conectar con la base de datos (esto es como abrir la puerta donde están guardados los datos)
$conexion = new mysqli("localhost", "root", "", "taller");

// Si algo sale mal con la conexión, mostramos el error y se cancela todo
if ($conexion->connect_error) {
    die("Ups, no se pudo conectar a la base de datos: " . $conexion->connect_error);
}

// Guardamos el usuario que está usando el sistema
$usuario = $_SESSION['usuario'];

// Si se envió el formulario para prestar un repuesto
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['tipo'] == 'prestamo') {
    
    // Guardamos lo que el usuario escribió en el formulario
    $codigo = $_POST['codigo_barras'];
    $placa = $_POST['placa'];
    $cantidad = intval($_POST['cantidad']); // Convertimos a número por si acaso

    // Buscamos si hay suficiente cantidad del repuesto
    $consulta = $conexion->query("SELECT cantidad FROM repuestos WHERE codigo_barras = '$codigo'");
    $repuesto = $consulta->fetch_assoc(); // obtenemos el resultado

    // Si hay suficientes repuestos disponibles, hacemos el préstamo
    if ($repuesto && $repuesto['cantidad'] >= $cantidad) {
        // Guardamos el préstamo en la base de datos
        $conexion->query("INSERT INTO prestamos_repuestos (codigo_barras_repuesto, placa_vehiculo, fecha_prestamo, cantidad_utilizada) 
                          VALUES ('$codigo', '$placa', CURDATE(), $cantidad)");

        // Actualizamos la cantidad (restamos los que se prestaron)
        $conexion->query("UPDATE repuestos SET cantidad = cantidad - $cantidad WHERE codigo_barras = '$codigo'");

        echo "<p style='color:green;'>Listo, repuesto prestado ✅</p>";
    } else {
        echo "<p style='color:red;'>No hay suficientes repuestos 😢</p>";
    }
}

// Si se envió el formulario para registrar un nuevo vehículo
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['tipo'] == 'registro_vehiculo') {
    
    // Guardamos lo que se escribió en el formulario
    $placa = $_POST['placa'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];

    // Guardamos el vehículo en la base de datos
    $conexion->query("INSERT INTO vehiculos (placa_vehiculo, documento_usuario, marca, modelo, anio) 
                      VALUES ('$placa', '$usuario', '$marca', '$modelo', $anio)");

    echo "<p style='color:green;'>Vehículo registrado 🚗✅</p>";
}

// Sacamos los vehículos que este usuario ya registró
$vehiculos = $conexion->query("SELECT * FROM vehiculos WHERE documento_usuario = '$usuario'");

// Sacamos los repuestos disponibles (solo los que tienen cantidad mayor a 0)
$repuestos = $conexion->query("SELECT * FROM repuestos WHERE cantidad > 0");
?>

<link rel="stylesheet" href="styles_panel.css">
<div class="container">
    <h2>👨‍🔧 Panel del Usuario</h2>

    <!-- FORMULARIO para registrar un carro -->
    <h3>Registrar Vehículo</h3>
    <form method="POST">
        <input type="hidden" name="tipo" value="registro_vehiculo">
        
        <label>Placa:</label><br>
        <input type="text" name="placa" required><br><br>

        <label>Marca:</label><br>
        <input type="text" name="marca" required><br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo" required><br><br>

        <label>Año:</label><br>
        <input type="number" name="anio" required><br><br>

        <input type="submit" value="Registrar 🚗">
    </form>

    <hr>

    <!-- FORMULARIO para prestar repuestos -->
    <h3>Prestar Repuesto</h3>
    <form method="POST">
        <input type="hidden" name="tipo" value="prestamo">

        <label>Selecciona tu vehículo:</label><br>
        <select name="placa" required>
            <?php while ($v = $vehiculos->fetch_assoc()) {
                echo "<option value='{$v['placa_vehiculo']}'>{$v['placa_vehiculo']} - {$v['marca']} {$v['modelo']}</option>";
            } ?>
        </select><br><br>

        <label>Selecciona el repuesto:</label><br>
        <select name="codigo_barras" required>
            <?php while ($r = $repuestos->fetch_assoc()) {
                echo "<option value='{$r['codigo_barras']}'>{$r['nombre_repuesto']} - Quedan: {$r['cantidad']}</option>";
            } ?>
        </select><br><br>

        <label>¿Cuántos vas a prestar?:</label><br>
        <input type="number" name="cantidad" min="1" required><br><br>

        <input type="submit" value="Prestar 🔧">
    </form>

    <br><br>

    <!-- Botón para salir -->
    <a href="logout.php" style="
        background-color: #e74c3c;
        padding: 10px 20px;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        display: inline-block;
    ">Cerrar sesión 🔒</a>
</div>
