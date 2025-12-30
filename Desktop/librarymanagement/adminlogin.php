<?php 
  include 'database.php';
  if (isset($_POST['login'])){
      $username = $_POST["user"];
        $password = $_POST["pass"];
    $sql = "select * from users where USERNAME = '$username' and PASS = '$password'";
    $check = mysqli_query($conn,$sql);
    if(mysqli_num_rows($check)>0){
        header('location:admin-dashboard.html');
    } else {
        header('location:loginprocess.html');
    }
  }
?>