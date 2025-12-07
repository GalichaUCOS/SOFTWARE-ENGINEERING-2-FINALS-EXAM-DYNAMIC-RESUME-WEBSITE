<?php
// public/register.php
require_once __DIR__ . '/../core/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Register - Resume</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <a class="brand" href="index.php">My Resume</a>
  </div>
</header>

<main class="main">
  <div class="auth-container">
    <?php
    $msg = '';
    $msg_type = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullname = trim($_POST['fullname'] ?? '');

        if ($username === '' || $password === '') {
            $msg = 'Username and password are required.';
            $msg_type = 'error';
        } else {
            // check exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username=:u");
            $stmt->execute(['u'=>$username]);
            if ($stmt->fetch()) {
                $msg = 'Username already exists. Please choose a different one.';
                $msg_type = 'error';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare("INSERT INTO users (username, password_hash, fullname) VALUES (:u, :h, :f)");
                $ins->execute(['u'=>$username,'h'=>$hash,'f'=>$fullname]);
                $msg = 'Registration successful! You can now log in.';
                $msg_type = 'success';
            }
        }
    }
    ?>

    <h2>Create Admin Account</h2>
    <p class="auth-subtitle">Register to manage your resume</p>

    <?php if ($msg): ?>
      <div class="notice <?php echo $msg_type ? $msg_type : 'info'; ?>">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <label for="fullname">Full Name</label>
        <input id="fullname" name="fullname" type="text" placeholder="John Doe" autofocus>
      </div>

      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required placeholder="Enter your username">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required placeholder="Create a strong password">
      </div>

      <button type="submit">Register Account</button>
    </form>

    <div class="auth-links">
      <a href="login.php">Already have an account? Sign in here</a>
      <a href="index.php">Return to resume</a>
    </div>
  </div>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>
