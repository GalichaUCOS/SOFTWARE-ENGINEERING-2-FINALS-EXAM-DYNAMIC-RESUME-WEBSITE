<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dynamic Resume</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container">
    <?php $is_admin = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false); ?>
    <a class="brand" href="<?php echo $is_admin ? '../public/index.php' : 'index.php'; ?>">Dynamic Resume Galicha</a>

    <nav class="nav">
      <ul class="nav-list">
        <li><a href="<?php echo $is_admin ? '../public/index.php' : 'index.php'; ?>">Home</a></li>
        <li><a href="<?php echo $is_admin ? '../public/index.php#about' : 'index.php#about'; ?>">About</a></li>
        <li><a href="<?php echo $is_admin ? '../public/index.php#skills' : 'index.php#skills'; ?>">Skills</a></li>
        <li><a href="<?php echo $is_admin ? '../public/index.php#projects' : 'index.php#projects'; ?>">Projects</a></li>
        <li><a href="<?php echo $is_admin ? '../public/index.php#education' : 'index.php#education'; ?>">Education</a></li>

        <li class="dropdown">
          <a href="javascript:void(0)" class="dropbtn">Admin ▼</a>
          <div class="dropdown-content">
            <?php if (!empty($_SESSION['user_id'])): ?>
              <a href="<?php echo $is_admin ? 'admin.php' : '../admin/admin.php'; ?>">Dashboard</a>
              <a href="<?php echo $is_admin ? '../public/logout.php' : 'logout.php'; ?>">Logout</a>
            <?php else: ?>
              <a href="<?php echo $is_admin ? '../public/login.php' : 'login.php'; ?>">Login</a>
              <a href="<?php echo $is_admin ? '../public/register.php' : 'register.php'; ?>">Register</a>
            <?php endif; ?>
          </div>
        </li>
      </ul>
    </nav>
  </div>
</header>
<main class="main">
