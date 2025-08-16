<?php
session_start();
include "conexion.php";

// Verificar que el usuario sea Docente
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Docente'){
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Docente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Bienvenido, <?php echo $usuario; ?> (Docente)</h2>
    <hr>

    <h4>Opciones disponibles:</h4>
    <div class="row g-3">
        <div class="col-md-6">
            <a href="crud_estudiantes.php" class="btn btn-success w-100 btn-lg">Gestionar Estudiantes</a>
        </div>
        <div class="col-md-6">
            <a href="asistencia.php" class="btn btn-warning w-100 btn-lg">Registrar Asistencia</a>
        </div>
    </div>

    <a href="logout.php" class="btn btn-danger mt-4 w-100 btn-lg">Cerrar sesión</a>
</div>
</body>
</html>




