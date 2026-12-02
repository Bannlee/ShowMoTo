<?php require_once __DIR__.'/includes/bootstrap.php';  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShowMoTo | Discover Your Next Live Performance</title>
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
      <a href="index.php" class="active" aria-current="page">Home</a>
      <a href="index.php#productions">Book Tickets</a>
      <a href="booking.php">My Booking</a>
      <span class="badge-user"><?= currentUser() ? h(currentUser()["full_name"])." | ".h(currentUser()["role"]) : "Guest" ?></span>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <section class="hero">
    <div class="container">
      <div class="eyebrow">Now Showing</div>
      <h1>Discover Your Next Live Performance</h1>
      <p>Browse stage productions, check schedules and reserve your seat.</p>
    </div>
  </section>

  <div class="container">
    <div class="toolbar" role="group" aria-label="Filter productions">
      <button class="tab" data-filter="all" aria-pressed="true">All Productions</button>
      <button class="tab" data-filter="Now Showing" aria-pressed="false">Now Showing</button>
      <button class="tab" data-filter="Showing Soon" aria-pressed="false">Showing Soon</button>
      <button class="tab" data-filter="promos" aria-pressed="false">Promos</button>
      <button class="tab" data-filter="info" aria-pressed="false">Theatre Info</button>
      <input class="search" id="search" type="search" placeholder="Search productions…" aria-label="Search productions">
    </div>

    <!-- PHP LATER: loop over productions from the database. -->
    <section id="productions" aria-label="Productions">
      <div class="grid" id="cards">
        <article class="card" data-status="Now Showing" data-title="sample production one">
          <div class="poster">[Poster]</div>
          <h3>Sample Production One</h3>
          <div class="meta">Sample date and time · Main Stage</div>
          <span class="pill">Now Showing</span>
          <a class="btn btn-block" href="show.php?id=1">View Schedules</a>
        </article>
        <article class="card" data-status="Now Showing" data-title="sample production two">
          <div class="poster">[Poster]</div>
          <h3>Sample Production Two</h3>
          <div class="meta">Sample date and time · Main Stage</div>
          <span class="pill">Now Showing</span>
          <a class="btn btn-block" href="show.php?id=2">View Schedules</a>
        </article>
        <article class="card" data-status="Showing Soon" data-title="sample production three">
          <div class="poster">[Poster]</div>
          <h3>Sample Production Three</h3>
          <div class="meta">Sample date and time · Main Stage</div>
          <span class="pill">Showing Soon</span>
          <a class="btn btn-block" href="show.php?id=3">View Schedules</a>
        </article>
      </div>
      <p class="empty" id="noResults" hidden>No productions match your search.</p>
    </section>

    <!-- PHP LATER: loop over active promos (is_active = 1 and valid_until >= today). -->
    <section id="promos" aria-label="Active promos">
      <div class="label">Active Promos</div>
      <div class="grid">
        <article class="card promo">
          <div class="code">STAGE20</div>
          <h3>Student &amp; Senior Theater Pass</h3>
          <div class="meta">20% off with a valid ID. Valid until Dec 31, 2026.</div>
        </article>
        <article class="card promo">
          <div class="code">CURTAIN15</div>
          <h3>Opening Night Group Bundle</h3>
          <div class="meta">15% off when you reserve 4 or more seats. Valid until Dec 31, 2026.</div>
        </article>
      </div>
    </section>

    <section id="info" aria-label="Theatre information">
      <div class="label">Theatre Info</div>
      <div class="card info" style="margin-top:16px">
        <div><b>Address</b>[Theatre address]</div>
        <div><b>Contact</b>[Phone / email]</div>
        <div><b>Reservations</b>Pay by QR transfer within 12 hours to keep your seats.</div>
      </div>
    </section>
  </div>
</main>

<footer>
  <div class="container">&copy; ShowMoTo. A seat reservation system for local stage theaters.</div>
</footer>

<script src="assets/home.js"></script>
</body>
</html>