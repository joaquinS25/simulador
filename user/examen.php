<?php
session_start();
include("../config/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location: ../index.php");
    exit();
}

$capitulo = $_GET['capitulo'] ?? 'final';
$cuestionario = $_GET['cuestionario'] ?? 1;

// 🔥 CONSULTA SEGÚN CAPÍTULO
if($capitulo == "final"){
    $stmt = $conexion->prepare("
    SELECT * FROM preguntas 
    WHERE id_cuestionario=? 
    ORDER BY RAND() LIMIT 70
    ");
    $stmt->bind_param("i",$cuestionario);
}else{
    $stmt = $conexion->prepare("
    SELECT * FROM preguntas 
    WHERE capitulo=? AND id_cuestionario=?
    ");
    $stmt->bind_param("ii",$capitulo,$cuestionario);
}

$stmt->execute();
$result = $stmt->get_result();

// 🔥 GUARDAR EN ARRAY (SOLUCIÓN CLAVE)
$preguntas = [];
while($row = $result->fetch_assoc()){
    $preguntas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Examen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.pregunta-nav button{
    margin:5px;
    width:40px;
    height:40px;
    border-radius:50%;
}

.respondido{
    background:green !important;
    color:white;
}

.activa{
    background:#0d6efd !important;
    color:white;
}
.pregunta-nav button{
    margin:5px;
    width:40px;
    height:40px;
    border-radius:50%;
    border:none;
}

.no-respondido{
    background:red !important;
    color:white;
}

.respondido{
    background:green !important;
    color:white;
}

.activa{
    background:#0d6efd !important;
    color:white;
}

.progress{
    height:20px;
}

</style>
</head>

<body class="bg-light">
<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
<div class="container-fluid">
    <span class="navbar-brand mb-0 h1">
        <i class="bi bi-clipboard-check"></i> Bienvenido <?= $_SESSION['usuario'] ?>
    </span>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Salir
    </a>
</div>
</nav>
<div class="container mt-4">

<h3 class="text-center">
<?php 
if($capitulo == "final"){
    echo "🔥 Examen Final";
}else{
    echo "📘 Capítulo ".$capitulo;
}
?>
</h3>

<div class="d-flex justify-content-between mb-3">
<div id="timer" class="alert alert-danger">20:00</div>
<div class="progress mb-3">
    <div id="barra" class="progress-bar bg-success" style="width:0%">
        0%
    </div>
</div>

<div class="d-flex gap-2">

    <a href="seleccionar_examen.php?cuestionario=<?= $cuestionario ?>" 
       class="btn btn-primary">
        📚 Capítulos
    </a>

    <a href="panel.php" 
       class="btn btn-secondary">
        🏠 Panel
    </a>

</div>
</div>

<!-- 🔢 NAVEGACIÓN -->
<div class="pregunta-nav text-center mb-3">
<?php 
$i=1;
foreach($preguntas as $row){ ?>
<button type="button" id="btn<?= $row['id'] ?>" onclick="ir(<?= $row['id'] ?>)">
<?= $i++ ?>
</button>
<?php } ?>
</div>

<form id="formExamen">

<?php foreach($preguntas as $row){ ?>

<div class="card p-3 mb-3 pregunta" id="p<?= $row['id'] ?>" style="display:none;">
<p><b><?= $row['pregunta'] ?></b></p>

<?php foreach(["A","B","C","D"] as $op){ ?>
<label class="d-block">
<input type="radio" name="r[<?= $row['id'] ?>]" value="<?= $op ?>" onclick="marcar(<?= $row['id'] ?>)">
<?= $op ?>. <?= $row['opcion_'.strtolower($op)] ?>
</label>
<?php } ?>

</div>

<?php } ?>

<button type="button" onclick="enviar()" class="btn btn-success w-100 mt-3">
Finalizar
</button>

</form>

</div>

<script>

// 🔥 MOSTRAR PRIMERA PREGUNTA
let preguntas = document.querySelectorAll(".pregunta");
let total = preguntas.length;

// 👉 Mostrar primera
if(preguntas.length > 0){
    preguntas[0].style.display = "block";
    document.querySelector(".pregunta-nav button").classList.add("activa");
}

// 🔁 IR A PREGUNTA
function ir(id){
    preguntas.forEach(e=>e.style.display="none");

    document.getElementById("p"+id).style.display="block";

    document.querySelectorAll(".pregunta-nav button").forEach(b=>b.classList.remove("activa"));
    document.getElementById("btn"+id).classList.add("activa");
}

// ✅ MARCAR RESPUESTA
function marcar(id){

    let btn = document.getElementById("btn"+id);
    btn.classList.remove("no-respondido");
    btn.classList.add("respondido");

    actualizarProgreso();

    // 🔥 IR AUTOMÁTICO A LA SIGUIENTE
    let botones = Array.from(document.querySelectorAll(".pregunta-nav button"));
    let index = botones.findIndex(b => b.id === "btn"+id);

    if(index < botones.length - 1){
        let siguiente = botones[index+1].id.replace("btn","");
        setTimeout(()=>ir(siguiente),300);
    }
}

// 📊 PROGRESO
function actualizarProgreso(){

    let respondidas = document.querySelectorAll("input[type=radio]:checked").length;
    let porcentaje = Math.round((respondidas / total) * 100);

    let barra = document.getElementById("barra");
    barra.style.width = porcentaje + "%";
    barra.innerHTML = porcentaje + "%";
}

// ⛔ VALIDAR ANTES DE ENVIAR
function validar(){

    let faltan = 0;

    preguntas.forEach(p=>{
        let marcado = p.querySelector("input[type=radio]:checked");

        if(!marcado){
            faltan++;

            let id = p.id.replace("p","");
            document.getElementById("btn"+id).classList.add("no-respondido");
        }
    });

    if(faltan > 0){

        Swal.fire({
            icon:"warning",
            title:"Examen incompleto",
            text:"Te faltan " + faltan + " preguntas",
        });

        // ir a la primera sin responder
        for(let p of preguntas){
            if(!p.querySelector("input:checked")){
                ir(p.id.replace("p",""));
                break;
            }
        }

        return false;
    }

    return true;
}

// 🚀 ENVIAR
function enviar(){

    if(!validar()) return;

    Swal.fire({
        title:"¿Finalizar examen?",
        text:"Ya no podrás cambiar tus respuestas",
        icon:"question",
        showCancelButton:true,
        confirmButtonText:"Sí, finalizar"
    }).then(result=>{
        if(result.isConfirmed){

            let form = new FormData(document.getElementById("formExamen"));

            fetch("procesar_respuesta.php",{
                method:"POST",
                body:form
            })
            .then(res=>res.text())
            .then(data=>{
                Swal.fire({
                    title:"Resultado",
                    html:data,
                    width:800
                }).then(()=>{
                    location.href="panel.php";
                });
            });
        }
    });
}

// ⏱️ TEMPORIZADOR (AUTO ENVÍO)
let tiempo = 1200;

let timer = setInterval(()=>{

    let min = Math.floor(tiempo/60);
    let sec = tiempo%60;

    document.getElementById("timer").innerHTML =
        String(min).padStart(2,'0') + ":" + String(sec).padStart(2,'0');

    tiempo--;

    if(tiempo <= 0){
        clearInterval(timer);

        Swal.fire({
            icon:"info",
            title:"Tiempo terminado",
            text:"Se enviará automáticamente"
        });

        // enviar automático SIN validar
        let form = new FormData(document.getElementById("formExamen"));

        fetch("procesar_respuesta.php",{
            method:"POST",
            body:form
        })
        .then(res=>res.text())
        .then(data=>{
            Swal.fire({
                title:"Resultado",
                html:data,
                width:800
            }).then(()=>{
                location.href="panel.php";
            });
        });
    }

},1000);

// 🔒 BLOQUEAR ATRÁS
history.pushState(null,null,location.href);
window.onpopstate = function(){
    history.go(1);
};

</script>

</body>
</html>
