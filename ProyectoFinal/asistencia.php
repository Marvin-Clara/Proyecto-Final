<?php
session_start();
include "conexion.php";

// Verificar que el usuario sea Docente
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Docente'){
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$mensaje = "";

// Registrar asistencia
if(isset($_POST['guardar'])){
    $estudiante_id = (int)$_POST['estudiante_id']; // Convertir a entero
    $estado = mysqli_real_escape_string($conn, $_POST['estado']); // Escapar cadena

    $sql = "INSERT INTO asistencia (estudiante_id, estado, fecha) VALUES ('$estudiante_id', '$estado', NOW())";

    if(mysqli_query($conn, $sql)){
        $mensaje = "Asistencia registrada correctamente.";
    } else {
        $mensaje = "Error al registrar asistencia: " . mysqli_error($conn);
    }
}

// Obtener estudiantes para el select
$estudiantes = mysqli_query($conn, "SELECT * FROM estudiantes ORDER BY apellido, nombre");

// Obtener asistencia registrada
$asistencias = mysqli_query($conn, "SELECT a.id, e.nombre, e.apellido, a.estado, a.fecha
                                    FROM asistencia a
                                    JOIN estudiantes e ON a.estudiante_id = e.id
                                    ORDER BY a.fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Registrar Asistencia</h2>
    <hr>

    <?php if($mensaje != "") { ?>
        <div class="alert alert-info"><?php echo $mensaje; ?></div>
    <?php } ?>

    <!-- Formulario para registrar asistencia -->
    <form method="POST" action="" class="mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <select name="estudiante_id" class="form-select" required>
                    <option value="">Seleccione Estudiante</option>
                    <?php while($est = mysqli_fetch_assoc($estudiantes)){ ?>
                        <option value="<?php echo $est['id']; ?>">
                            <?php echo $est['apellido'] . " " . $est['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="Presente">Presente</option>
                    <option value="Ausente">Ausente</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" name="guardar" class="btn btn-success w-100">Registrar</button>
            </div>
        </div>
    </form>

    <!-- Tabla de asistencia registrada -->
    <h3>Asistencia Registrada</h3>
    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>Estudiante</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($asistencias)){ ?>
            <tr>
                <td><?php echo $row['apellido'] . " " . $row['nombre']; ?></td>
                <td><?php echo $row['estado']; ?></td>
                <td><?php echo $row['fecha']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="dashboard_docentes.php" class="btn btn-secondary mt-3">Volver al Inicio</a>
</div>
</body>
</html>







