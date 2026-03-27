<?php
session_start();
include("../config/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location: ../index.php");
    exit();
}

$cuestionarios = $conexion->query("SELECT * FROM cuestionarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Usuario</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- ✅ Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ✅ Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background: #f4f6f9;
}

.card-hover:hover{
    transform: scale(1.05);
    transition: 0.3s;
}

.card{
    border-radius: 15px;
    overflow: hidden;
}

.card img{
    height: 180px;
    object-fit: cover;
}

.titulo{
    font-weight: bold;
}

.navbar{
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
</style>

</head>

<body>

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">

    <span class="navbar-brand">
        <i class="bi bi-clipboard-check"></i> 
        Bienvenido <?= $_SESSION['usuario'] ?? 'Usuario' ?>
    </span>

    <a href="../auth/logout.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Salir
    </a>

</div>
</nav>

<!-- 🔥 CONTENIDO -->
<div class="container mt-5">

<h3 class="text-center mb-4 titulo">Selecciona un Cuestionario</h3>

<div class="row g-4">

<?php while($c = $cuestionarios->fetch_assoc()){ ?>

<div class="col-lg-3 col-md-4 col-sm-6">
<div class="card shadow card-hover h-100">

<img src="../assets/img/cuestionarios/<?= $c['imagen'] ?>" class="card-img-top">

<div class="card-body text-center">

<h5 class="card-title"><?= $c['nombre'] ?></h5>

<a href="seleccionar_examen.php?cuestionario=<?= $c['id'] ?>" 
   class="btn btn-primary w-100">
   <i class="bi bi-play-circle"></i> Iniciar
</a>

</div>

</div>
</div>

<?php } ?>

</div>

</div>

</body>
</html>
