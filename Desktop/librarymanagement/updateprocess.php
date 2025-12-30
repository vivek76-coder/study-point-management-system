<?php
include 'database.php';
$name =$_POST['fullname'];
$contact = $_POST['contact_number'];
$email = $_POST['email'];
$aadhar = $_POST['aadhaar'];
$user = $_POST['username'];
$pass = $_POST['password'];
$address = $_POST['address'];
$sql = "UPDATE students set FULLNAME = '$name', CONTACT_NUMBER = '$contact', EMAIL = '$email', AADHARNUMBER = '$aadhar', ADDRESS = '$address', USERNAME = '$user', PASS = '$pass' WHERE AADHARNUMBER = '$aadhar'";
$result = mysqli_query($conn,$sql);
if($result){
    header('location:admin-dashboard.html');
}

?>