<?php
include("../config/conexion.php");

$id=$_GET['id'];

$stmt=$conexion->prepare("DELETE FROM preguntas WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: preguntas.php");
