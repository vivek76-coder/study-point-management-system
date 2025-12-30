

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Show Students - Digital Library</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #9face6);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background-color: #2c3e50;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 40px;
      font-size: 22px;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .datetime {
      font-size: 16px;
      font-weight: normal;
    }

    footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 12px 0;
      margin-top: auto;
      font-size: 14px;
    }

    .container {
      padding: 40px 20px;
      width: 90%;
      max-width: 1000px;
      margin-left: 5%;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 14px 20px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #3498db;
      color: white;
      font-size: 18px;
    }

    tr:hover {
      background-color: #f0f8ff;
      transition: 0.3s;
    }

    .back-link {
      display: block;
      text-align: center;
      margin: 30px auto 0;
      text-decoration: none;
      color: #2980b9;
      font-weight: bold;
      transition: color 0.2s;
    }

    .back-link:hover {
      color: #1a5276;
    }
  </style>
</head>
<body>

  <header>
    <div>Show Students - Digital Library</div>
    <div class="datetime" id="datetime"></div>
  </header>

  <div class="container">
    <h2>Registered Students</h2>
    <table>
        <tr>
          <th>Full Name</th>
          <th>Contact</th>
          <th>Email</th>
          <th>AADHAR_NUMBER</th>
          <th>ADDRESS</th>
          <th>USERNAME</th>
          <th>PASSWORD</th>
          <th>UPDATE</th>
          <th>DELETE</th>
        </tr>
        <?php
          include 'database.php';

          $sql = "SELECT *FROM students";  // Adjust table/column names
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                  <tr>
                      <td><?php echo $row['FULLNAME']; ?></td>
                      <td><?php echo $row['CONTACT_NUMBER']; ?></td>
                      <td><?php echo $row['EMAIL']; ?></td>
                      <td><?php echo $row['AADHARNUMBER']; ?></td>
                      <td><?php echo $row['ADDRESS']; ?></td>
                      <td><?php echo $row['USERNAME']; ?></td>
                      <td><?php echo $row['PASS']; ?></td>
                      <td><a href="updatedata.php?name=<?php echo $row['FULLNAME']; ?>&contact=<?php echo $row['CONTACT_NUMBER']; ?>&email=<?php echo $row['EMAIL']; ?>&aadhar=<?php echo $row['AADHARNUMBER']; ?>&address=<?php echo $row['ADDRESS']; ?>&user=<?php echo $row['USERNAME']; ?>&pass=<?php echo $row['PASS']; ?>">update</a></td>
                      <td><a href="delete.php?aadhar=<?php echo $row['AADHARNUMBER']; ?>">delete</a></td>
                    </tr>";
           <?php }  
          } else {
            echo "<tr><td colspan='5'>No students found.</td></tr>";
          }

          $conn->close();
        ?>
    </table>
    <a class="back-link" href="admin-dashboard.html">← Back to Dashboard</a>
  </div>

  <footer>
    © 2025 Digital Library | Show Student Data
  </footer>

  <script>
    function updateDateTime() {
      const now = new Date();
      const date = now.toLocaleDateString();
      const time = now.toLocaleTimeString();
      document.getElementById('datetime').textContent = `${date} | ${time}`;
    }

    setInterval(updateDateTime, 1000);
    updateDateTime();
  </script>

</body>
</html>