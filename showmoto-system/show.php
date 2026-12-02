<?php require_once __DIR__.'/includes/bootstrap.php';  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Production Details</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php (Guest / Client / Admin versions). Client version shown. -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="index.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Main">
      <a href="index.php">Home</a>
      <a href="index.php#productions" class="active" aria-current="page">Book Tickets</a>
      <a href="booking.php">My Booking</a>
      <span class="badge-user"><?= currentUser() ? h(currentUser()["full_name"])." | ".h(currentUser()["role"]) : "Guest" ?></span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">
    <a class="back" href="index.php#productions"><span class="arrow" aria-hidden="true">&larr;</span> All productions</a>

    <!-- PHP LATER: this block is built from the productions and schedules tables. -->
    <div id="showRoot"></div>

    <div id="notFound" class="card" hidden style="margin:24px 0; text-align:center">
      <h2>Production not found</h2>
      <p class="meta">That production doesn't exist or is no longer available.</p>
      <a class="btn" href="index.php#productions" style="align-self:center">Browse productions</a>
    </div>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/show.js"></script>
</body>
</html>