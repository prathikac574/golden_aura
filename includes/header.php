<?php
if (session_status() === PHP_SESSION_NONE) {
  $sessionPath = __DIR__ . '/../.sessions';
  if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
  }
  session_save_path($sessionPath);
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Golden Aura Lakeside Retreat</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top ga-navbar" id="mainNav">
  <div class="container-fluid px-4 px-xl-5">
    <a class="navbar-brand" href="index.php">
      <span class="brand-mark">GA</span>
      <span class="brand-copy">
        <span class="brand-title">Golden Aura</span>
        <span class="brand-subtitle">Lakeside Retreat</span>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#retreat">Retreat</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#culinary">Cuisine</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#pool">Pool</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#wellbeing">Wellbeing</a></li>
        <?php if (!empty($_SESSION['user'])): ?>
        <li class="nav-item"><a class="nav-link" href="user_portal.php">My Stays</a></li>
        <li class="nav-item"><a class="nav-link" href="user_logout.php">Logout</a></li>
        <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="user_login.php">Guest Login</a></li>
        <?php endif; ?>
        <li class="nav-item ms-lg-3">
          <a class="btn-nav-book" href="rooms.php">Book Your Stay</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
