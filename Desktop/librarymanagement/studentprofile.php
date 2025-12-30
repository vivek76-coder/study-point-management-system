<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile - Digital Library</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #8EC5FC, #E0C3FC);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .profile-box {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 500px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    .info {
      font-size: 18px;
      margin-bottom: 15px;
      color: #34495e;
    }

    .info span {
      font-weight: bold;
      color: #2c3e50;
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      text-decoration: none;
      color: #2980b9;
      font-weight: bold;
    }

    .back-link:hover {
      color: #1a5276;
    }
  </style>
</head>
<body>

  <div class="profile-box">
    <h2>Student Profile</h2>
    <?php
    include 'database.php';

    $sql = "SELECT *FROM students";  // Adjust table/column names
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          ?>
          <div class="info"><span>Full Name:</span> <?php echo $row['FULLNAME']; ?></div>
          <div class="info"><span>Contact:</span> <?php echo $row['CONTACT_NUMBER']; ?></div>
          <div class="info"><span>Email:</span> <?php echo $row['EMAIL']; ?></div>
          <div class="info"><span>Aadhaar:</span> <?php echo $row['AADHARNUMBER']; ?></div>
          <div class="info"><span>Address:</span><?php echo $row['ADDRESS']; ?></div>
          <div class="info"><span>Username:</span><?php echo $row['USERNAME']; ?></div>
          <div class="info"><span>PASSWORD</span><?php echo $row['PASS']; ?></div>
          <a class="back-link" href="student.html">← Logout</a>
        </div>
     <?php }  
    } else {
      echo "<tr><td colspan='5'>No students found.</td></tr>";
    }

    $conn->close();
  ?>

</body>
</html>
