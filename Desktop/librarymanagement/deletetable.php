<?php
include 'database.php';
$sql = "drop table students";
$result = mysqli_query($conn,$sql);
if($result){
    echo "deleted successfully";
}
?>