<?php
include("../config/conexion.php");

$pregunta = $_POST['pregunta'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$correcta = $_POST['correcta'];
$capitulo = $_POST['capitulo'];
$id_cuestionario = $_POST['id_cuestionario'];

// 🔥 INSERT CORRECTO (8 CAMPOS)
$stmt = $conexion->prepare("
INSERT INTO preguntas 
(pregunta, opcion_a, opcion_b, opcion_c, opcion_d, respuesta_correcta, capitulo, id_cuestionario) 
VALUES (?,?,?,?,?,?,?,?)
");

// 🔥 6 strings + 2 enteros
$stmt->bind_param(
    "ssssssii",
    $pregunta,
    $a,
    $b,
    $c,
    $d,
    $correcta,
    $capitulo,
    $id_cuestionario
);

$stmt->execute();

header("Location: dashboard.php");
