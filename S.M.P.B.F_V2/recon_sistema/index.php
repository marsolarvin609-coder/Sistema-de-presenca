<!DOCTYPE html>
<html lang="pt-pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Capturar Rosto - ESCOLA +</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<style>
:root {
    --cor-primaria:#2c3e50;
    --cor-destaque:#3498db;
    --cor-fundo:#f4f7f6;
    --cor-branco:#ffffff;
}

*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins}

body{
background:var(--cor-fundo);
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
}

.camera-container{
background:#fff;
padding:30px;
border-radius:20px;
width:100%;
max-width:500px;
text-align:center;
box-shadow:0 15px 35px rgba(0,0,0,.1);
}

.viewport{
width:100%;
aspect-ratio:4/3;
background:#000;
border-radius:15px;
position:relative;
overflow:hidden;
margin-bottom:25px;
}

.face-guide{
position:absolute;
top:50%;
left:50%;
transform:translate(-50%,-50%);
width:220px;
height:280px;
border:3px solid var(--cor-destaque);
border-radius:50%;
pointer-events:none;
}

#video{
width:100%;
height:100%;
object-fit:cover;
transform:scaleX(-1);
}

.loading-overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,.6);
color:white;
display:none;
align-items:center;
justify-content:center;
z-index:10;
}

.btn-capture{
width:100%;
padding:15px;
border:none;
border-radius:12px;
background:var(--cor-destaque);
color:white;
font-weight:600;
cursor:pointer;
}
</style>
</head>

<body>

<div class="camera-container">

<h2><i class="fas fa-camera"></i> Captura de Rosto</h2>

<div class="viewport">
<div id="loader" class="loading-overlay">Processando...</div>
<video id="video" autoplay muted playsinline></video>
<div class="face-guide"></div>
</div>

<button id="btn-snap" class="btn-capture">
<i class="fas fa-circle"></i> Tirar Foto
</button>

</div>

<script>

const video=document.getElementById('video');
const btn=document.getElementById('btn-snap');
const loader=document.getElementById('loader');

async function setup(){

loader.style.display='flex';

await faceapi.nets.ssdMobilenetv1.loadFromUri('models');
await faceapi.nets.faceLandmark68Net.loadFromUri('models');
await faceapi.nets.faceRecognitionNet.loadFromUri('models');

const stream=await navigator.mediaDevices.getUserMedia({video:true});
video.srcObject=stream;

loader.style.display='none';
}

async function capturar(){

loader.style.display='flex';

const result=await faceapi
.detectSingleFace(video)
.withFaceLandmarks()
.withFaceDescriptor();

if(!result){
alert("Rosto não detectado");
loader.style.display='none';
return;
}

const dados={descriptor:Array.from(result.descriptor)};

const res=await fetch("../controllers/salvar_bio.php",{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify(dados)
});

const json=await res.json();

if(json.status==="sucesso"){
window.location.href="../views/criar_formandos.php";
}else{
alert("Erro ao salvar biometria");
}

loader.style.display='none';
}

btn.addEventListener('click',capturar);

setup();

</script>

</body>
</html>
