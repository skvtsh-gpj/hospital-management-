<?php
include("db.php");

$id = $_GET['id'];

$sql = "DELETE FROM patients WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
    header("Location: admin_dashboard.php");
}
else
{
    echo "Delete Failed!";
}
?>