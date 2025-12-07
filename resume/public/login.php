<?php
// public/login.php
require_once __DIR__ . '/../core/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login - Resume</title>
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
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $msg = 'Username and password required.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
            $stmt->execute(['u'=>$username]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: ../admin/admin.php');
                exit;
            } else {
                $msg = 'Invalid credentials.';
            }
        }
    }
    ?>

    <h2>Admin Login</h2>
    <p class="auth-subtitle">Sign in to your account</p>

    <?php if ($msg): ?>
      <div class="notice <?php echo strpos($msg, 'Invalid') !== false ? 'error' : ''; ?>">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required placeholder="Enter your username" autofocus>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required placeholder="Enter your password">
      </div>

      <button type="submit">Sign In</button>
    </form>

    <div class="auth-links">
      <a href="register.php">Don't have an account? Register here</a>
      <a href="index.php">Return to resume</a>
    </div>
  </div>
</main>

<script src="../assets/js/script.js"></script>
</body>
</html>
