<?php
include("db.php");

$id = $_GET['id'];

// पहले सभी मरीज हटाओ
mysqli_query($conn,"UPDATE patients SET doctor_display='No'");

// फिर सिर्फ चुने हुए मरीज को Doctor Screen पर भेजो
mysqli_query($conn,"UPDATE patients SET doctor_display='Yes' WHERE id='$id'");

header("Location: reception_dashboard.php");
exit();
?>