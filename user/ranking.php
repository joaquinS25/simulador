<?php
include("../config/conexion.php");

$res = $conexion->query("
SELECT u.usuario, MAX(r.porcentaje) as mejor
FROM resultados r
JOIN usuarios u ON u.id = r.id_usuario
GROUP BY u.id
ORDER BY mejor DESC
LIMIT 10
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Ranking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h3>🏆 Ranking</h3>

<table class="table table-bordered">
<tr><th>#</th><th>Usuario</th><th>Mejor Puntaje</th></tr>

<?php $i=1; while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['usuario'] ?></td>
<td><?= $row['mejor'] ?>%</td>
</tr>
<?php } ?>

</table>

</body>
</html>
