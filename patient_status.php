<?php
include("db.php");

$data = "";

if(isset($_POST['search']))
{
    $token = $_POST['token'];

    $result = mysqli_query($conn,"SELECT * FROM patients WHERE token_number='$token'");

    if(mysqli_num_rows($result)>0)
    {
        $data = mysqli_fetch_assoc($result);
    }
    else
    {
        echo "<script>alert('Invalid Token Number');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Token Status</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.box{
    width:600px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px gray;
}

input{
    width:90%;
    padding:10px;
    margin:10px;
}

button{
    padding:10px 20px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:5px;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

td{
    border:1px solid #ddd;
    padding:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>🏥 Check Token Status</h2>

<form method="POST">

<input type="text" name="token" placeholder="Enter Token Number (Example T001)" required>

<button type="submit" name="search" class="btn btn-primary w-100">
🔍 Search Token
</button>

</form>

<?php
if($data!="")
{
?>

<table>

<tr>
<td><b>Token</b></td>
<td><?php echo $data['token_number']; ?></td>
</tr>

<tr>
<td><b>Patient Name</b></td>
<td><?php echo $data['patient_name']; ?></td>
</tr>

<tr>
<td><b>Department</b></td>
<tr>
<td><b>Registration ID</b></td>
<td><?php echo $data['registration_id']; ?></td>
</tr>

<tr>
<td><b>Room Number</b></td>
<td><?php echo $data['room_number']; ?></td>
</tr>
<td><?php echo $data['department']; ?></td>
</tr>

<tr>
<td><b>Status</b></td>
<td><?php echo $data['status']; ?></td>
</tr>

</table>

<?php
}
?>

</div>

</body>
</html>