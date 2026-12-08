<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("db.php");

/* Dashboard Cards */

$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM patients"));

$waiting = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM patients WHERE status='Waiting'"));

$completed = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM patients WHERE status='Completed'"));

/* Search */

if(isset($_GET['search']) && $_GET['search']!="")
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $result = mysqli_query($conn,"
    SELECT *
    FROM patients
    WHERE doctor_display='Yes'
    AND
    (
        patient_name LIKE '%$search%'
        OR
        token_number LIKE '%$search%'
    )
    ORDER BY id DESC
    ");
}
else
{
    $result = mysqli_query($conn,"
    SELECT *
    FROM patients
    WHERE doctor_display='Yes'
    ORDER BY id DESC
    ");
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

body{
    margin:0;
    background:#eef3f8;
    font-family:Arial, Helvetica, sans-serif;
}

.header{
    background:#0d6efd;
    color:#fff;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    margin:0;
    font-size:28px;
}

.logout-btn{
    background:#dc3545;
    color:#fff;
    padding:8px 18px;
    text-decoration:none;
    border-radius:6px;
}

.logout-btn:hover{
    background:#bb2d3b;
    color:#fff;
}

.container-box{
    width:95%;
    margin:25px auto;
}

.cards{
    display:flex;
    gap:20px;
    margin-bottom:25px;
}

.card-box{
    flex:1;
    background:#fff;
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.card-box h5{
    margin-bottom:10px;
}

.card-box h2{
    color:#0d6efd;
    margin:0;
}

.search-box{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
    margin-bottom:20px;
}

</style>

</head>

<body>

<div class="header">

<h2>Admin Dashboard</h2>

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

<div class="container-box">

<div class="cards">

<div class="card-box">
<h5>Total Patients</h5>
<h2><?php echo $total; ?></h2>
</div>

<div class="card-box">
<h5>Waiting Patients</h5>
<h2><?php echo $waiting; ?></h2>
</div>

<div class="card-box">
<h5>Completed Patients</h5>
<h2><?php echo $completed; ?></h2>
</div>

</div>

<div class="search-box">

<form method="GET">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Patient Name or Token Number">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">
Search
</button>

</div>

</div>

</form>

</div>

<table class="table table-bordered table-hover bg-white shadow">

<thead class="table-primary">

<tr>

<th>Token</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Mobile</th>
<th>Registration ID</th>
<th>Department</th>
<th>Room No.</th>
<th>Problem</th>
<th>Status</th>
<th>Delete</th>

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

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['mobile']; ?></td>

<td><?php echo $row['registration_id']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['room_number']; ?></td>

<td><?php echo $row['problem']; ?></td>

<td>

<?php

if($row['status']=="Waiting")
{
    echo "<span class='badge bg-warning text-dark'>Waiting</span>";
}
else
{
    echo "<span class='badge bg-success'>Completed</span>";
}

?>

</td>

<td>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this patient?')">

Delete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

<script>

function updateDateTime(){

const now = new Date();

document.title =
"Admin Dashboard | " +
now.toLocaleTimeString();

}

setInterval(updateDateTime,1000);

</script>

</body>

</html>