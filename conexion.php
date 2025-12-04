<?php
$conn = new mysqli("localhost", "root", "", "taller");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
