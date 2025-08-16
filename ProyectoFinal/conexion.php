<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$db = "colegio_los_pinos";
$puerto = 3306; 

$conn = mysqli_connect($servidor, $usuario, $clave, $db, $puerto);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>