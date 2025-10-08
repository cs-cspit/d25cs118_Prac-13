<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .dashboard {
      max-width: 900px;
      margin: 60px auto;
      background: #fff;
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    .dashboard h1 {
      color: #c62828;
      margin-bottom: 10px;
    }
    .dashboard p {
      font-size: 18px;
      color: #444;
      margin-bottom: 30px;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
    }
    .card {
      background: #fff5f5;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-6px);
    }
    .card h3 {
      color: #c62828;
      margin-bottom: 10px;
    }
    .logout {
      background: #c62828;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 16px;
      display: inline-block;
      margin-top: 20px;
    }
    .logout:hover {
      background: #a51c1c;
    }
  </style>
</head>
<body>

  <nav class="navbar">
    <div class="nav-logo">My Portal</div>
    <ul class="nav-links">
      <li><a href="dashboard.php" class="active">Dashboard</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h1>
    <p>You have successfully logged in to your account.</p>

    <div class="cards">
      <div class="card">
        <h3>📄 Profile</h3>
        <p>View and update your profile information.</p>
      </div>
      <div class="card">
        <h3>📊 Reports</h3>
        <p>Check your activity and performance stats.</p>
      </div>
      <div class="card">
        <h3>⚙️ Settings</h3>
        <p>Manage your preferences and account options.</p>
      </div>
    </div>

    <a href="logout.php" class="logout">Logout</a>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> My Portal. All rights reserved.
  </footer>

</body>
</html>
