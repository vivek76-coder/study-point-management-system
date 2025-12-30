<?php
include 'database.php';
$adhar = $_GET['aadhar'];
$sql = "DELETE FROM students WHERE AADHARNUMBER = '$adhar'";
$result = mysqli_query($conn,$sql);
if($result){
    header('location:admin-dashboard.html');
}

?>