<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Hospital Queue Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef3f8;
    font-family:Arial, Helvetica, sans-serif;
}

.main-box{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:700px;
    border:none;
    border-radius:15px;
}

.card-header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:25px;
}

.card-header h2{
    margin:0;
    font-weight:bold;
}

.card-body{
    padding:35px;
}

.btn{
    padding:12px;
    font-size:17px;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#666;
}

#datetime{
    text-align:center;
    margin-top:15px;
    color:#0d6efd;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container main-box">

<div class="card shadow-lg">

<div class="card-header">

<h2>Smart Hospital Queue Management System</h2>

<p class="mb-0">
Digital Patient Queue Management
</p>

</div>

<div class="card-body">

<div id="datetime"></div>

<div class="d-grid gap-3 mt-4">

<a href="register.php" class="btn btn-success">
Patient Registration
</a>

<a href="patient_status.php" class="btn btn-info text-white">
Patient Status
</a>

<a href="loging.php" class="btn btn-warning">
Staff Login
</a>

</div>

<div class="footer">

<hr>

Copyright © 2026

</div>

</div>

</div>

</div>

<script>

function updateDateTime()
{
    const now = new Date();

    document.getElementById("datetime").innerHTML =
    now.toLocaleDateString('en-GB')
    +" | "+
    now.toLocaleTimeString();
}

updateDateTime();

setInterval(updateDateTime,1000);

</script>

</body>

</html>