<?php
session_start();
include(__DIR__ . "/../config/conexion.php");

// 🔒 Validar admin
if(!isset($_SESSION['rol']) || $_SESSION['rol']!='admin'){
    header("Location: ../index.php");
    exit();
}

// 🔥 TRAER CUESTIONARIOS EN ARRAY (SOLUCIÓN)
$cuestionarios = [];
$res = $conexion->query("SELECT * FROM cuestionarios");

while($row = $res->fetch_assoc()){
    $cuestionarios[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.card-hover:hover{
    transform: scale(1.05);
    transition: 0.3s;
}
.card{
    border-radius:15px;
}
.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<!-- 🔥 NAVBAR -->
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

<h3 class="text-center mb-4">Gestión del Sistema</h3>

<div class="row g-4">

<!-- 📋 LISTADO -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-list-task fs-1 text-primary"></i>
<h5>Listado de Preguntas</h5>
<a href="preguntas.php" class="btn btn-primary mt-2">Ver</a>
</div>
</div>

<!-- ➕ REGISTRAR -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-plus-circle fs-1 text-success"></i>
<h5>Registrar Pregunta</h5>
<a href="registrarPreguntas.php" class="btn btn-success mt-2">Ir</a>
</div>
</div>

<!-- 📚 CUESTIONARIOS -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-book fs-1 text-warning"></i>
<h5>Cuestionarios</h5>
<a href="cuestionarios.php" class="btn btn-warning mt-2">Gestionar</a>
</div>
</div>

<!-- 🏆 RESULTADOS -->
<div class="col-md-3">
<div class="card text-center p-4 shadow card-hover">
<i class="bi bi-bar-chart fs-1 text-info"></i>
<h5>Resultados</h5>
<a href="../user/ranking.php" class="btn btn-info mt-2">Ver</a>
</div>
</div>

</div>

<hr class="my-5">

<!-- 📊 LISTADO DE CUESTIONARIOS -->
<h4 class="mb-3">Cuestionarios Registrados</h4>

<div class="row g-4">

<?php foreach($cuestionarios as $c){ ?>

<div class="col-md-3">
<div class="card text-center p-3 shadow">

<h6><?= $c['nombre'] ?></h6>

<?php if(!empty($c['imagen'])){ ?>
<img src="../assets/img/cuestionarios/<?= $c['imagen'] ?>" 
     class="img-fluid mb-2"
     style="height:120px; object-fit:cover;">
<?php } ?>

<a href="../user/seleccionar_examen.php?cuestionario=<?= $c['id'] ?>" 
   class="btn btn-primary btn-sm">
   Ver Examen
</a>

</div>
</div>

<?php } ?>

</div>

<hr class="my-5">

<!-- 📝 FORMULARIO -->
<div class="card shadow">
<div class="card-header bg-primary text-white">
    <i class="bi bi-plus-circle"></i> Agregar Nueva Pregunta
</div>

<div class="card-body">

<form action="guardar_pregunta.php" method="POST">

<!-- Pregunta -->
<div class="mb-3">
<label>Pregunta</label>
<textarea name="pregunta" class="form-control" required></textarea>
</div>

<!-- Opciones -->
<div class="row">
<div class="col-md-6 mb-2">
<input name="a" class="form-control" placeholder="Opción A" required>
</div>
<div class="col-md-6 mb-2">
<input name="b" class="form-control" placeholder="Opción B" required>
</div>
<div class="col-md-6 mb-2">
<input name="c" class="form-control" placeholder="Opción C" required>
</div>
<div class="col-md-6 mb-2">
<input name="d" class="form-control" placeholder="Opción D" required>
</div>
</div>

<!-- Respuesta -->
<div class="mb-3">
<label>Respuesta Correcta</label>
<select name="correcta" class="form-select" required>
<option value="">Seleccione</option>
<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>
<option value="D">D</option>
</select>
</div>

<!-- Capítulo -->
<div class="mb-3">
<label>Capítulo</label>
<select name="capitulo" class="form-select" required>
<option value="">Seleccione</option>
<option value="1">Capítulo 1</option>
<option value="2">Capítulo 2</option>
<option value="3">Capítulo 3</option>
<option value="4">Capítulo 4</option>
<option value="5">Capítulo 5</option>
<option value="6">Capítulo 6</option>
<option value="7">Capítulo 7</option>
<option value="e">EXAMEN</option>

</select>
</div>

<!-- 🔥 CUESTIONARIO (YA FUNCIONA) -->
<div class="mb-3">
<label>Cuestionario</label>
<select name="id_cuestionario" class="form-select" required>
<option value="">Seleccione cuestionario</option>

<?php foreach($cuestionarios as $c){ ?>
<option value="<?= $c['id'] ?>">
📘 <?= $c['nombre'] ?>
</option>
<?php } ?>

</select>
</div>

<!-- BOTÓN -->
<button class="btn btn-success w-100">
<i class="bi bi-save"></i> Guardar
</button>

</form>

</div>
</div>

</div>

</body>
</html>
