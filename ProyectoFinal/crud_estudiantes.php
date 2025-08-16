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
$mensaje = "";

// ===== Acciones para Administrador =====
if($rol == "Administrador") {

    // Crear o actualizar estudiante
    if(isset($_POST['guardar'])){
        $id = $_POST['id'] ?? '';
        $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
        $apellido = mysqli_real_escape_string($conn, $_POST['apellido']);
        $grado = mysqli_real_escape_string($conn, $_POST['grado']);
        $seccion = mysqli_real_escape_string($conn, $_POST['seccion']);

        if($id){ // Actualizar
            $sql = "UPDATE estudiantes SET nombre='$nombre', apellido='$apellido', grado='$grado', seccion='$seccion' WHERE id='$id'";
            if(mysqli_query($conn, $sql)){
                $mensaje = "Estudiante actualizado correctamente.";
            } else {
                $mensaje = "Error al actualizar estudiante: " . mysqli_error($conn);
            }
        } else { // Crear
            $sql = "INSERT INTO estudiantes (nombre, apellido, grado, seccion) VALUES ('$nombre','$apellido','$grado','$seccion')";
            if(mysqli_query($conn, $sql)){
                $mensaje = "Estudiante agregado correctamente.";
            } else {
                $mensaje = "Error al agregar estudiante: " . mysqli_error($conn);
            }
        }
    }

    // Eliminar estudiante
    if(isset($_GET['eliminar'])){
        $id = $_GET['eliminar'];
        $sql = "DELETE FROM estudiantes WHERE id='$id'";
        if(mysqli_query($conn, $sql)){
            $mensaje = "Estudiante eliminado correctamente.";
        } else {
            $mensaje = "Error al eliminar estudiante: " . mysqli_error($conn);
        }
    }

    // Obtener estudiante para editar
    if(isset($_GET['editar'])){
        $id = $_GET['editar'];
        $res = mysqli_query($conn, "SELECT * FROM estudiantes WHERE id='$id'");
        $estudiante_edit = mysqli_fetch_assoc($res);
    }
}

// ===== Obtener lista de estudiantes =====
$estudiantes = mysqli_query($conn, "SELECT * FROM estudiantes ORDER BY apellido, nombre");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Gestión de Estudiantes</h2>
    <hr>

    <?php if($mensaje != ""){ ?>
        <div class="alert alert-success"><?php echo $mensaje; ?></div>
    <?php } ?>

    <!-- Formulario Crear / Editar solo para Administrador -->
    <?php if($rol == "Administrador"){ ?>
    <form method="POST" class="mb-4">
        <input type="hidden" name="id" value="<?php echo $estudiante_edit['id'] ?? ''; ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?php echo $estudiante_edit['nombre'] ?? ''; ?>" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?php echo $estudiante_edit['apellido'] ?? ''; ?>" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="grado" class="form-control" placeholder="Grado" value="<?php echo $estudiante_edit['grado'] ?? ''; ?>" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="seccion" class="form-control" placeholder="Sección" value="<?php echo $estudiante_edit['seccion'] ?? ''; ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="guardar" class="btn btn-success w-100">
                    <?php echo isset($estudiante_edit) ? 'Actualizar' : 'Agregar'; ?>
                </button>
            </div>
        </div>
    </form>
    <?php } ?>

    <!-- Tabla de estudiantes -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Grado</th>
                <th>Sección</th>
                <?php if($rol == "Administrador"){ ?>
                <th>Acciones</th>
                <?php } ?>
                <?php if($rol == "Docente"){ ?>
                <th>Asistencia</th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php while($est = mysqli_fetch_assoc($estudiantes)){ ?>
            <tr>
                <td><?php echo $est['nombre']; ?></td>
                <td><?php echo $est['apellido']; ?></td>
                <td><?php echo $est['grado']; ?></td>
                <td><?php echo $est['seccion']; ?></td>
                <?php if($rol == "Administrador"){ ?>
                <td>
                    <a href="?editar=<?php echo $est['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="?eliminar=<?php echo $est['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar este estudiante?')">Eliminar</a>
                </td>
                <?php } ?>
                <?php if($rol == "Docente"){ ?>
                <td>
                    <a href="asistencia.php?estudiante_id=<?php echo $est['id']; ?>" class="btn btn-primary btn-sm">Marcar</a>
                </td>
                <?php } ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="<?php echo ($rol=="Administrador") ? 'dashboard.php' : 'dashboard_docentes.php'; ?>" class="btn btn-secondary mt-3 w-100">Volver al Inicio</a>
</div>
</body>
</html>





