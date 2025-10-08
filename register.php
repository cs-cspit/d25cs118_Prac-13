<?php include 'db.php'; ?>

<?php
$regMsg = '';
if (!isset($_SESSION['captcha']) || isset($_GET['refresh'])) {
    $_SESSION['captcha'] = substr(str_shuffle('ABCDEFGHKMNPQRSTUVWXYZ23456789'), 0, 6);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username']);
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';

    if (!preg_match('/^[A-Za-z ]{3,}$/', $name)) {
        $regMsg = "Enter a valid name (min 3 letters).";
    } elseif (strlen($password) < 8) {
        $regMsg = "Password must be at least 8 characters.";
    } elseif (strcasecmp($captcha, $_SESSION['captcha']) != 0) {
        $regMsg = "Wrong CAPTCHA.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $hash);
        if ($stmt->execute()) {
            $regMsg = "✅ Registration Successful!";
        } else {
            $regMsg = "Username already exists!";
        }
        $stmt->close();
        $_SESSION['captcha'] = substr(str_shuffle('ABCDEFGHKMNPQRSTUVWXYZ23456789'), 0, 6);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Register</title>
</head>
<body class="auth-body">
  <div class="auth-container">
    <h2>Create Account</h2>
    <form>
      <input type="text" placeholder="Full Name" required>
      <input type="password" placeholder="Password" required>

      <div>
        <span class="captcha">ZK56PQ</span>
        <a href="#" class="refresh">Refresh</a>
      </div>

      <input type="text" placeholder="Enter CAPTCHA" required>
      <button type="submit" class="btn">Register</button>
    </form>
    <p class="message">Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
