<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../index.php");
    exit();
}

include("../config/conexion.php");

$cuestionario = $_GET['cuestionario'] ?? 1;

// 🔥 TRAER SOLO CAPÍTULOS QUE EXISTEN
$stmt = $conexion->prepare("
    SELECT DISTINCT capitulo 
    FROM preguntas 
    WHERE id_cuestionario=? 
    ORDER BY capitulo ASC
");
$stmt->bind_param("i",$cuestionario);
$stmt->execute();
$capitulos = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Seleccionar Examen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card-hover:hover{
    transform: scale(1.05);
    transition: 0.3s;
}
.card{
    border-radius:15px;
}
</style>

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
    <span class="navbar-brand">
        Bienvenido <?= $_SESSION['usuario'] ?>
    </span>

    <a href="../auth/logout.php" class="btn btn-danger btn-sm">
        Salir
    </a>
</div>
</nav>

<div class="container mt-5">
<a href="panel.php" class="btn btn-secondary">Volver</a>
<h3 class="text-center mb-4">Selecciona un Capítulo</h3>

<div class="row g-4">

<!-- 📘 CAPÍTULOS -->
<?php while($c = $capitulos->fetch_assoc()){ ?>
<div class="col-md-3 col-sm-6">
<div class="card text-center p-3 shadow card-hover">

<h5>📘 Capítulo <?= $c['capitulo'] ?></h5>

<a href="examen.php?capitulo=<?= $c['capitulo'] ?>&cuestionario=<?= $cuestionario ?>" 
   class="btn btn-primary mt-2">
Iniciar
</a>

</div>
</div>
<?php } ?>


<?php if($capitulos->num_rows > 0){ ?>
<div class="col-md-3 col-sm-6">
<div class="card text-center p-3 shadow border-success card-hover">

<h5>🔥 Examen Final</h5>

<a href="examen.php?capitulo=final&cuestionario=<?= $cuestionario ?>" 
   class="btn btn-success mt-2">
Iniciar
</a>

</div>
</div>
<?php } ?>


</div>

</div>

</body>
</html>
