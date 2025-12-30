<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library";

$conn = mysqli_connect($servername, $username, $password, $dbname);
$sql = "CREATE TABLE `students`(
  `FULLNAME` VARCHAR(60) NOT NULL,
  `CONTACT_NUMBER` INT(20),
  `EMAIL` VARCHAR(50),
  `AADHARNUMBER` INT(20) PRIMARY KEY,
  `ADDRESS` VARCHAR(50) NOT NULL,
  `USERNAME` VARCHAR(50) unique,
  `PASS` VARCHAR(10),
  `ROLLTYPE` VARCHAR(10)
  )";
$result = mysqli_query($conn, $sql);
if ($result) {
  echo "created successfully";
}

?>