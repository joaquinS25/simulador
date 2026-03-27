<?php
session_start();
include("../config/conexion.php");

// 🔒 Validar admin
if(!isset($_SESSION['rol']) || $_SESSION['rol']!='admin'){
    header("Location: ../index.php");
    exit();
}

// 📝 GUARDAR
if($_POST){

    $nombre = $_POST['nombre'];

    $imagen = $_FILES['imagen']['name'];
    $ruta = "../assets/img/cuestionarios/" . $imagen;

    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

    $stmt = $conexion->prepare("INSERT INTO cuestionarios(nombre, imagen) VALUES (?,?)");
    $stmt->bind_param("ss",$nombre,$imagen);
    $stmt->execute();

    header("Location: cuestionarios.php");
}

// 📋 LISTAR
$lista = $conexion->query("SELECT * FROM cuestionarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cuestionarios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
.card-hover:hover{
    transform: scale(1.05);
    transition: 0.3s;
}
</style>

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
    <span class="navbar-brand">
        <i class="bi bi-book"></i> Gestión de Cuestionarios
    </span>

    <div>
        <a href="dashboard.php" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>

        <a href="../auth/logout.php" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> Salir
        </a>
    </div>
</div>
</nav>

<div class="container mt-4">

<div class="row">

<!-- 📥 FORMULARIO -->
<div class="col-md-4">
<div class="card shadow p-3">

<h5><i class="bi bi-plus-circle"></i> Nuevo Cuestionario</h5>

<form method="POST" enctype="multipart/form-data">

<input name="nombre" class="form-control mb-2" placeholder="Nombre del cuestionario" required>

<input type="file" name="imagen" class="form-control mb-2" required>

<button class="btn btn-success w-100">
    <i class="bi bi-save"></i> Guardar
</button>

</form>

</div>
</div>

<!-- 📚 LISTADO -->
<div class="col-md-8">

<div class="row g-3">

<?php while($c = $lista->fetch_assoc()){ ?>

<div class="col-md-4">
<div class="card text-center p-2 shadow card-hover">

<h6><?= $c['nombre'] ?></h6>

<img src="../assets/img/cuestionarios/<?= $c['imagen'] ?>" 
     class="img-fluid mb-2"
     style="height:120px; object-fit:cover;">

<div class="d-flex justify-content-center gap-2">

<a href="../user/seleccionar_examen.php?cuestionario=<?= $c['id'] ?>" 
   class="btn btn-primary btn-sm">
   <i class="bi bi-play"></i>
</a>

<a href="eliminar_cuestionario.php?id=<?= $c['id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('¿Eliminar cuestionario?')">
   <i class="bi bi-trash"></i>
</a>

</div>

</div>
</div>

<?php } ?>

</div>

</div>

</div>

</div>

</body>
</html>
