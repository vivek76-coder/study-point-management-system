    <?php 
    $fullname =  $_GET['name'];
    $contact_number =  $_GET['contact'];
    $emailid =  $_GET['email'];
    $aadharid = $_GET['aadhar'];
    $addr = $_GET['address'];
    $username = $_GET['user'];
    $password = $_GET['pass'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insert Student - Digital Library</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to right, #83a4d4, #b6fbff);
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
      max-width: 600px;
      background: #ffffff;
      margin: 40px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    input, textarea {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0 20px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    input[type="submit"] {
      background: linear-gradient(to right, #36d1dc, #5b86e5);
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      background: linear-gradient(to right, #2980b9, #6dd5fa);
      transform: scale(1.02);
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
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

  <header>
    <div>Insert Student - Digital Library</div>
    <div class="datetime" id="datetime"></div>
  </header>

  <div class="container">
    <h2>UPDATE DATA</h2>
    <form action="updateprocess.php" method="post">
        name
      <input type="text" name="fullname" value="<?php echo $fullname;?>">
      contact_number
      <input type="text" name="contact_number" value="<?php echo $contact_number; ?>">
      email
      <input type="email" name="email" value="<?php echo $emailid; ?>">
      aadhar
      <input type="text" name="aadhaar" value="<?php echo $aadharid; ?>">
      username
      <input type="text" name="username" value="<?php echo $username; ?>">
      password
      <input type="text" name="password" value="<?php echo $password?>">
      address
      <input type="text" name="address" value="<?php echo $addr;?>">
      <input type="submit" value="UPDATE">
    </form>
    <a class="back-link" href="admin-dashboard.html">← Back to Dashboard</a>
  </div>

  <footer>
    © 2025 Digital Library | Insert Student Form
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
