<?php
 include 'database.php';
 if(isset($_POST['login'])){
    $user = $_POST['userid'];
    $pass = $_POST['password'];
    $sql = "select * from students where USERNAME = '$user'and PASS = '$pass'";
    $check = mysqli_query($conn,$sql);
    if(mysqli_num_rows($check)>0){
        header("location:studentprofile.php");
    }else{
        header("location:student.html");
    }

 }
?>