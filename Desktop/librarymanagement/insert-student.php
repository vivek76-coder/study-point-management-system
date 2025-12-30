<?php
       $servername = "localhost";
       $username = "root";
       $password = "";
       $dbname = "library";
       
       $conn = mysqli_connect($servername, $username, $password, $dbname);
       if ($conn->connect_error) {
         die("Connection failed: " . $conn->connect_error);
       }
       echo $name = $_POST['fullname'];
       echo $contact = $_POST['contact'];
       echo $email = $_POST['email'];
       echo $aadhar = $_POST['aadhar'];
       echo $user = $_POST['username'];
       echo $pass = $_POST['password'];
       echo $roll = $_POST['roll'];
       echo $address = $_POST['address'];
 $sql = "INSERT INTO students(FULLNAME,CONTACT_NUMBER,EMAIL,AADHARNUMBER,ADDRESS,USERNAME,PASS,ROLLTYPE) VALUES ('$name','$contact','$email','$aadhar','$address','$user','$pass','$roll')";
 $result = mysqli_query($conn,$sql);
 if($result){
    header('location:admin-dashboard.html');
 }
       
?>