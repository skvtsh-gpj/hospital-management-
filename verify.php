<?php
include("db.php");

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE patients
SET verify='Yes'
WHERE id='$id'
");

header("Location: reception_dashboard.php");
exit();
?>