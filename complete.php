<?php
include("db.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE patients SET status='Completed' WHERE id='$id'");

header("Location: doctor_dashboard.php");
exit();
?>