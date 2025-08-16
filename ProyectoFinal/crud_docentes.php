<?php
session_start();
include "conexion.php";

// Verificar que el usuario sea Administrador
if(!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador'){
    header("Location: login.php");
    exit;
}

$mensaje = "";

// ===== Crear o actualizar docente =====
if(isset($_POST['guardar'])){
    $id = $_POST['id'] ?? '';
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conn, $_POST['apellido']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telefono = mysqli_real_escape_string($conn, $_POST['telefono']);

    if($id){ // Actualizar
        $sql = "UPDATE docentes SET nombre='$nombre', apellido='$apellido', email='$email', telefono='$telefono' WHERE id='$id'";
        if(mysqli_query($conn, $sql)){
            $mensaje = "Docente actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar docente: " . mysqli_error($conn);
        }
    } else { // Crear
        $sql = "INSERT INTO docentes (nombre, apellido, email, telefono) VALUES ('$nombre', '$apellido', '$email', '$telefono')";
        if(mysqli_query($conn, $sql)){
            $mensaje = "Docente agregado correctamente.";
        } else {
            $mensaje = "Error al agregar docente: " . mysqli_error($conn);
        }
    }
}

// ===== Eliminar docente =====
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM docentes WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        $mensaje = "Docente eliminado correctamente.";
    } else {
        $mensaje = "Error al eliminar docente: " . mysqli_error($conn);
    }
}

// ===== Obtener docente para editar =====
if(isset($_GET['editar'])){
    $id = $_GET['editar'];
    $res = mysqli_query($conn, "SELECT * FROM docentes WHERE id='$id'");
    $docente_edit = mysqli_fetch_assoc($res);
}

// ===== Obtener lista de docentes =====
$docentes = mysqli_query($conn, "SELECT * FROM docentes ORDER BY apellido, nombre");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Docentes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Gestión de Docentes</h2>
    <hr>

    <?php if($mensaje != ""){ ?>
        <div class="alert alert-info"><?php echo $mensaje; ?></div>
    <?php } ?>

    <!-- Formulario Crear / Editar -->
    <form method="POST" class="mb-4">
        <input type="hidden" name="id" value="<?php echo $docente_edit['id'] ?? ''; ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" value="<?php echo $docente_edit['nombre'] ?? ''; ?>" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="apellido" class="form-control" placeholder="Apellido" value="<?php echo $docente_edit['apellido'] ?? ''; ?>" required>
            </div>
            <div class="col-md-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="<?php echo $docente_edit['email'] ?? ''; ?>" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="telefono" class="form-control" placeholder="Teléfono" value="<?php echo $docente_edit['telefono'] ?? ''; ?>">
            </div>
            <div class="col-md-1">
                <button type="submit" name="guardar" class="btn btn-success w-100">
                    <?php echo isset($docente_edit) ? 'Actualizar' : 'Agregar'; ?>
                </button>
            </div>
        </div>
    </form>

    <!-- Tabla de docentes -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($doc = mysqli_fetch_assoc($docentes)){ ?>
            <tr>
                <td><?php echo $doc['nombre']; ?></td>
                <td><?php echo $doc['apellido']; ?></td>
                <td><?php echo $doc['email']; ?></td>
                <td><?php echo $doc['telefono']; ?></td>
                <td>
                    <a href="?editar=<?php echo $doc['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="?eliminar=<?php echo $doc['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar este docente?')">Eliminar</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3 w-100">Volver al Inicio</a>
</div>
</body>
</html>





