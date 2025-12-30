<?php
$conn = mysqli_connect("localhost","root","","library");

$name = $_POST['fullname'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];
$sql = "INSERT INTO users(FULLNAME,EMAIL,USERNAME,PASS,ROLLTYPE) VALUES('$name','$email','$username','$password','$role')";
$result = mysqli_query($conn, $sql);
if($result){
    header('location:index.html');
}
?>