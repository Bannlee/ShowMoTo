<?php require_once __DIR__.'/includes/bootstrap.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | My Booking</title>
  <link rel="stylesheet" href="assets/theme.css">
<meta name="csrf-token" content="<?= h(csrfToken()) ?>"><meta name="api-url" content="api/index.php">
</head>
<body>

<!-- PHP LATER: move this block to includes/header.php. My Booking is visible to Clients only. -->
<header class="nav">
  <div class="container nav-inner">
    <a class="logo" href="index.php">SHOW<b>MOTO</b></a>
    <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="navLinks">Menu</button>
    <nav class="nav-links" id="navLinks" aria-label="Main">
      <a href="index.php">Home</a>
      <a href="index.php#productions">Book Tickets</a>
      <a href="booking.php" class="active" aria-current="page">My Booking</a>
      <span class="badge-user"><?= currentUser() ? h(currentUser()["full_name"])." | ".h(currentUser()["role"]) : "Guest" ?></span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <div class="container">

    <!-- LIST OF RESERVATIONS -->
    <div id="listView" hidden>
      <h1 class="page-title">My Booking</h1>
      <div id="listRoot"></div>
    </div>

    <!-- ONE RESERVATION -->
    <div id="detailView" hidden>
      <a class="back" href="booking.php"><span class="arrow" aria-hidden="true">&larr;</span> All reservations</a>
      <div id="detailRoot" class="bk-detail"></div>
    </div>

    <div id="notFound" class="card" hidden style="margin:24px 0; text-align:center">
      <h2>Reservation not found</h2>
      <p class="meta">That reservation doesn't exist or doesn't belong to your account.</p>
      <a class="btn" href="booking.php" style="align-self:center">View my reservations</a>
    </div>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/booking.js"></script>
</body>
</html>