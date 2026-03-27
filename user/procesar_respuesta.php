<?php
session_start();
include("../config/conexion.php");

$id_usuario = $_SESSION['id'];
$respuestas = $_POST['r'] ?? [];

$puntaje = 0;
$total = count($respuestas);

$html = "";

foreach($respuestas as $id => $resp){

    $stmt = $conexion->prepare("SELECT * FROM preguntas WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if(!$res) continue;

    $correcta = $res['respuesta_correcta'];

    if($resp == $correcta){
        $puntaje++;
    }

    $html .= "<div class='mb-3 p-2 border-bottom'>";
    $html .= "<b>".$res['pregunta']."</b><br>";

    foreach(["A","B","C","D"] as $op){

        $texto = $res['opcion_'.strtolower($op)];

        if($op == $correcta){
            $html .= "<span class='text-success fw-bold'>✔ $op. $texto</span><br>";
        }
        elseif($op == $resp){
            $html .= "<span class='text-danger fw-bold'>✘ $op. $texto</span><br>";
        }
        else{
            $html .= "$op. $texto<br>";
        }
    }

    $html .= "</div>";
}

// 📊 RESULTADO
$porcentaje = ($total > 0) ? round(($puntaje/$total)*100) : 0;

// 🎯 APROBADO / DESAPROBADO
$estado = ($porcentaje >= 70) ? "APROBADO ✅" : "DESAPROBADO ❌";
$color = ($porcentaje >= 70) ? "success" : "danger";

// 💾 GUARDAR RESULTADO
$stmt = $conexion->prepare("INSERT INTO resultados(id_usuario,puntaje,total,porcentaje) VALUES (?,?,?,?)");
$stmt->bind_param("iiii",$id_usuario,$puntaje,$total,$porcentaje);
$stmt->execute();

// 🎨 HTML FINAL
echo "
<div class='text-center'>
<h2 class='text-$color'>$estado</h2>

<div class='progress mb-3'>
<div class='progress-bar bg-$color' style='width:$porcentaje%'>
$porcentaje%
</div>
</div>

<p><b>Puntaje:</b> $puntaje / $total</p>
</div>

<hr>

<div style='max-height:400px; overflow:auto; text-align:left'>
$html
</div>
";
