<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library";

$conn = mysqli_connect($servername, $username, $password, $dbname);
$sql = "CREATE TABLE `users`(
  `SERIAL.NUMBER` INT AUTO_INCREMENT PRIMARY KEY,
   `FULLNAME` VARCHAR(60) NOT NULL,
  `EMAIL` VARCHAR(50),
  `USERNAME` VARCHAR(50) unique,
  `PASS` VARCHAR(10),
  `ROLLTYPE` VARCHAR(10)
  )";
$result = mysqli_query($conn, $sql);
if ($result) {
  echo "created successfully";
}

?>