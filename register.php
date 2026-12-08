<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $age = mysqli_real_escape_string($conn,$_POST['age']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $department = mysqli_real_escape_string($conn,$_POST['department']);
    $problem = mysqli_real_escape_string($conn,$_POST['problem']);

    switch($department)
    {
        case "General Medicine":
            $room="101";
            break;

        case "Dental":
            $room="102";
            break;

        case "Eye":
            $room="103";
            break;

        case "Orthopedic":
            $room="104";
            break;

        case "Cardiology":
            $room="105";
            break;

        case "ENT":
            $room="106";
            break;

        default:
            $room="100";
    }

    $sql="INSERT INTO patients
    (patient_name,age,gender,mobile,department,problem,status)
    VALUES
    ('$name','$age','$gender','$mobile','$department','$problem','Waiting')";

    if(mysqli_query($conn,$sql))
    {
        $id=mysqli_insert_id($conn);

        $registration_id="REG".str_pad($id,4,"0",STR_PAD_LEFT);

        $token="T".str_pad($id,3,"0",STR_PAD_LEFT);

        $qr=$registration_id;

        mysqli_query($conn,"
        UPDATE patients
        SET
        registration_id='$registration_id',
        token_number='$token',
        room_number='$room',
        qr_code='$qr'
        WHERE id='$id'
        ");
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Patient Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef4ff;
}

.card{
    max-width:700px;
    margin:40px auto;
    border-radius:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white text-center">

<h2>🏥 Smart Hospital Management System</h2>

<h5>Patient Registration</h5>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Patient Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="row">

<div class="col-md-6">
<label>Age</label>
<input type="number" name="age" class="form-control" required>
</div>

<div class="col-md-6">
<label>Gender</label>

<select name="gender" class="form-select" required>

<option value="">Select Gender</option>

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

</div>

</div>

<br>

<div class="mb-3">

<label>Mobile Number</label>

<input type="text"
name="mobile"
maxlength="10"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Department</label>

<select
name="department"
class="form-select"
required>

<option value="">Select Department</option>

<option>General Medicine</option>

<option>Dental</option>

<option>Eye</option>

<option>Orthopedic</option>

<option>Cardiology</option>

<option>ENT</option>

</select>

</div>

<div class="mb-3">

<label>Problem</label>

<textarea
name="problem"
rows="4"
class="form-control"
required></textarea>

</div>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Book Token

</button>

</form>

</div>

</div>

</div>

</body>
</html>