
<!DOCTYPE html>
<html>

<head>

<title>Dashboard Temps Réel</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:linear-gradient(135deg,#667eea,#764ba2);
font-family:Arial;
margin:0;
}

.container{
width:1200px;
margin:auto;
padding-top:20px;
}

/* CARTES */
.cards{
display:flex;
gap:20px;
margin-bottom:20px;
}

.card{

flex:1;
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
text-align:center;
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card h2{
margin:0;
font-size:35px;
color:#667eea;
}

.card p{
margin:5px;
color:gray;
}

/* GRAPHIQUES */

.graph{
background:white;
padding:20px;
margin-bottom:20px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="container">

<div class="cards">

<div class="card">
<h2 id="total">0</h2>
<p>Total étudiants</p>
</div>

<div class="card">
<h2 id="filieres">0</h2>
<p>Nombre filières</p>
</div>

<div class="card">
<h2 id="annees">0</h2>
<p>Nombre années</p>
</div>

</div>

<div class="graph">
<canvas id="chart1"></canvas>
</div>

<div class="graph">
<canvas id="chart2"></canvas>
</div>

</div>

<script>

let chart1 = new Chart(document.getElementById("chart1"),{

type:"bar",

data:{
labels:[],
datasets:[{
label:"Étudiants par filière",
data:[],
backgroundColor:"#667eea"
}]
}

});


let chart2 = new Chart(document.getElementById("chart2"),{

type:"line",

data:{
labels:[],
datasets:[{
label:"Inscriptions par année",
data:[],
borderColor:"#f54ea2",
backgroundColor:"rgba(245,78,162,0.2)",
fill:true
}]
}

});


function loadStats(){

fetch("stats_mongo.php")

.then(response=>response.json())

.then(data=>{

// cartes
document.getElementById("total").innerText=data.total;
document.getElementById("filieres").innerText=data.filiere_labels.length;
document.getElementById("annees").innerText=data.annee_labels.length;


// chart filiere
chart1.data.labels=data.filiere_labels;
chart1.data.datasets[0].data=data.filiere_data;
chart1.update();


// chart annee
chart2.data.labels=data.annee_labels;
chart2.data.datasets[0].data=data.annee_data;
chart2.update();

});

}

// temps réel
setInterval(loadStats,2000);

loadStats();

</script>

</body>
</html>