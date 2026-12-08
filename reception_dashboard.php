<?php
include("db.php");

if(isset($_GET['token']) && $_GET['token']!="")
{
    $token = mysqli_real_escape_string($conn,$_GET['token']);

    $result = mysqli_query($conn,"
    SELECT *
    FROM patients
    WHERE token_number='$token'
    AND status='Waiting'
    ");
}
else
{
    $result = mysqli_query($conn,"
    SELECT *
    FROM patients
    WHERE status='Waiting'
    ORDER BY id DESC
    ");
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Reception Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef3f8;
}

.card{
    border:none;
    border-radius:12px;
}

.card-header{
    background:#0d6efd;
    color:white;
    font-size:28px;
    font-weight:bold;
    text-align:center;
    padding:15px;
}

.table th{
    background:#0d6efd;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
    text-align:center;
}

.btn{
    border-radius:6px;
}

.footer{
    text-align:center;
    margin-top:20px;
    color:#666;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header">
Reception Dashboard
</div>

<div class="card-body">
    <form method="GET" class="row mb-3">

<div class="col-md-4">
<input type="text" name="token" class="form-control"
placeholder="Enter Token Number"
value="<?php echo isset($_GET['token']) ? $_GET['token'] : ''; ?>">
</div>

<div class="col-md-2">
<button type="submit" class="btn btn-primary">
Search
</button>
</div>

</form>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Token</th>
<th>Patient Name</th>
<th>Department</th>
<th>Room</th>
<th>Verify</th>
<th>Send</th>
<th>Complete</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['token_number']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['room_number']; ?></td>

<!-- Verify Column -->
<td>

<?php
if($row['verify']=="No")
{
?>

<a href="verify.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Verify
</a>

<?php
}
else
{
?>

<span class="badge bg-success">
Verified
</span>

<?php
}
?>

</td>

<!-- Send Column -->
<td>

<?php
if($row['verify']=="Yes")
{
?>

<a href="send_to_doctor.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
Send
</a>

<?php
}
else
{
?>

<button class="btn btn-secondary btn-sm" disabled>
Send
</button>

<?php
}
?>

</td>

<!-- Complete Column -->
<td>

<a href="complete.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Are you sure you want to complete this patient?')">

Complete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

<div class="footer">

Smart Hospital Queue Management System

</div>

</div>

</body>

</html>