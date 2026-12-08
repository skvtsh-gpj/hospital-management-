<?php
include("db.php");

$query = mysqli_query($conn, "
SELECT *
FROM patients
WHERE doctor_display='Yes'
AND status='Waiting'
LIMIT 1
");

$current = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta http-equiv="refresh" content="5">

<title>Doctor Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Arial, Helvetica, sans-serif;
}

.dashboard{
    width:700px;
    margin:60px auto;
}

.card{
    border:none;
    border-radius:12px;
}

.card-header{
    background:#0d6efd;
    color:#fff;
    text-align:center;
    font-size:28px;
    font-weight:bold;
    padding:18px;
}

.table th{
    width:35%;
    background:#f8f9fa;
}

.table td{
    font-weight:500;
}

.footer{
    text-align:center;
    color:#777;
    margin-top:20px;
}

</style>

</head>

<body>

<div class="dashboard">

<div class="card shadow">

<div class="card-header">
Doctor Dashboard
</div>

<div class="card-body">

<?php
if($current)
{
?>

<h4 class="mb-4">Current Patient</h4>

<table class="table table-bordered">

<tr>
<th>Patient Name</th>
<td><?php echo $current['patient_name']; ?></td>
</tr>

<tr>
<th>Age</th>
<td><?php echo $current['age']; ?> Years</td>
</tr>

<tr>
<th>Gender</th>
<td><?php echo $current['gender']; ?></td>
</tr>

<tr>
<th>Problem</th>
<td><?php echo $current['problem']; ?></td>
</tr>

</table>

<?php
}
else
{
?>

<div class="alert alert-secondary text-center">
No Patient Available
</div>

<?php
}
?>

<div class="text-end">

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</div>

<div class="footer">

Smart Hospital Queue Management System

</div>

</div>

</body>

</html>