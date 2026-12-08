<?php
session_start();
include("db.php");

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = mysqli_real_escape_string($conn,$_POST['password']);

    $query = mysqli_query($conn,"
    SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    if(mysqli_num_rows($query)>0)
    {
        $row = mysqli_fetch_assoc($query);

        if($row['role']=="admin")
        {
            $_SESSION['admin']=$username;
            header("Location: admin_dashboard.php");
        }
        elseif($row['role']=="doctor")
        {
            $_SESSION['doctor']=$username;
            header("Location: doctor_dashboard.php");
        }
        elseif($row['role']=="reception")
        {
            $_SESSION['reception']=$username;
            header("Location: reception_dashboard.php");
        }

        exit();
    }
    else
    {
        $error="Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Hospital Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef3f8;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
}

.login-box{
    width:420px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
}

.header{
    background:#0d6efd;
    color:#fff;
    text-align:center;
    padding:20px;
    border-radius:12px 12px 0 0;
}

.body{
    padding:30px;
}

</style>

</head>

<body>

<div class="login-box">

<div class="header">

<h3>Smart Hospital Queue Management System</h3>

<p>User Login</p>

</div>

<div class="body">

<?php
if(isset($error))
{
?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<div class="input-group">

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="showPassword()">

Show

</button>

</div>

</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

<script>

function showPassword()
{
    var x=document.getElementById("password");

    if(x.type==="password")
    {
        x.type="text";
    }
    else
    {
        x.type="password";
    }
}

</script>

</body>
</html>