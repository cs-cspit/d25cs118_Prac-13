<?php
session_start();
include 'db.php';

$logMsg = '';

if (!isset($_SESSION['captcha']) || isset($_GET['refresh'])) {
    $_SESSION['captcha'] = substr(str_shuffle('ABCDEFGHKMNPQRSTUVWXYZ23456789'), 0, 6);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';

    if (!preg_match('/^[A-Za-z ]{3,}$/', $username)) {
        $logMsg = "Invalid username.";
    } elseif (strlen($password) < 8) {
        $logMsg = "Password must be at least 8 characters.";
    } elseif (strcasecmp($captcha, $_SESSION['captcha']) != 0) {
        $logMsg = "Wrong CAPTCHA.";
    } else {
        $stmt = $db->prepare("SELECT password FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($h);
        if ($stmt->fetch() && password_verify($password, $h)) {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $logMsg = "Invalid credentials!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
/* ==========================
   AUTH PAGE STYLES
========================== */
body.auth-body {
  background: linear-gradient(to right, #ffebee, #ffcdd2);
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
  font-family: "Segoe UI", sans-serif;
}

.auth-container {
  background: #fff;
  padding: 50px 60px;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  width: 400px;
  text-align: center;
  animation: fadeIn 0.6s ease;
}

.auth-container h2 {
  color: #c62828;
  margin-bottom: 25px;
  font-size: 28px;
  font-weight: 600;
}

.auth-container form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.auth-container input[type="text"],
.auth-container input[type="password"] {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background: #fff5f5;
  color: #c62828;
  outline: none;
  transition: 0.3s;
}

.auth-container input:focus {
  border-color: #c62828;
  box-shadow: 0 0 0 2px rgba(198, 40, 40, 0.2);
}

/* CAPTCHA */
.captcha {
  display: inline-block;
  background: #fff3f3;
  border: 1px dashed #c62828;
  padding: 6px 16px;
  letter-spacing: 0.2em;
  border-radius: 8px;
  font-weight: bold;
  color: #c62828;
}

.refresh {
  text-decoration: none;
  color: #c62828;
  font-size: 14px;
  margin-left: 10px;
}

.refresh:hover {
  color: #a51c1c;
  text-decoration: underline;
}

/* Button */
.btn {
  background: #c62828;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 8px;
  font-size: 18px;
  cursor: pointer;
  transition: background 0.3s;
}

.btn:hover {
  background: #a51c1c;
}

.message {
  color: #c62828;
  font-size: 15px;
  margin-top: 10px;
}

.message a {
  color: #c62828;
  text-decoration: none;
  font-weight: 600;
}

.message a:hover {
  text-decoration: underline;
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 480px) {
  .auth-container {
    width: 90%;
    padding: 40px 20px;
  }
}
  </style>
</head>
<body class="auth-body">

  <div class="auth-container">
    <h2>Login</h2>

    <form method="POST" action="">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>

      <div>
        <span class="captcha"><?php echo $_SESSION['captcha']; ?></span>
        <a href="?refresh=1" class="refresh">Refresh</a>
      </div>

      <input type="text" name="captcha" placeholder="Enter CAPTCHA" required>
      <button type="submit" class="btn">Login</button>
    </form>

    <?php if ($logMsg): ?>
      <p class="message"><?php echo $logMsg; ?></p>
    <?php endif; ?>

    <p class="message">Don’t have an account? <a href="register.php">Register</a></p>
  </div>

</body>
</html>
