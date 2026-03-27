<?php
$conexion = new mysqli("localhost","root","","simulador_examen");
if($conexion->connect_error){
    die("Error: ".$conexion->connect_error);
}
?>
