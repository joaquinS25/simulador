<?php
session_start();
include(__DIR__ . "/../config/conexion.php");

if(!isset($_SESSION['rol']) || $_SESSION['rol']!='admin'){
    header("Location: ../index.php");
    exit();
}

$cuestionarios = $conexion->query("SELECT * FROM cuestionarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador</title>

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
        <i class="bi bi-speedometer2"></i> Panel Administrador
    </span>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Salir
    </a>
</div>
</nav>

<div class="container mt-5">

<h3 class="mb-4 text-center">Gestión del Sistema</h3>

<div class="row g-4">

<!-- 📋 LISTADO DE PREGUNTAS -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-list-task fs-1 text-primary"></i>
<h5 class="mt-2">Listado de Preguntas</h5>
<a href="preguntas.php" class="btn btn-primary mt-2">
Ver
</a>
</div>
</div>

<!-- ➕ REGISTRAR PREGUNTA -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-plus-circle fs-1 text-success"></i>
<h5 class="mt-2">Registrar Pregunta</h5>
<a href="registrarPreguntas.php" class="btn btn-success mt-2">
Ir
</a>
</div>
</div>

<!-- 📚 CUESTIONARIOS -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-book fs-1 text-warning"></i>
<h5 class="mt-2">Cuestionarios</h5>
<a href="cuestionarios.php" class="btn btn-warning mt-2">
Gestionar
</a>
</div>
</div>

<!-- 🏆 RESULTADOS -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-bar-chart fs-1 text-info"></i>
<h5 class="mt-2">Resultados</h5>
<a href="../user/ranking.php" class="btn btn-info mt-2">
Ver
</a>
</div>
</div>

</div>

<hr class="my-5">

<!-- 📊 LISTADO DE CUESTIONARIOS -->
<h4 class="mb-3">Cuestionarios Registrados</h4>

<div class="row g-4">

<?php while($c = $cuestionarios->fetch_assoc()){ ?>

<div class="col-md-3">
<div class="card text-center p-3 shadow">

<h6><?= $c['nombre'] ?></h6>

<?php if(!empty($c['imagen'])){ ?>
<img src="../assets/img/cuestionarios/<?= $c['imagen'] ?>" 
     class="img-fluid mb-2"
     style="height:120px; object-fit:cover;">
<?php } ?>

<a href="../user/seleccionar_examen.php?cuestionario=<?= $c['id'] ?>" 
   class="btn btn-sm btn-primary">
Ver Examen
</a>

</div>
</div>

<?php } ?>

</div>

</div>

</body>
</html>
