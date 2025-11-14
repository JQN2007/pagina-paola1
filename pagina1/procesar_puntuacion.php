<?php
include "conexion.php"; // tu archivo de conexión

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"];
$gmail = $_POST["gmail"];
$puntuacion = $_POST["puntuacion"];

$sql = "INSERT INTO visitas (nombre, apellido, gmail, puntuacion) 
        VALUES ('$nombre', '$apellido', '$gmail', '$puntuacion')";

mysqli_query($conexion, $sql);

header("Location: gracias.php");
exit;
?>
