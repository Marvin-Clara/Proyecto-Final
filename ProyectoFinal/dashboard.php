<?php
session_start();
include "conexion.php";

// Verificar que el usuario haya iniciado sesión
if(!isset($_SESSION['usuario'])){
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
    <title>Panel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Bienvenido, <?php echo $usuario; ?> (<?php echo $rol; ?>)</h2>
    <hr>

    <div class="row">
        <div class="col-md-6 mb-3">
            <a href="crud_docentes.php" class="btn btn-primary w-100 btn-lg">Gestión de Docentes</a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="crud_estudiantes.php" class="btn btn-success w-100 btn-lg">Gestión de Estudiantes</a>
        </div>
    </div>

    <a href="logout.php" class="btn btn-danger mt-3 w-100">Cerrar Sesión</a>
</div>
</body>
</html>




