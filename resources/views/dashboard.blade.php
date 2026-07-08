<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Monitoring Perangkat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#ECECEC;
    font-family:'Segoe UI',sans-serif;
}

/* HEADER */

.navbar-custom{
    background:#E30613;
    height:80px;
}

.logo-title{
    color:white;
    font-size:24px;
    font-weight:700;
}

.nav-link{
    color:white !important;
    font-size:18px;
    margin-left:35px;
}

.active-menu{
    border-bottom:4px solid white;
    padding-bottom:8px;
}

/* CARD */

.chart-card{
    background:white;
    border-radius:25px;
    padding:20px;
    margin-top:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.chart-title{
    font-size:18px;
    font-weight:700;
    margin-bottom:20px;
}

/* CHART */

.chart-container{
    height:220px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom">

<div class="container-fluid px-4">

<span class="logo-title">
Monitoring Perangkat Pelanggan
</span>

<div class="ms-auto">

<a href="{{ route('dashboard') }}"
class="nav-link d-inline active-menu">
Dashboard
</a>

<a href="{{ route('data-perangkat') }}"
class="nav-link d-inline">
Data Perangkat
</a>

<a href="{{ route('logout') }}"
class="nav-link d-inline">
Logout

</div>

</div>

</nav>

<div class="container-fluid px-4">

<!-- GRAFIK STATUS -->

<div class="chart-card">

<h4 class="chart-title">
Grafik Berdasarkan Status Perangkat
</h4>

<div class="chart-container">
<canvas id="statusChart"></canvas>
</div>

</div>

<!-- GRAFIK JENIS -->

<div class="chart-card">

<h4 class="chart-title">
Grafik Berdasarkan Jenis Perangkat
</h4>

<div class="chart-container">
<canvas id="jenisChart"></canvas>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/* STATUS */

new Chart(document.getElementById('statusChart'),{

type:'bar',

data:{
labels:['OK','NO OK'],

datasets:[{
data:[23,12],
backgroundColor:[
'#58D26A',
'#E05252'
],
borderRadius:10,
barThickness:100
}]
},

options:{
plugins:{
legend:{
display:false
}
},
scales:{
y:{
beginAtZero:true,
max:30
}
}
}

});


/* JENIS */

new Chart(document.getElementById('jenisChart'),{

type:'bar',

data:{
labels:[
'ONT',
'STB',
'ROUTER'
],

datasets:[{

data:[23,13,7],

backgroundColor:[
'#5D9AE4',
'#5D9AE4',
'#5D9AE4'
],

borderRadius:10,
barThickness:100

}]
},

options:{
plugins:{
legend:{
display:false
}
},
scales:{
y:{
beginAtZero:true,
max:30
}
}
}

});

</script>

</body>
</html>